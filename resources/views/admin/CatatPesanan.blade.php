@include('layouts.header', ['title' => 'Catat Pesanan Manual - PrintLab'])

<body class="font-sans bg-brand-50 min-h-screen text-slate-900 antialiased">

  <div class="flex min-h-screen" x-data="{ sidebarOpen: false }">

    <div
      x-show="sidebarOpen"
      x-cloak
      @click="sidebarOpen = false"
      class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-40 lg:hidden">
    </div>

    @include('layouts.sidebar')

    <div class="flex-1 flex flex-col min-w-0 min-h-screen">

      <header class="sticky top-0 z-20 bg-white/90 backdrop-blur border-b border-slate-100">
        <div class="px-4 sm:px-6 h-16 flex items-center justify-between">
          <div class="flex items-center gap-3">
            <button @click="sidebarOpen = true" class="lg:hidden p-2 -ml-2 rounded-xl text-slate-600 hover:bg-slate-100">
              <i data-lucide="menu" class="w-5 h-5"></i>
            </button>
            <h1 class="text-lg font-bold text-slate-800 tracking-tight">Catat Pesanan Manual</h1>
          </div>
          <div class="flex items-center gap-3">
            <span class="hidden sm:inline text-sm text-slate-500">Halo, <span class="font-semibold text-slate-800">{{ Auth::user()->name }}</span></span>
          </div>
        </div>
      </header>

      <main class="flex-1 overflow-y-auto p-6 space-y-6">

        @if(session('success'))
          <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm flex items-center gap-2">
            <i data-lucide="check-circle" class="w-4 h-4 text-emerald-600 shrink-0"></i>
            <span>{{ session('success') }}</span>
          </div>
        @endif

        @if($errors->any())
          <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
            {{ $errors->first() }}
          </div>
        @endif

        <div class="grid lg:grid-cols-2 gap-6">
          <!-- FORM CATAT PESANAN MANUAL -->
          <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm">
            <h3 class="font-bold text-slate-800 text-base mb-1">Input Pelanggan Tanpa HP</h3>
            <p class="text-xs text-slate-400 mb-5">Pesanan yang dicatat di sini otomatis berstatus disetujui atas tanggung jawab Anda ({{ Auth::user()->name }}).</p>

            <form action="{{ route('admin.catat-pesanan.store') }}" method="POST" class="space-y-4">
              @csrf

              <div>
                <label class="block text-xs font-semibold uppercase tracking-wide text-slate-600 mb-1.5">Atas Nama Pelanggan</label>
                <input type="text" name="nama_pemesan" required placeholder="Contoh: Andi" class="w-full text-sm px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-100 focus:border-brand-600">
              </div>

              <div>
                <label class="block text-xs font-semibold uppercase tracking-wide text-slate-600 mb-1.5">Jenis Kertas</label>
                <select name="id_jenis_kertas" id="manual_kertas" onchange="hitungManual()" required class="w-full text-sm px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-100 focus:border-brand-600">
                  @foreach($jenisKertas as $kertas)
                    <option value="{{ $kertas->id_jenis_kertas }}" data-harga="{{ $kertas->harga }}">
                      {{ $kertas->nama_kertas }} - Rp{{ number_format($kertas->harga, 0, ',', '.') }}/lbr
                    </option>
                  @endforeach
                </select>
              </div>

              <div>
                <label class="block text-xs font-semibold uppercase tracking-wide text-slate-600 mb-1.5">Jumlah Lembar</label>
                <input type="number" name="jumlah_lembar" id="manual_lembar" min="1" oninput="hitungManual()" required placeholder="Contoh: 10" class="w-full text-sm px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-100 focus:border-brand-600">
              </div>

              <div>
                <label class="block text-xs font-semibold uppercase tracking-wide text-slate-600 mb-1.5">Metode Pembayaran</label>
                <div class="grid grid-cols-2 gap-3">
                  <label class="flex items-center gap-2 border border-slate-200 rounded-xl px-4 py-2.5 cursor-pointer has-[:checked]:border-brand-600 has-[:checked]:bg-brand-50">
                    <input type="radio" name="metode_pembayaran" value="cash" checked class="accent-brand-600">
                    <span class="text-sm font-medium">Cash</span>
                  </label>
                  <label class="flex items-center gap-2 border border-slate-200 rounded-xl px-4 py-2.5 cursor-pointer has-[:checked]:border-brand-600 has-[:checked]:bg-brand-50">
                    <input type="radio" name="metode_pembayaran" value="cashless" class="accent-brand-600">
                    <span class="text-sm font-medium">Cashless / QRIS</span>
                  </label>
                </div>
              </div>

              <div class="flex items-center justify-between bg-brand-50 rounded-xl px-4 py-3">
                <span class="text-sm text-slate-600 font-medium">Total Biaya</span>
                <span id="manual_total" class="text-xl font-bold text-brand-600">Rp0</span>
              </div>

              <button type="submit" class="w-full bg-brand-600 hover:bg-brand-700 text-white font-semibold text-sm rounded-xl py-3 transition">
                Simpan Pesanan Manual
              </button>
            </form>
          </div>

          <!-- RIWAYAT CATATAN ADMIN INI -->
          <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm">
            <h3 class="font-bold text-slate-800 text-base mb-4">Terakhir Dicatat / Diverifikasi Anda</h3>
            @if($recentManual->isEmpty())
              <p class="text-sm text-slate-400 py-8 text-center">Belum ada pesanan yang Anda catat atau verifikasi.</p>
            @else
              <div class="divide-y divide-slate-100">
                @foreach($recentManual as $row)
                  <div class="py-3 flex items-center justify-between text-sm">
                    <div>
                      <p class="font-bold text-slate-800">{{ $row->kode_order }} • {{ $row->nama_pemesan ?? '-' }}</p>
                      <p class="text-xs text-slate-500">{{ $row->jenisKertas->nama_kertas ?? '-' }} ({{ $row->jumlah_lembar }} lbr) • {{ strtoupper($row->metode_pembayaran) }}</p>
                    </div>
                    <div class="text-right">
                      <p class="font-semibold text-slate-800">Rp{{ number_format($row->total_biaya, 0, ',', '.') }}</p>
                      <span class="text-xs font-semibold text-emerald-600">{{ ucfirst($row->status) }}</span>
                    </div>
                  </div>
                @endforeach
              </div>
            @endif
          </div>
        </div>

      </main>
    </div>
  </div>

  <script>
    function hitungManual() {
      const lembar = parseInt(document.getElementById('manual_lembar').value) || 0;
      const select = document.getElementById('manual_kertas');
      const harga = parseInt(select.options[select.selectedIndex]?.dataset?.harga) || 0;
      document.getElementById('manual_total').innerText = 'Rp' + (lembar * harga).toLocaleString('id-ID');
    }
    lucide.createIcons();
  </script>
</body>
</html>
