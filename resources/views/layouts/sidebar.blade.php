<!-- SIDEBAR -->
<aside 
  :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
  class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-slate-200/80 flex flex-col -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out lg:static lg:inset-auto lg:min-h-screen lg:h-auto shrink-0 shadow-2xl lg:shadow-none"
>
  <!-- LOGO & BRAND HEADER -->
  <div class="h-16 flex items-center justify-between px-5 border-b border-slate-100 shrink-0">
    <div class="flex items-center gap-3">
      <x-application-logo class="w-9 h-9 object-contain shrink-0" />
      <div>
        <span class="text-base font-bold text-slate-800 tracking-tight leading-none block">PrintLab</span>
        <span class="text-xs text-slate-400 font-medium leading-none">
          {{ Auth::user()->role === 'superadmin' ? 'Panel SuperAdmin' : 'Panel Admin' }}
        </span>
      </div>
    </div>
    <button @click="sidebarOpen = false" class="lg:hidden text-slate-400 hover:text-slate-700 p-1.5 rounded-lg hover:bg-slate-100 transition">
      <i data-lucide="x" class="w-5 h-5"></i>
    </button>
  </div>

  <!-- NAVIGATION LINKS -->
  <nav class="flex-1 overflow-y-auto py-5 px-3 space-y-1 text-sm">
    @if(Auth::user()->role === 'superadmin')
      <p class="px-3 pb-1.5 text-[11px] font-bold uppercase tracking-wider text-slate-400">Operasional</p>

      <a href="{{ route('superadmin.dashboard') }}" 
         class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('superadmin.dashboard') ? 'text-brand-700 bg-brand-50 shadow-sm' : 'text-slate-600 hover:text-brand-700 hover:bg-brand-50/70' }}">
        <i data-lucide="layout-dashboard" class="w-4 h-4 {{ request()->routeIs('superadmin.dashboard') ? 'text-brand-600' : 'text-slate-400' }}"></i>
        Dashboard
      </a>

      <a href="{{ route('superadmin.kelola-pesanan') }}" 
         class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('superadmin.kelola-pesanan') ? 'text-brand-700 bg-brand-50 shadow-sm' : 'text-slate-600 hover:text-brand-700 hover:bg-brand-50/70' }}">
        <i data-lucide="clipboard-list" class="w-4 h-4 {{ request()->routeIs('superadmin.kelola-pesanan') ? 'text-brand-600' : 'text-slate-400' }}"></i>
        Kelola Pesanan
      </a>

      <a href="{{ route('superadmin.kelola-user') }}" 
         class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('superadmin.kelola-user') ? 'text-brand-700 bg-brand-50 shadow-sm' : 'text-slate-600 hover:text-brand-700 hover:bg-brand-50/70' }}">
        <i data-lucide="users" class="w-4 h-4 {{ request()->routeIs('superadmin.kelola-user') ? 'text-brand-600' : 'text-slate-400' }}"></i>
        Manajemen Admin
      </a>

      <p class="px-3 pb-1.5 pt-4 text-[11px] font-bold uppercase tracking-wider text-slate-400">Keuangan</p>

      <a href="{{ route('superadmin.pemasukkan') }}" 
         class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('superadmin.pemasukkan') ? 'text-brand-700 bg-brand-50 shadow-sm' : 'text-slate-600 hover:text-brand-700 hover:bg-brand-50/70' }}">
        <i data-lucide="arrow-down-circle" class="w-4 h-4 {{ request()->routeIs('superadmin.pemasukkan') ? 'text-brand-600' : 'text-slate-400' }}"></i>
        Pemasukan
      </a>

      <a href="{{ route('superadmin.pengeluaran') }}" 
         class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('superadmin.pengeluaran') ? 'text-brand-700 bg-brand-50 shadow-sm' : 'text-slate-600 hover:text-brand-700 hover:bg-brand-50/70' }}">
        <i data-lucide="arrow-up-circle" class="w-4 h-4 {{ request()->routeIs('superadmin.pengeluaran') ? 'text-brand-600' : 'text-slate-400' }}"></i>
        Pengeluaran
      </a>

      <a href="{{ route('superadmin.laporan') }}" 
         class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('superadmin.laporan*') ? 'text-brand-700 bg-brand-50 shadow-sm' : 'text-slate-600 hover:text-brand-700 hover:bg-brand-50/70' }}">
        <i data-lucide="file-bar-chart" class="w-4 h-4 {{ request()->routeIs('superadmin.laporan*') ? 'text-brand-600' : 'text-slate-400' }}"></i>
        Laporan
      </a>

      <p class="px-3 pb-1.5 pt-4 text-[11px] font-bold uppercase tracking-wider text-slate-400">Sistem</p>

      <a href="{{ route('superadmin.profile') }}" 
         class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('superadmin.profile') ? 'text-brand-700 bg-brand-50 shadow-sm' : 'text-slate-600 hover:text-brand-700 hover:bg-brand-50/70' }}">
        <i data-lucide="settings" class="w-4 h-4 {{ request()->routeIs('superadmin.profile') ? 'text-brand-600' : 'text-slate-400' }}"></i>
        Pengaturan
      </a>
    @else
      <p class="px-3 pb-1.5 text-[11px] font-bold uppercase tracking-wider text-slate-400">Operasional Admin</p>

      <a href="{{ route('admin.verifikasi') }}" 
         class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('admin.verifikasi*') ? 'text-brand-700 bg-brand-50 shadow-sm' : 'text-slate-600 hover:text-brand-700 hover:bg-brand-50/70' }}">
        <i data-lucide="badge-check" class="w-4 h-4 {{ request()->routeIs('admin.verifikasi*') ? 'text-brand-600' : 'text-slate-400' }}"></i>
        Verifikasi Cash
      </a>

      <a href="{{ route('admin.catat-pesanan') }}" 
         class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('admin.catat-pesanan*') ? 'text-brand-700 bg-brand-50 shadow-sm' : 'text-slate-600 hover:text-brand-700 hover:bg-brand-50/70' }}">
        <i data-lucide="file-plus-2" class="w-4 h-4 {{ request()->routeIs('admin.catat-pesanan*') ? 'text-brand-600' : 'text-slate-400' }}"></i>
        Catat Pesanan Manual
      </a>

      <p class="px-3 pb-1.5 pt-4 text-[11px] font-bold uppercase tracking-wider text-slate-400">Sistem</p>

      <a href="{{ route('admin.profile') }}" 
         class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('admin.profile') ? 'text-brand-700 bg-brand-50 shadow-sm' : 'text-slate-600 hover:text-brand-700 hover:bg-brand-50/70' }}">
        <i data-lucide="settings" class="w-4 h-4 {{ request()->routeIs('admin.profile') ? 'text-brand-600' : 'text-slate-400' }}"></i>
        Pengaturan
      </a>
    @endif
  </nav>

  <!-- LOGOUT FOOTER -->
  <div class="p-3 border-t border-slate-100 shrink-0">
    <form action="{{ route('logout') }}" method="POST">
      @csrf
      <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-600 hover:text-red-600 hover:bg-red-50 transition">
        <i data-lucide="log-out" class="w-4 h-4 text-slate-400"></i>
        Keluar
      </button>
    </form>
  </div>
</aside>
