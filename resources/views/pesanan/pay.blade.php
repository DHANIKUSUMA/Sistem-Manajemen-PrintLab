@include('layouts.header', ['title' => 'Pembayaran Midtrans - ' . $pesanan->kode_order])
<body class="font-sans bg-brand-50 min-h-screen text-slate-900 py-10 px-4">
  <div class="max-w-md mx-auto bg-white rounded-2xl shadow-[0_4px_24px_rgba(30,60,160,0.06)] p-6 sm:p-8 text-center">
    <h1 class="text-xl font-bold text-slate-800">Pembayaran Cashless</h1>
    <p class="text-xs text-slate-500 mt-1">Kode Order: <span class="font-bold text-brand-700">{{ $pesanan->kode_order }}</span></p>

    <div class="my-6 bg-brand-50 rounded-xl p-5 space-y-2 text-sm">
      <div class="flex justify-between">
        <span class="text-slate-500">Atas Nama</span>
        <span class="font-semibold text-slate-800">{{ $pesanan->nama_pemesan }}</span>
      </div>
      <div class="flex justify-between">
        <span class="text-slate-500">Kertas</span>
        <span class="font-semibold text-slate-800">{{ $pesanan->jenisKertas->nama_kertas ?? '-' }} ({{ $pesanan->jumlah_lembar }} lbr)</span>
      </div>
      <hr class="border-slate-200/70">
      <div class="flex justify-between text-base font-bold">
        <span>Total Bayar</span>
        <span class="text-brand-600">Rp{{ number_format($pesanan->total_biaya, 0, ',', '.') }}</span>
      </div>
    </div>

    <p id="status-msg" class="text-xs text-slate-500 mb-4">Klik tombol di bawah untuk membuka popup pembayaran Midtrans.</p>

    <button id="pay-button" class="w-full bg-brand-600 hover:bg-brand-700 text-white font-semibold text-sm rounded-xl py-3.5 shadow-lg shadow-brand-600/25 transition">
      Bayar Sekarang
    </button>

    <button id="check-button" type="button" onclick="verifyAndRedirect()" class="w-full mt-2.5 border border-brand-200 bg-brand-50 hover:bg-brand-100 text-brand-700 font-semibold text-sm rounded-xl py-3 transition">
      Saya Sudah Bayar (Cek Status)
    </button>

    <a href="{{ route('pesanan.struk', $pesanan->kode_order) }}" class="block mt-3 text-xs font-semibold text-slate-500 hover:text-brand-600">
      Lihat Struk
    </a>
  </div>

  <script
    src="{{ config('midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
    data-client-key="{{ config('midtrans.client_key') }}"
  ></script>

  <script>
    const snapToken = @json($pesanan->snap_token);
    const verifyUrl = @json(route('pesanan.midtrans.verify', $pesanan->kode_order));
    const csrfToken = @json(csrf_token());
    const statusMsg = document.getElementById('status-msg');

    async function verifyAndRedirect() {
      statusMsg.textContent = 'Memverifikasi pembayaran ke Midtrans...';
      try {
        const res = await fetch(verifyUrl, {
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json',
          },
        });
        const data = await res.json();
        if (data.status === 'disetujui') {
          window.location.href = data.redirect;
        } else {
          statusMsg.textContent = 'Status masih menunggu pembayaran. Jika baru saja bayar di Simulator, klik "Saya Sudah Bayar (Cek Status)".';
        }
      } catch (err) {
        statusMsg.textContent = 'Gagal verifikasi otomatis, silakan klik "Saya Sudah Bayar (Cek Status)".';
      }
    }

    function openSnap() {
      if (!snapToken) {
        statusMsg.textContent = 'Snap token tidak tersedia.';
        return;
      }
      window.snap.pay(snapToken, {
        onSuccess: function () {
          verifyAndRedirect();
        },
        onPending: function () {
          statusMsg.textContent = 'Menunggu pembayaran diselesaikan. Jika sudah bayar di simulator, klik Bayar Sekarang atau refresh.';
          verifyAndRedirect();
        },
        onError: function () {
          statusMsg.textContent = 'Pembayaran gagal. Silakan coba lagi.';
        },
        onClose: function () {
          statusMsg.textContent = 'Popup ditutup. Klik Bayar Sekarang untuk melanjutkan pembayaran.';
        }
      });
    }

    document.getElementById('pay-button').addEventListener('click', openSnap);
    document.addEventListener('DOMContentLoaded', openSnap);
  </script>
</body>
</html>
