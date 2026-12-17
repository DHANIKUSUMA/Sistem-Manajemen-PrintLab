@include('layouts.header', ['title' => 'History Print - PrintLab'])
<body class="font-sans bg-brand-50 min-h-screen text-slate-900">
  <header class="sticky top-0 z-30 bg-white/90 backdrop-blur border-b border-slate-100">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
      <a href="{{ route('pesanan.history') }}" class="flex items-center gap-2.5">
        <x-application-logo class="w-9 h-9 object-contain shrink-0" />
        <span class="text-lg font-bold text-slate-800 tracking-tight">PrintLab</span>
      </a>
    </div>
  </header>

  <main class="max-w-4xl mx-auto px-4 sm:px-6 py-8">
    <div class="flex items-center gap-3 mb-5">
            <a href="{{ route('pesanan.create') }}" class="bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold px-4 py-2 rounded-lg">
            Buat Pesanan
            </a>
        </div>
    <div class="grid sm:grid-cols-2 gap-4 mb-6">
      <div class="bg-white rounded-2xl p-6 shadow-[0_4px_24px_rgba(30,60,160,0.06)]">
        <p class="text-sm text-slate-500">Pesanan Disetujui</p>
        <h2 class="text-3xl font-bold text-green-600 mt-1">{{ $jumlah_selesai }}</h2>
      </div>
      <div class="bg-white rounded-2xl p-6 shadow-[0_4px_24px_rgba(30,60,160,0.06)]">
        <p class="text-sm text-slate-500">Total History Anda</p>
        <h2 class="text-3xl font-bold text-brand-600 mt-1">{{ $pesanan->count() }}</h2>
      </div>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-[0_4px_24px_rgba(30,60,160,0.06)]">
      <h3 class="text-lg font-bold mb-4">History Print Anda</h3>

      @if ($pesanan->isEmpty())
        <p class="text-center py-8 text-sm text-slate-400">Belum ada riwayat print di browser ini.</p>
      @else
        <div class="divide-y divide-slate-100">
          @foreach ($pesanan as $row)
            <div class="py-3.5 flex items-center justify-between gap-4 text-sm">
              <div>
                <p class="font-bold text-slate-800">{{ $row->kode_order }} @if($row->nama_pemesan) • <span class="font-semibold text-slate-600">{{ $row->nama_pemesan }}</span> @endif</p>
                <p class="text-xs text-slate-500">
                  {{ $row->jenisKertas->nama_kertas ?? '-' }} • {{ $row->jumlah_lembar }} lbr • {{ $row->created_at->format('d M Y H:i') }}
                </p>
              </div>
              <div class="flex items-center gap-3">
                <span class="font-semibold text-slate-800">Rp{{ number_format($row->total_biaya, 0, ',', '.') }}</span>
                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                  {{ ucfirst($row->status) }}
                </span>
                <a href="{{ route('pesanan.struk', $row->kode_order) }}" class="text-xs font-semibold text-brand-600 hover:underline">
                  Lihat Struk
                </a>
              </div>
            </div>
          @endforeach
        </div>
      @endif
    </div>
  </main>
</body>
</html>