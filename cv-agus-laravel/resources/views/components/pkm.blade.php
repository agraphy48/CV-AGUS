<section id="pkm" class="relative py-24 lg:py-32">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-amber-500 font-mono text-sm tracking-widest">04 — DHARMA 3</span>
            <h2 class="text-3xl sm:text-4xl font-bold text-white mt-4">Pengabdian kepada Masyarakat</h2>
            <p class="text-slate-400 mt-2 max-w-2xl mx-auto">Program pengabdian dan pemberdayaan masyarakat berbasis teknologi</p>
            <div class="w-20 h-1 bg-amber-500/50 mx-auto mt-4 rounded-full"></div>
        </div>
        
        <div class="grid md:grid-cols-2 gap-6">
            @forelse($pkmProjects as $pkm)
            <div class="bento-card rounded-2xl overflow-hidden group">
                @if($pkm->image_url)
                <div class="h-48 overflow-hidden">
                    <img src="{{ $pkm->image_url }}" alt="{{ $pkm->title }}" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                </div>
                @endif
                <div class="p-6">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="text-xs text-amber-400 font-medium">{{ $pkm->year }}</span>
                        <span class="text-slate-600">•</span>
                        <span class="text-xs text-slate-400">{{ $pkm->location }}</span>
                    </div>
                    <h3 class="text-lg font-semibold text-white mb-2">{{ $pkm->title }}</h3>
                    <p class="text-sm text-slate-400 mb-3">{{ $pkm->description }}</p>
                    <div class="flex flex-wrap gap-2">
                        <span class="px-2 py-1 bg-slate-800 text-xs text-slate-300 rounded-full">{{ $pkm->target_community }}</span>
                        <span class="px-2 py-1 bg-slate-800 text-xs text-slate-300 rounded-full">{{ $pkm->partner }}</span>
                    </div>
                    @if($pkm->funding_source)
                    <p class="text-xs text-slate-500 mt-3">Sumber dana: {{ $pkm->funding_source }}</p>
                    @endif
                    @if(count((array) $pkm->outcomes) > 0)
                    <div class="mt-3 pt-3 border-t border-slate-700/50">
                        <p class="text-xs text-slate-500 mb-1">Luaran:</p>
                        <ul class="space-y-1">
                            @foreach((array) $pkm->outcomes as $outcome)
                            <li class="text-xs text-slate-400 flex items-start gap-1">
                                <span class="text-amber-400 mt-0.5">•</span>
                                {{ $outcome }}
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-12">
                <p class="text-slate-400">Belum ada data pengabdian.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>
