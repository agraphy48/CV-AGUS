<section id="hero" class="relative min-h-screen flex items-center justify-center overflow-hidden">
    <!-- Background gradient -->
    <div class="absolute inset-0 bg-gradient-to-br from-slate-950 via-slate-900 to-slate-950"></div>
    <div class="absolute inset-0 opacity-30">
        <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-amber-500/20 rounded-full blur-3xl"></div>
        <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-blue-500/20 rounded-full blur-3xl"></div>
    </div>
    
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 text-center">
        <div class="mb-8">
            <span class="inline-flex items-center px-4 py-1.5 bg-amber-500/10 border border-amber-500/20 rounded-full text-amber-400 text-sm font-medium">
                {{ $profile->status_badge ?? 'Dosen Tetap • Manajemen Informatika POLSRI' }}
            </span>
        </div>
        
        <h1 class="text-4xl sm:text-6xl lg:text-7xl font-bold mb-4">
            <span class="text-white">{{ $profile->name }}</span>
            <span class="text-amber-400">{{ $profile->degree }}</span>
        </h1>
        
        <p class="text-xl sm:text-2xl text-slate-300 mb-6 max-w-3xl mx-auto">
            {{ $profile->title }}
        </p>
        
        <p class="text-lg text-slate-400 mb-10 max-w-2xl mx-auto">
            {{ $profile->institution }}
        </p>
        
        <div class="flex flex-wrap justify-center gap-4 mb-12">
            <a href="#profil" class="px-6 py-3 bg-amber-500 hover:bg-amber-400 text-slate-950 font-semibold rounded-xl transition-all hover:shadow-lg hover:shadow-amber-500/25">
                Jelajahi Portofolio
            </a>
            <a href="{{ route('cv.download') }}" class="px-6 py-3 border border-slate-600 hover:border-amber-500 text-slate-300 hover:text-amber-400 font-semibold rounded-xl transition-all">
                Unduh CV Lengkap
            </a>
        </div>
        
        <!-- Stats -->
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4 max-w-3xl mx-auto">
            <div class="p-4 rounded-xl bg-slate-800/50 border border-slate-700/50">
                <div class="text-2xl font-bold text-amber-400">{{ $profile->scholar_stats['citations'] ?? 0 }}</div>
                <div class="text-xs text-slate-400 mt-1">Sitasi</div>
            </div>
            <div class="p-4 rounded-xl bg-slate-800/50 border border-slate-700/50">
                <div class="text-2xl font-bold text-amber-400">{{ $profile->scholar_stats['h_index'] ?? 0 }}</div>
                <div class="text-xs text-slate-400 mt-1">H-Index</div>
            </div>
            <div class="p-4 rounded-xl bg-slate-800/50 border border-slate-700/50">
                <div class="text-2xl font-bold text-amber-400">{{ $profile->scholar_stats['i10_index'] ?? 0 }}</div>
                <div class="text-xs text-slate-400 mt-1">i10-Index</div>
            </div>
            <div class="p-4 rounded-xl bg-slate-800/50 border border-slate-700/50">
                <div class="text-2xl font-bold text-amber-400">{{ $profile->scholar_stats['sinta_score_3yr'] ?? 0 }}</div>
                <div class="text-xs text-slate-400 mt-1">SINTA 3 Thn</div>
            </div>
            <div class="p-4 rounded-xl bg-slate-800/50 border border-slate-700/50">
                <div class="text-2xl font-bold text-amber-400">{{ $profile->scholar_stats['sinta_score_overall'] ?? 0 }}</div>
                <div class="text-xs text-slate-400 mt-1">SINTA Overall</div>
            </div>
        </div>
    </div>
    
    <!-- Scroll indicator -->
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 animate-bounce">
        <svg class="w-6 h-6 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
    </div>
</section>
