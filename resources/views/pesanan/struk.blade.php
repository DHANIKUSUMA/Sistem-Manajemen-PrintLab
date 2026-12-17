@include('layouts.header', ['title' => 'Struk Pesanan - ' . $pesanan->kode_order])
<body class="font-sans bg-brand-50 min-h-screen text-slate-900 py-10 px-4">
  <div class="max-w-md mx-auto bg-white rounded-2xl shadow-[0_4px_24px_rgba(30,60,160,0.06)] p-6 sm:p-8">
    <div class="text-center border-b border-dashed border-slate-200 pb-5 mb-5">
      <h1 class="text-xl font-bold text-slate-800">Struk Pesanan PrintLab</h1>
      <p class="text-xs text-slate-500 mt-1">{{ $pesanan->created_at->format('d M Y, H:i') }}</p>
      <p class="mt-3 inline-block px-3 py-1 rounded-full text-xs font-bold bg-brand-50 text-brand-700">
        {{ $pesanan->kode_order }}
      </p>
    </div>

    <div class="space-y-3 text-sm">
      <div class="flex justify-between">
        <span class="text-slate-500">Atas Nama</span>
        <span class="font-semibold text-slate-800">{{ $pesanan->nama_pemesan ?? '-' }}</span>
      </div>
      <div class="flex justify-between">
        <span class="text-slate-500">Jenis Kertas</span>
        <span class="font-semibold text-slate-800">{{ $pesanan->jenisKertas->nama_kertas ?? '-' }}</span>
      </div>
      <div class="flex justify-between">
        <span class="text-slate-500">Jumlah Lembar</span>
        <span class="font-semibold text-slate-800">{{ $pesanan->jumlah_lembar }} lembar</span>
      </div>
      <div class="flex justify-between">
        <span class="text-slate-500">Metode Bayar</span>
        <span class="font-semibold text-slate-800 uppercase">{{ $pesanan->metode_pembayaran }}</span>
      </div>
      <div class="flex justify-between">
        <span class="text-slate-500">Status</span>
        @if (in_array(strtolower($pesanan->status), ['disetujui', 'selesai']))
          <span class="font-semibold text-green-600">{{ ucfirst($pesanan->status) }}</span>
        @elseif (strtolower($pesanan->status) === 'ditolak')
          <span class="font-semibold text-red-600">Ditolak</span>
        @else
          <span class="font-semibold text-amber-600">{{ ucfirst($pesanan->status) }}</span>
        @endif
      </div>
      <hr class="border-slate-100">
      <div class="flex justify-between text-base font-bold">
        <span>Total Biaya</span>
        <span class="text-brand-600">Rp{{ number_format($pesanan->total_biaya, 0, ',', '.') }}</span>
      </div>
    </div>

    <div class="mt-7 space-y-2.5 print:hidden">
      @if ($pesanan->metode_pembayaran === 'cashless' && $pesanan->status === 'menunggu')
        <a href="{{ route('pesanan.pay', $pesanan->kode_order) }}" class="block text-center w-full bg-amber-500 hover:bg-amber-600 text-white font-semibold text-sm rounded-xl py-3">
          Lanjutkan / Cek Pembayaran Midtrans
        </a>
      @endif
      <button onclick="window.print()" class="w-full bg-brand-600 hover:bg-brand-700 text-white font-semibold text-sm rounded-xl py-3">
        Cetak / Simpan PDF
      </button>
      <a href="{{ route('pesanan.history') }}" class="block text-center w-full border border-slate-200 hover:bg-slate-50 text-slate-700 font-semibold text-sm rounded-xl py-3">
        Lihat History Print
      </a>
    </div>
  </div>
</body>
</html>