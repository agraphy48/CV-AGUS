<section id="penelitian" class="relative py-24 lg:py-32">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-amber-500 font-mono text-sm tracking-widest">03 — DHARMA 2</span>
            <h2 class="text-3xl sm:text-4xl font-bold text-white mt-4">Penelitian & Publikasi</h2>
            <p class="text-slate-400 mt-2 max-w-2xl mx-auto">Karya ilmiah yang dipublikasikan di jurnal nasional dan internasional</p>
            <div class="w-20 h-1 bg-amber-500/50 mx-auto mt-4 rounded-full"></div>
        </div>
        
        <!-- Publications -->
        <div class="space-y-4 mb-12">
            <h3 class="text-xl font-semibold text-white mb-6">Publikasi Ilmiah</h3>
            @forelse($publications as $pub)
            <div class="bento-card rounded-2xl p-6 cursor-pointer" 
                 @click="loadPublication('{{ $pub->id }}')">
                <div class="flex items-start justify-between gap-4">
                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-2">
                            <span class="px-2 py-0.5 text-xs font-medium rounded-full 
                                @if($pub->indexation == 'Scopus') bg-emerald-500/10 text-emerald-400
                                @elseif(in_array($pub->indexation, ['SINTA 1','SINTA 2'])) bg-blue-500/10 text-blue-400
                                @else bg-slate-500/10 text-slate-400
                                @endif">{{ $pub->indexation }}</span>
                            <span class="text-xs text-slate-500">{{ $pub->year }}</span>
                            <span class="text-xs text-slate-500">•</span>
                            <span class="text-xs text-slate-500">{{ $pub->type }}</span>
                        </div>
                        <h4 class="text-base font-semibold text-white mb-1">{{ $pub->title }}</h4>
                        <p class="text-sm text-slate-400">{{ implode(', ', array_slice((array) $pub->authors, 0, 3)) }}{{ count((array) $pub->authors) > 3 ? ' et al.' : '' }}</p>
                        <p class="text-sm text-slate-500 mt-1">{{ $pub->journal_or_conference }}</p>
                    </div>
                    <div class="text-right flex-shrink-0">
                        <div class="text-2xl font-bold text-amber-400">{{ $pub->citation_count }}</div>
                        <div class="text-xs text-slate-500">sitasi</div>
                    </div>
                </div>
            </div>
            @empty
            <div class="text-center py-12">
                <p class="text-slate-400">Belum ada data publikasi.</p>
            </div>
            @endforelse
        </div>
        
        <!-- Books & HKI -->
        @if(count($booksAndHKI) > 0)
        <div class="space-y-4">
            <h3 class="text-xl font-semibold text-white mb-6">Buku & HKI</h3>
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($booksAndHKI as $book)
                <div class="bento-card rounded-2xl p-5">
                    <span class="px-2 py-0.5 text-xs font-medium rounded-full 
                        @if($book->type == 'Hak Cipta HKI') bg-purple-500/10 text-purple-400
                        @else bg-amber-500/10 text-amber-400
                        @endif">{{ $book->type }}</span>
                    <h4 class="text-sm font-semibold text-white mt-3 mb-1">{{ $book->title }}</h4>
                    <p class="text-xs text-slate-400">{{ $book->publisher_or_agency }} ({{ $book->year }})</p>
                    @if($book->registration_number)
                    <p class="text-xs text-slate-500 mt-1">No. {{ $book->registration_number }}</p>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</section>
