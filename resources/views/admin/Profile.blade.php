@include('layouts.header', ['title' => 'Profil Saya'])
<body class="font-sans bg-brand-50 text-slate-900">
<div class="flex min-h-screen">
  <!-- SIDEBAR -->
  @include('layouts.sidebar')
  <div onclick="toggleSidebar()" id="overlay" class="fixed inset-0 bg-black/30 z-30 hidden lg:hidden"></div>

  <div class="flex-1 flex flex-col min-w-0">
    <!-- TOPBAR -->
    <header class="sticky top-0 z-20 bg-white/90 backdrop-blur border-b border-slate-100">
      <div class="px-4 sm:px-6 h-16 flex items-center justify-between">
        <div class="flex items-center gap-3">
          <button onclick="toggleSidebar()" class="lg:hidden text-slate-500 hover:text-slate-800 transition">
            <i data-lucide="menu" class="w-5 h-5"></i>
          </button>
          <h1 id="pageTitle" class="text-lg font-bold text-slate-800 tracking-tight">Profil Saya</h1>
        </div>
        <div class="flex items-center gap-3">
          <span class="hidden sm:inline text-sm text-slate-500">Halo, <span class="font-semibold text-slate-800">{{ Auth::user()->name }}</span></span>
        </div>
      </div>
    </header>

    <!-- MAIN CONTENT -->
    <main class="flex-1 overflow-y-auto p-4 sm:p-6">
      <div class="max-w-4xl mx-auto space-y-6">

        <!-- PROFILE BANNER CARD -->
        <div class="bg-white rounded-2xl shadow-[0_4px_24px_rgba(30,60,160,0.06)] border border-slate-100 overflow-hidden">
          <div class="h-24 bg-gradient-to-r from-brand-600 via-blue-600 to-indigo-600"></div>
          <div class="px-6 pb-6">
            <div class="flex flex-col sm:flex-row sm:items-center gap-4">
              <div class="w-20 h-20 rounded-2xl bg-white p-1.5 shadow-md shrink-0 -mt-10">
                <div class="w-full h-full rounded-xl bg-brand-50 text-brand-700 flex items-center justify-center text-2xl font-bold uppercase">
                  {{ substr($user->name, 0, 1) }}
                </div>
              </div>
              <div class="flex-1 pt-2 sm:pt-3">
                <div class="flex flex-wrap items-center gap-2.5">
                  <h2 class="text-xl font-bold text-slate-800">{{ $user->name }}</h2>
                  <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold
                    @if($user->role === 'superadmin') bg-purple-50 text-purple-700
                    @elseif($user->role === 'admin') bg-blue-50 text-blue-700
                    @else bg-slate-100 text-slate-700 @endif">
                    <span class="w-1.5 h-1.5 rounded-full
                      @if($user->role === 'superadmin') bg-purple-500
                      @elseif($user->role === 'admin') bg-blue-500
                      @else bg-slate-500 @endif"></span>
                    {{ ucfirst($user->role) }}
                  </span>
                </div>
                <p class="text-sm text-slate-500 mt-0.5">{{ $user->email }}</p>
              </div>
            </div>
          </div>
        </div>

        <!-- ALERT STATUS -->
        @if (session('status') === 'profile-updated')
          <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm rounded-xl flex items-center gap-2.5 font-medium">
            <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0"></i>
            Profil berhasil diperbarui.
          </div>
        @elseif (session('status') === 'password-updated')
          <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm rounded-xl flex items-center gap-2.5 font-medium">
            <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0"></i>
            Password berhasil diperbarui.
          </div>
        @endif

        <!-- FORM 1: INFORMASI AKUN -->
        <div class="bg-white rounded-2xl shadow-[0_4px_24px_rgba(30,60,160,0.06)] border border-slate-100 p-6">
          <div class="flex items-center gap-2.5 mb-5 pb-4 border-b border-slate-100">
            <div class="w-9 h-9 rounded-xl bg-brand-50 text-brand-600 flex items-center justify-center">
              <i data-lucide="user" class="w-4 h-4"></i>
            </div>
            <div>
              <h3 class="font-bold text-slate-800 text-sm">Informasi Akun</h3>
              <p class="text-xs text-slate-500">Perbarui nama dan alamat email akun Anda.</p>
            </div>
          </div>

          <form action="{{ route('profile.update') }}" method="post">
            @csrf
            @method('patch')

            <div class="space-y-4">
              <div class="grid sm:grid-cols-3 gap-2 sm:gap-4 items-center">
                <label for="name" class="text-sm font-medium text-slate-700">Nama Lengkap</label>
                <div class="sm:col-span-2">
                  <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}"
                    class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-900 outline-none transition focus:bg-white focus:border-brand-600 focus:ring-4 focus:ring-brand-600/10" required>
                  @error('name') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>
              </div>

              <div class="grid sm:grid-cols-3 gap-2 sm:gap-4 items-center">
                <label for="email" class="text-sm font-medium text-slate-700">Alamat Email</label>
                <div class="sm:col-span-2">
                  <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}"
                    class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-900 outline-none transition focus:bg-white focus:border-brand-600 focus:ring-4 focus:ring-brand-600/10" required>
                  @error('email') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>
              </div>
            </div>

            <div class="mt-6 pt-4 border-t border-slate-100 flex justify-end">
              <button type="submit" class="inline-flex items-center gap-2 bg-brand-600 text-white px-5 py-2.5 rounded-xl hover:bg-brand-700 transition text-sm font-semibold shadow-sm shadow-brand-600/20">
                <i data-lucide="save" class="w-4 h-4"></i>
                Simpan Informasi
              </button>
            </div>
          </form>
        </div>

        <!-- FORM 2: UBAH PASSWORD -->
        <div class="bg-white rounded-2xl shadow-[0_4px_24px_rgba(30,60,160,0.06)] border border-slate-100 p-6">
          <div class="flex items-center gap-2.5 mb-5 pb-4 border-b border-slate-100">
            <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
              <i data-lucide="lock" class="w-4 h-4"></i>
            </div>
            <div>
              <h3 class="font-bold text-slate-800 text-sm">Ubah Password</h3>
              <p class="text-xs text-slate-500">Pastikan akun Anda menggunakan kata sandi yang panjang dan acak agar tetap aman.</p>
            </div>
          </div>

          <form action="{{ route('password.update') }}" method="post">
            @csrf
            @method('put')

            <div class="space-y-4">
              <div class="grid sm:grid-cols-3 gap-2 sm:gap-4 items-center">
                <label for="current_password" class="text-sm font-medium text-slate-700">Password Saat Ini</label>
                <div class="sm:col-span-2">
                  <input type="password" name="current_password" id="current_password"
                    class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-900 outline-none transition focus:bg-white focus:border-brand-600 focus:ring-4 focus:ring-brand-600/10" required autocomplete="current-password">
                  @error('current_password', 'updatePassword') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>
              </div>

              <div class="grid sm:grid-cols-3 gap-2 sm:gap-4 items-center">
                <label for="password" class="text-sm font-medium text-slate-700">Password Baru</label>
                <div class="sm:col-span-2">
                  <input type="password" name="password" id="password"
                    class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-900 outline-none transition focus:bg-white focus:border-brand-600 focus:ring-4 focus:ring-brand-600/10" required autocomplete="new-password">
                  @error('password', 'updatePassword') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                </div>
              </div>

              <div class="grid sm:grid-cols-3 gap-2 sm:gap-4 items-center">
                <label for="password_confirmation" class="text-sm font-medium text-slate-700">Konfirmasi Password</label>
                <div class="sm:col-span-2">
                  <input type="password" name="password_confirmation" id="password_confirmation"
                    class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-900 outline-none transition focus:bg-white focus:border-brand-600 focus:ring-4 focus:ring-brand-600/10" required autocomplete="new-password">
                </div>
              </div>
            </div>

            <div class="mt-6 pt-4 border-t border-slate-100 flex justify-end">
              <button type="submit" class="inline-flex items-center gap-2 bg-brand-600 text-white px-5 py-2.5 rounded-xl hover:bg-brand-700 transition text-sm font-semibold shadow-sm shadow-brand-600/20">
                <i data-lucide="key-round" class="w-4 h-4"></i>
                Perbarui Password
              </button>
            </div>
          </form>
        </div>

      </div>
    </main>
  </div>
</div>

<script>
  lucide.createIcons();
  function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('-translate-x-full');
    document.getElementById('overlay').classList.toggle('hidden');
  }
</script>
</body>
</html>
