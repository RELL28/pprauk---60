<header class="flex items-center justify-between px-6 py-4 bg-white border-b border-slate-200">
    <div class="flex items-center">
        <button @click="sidebarOpen = !sidebarOpen" class="text-slate-500 focus:outline-none lg:hidden mr-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
        </button>

        <div>
            <h1 class="text-xl font-bold text-slate-800">Halo, {{ Auth::user()->name ?? 'Siswa' }}! 👋</h1>
            <p class="text-xs text-slate-500 hidden sm:block">Selamat datang di layanan pengaduan sekolah.</p>
        </div>
    </div>

    <div class="relative" x-data="{ open: false }">
        <button @click="open = !open" class="flex items-center space-x-3 focus:outline-none">
            <div class="text-right hidden md:block">
                <div class="text-sm font-semibold text-slate-700">{{ Auth::user()->name ?? 'User' }}</div>
                <div class="text-xs text-slate-500">Siswa / Pelapor</div>
            </div>
            <img class="h-10 w-10 rounded-full border border-slate-200 object-cover" src="https://ui-avatars.com/api/?name={{ Auth::user()->name ?? 'User' }}&background=0F172A&color=fff" alt="Avatar">
        </button>

        <div x-show="open" @click.away="open = false" x-transition class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 border border-slate-100 z-50" style="display: none;">
            <a href="#" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Profil Saya</a>
            <a href="#" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Ganti Password</a>

            <div class="border-t border-slate-100 mt-1 pt-1"></div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="block w-full text-left px-4 py-2 text-sm font-medium text-red-600 hover:bg-red-50 transition-colors">
                    Keluar
                </button>
            </form>
            </div>
    </div>
</header>
