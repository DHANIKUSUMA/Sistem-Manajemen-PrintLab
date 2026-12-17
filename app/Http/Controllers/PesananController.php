<?php
namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\JenisKertas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PesananController extends Controller
{
    // Menampilkan daftar pesanan beserta relasinya
    public function index()
    {
        $pesanans = Pesanan::with(['user', 'jenisKertas'])->get();
        return response()->json($pesanans); // Bisa diubah ke return view() jika sudah ada Blade
    }

    // Menyimpan data pesanan baru
    public function store(Request $request)
    {

        // Ambil cookie guest_token, atau buat baru jika belum punya
        $guestToken = $request->cookie('printlab_guest_token') ?: Str::random(40);

        $request->validate([
            'nama_pemesan' => 'required|string|max:100',
            'id_jenis_kertas' => 'required|exists:jenis_kertas,id_jenis_kertas',
            'jumlah_lembar' => 'required|integer|min:1',
            'metode_pembayaran' => 'required|in:cash,cashless',
            'bukti_pembayaran' => 'required_if:metode_pembayaran,cash|nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        // Ambil harga kertas untuk menghitung total biaya secara otomatis
        $kertas = JenisKertas::findOrFail($request->id_jenis_kertas);
        $totalBiaya = $request->jumlah_lembar * $kertas->harga;

        $buktiPath = null;
        if ($request->hasFile('bukti_pembayaran')) {
            $file = $request->file('bukti_pembayaran');

            $supabaseUrl = env('SUPABASE_URL');
            $supabaseKey = env('SUPABASE_SERVICE_ROLE_KEY') ?: env('SUPABASE_KEY') ?: env('SUPABASE_ANON_KEY');
            $supabaseBucket = env('SUPABASE_BUCKET', 'bukti_pembayaran');

            if ($supabaseUrl && $supabaseKey) {
                $filename = 'bukti_' . time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
                $uploadUrl = rtrim($supabaseUrl, '/') . '/storage/v1/object/' . $supabaseBucket . '/' . $filename;

                $response = \Illuminate\Support\Facades\Http::withHeaders([
                    'Authorization' => 'Bearer ' . $supabaseKey,
                    'apikey' => $supabaseKey,
                ])->withBody(
                    file_get_contents($file->getRealPath()),
                    $file->getClientMimeType()
                )->post($uploadUrl);

                if ($response->successful()) {
                    $buktiPath = rtrim($supabaseUrl, '/') . '/storage/v1/object/public/' . $supabaseBucket . '/' . $filename;
                } else {
                    \Illuminate\Support\Facades\Log::error('Supabase Storage Upload Failed: ' . $response->body());
                    $buktiPath = $file->store('bukti_pembayaran', 'public');
                }
            } else {
                $buktiPath = $file->store('bukti_pembayaran', 'public');
            }
        }

        $kodeOrder = 'ORD-' . strtoupper(Str::random(6));
        $snapToken = null;

        if ($request->metode_pembayaran === 'cashless') {
            $serverKey = config('midtrans.server_key');
            $snapUrl = config('midtrans.is_production')
                ? 'https://app.midtrans.com/snap/v1/transactions'
                : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

            $snapResponse = Http::withBasicAuth($serverKey, '')
                ->acceptJson()
                ->post($snapUrl, [
                    'transaction_details' => [
                        'order_id' => $kodeOrder,
                        'gross_amount' => (int) $totalBiaya,
                    ],
                    'item_details' => [[
                        'id' => (string) $kertas->id_jenis_kertas,
                        'price' => (int) $kertas->harga,
                        'quantity' => (int) $request->jumlah_lembar,
                        'name' => Str::limit('Print ' . $kertas->nama_kertas, 50, ''),
                    ]],
                    'customer_details' => [
                        'first_name' => $request->nama_pemesan,
                    ],
                ]);

            if (!$snapResponse->successful() || empty($snapResponse->json('token'))) {
                Log::error('Midtrans Snap Error: ' . $snapResponse->body());
                return back()->withInput()->withErrors([
                    'midtrans' => 'Gagal menghubungkan ke Midtrans. Pastikan MIDTRANS_SERVER_KEY di .env sudah benar.',
                ]);
            }

            $snapToken = $snapResponse->json('token');
        }

        $pesanan = Pesanan::create([
            'id_user' => Auth::id(), // Null jika user tidak login
            'guest_token' => Auth::check() ? null : $guestToken,
            'nama_pemesan' => $request->nama_pemesan,
            'id_jenis_kertas' => $request->id_jenis_kertas,
            'jumlah_lembar' => $request->jumlah_lembar,
            'total_biaya' => $totalBiaya,
            'status' => 'menunggu',
            'metode_pembayaran' => $request->metode_pembayaran,
            'bukti_pembayaran' => $buktiPath,
            'kode_order' => $kodeOrder,
            'snap_token' => $snapToken,
        ]);

        if ($request->metode_pembayaran === 'cashless') {
            $redirect = redirect()->route('pesanan.pay', ['kode_order' => $pesanan->kode_order]);
            return Auth::check()
                ? $redirect
                : $redirect->cookie('printlab_guest_token', $guestToken, 60 * 24 * 30);
        }

        if (!Auth::check()) {
            return redirect()
                ->route('pesanan.struk', ['kode_order' => $pesanan->kode_order])
                ->with('success', 'Pesanan berhasil dibuat! Menunggu persetujuan admin.')
                ->cookie('printlab_guest_token', $guestToken, 60 * 24 * 30);
        }

        return redirect()->route('pesanan.struk', ['kode_order' => $pesanan->kode_order])
            ->with('success', 'Pesanan berhasil dibuat! Menunggu persetujuan admin.');
    }

    public function create()
    {
        $jenisKertas = JenisKertas::all();
        return view('pesanan.create', compact('jenisKertas'));
    }

    public function struk($kode_order)
    {
        $pesanan = Pesanan::with('jenisKertas')
            ->where('kode_order', $kode_order)
            ->firstOrFail();

        $this->syncMidtransStatus($pesanan);

        return view('pesanan.struk', compact('pesanan'));
    }

    public function history(Request $request)
    {
        $guestToken = $request->cookie('printlab_guest_token');

        $pesanan = $guestToken
            ? Pesanan::with('jenisKertas')
                ->where('guest_token', $guestToken)
                ->latest()
                ->get()
            : collect();

        foreach ($pesanan as $item) {
            $this->syncMidtransStatus($item);
        }

        $jumlah_selesai = $pesanan->whereIn('status', ['disetujui', 'selesai'])->count();

        return view('pesanan.history', compact('pesanan', 'jumlah_selesai'));
    }

    public function pay($kode_order)
    {
        $pesanan = Pesanan::with('jenisKertas')
            ->where('kode_order', $kode_order)
            ->firstOrFail();

        $this->syncMidtransStatus($pesanan);

        if ($pesanan->status === 'disetujui') {
            return redirect()->route('pesanan.struk', $pesanan->kode_order);
        }

        return view('pesanan.pay', compact('pesanan'));
    }

    public function verifyMidtrans($kode_order)
    {
        $pesanan = Pesanan::where('kode_order', $kode_order)->firstOrFail();

        if ($pesanan->metode_pembayaran !== 'cashless') {
            return response()->json(['message' => 'Metode pembayaran bukan cashless.'], 422);
        }

        $this->syncMidtransStatus($pesanan);

        return response()->json([
            'status' => $pesanan->status,
            'redirect' => route('pesanan.struk', $pesanan->kode_order),
        ]);
    }

    private function syncMidtransStatus(Pesanan $pesanan): void
    {
        if ($pesanan->metode_pembayaran !== 'cashless' || $pesanan->status !== 'menunggu') {
            return;
        }

        $serverKey = config('midtrans.server_key');
        if (!$serverKey) {
            return;
        }

        $apiBase = config('midtrans.is_production')
            ? 'https://api.midtrans.com/v2/'
            : 'https://api.sandbox.midtrans.com/v2/';

        $response = Http::withBasicAuth($serverKey, '')
            ->acceptJson()
            ->get($apiBase . $pesanan->kode_order . '/status');

        if ($response->successful()) {
            $txStatus = $response->json('transaction_status');
            $fraudStatus = $response->json('fraud_status');

            if ($txStatus === 'settlement' || ($txStatus === 'capture' && $fraudStatus !== 'challenge')) {
                $pesanan->update(['status' => 'disetujui']);
                $pesanan->refresh();
            }
        }
    }
}
