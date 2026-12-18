<header class="sticky top-0 z-30 bg-white/90 backdrop-blur border-b border-slate-100">
  <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">

    {{-- Logo & Brand --}}
    <a href="{{ auth()->check() ? route('dashboard') : route('pesanan.create') }}" class="flex items-center gap-2.5">
      <x-application-logo class="w-9 h-9 object-contain shrink-0" />
      <span class="text-lg font-bold text-slate-800 tracking-tight inline">PrintLab</span>
    </a>

    {{-- Menu Kanan (Desktop & Mobile) --}}
    <div class="flex items-center gap-3">
      @auth
        {{-- Menu khusus Superadmin --}}
        @if(Auth::user()->role === 'superadmin')
          <a href="{{ route('superadmin.dashboard') }}" class="hidden md:inline-block text-sm font-semibold text-slate-500 hover:text-brand-600 transition px-3 py-2 rounded-lg hover:bg-brand-50">
            Dashboard
          </a>
          <a href="{{ route('superadmin.kelola-pesanan') }}" class="hidden md:inline-block text-sm font-semibold text-slate-500 hover:text-brand-600 transition px-3 py-2 rounded-lg hover:bg-brand-50">
            Kelola Pesanan
          </a>

        {{-- Menu khusus Admin --}}
        @elseif(Auth::user()->role === 'admin')
          <a href="{{ route('admin.verifikasi') }}" class="hidden md:inline-block text-sm font-semibold text-slate-500 hover:text-brand-600 transition px-3 py-2 rounded-lg hover:bg-brand-50">
            Verifikasi
          </a>
          <a href="{{ route('admin.catat-pesanan') }}" class="hidden md:inline-block text-sm font-semibold text-slate-500 hover:text-brand-600 transition px-3 py-2 rounded-lg hover:bg-brand-50">
            Catat Pesanan
          </a>

        {{-- Menu khusus User biasa yang login --}}
        @else
          <a href="{{ route('pesanan.history') }}" class="hidden md:inline-block text-sm font-semibold {{ request()->routeIs('pesanan.history') ? 'text-brand-600 bg-brand-50' : 'text-slate-500 hover:text-brand-600 hover:bg-brand-50' }} transition px-3 py-2 rounded-lg">
            Home
          </a>
          <a href="{{ route('pesanan.create') }}" class="hidden md:inline-block text-sm font-semibold {{ request()->routeIs('pesanan.create') ? 'text-brand-600 bg-brand-50' : 'text-slate-500 hover:text-brand-600 hover:bg-brand-50' }} transition px-3 py-2 rounded-lg">
            Buat Pesanan
          </a>
          <a href="{{ route('login') }}" class="hidden md:inline-block text-sm font-semibold {{ request()->routeIs('login') ? 'text-brand-600 bg-brand-50' : 'text-slate-500 hover:text-brand-600 hover:bg-brand-50' }} transition px-3 py-2 rounded-lg">
            Login
          </a>
        @endif


        <span class="hidden sm:inline text-sm text-slate-500">Halo, <span class="font-semibold text-slate-800">{{ Auth::user()->name }}</span></span>
        <form action="{{ route('logout') }}" method="POST">
          @csrf
          <button type="submit" class="text-sm font-semibold text-slate-500 hover:text-red-600 transition px-3 py-2 rounded-lg hover:bg-red-50">
            Keluar
          </button>
        </form>
      @else
        {{-- Menu untuk Guest (belum login) --}}
        <a href="{{ route('login') }}" class="hidden md:inline-block text-sm font-semibold {{ request()->routeIs('login') ? 'text-brand-600 bg-brand-50' : 'text-slate-500 hover:text-brand-600 hover:bg-brand-50' }} transition px-3 py-2 rounded-lg">
            Login
        </a>
      @endauth
    </div>
  </div>

  {{-- Navigasi Tab (Desktop & Mobile) --}}
  <nav class="flex border-t border-slate-100">
    @auth
      @if(Auth::user()->role === 'superadmin')
        <a href="{{ route('superadmin.dashboard') }}" class="flex-1 text-center py-3 text-sm font-semibold {{ request()->routeIs('superadmin.dashboard') ? 'text-brand-700 border-b-2 border-brand-600' : 'text-slate-500 border-b-2 border-transparent' }}">Dashboard</a>
        <a href="{{ route('superadmin.kelola-pesanan') }}" class="flex-1 text-center py-3 text-sm font-semibold {{ request()->routeIs('superadmin.kelola-pesanan') ? 'text-brand-700 border-b-2 border-brand-600' : 'text-slate-500 border-b-2 border-transparent' }}">Kelola Pesanan</a>
      @elseif(Auth::user()->role === 'admin')
        <a href="{{ route('admin.verifikasi') }}" class="flex-1 text-center py-3 text-sm font-semibold {{ request()->routeIs('admin.verifikasi') ? 'text-brand-700 border-b-2 border-brand-600' : 'text-slate-500 border-b-2 border-transparent' }}">Verifikasi</a>
        <a href="{{ route('admin.catat-pesanan') }}" class="flex-1 text-center py-3 text-sm font-semibold {{ request()->routeIs('admin.catat-pesanan') ? 'text-brand-700 border-b-2 border-brand-600' : 'text-slate-500 border-b-2 border-transparent' }}">Catat Pesanan</a>
      @else
        <a href="{{ route('pesanan.create') }}" class="flex-1 text-center py-3 text-sm font-semibold {{ request()->routeIs('pesanan.create') ? 'text-brand-700 border-b-2 border-brand-600' : 'text-slate-500 border-b-2 border-transparent' }}">Buat Pesanan</a>
        <a href="{{ route('pesanan.history') }}" class="flex-1 text-center py-3 text-sm font-semibold {{ request()->routeIs('pesanan.history') ? 'text-brand-700 border-b-2 border-brand-600' : 'text-slate-500 border-b-2 border-transparent' }}">History</a>
      @endif
    @else
      <a href="{{ route('pesanan.create') }}" class="flex-1 text-center py-3 text-sm font-semibold {{ request()->routeIs('pesanan.create') ? 'text-brand-700 border-b-2 border-brand-600' : 'text-slate-500 border-b-2 border-transparent' }}">Buat Pesanan</a>
      <a href="{{ route('pesanan.history') }}" class="flex-1 text-center py-3 text-sm font-semibold {{ request()->routeIs('pesanan.history') ? 'text-brand-700 border-b-2 border-brand-600' : 'text-slate-500 border-b-2 border-transparent' }}">History</a>
    @endauth
  </nav>
</header>
