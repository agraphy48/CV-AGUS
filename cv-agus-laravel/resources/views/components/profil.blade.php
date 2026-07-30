<section id="profil" class="relative py-24 lg:py-32">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-amber-500 font-mono text-sm tracking-widest">01 — PROFIL</span>
            <h2 class="text-3xl sm:text-4xl font-bold text-white mt-4">Tentang Saya</h2>
            <div class="w-20 h-1 bg-amber-500/50 mx-auto mt-4 rounded-full"></div>
        </div>
        
        <div class="grid lg:grid-cols-3 gap-8">
            <div class="lg:col-span-1">
                <div class="bento-card rounded-2xl p-6 text-center">
                    <div class="w-32 h-32 mx-auto rounded-full overflow-hidden border-2 border-amber-500/30 mb-4">
                        <img src="{{ $profile->avatar_url ?? 'https://ui-avatars.com/api/?name=Agus+Setiawan&background=amber&color=fff&size=128' }}" 
                             alt="{{ $profile->name }}" class="w-full h-full object-cover">
                    </div>
                    <h3 class="text-xl font-bold text-white">{{ $profile->name }}, {{ $profile->degree }}</h3>
                    <p class="text-slate-400 text-sm mt-1">{{ $profile->title }}</p>
                    <div class="mt-4 space-y-2 text-left">
                        <div class="flex justify-between text-sm"><span class="text-slate-400">NIDN</span><span class="text-slate-200">{{ $profile->nidn }}</span></div>
                        <div class="flex justify-between text-sm"><span class="text-slate-400">NIP</span><span class="text-slate-200">{{ $profile->nip }}</span></div>
                        <div class="flex justify-between text-sm"><span class="text-slate-400">Jabatan</span><span class="text-slate-200">{{ $profile->functional_rank }}</span></div>
                        <div class="flex justify-between text-sm"><span class="text-slate-400">Status</span><span class="text-slate-200">{{ $profile->employment_status }}</span></div>
                    </div>
                </div>
            </div>
            
            <div class="lg:col-span-2 space-y-6">
                <div class="bento-card rounded-2xl p-6 lg:p-8">
                    <h4 class="text-lg font-semibold text-white mb-4">Biografi Singkat</h4>
                    <p class="text-slate-300 leading-relaxed">{{ $profile->bio }}</p>
                </div>
                
                <div class="bento-card rounded-2xl p-6 lg:p-8">
                    <h4 class="text-lg font-semibold text-white mb-4">Profil Akademik</h4>
                    <div class="grid sm:grid-cols-2 gap-4">
                        <a href="{{ $profile->profiles['google_scholar'] ?? '#' }}" target="_blank" class="flex items-center gap-3 p-3 rounded-xl bg-slate-800/50 hover:bg-slate-800 transition-colors">
                            <div class="w-10 h-10 rounded-lg bg-blue-500/20 flex items-center justify-center text-blue-400 text-sm font-bold">GS</div>
                            <div><div class="text-sm text-white font-medium">Google Scholar</div><div class="text-xs text-slate-400">Lihat publikasi</div></div>
                        </a>
                        <a href="{{ $profile->profiles['sinta'] ?? '#' }}" target="_blank" class="flex items-center gap-3 p-3 rounded-xl bg-slate-800/50 hover:bg-slate-800 transition-colors">
                            <div class="w-10 h-10 rounded-lg bg-red-500/20 flex items-center justify-center text-red-400 text-sm font-bold">S</div>
                            <div><div class="text-sm text-white font-medium">SINTA</div><div class="text-xs text-slate-400">Skor & profil</div></div>
                        </a>
                        <a href="{{ $profile->profiles['scopus'] ?? '#' }}" target="_blank" class="flex items-center gap-3 p-3 rounded-xl bg-slate-800/50 hover:bg-slate-800 transition-colors">
                            <div class="w-10 h-10 rounded-lg bg-green-500/20 flex items-center justify-center text-green-400 text-sm font-bold">Sc</div>
                            <div><div class="text-sm text-white font-medium">Scopus</div><div class="text-xs text-slate-400">Author ID</div></div>
                        </a>
                        <a href="{{ $profile->profiles['orcid'] ?? '#' }}" target="_blank" class="flex items-center gap-3 p-3 rounded-xl bg-slate-800/50 hover:bg-slate-800 transition-colors">
                            <div class="w-10 h-10 rounded-lg bg-purple-500/20 flex items-center justify-center text-purple-400 text-sm font-bold">O</div>
                            <div><div class="text-sm text-white font-medium">ORCID</div><div class="text-xs text-slate-400">ID Peneliti</div></div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
