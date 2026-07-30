<nav class="fixed top-0 left-0 right-0 z-50" x-data="{ scrolled: false, mobileOpen: false }" 
     x-init="window.addEventListener('scroll', () => scrolled = window.scrollY > 50)">
    <div class="absolute inset-0 transition-colors duration-300" 
         :class="scrolled ? 'bg-slate-950/90 backdrop-blur-xl border-b border-slate-800/50' : 'bg-transparent'">
    </div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 lg:h-20">
            <a href="#" class="flex items-center gap-2">
                <span class="text-lg font-bold text-amber-400 font-serif">CV Akademik</span>
            </a>
            <div class="hidden lg:flex items-center gap-1">
                <a href="#profil" class="px-3 py-2 text-sm text-slate-300 hover:text-amber-400 transition-colors rounded-lg hover:bg-slate-800/50">Profil</a>
                <a href="#pengajaran" class="px-3 py-2 text-sm text-slate-300 hover:text-amber-400 transition-colors rounded-lg hover:bg-slate-800/50">Pengajaran</a>
                <a href="#penelitian" class="px-3 py-2 text-sm text-slate-300 hover:text-amber-400 transition-colors rounded-lg hover:bg-slate-800/50">Penelitian</a>
                <a href="#pkm" class="px-3 py-2 text-sm text-slate-300 hover:text-amber-400 transition-colors rounded-lg hover:bg-slate-800/50">PkM</a>
                <a href="#penunjang" class="px-3 py-2 text-sm text-slate-300 hover:text-amber-400 transition-colors rounded-lg hover:bg-slate-800/50">Penunjang</a>
                <a href="#kontak" class="px-3 py-2 text-sm text-slate-300 hover:text-amber-400 transition-colors rounded-lg hover:bg-slate-800/50">Kontak</a>
                <div class="ml-4 flex items-center gap-2">
                    <button @click="searchOpen = true" class="p-2 text-slate-400 hover:text-amber-400 transition-colors rounded-lg hover:bg-slate-800/50" title="Cari">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </button>
                    <a href="{{ route('cv.download') }}" class="px-4 py-2 bg-amber-500 hover:bg-amber-400 text-slate-950 text-sm font-semibold rounded-lg transition-all hover:shadow-lg hover:shadow-amber-500/25">Unduh CV</a>
                </div>
            </div>
            <button @click="mobileOpen = !mobileOpen" class="lg:hidden p-2 text-slate-300 hover:text-amber-400">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path :class="mobileOpen ? 'hidden' : 'block'" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    <path :class="mobileOpen ? 'block' : 'hidden'" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <div x-show="mobileOpen" x-cloak class="lg:hidden pb-4">
            <div class="flex flex-col gap-1">
                <a href="#profil" @click="mobileOpen = false" class="px-3 py-2 text-sm text-slate-300 hover:text-amber-400 rounded-lg hover:bg-slate-800/50">Profil</a>
                <a href="#pengajaran" @click="mobileOpen = false" class="px-3 py-2 text-sm text-slate-300 hover:text-amber-400 rounded-lg hover:bg-slate-800/50">Pengajaran</a>
                <a href="#penelitian" @click="mobileOpen = false" class="px-3 py-2 text-sm text-slate-300 hover:text-amber-400 rounded-lg hover:bg-slate-800/50">Penelitian</a>
                <a href="#pkm" @click="mobileOpen = false" class="px-3 py-2 text-sm text-slate-300 hover:text-amber-400 rounded-lg hover:bg-slate-800/50">PkM</a>
                <a href="#penunjang" @click="mobileOpen = false" class="px-3 py-2 text-sm text-slate-300 hover:text-amber-400 rounded-lg hover:bg-slate-800/50">Penunjang</a>
                <a href="#kontak" @click="mobileOpen = false" class="px-3 py-2 text-sm text-slate-300 hover:text-amber-400 rounded-lg hover:bg-slate-800/50">Kontak</a>
                <div class="flex items-center gap-2 pt-2 border-t border-slate-800">
                    <button @click="searchOpen = true; mobileOpen = false" class="flex-1 px-3 py-2 text-sm text-slate-300 hover:text-amber-400 rounded-lg hover:bg-slate-800/50">Cari</button>
                    <a href="{{ route('cv.download') }}" class="flex-1 text-center px-3 py-2 bg-amber-500 hover:bg-amber-400 text-slate-950 text-sm font-semibold rounded-lg">Unduh CV</a>
                </div>
            </div>
        </div>
    </div>
</nav>
