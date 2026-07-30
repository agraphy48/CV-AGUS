<div x-show="pubModal" x-cloak
     class="fixed inset-0 z-50 flex items-center justify-center p-4"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0">
    
    <!-- Backdrop -->
    <div class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm"
         @@click="pubModal = null"></div>
    
    <!-- Modal Panel -->
    <div class="relative w-full max-w-3xl bg-slate-900 border border-slate-800 rounded-2xl shadow-2xl max-h-[85vh] overflow-y-auto"
         @@click.away="pubModal = null">
        
        <template x-if="pubModal">
            <div>
                <!-- Header -->
                <div class="sticky top-0 bg-slate-900/95 backdrop-blur-sm border-b border-slate-800 p-6">
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="text-xs font-medium uppercase tracking-wider px-2 py-1 rounded-lg"
                                      :class="{
                                          'bg-emerald-500/10 text-emerald-400': pubModal.type === 'Jurnal',
                                          'bg-blue-500/10 text-blue-400': pubModal.type === 'Prosiding',
                                          'bg-purple-500/10 text-purple-400': pubModal.type === 'Buku',
                                          'bg-amber-500/10 text-amber-400': pubModal.type === 'HKI'
                                      }"
                                      x-text="pubModal.type"></span>
                                <span class="text-xs px-2 py-1 rounded-lg"
                                      :class="{
                                          'bg-red-500/10 text-red-400': pubModal.indexation === 'Scopus',
                                          'bg-emerald-500/10 text-emerald-400': pubModal.indexation?.startsWith('SINTA'),
                                          'bg-slate-500/10 text-slate-400': pubModal.indexation === 'Unindexed'
                                      }"
                                      x-text="pubModal.indexation"></span>
                                <span class="text-xs text-slate-500" x-text="pubModal.year"></span>
                            </div>
                            <h3 class="text-lg font-bold text-white leading-snug" x-text="pubModal.title"></h3>
                            <p class="text-sm text-slate-400 mt-1 truncate" x-text="pubModal.authors?.join(', ')"></p>
                        </div>
                        <button @@click="pubModal = null" class="text-slate-500 hover:text-slate-300 transition-colors flex-shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                </div>
                
                <!-- Body -->
                <div class="p-6 space-y-6">
                    <!-- Journal / Conference -->
                    <div>
                        <h4 class="text-sm font-semibold text-white uppercase tracking-wider mb-2">Publikasi</h4>
                        <p class="text-slate-300 text-sm" x-text="pubModal.journal_or_conference"></p>
                        <template x-if="pubModal.publisher">
                            <p class="text-slate-400 text-xs mt-1">
                                <span class="text-slate-500">Publisher:</span> <span x-text="pubModal.publisher"></span>
                            </p>
                        </template>
                    </div>
                    
                    <!-- Abstract -->
                    <template x-if="pubModal.abstract">
                        <div>
                            <h4 class="text-sm font-semibold text-white uppercase tracking-wider mb-2">Abstrak</h4>
                            <p class="text-slate-300 text-sm leading-relaxed" x-text="pubModal.abstract"></p>
                        </div>
                    </template>
                    
                    <!-- Keywords -->
                    <template x-if="pubModal.keywords && pubModal.keywords.length > 0">
                        <div>
                            <h4 class="text-sm font-semibold text-white uppercase tracking-wider mb-2">Kata Kunci</h4>
                            <div class="flex flex-wrap gap-1">
                                <template x-for="(keyword, index) in pubModal.keywords" :key="index">
                                    <span class="text-xs text-slate-400 bg-slate-800 px-2 py-1 rounded"
                                          x-text="keyword"></span>
                                </template>
                            </div>
                        </div>
                    </template>
                    
                    <!-- Citation Count -->
                    <div class="flex items-center gap-4 text-sm">
                        <div class="flex items-center gap-1 text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span x-text="pubModal.citation_count + ' sitasi'"></span>
                        </div>
                        <template x-if="pubModal.doi">
                            <a :href="'https://doi.org/' + pubModal.doi" target="_blank"
                               class="text-amber-400 hover:text-amber-300 transition-colors flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                </svg>
                                DOI
                            </a>
                        </template>
                    </div>
                    
                    <!-- Actions -->
                    <div class="flex flex-wrap gap-3 pt-2">
                        <template x-if="pubModal.url">
                            <a :href="pubModal.url" target="_blank"
                               class="inline-flex items-center gap-2 px-4 py-2 bg-amber-500/10 text-amber-400 rounded-xl hover:bg-amber-500/20 transition-colors text-sm font-medium">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                </svg>
                                Lihat Publikasi
                            </a>
                        </template>
                        <template x-if="pubModal.pdf_url">
                            <a :href="pubModal.pdf_url" target="_blank"
                               class="inline-flex items-center gap-2 px-4 py-2 bg-slate-800 text-slate-300 rounded-xl hover:bg-slate-700 transition-colors text-sm font-medium">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                Download PDF
                            </a>
                        </template>
                    </div>
                </div>
            </div>
        </template>
    </div>
</div>
