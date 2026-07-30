<div x-show="courseModal" x-cloak
     class="fixed inset-0 z-50 flex items-center justify-center p-4"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0">
    
    <!-- Backdrop -->
    <div class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm"
         @@click="courseModal = null"></div>
    
    <!-- Modal Panel -->
    <div class="relative w-full max-w-3xl bg-slate-900 border border-slate-800 rounded-2xl shadow-2xl max-h-[85vh] overflow-y-auto"
         @@click.away="courseModal = null">
        
        <template x-if="courseModal">
            <div>
                <!-- Header -->
                <div class="sticky top-0 bg-slate-900/95 backdrop-blur-sm border-b border-slate-800 p-6">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <div class="flex items-center gap-2 mb-2">
                                <span class="text-xs font-mono-code text-amber-400 bg-amber-500/10 px-2 py-1 rounded-lg"
                                      x-text="courseModal.code"></span>
                                <span class="text-xs text-slate-500" x-text="courseModal.sks + ' SKS'"></span>
                                <span class="text-xs px-2 py-0.5 rounded-full"
                                      :class="{
                                          'bg-blue-500/10 text-blue-400': courseModal.category === 'Teori',
                                          'bg-emerald-500/10 text-emerald-400': courseModal.category === 'Praktikum',
                                          'bg-purple-500/10 text-purple-400': courseModal.category === 'Teori & Praktikum'
                                      }"
                                      x-text="courseModal.category"></span>
                            </div>
                            <h3 class="text-xl font-bold text-white" x-text="courseModal.title"></h3>
                            <p class="text-sm text-slate-400 mt-1" x-text="courseModal.english_title"></p>
                        </div>
                        <button @@click="courseModal = null" class="text-slate-500 hover:text-slate-300 transition-colors flex-shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                </div>
                
                <!-- Body -->
                <div class="p-6 space-y-6">
                    <!-- Description -->
                    <div>
                        <h4 class="text-sm font-semibold text-white uppercase tracking-wider mb-2">Deskripsi</h4>
                        <p class="text-slate-300 text-sm leading-relaxed" x-text="courseModal.description"></p>
                    </div>
                    
                    <!-- Prerequisites -->
                    <template x-if="courseModal.prerequisites">
                        <div>
                            <h4 class="text-sm font-semibold text-white uppercase tracking-wider mb-2">Prasyarat</h4>
                            <p class="text-slate-300 text-sm" x-text="courseModal.prerequisites"></p>
                        </div>
                    </template>
                    
                    <!-- Learning Outcomes -->
                    <div>
                        <h4 class="text-sm font-semibold text-white uppercase tracking-wider mb-2">Capaian Pembelajaran</h4>
                        <ul class="space-y-1">
                            <template x-for="(outcome, index) in courseModal.learning_outcomes" :key="index">
                                <li class="flex items-start gap-2 text-sm text-slate-300">
                                    <svg class="w-4 h-4 text-amber-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    <span x-text="outcome"></span>
                                </li>
                            </template>
                        </ul>
                    </div>
                    
                    <!-- Syllabus -->
                    <div>
                        <h4 class="text-sm font-semibold text-white uppercase tracking-wider mb-3">Silabus Per Minggu</h4>
                        <div class="space-y-2">
                            <template x-for="week in courseModal.syllabus" :key="week.week">
                                <div class="bg-slate-800/50 rounded-xl p-4">
                                    <div class="flex items-start gap-3">
                                        <span class="text-xs font-mono-code text-amber-400 bg-amber-500/10 px-2 py-1 rounded-lg flex-shrink-0"
                                              x-text="'Minggu ' + week.week"></span>
                                        <div>
                                            <p class="text-white font-medium text-sm" x-text="week.topic"></p>
                                            <p class="text-slate-400 text-xs mt-1" x-text="week.outcomes"></p>
                                            <template x-if="week.sub_topics && week.sub_topics.length > 0">
                                                <div class="mt-2 flex flex-wrap gap-1">
                                                    <template x-for="(sub, idx) in week.sub_topics" :key="idx">
                                                        <span class="text-xs text-slate-500 bg-slate-800 px-2 py-0.5 rounded"
                                                              x-text="sub"></span>
                                                    </template>
                                                </div>
                                            </template>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                    
                    <!-- Textbooks -->
                    <template x-if="courseModal.recommended_textbooks && courseModal.recommended_textbooks.length > 0">
                        <div>
                            <h4 class="text-sm font-semibold text-white uppercase tracking-wider mb-2">Referensi</h4>
                            <ul class="space-y-1">
                                <template x-for="(book, index) in courseModal.recommended_textbooks" :key="index">
                                    <li class="flex items-start gap-2 text-sm text-slate-300">
                                        <svg class="w-4 h-4 text-slate-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                        </svg>
                                        <span x-text="book"></span>
                                    </li>
                                </template>
                            </ul>
                        </div>
                    </template>
                    
                    <!-- Materials Link -->
                    <template x-if="courseModal.materials_url">
                        <div class="flex justify-center">
                            <a :href="courseModal.materials_url" target="_blank"
                               class="inline-flex items-center gap-2 px-6 py-3 bg-amber-500/10 text-amber-400 rounded-xl hover:bg-amber-500/20 transition-colors text-sm font-medium">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                Download Materi Perkuliahan
                            </a>
                        </div>
                    </template>
                </div>
            </div>
        </template>
    </div>
</div>
