<div x-show="searchOpen" x-cloak
     class="fixed inset-0 z-50 flex items-start justify-center pt-20 px-4"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0 translate-y-4"
     x-transition:enter-end="opacity-100 translate-y-0"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100 translate-y-0"
     x-transition:leave-end="opacity-0 translate-y-4">
    
    <!-- Backdrop -->
    <div class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm" 
         @@click="searchOpen = false"></div>
    
    <!-- Modal Panel -->
    <div class="relative w-full max-w-2xl bg-slate-900 border border-slate-800 rounded-2xl shadow-2xl overflow-hidden"
         @@click.away="searchOpen = false">
        
        <!-- Search Input -->
        <div class="p-4 border-b border-slate-800">
            <div class="flex items-center gap-3">
                <svg class="w-5 h-5 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" 
                       x-model="searchQuery"
                       @@input="performSearch()"
                       placeholder="Cari mata kuliah, publikasi, atau kegiatan PkM..."
                       class="flex-1 bg-transparent text-white placeholder-slate-500 focus:outline-none text-lg"
                       autofocus>
                <button @@click="searchOpen = false" class="text-slate-500 hover:text-slate-300 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
        
        <!-- Results -->
        <div class="max-h-96 overflow-y-auto p-4">
            <template x-if="searchQuery.length === 0">
                <div class="text-center py-12">
                    <svg class="w-12 h-12 text-slate-700 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <p class="text-slate-500">Ketik kata kunci untuk mencari...</p>
                </div>
            </template>
            
            <template x-if="searchQuery.length > 0 && searchResults.length === 0">
                <div class="text-center py-12">
                    <svg class="w-12 h-12 text-slate-700 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <p class="text-slate-400 font-medium">Tidak ditemukan</p>
                    <p class="text-slate-500 text-sm mt-1">Tidak ada hasil untuk "<span x-text="searchQuery"></span>"</p>
                </div>
            </template>
            
            <template x-for="result in searchResults" :key="result.id">
                <div class="group cursor-pointer p-3 rounded-xl hover:bg-slate-800/50 transition-colors"
                     @@click="handleResultClick(result)">
                    <div class="flex items-start gap-3">
                        <!-- Icon -->
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0"
                             :class="{
                                 'bg-blue-500/10 text-blue-400': result.type === 'course',
                                 'bg-emerald-500/10 text-emerald-400': result.type === 'publication',
                                 'bg-purple-500/10 text-purple-400': result.type === 'pkm'
                             }">
                            <template x-if="result.type === 'course'">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                            </template>
                            <template x-if="result.type === 'publication'">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                                </svg>
                            </template>
                            <template x-if="result.type === 'pkm'">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                            </template>
                        </div>
                        
                        <!-- Content -->
                        <div class="flex-1 min-w-0">
                            <p class="text-white font-medium truncate" x-text="result.title"></p>
                            <p class="text-sm text-slate-400 mt-0.5">
                                <span class="text-xs font-medium uppercase tracking-wider"
                                      :class="{
                                          'text-blue-400': result.type === 'course',
                                          'text-emerald-400': result.type === 'publication',
                                          'text-purple-400': result.type === 'pkm'
                                      }"
                                      x-text="result.type_label"></span>
                                <span class="mx-2 text-slate-600">•</span>
                                <span x-text="result.subtitle"></span>
                            </p>
                        </div>
                        
                        <!-- Arrow -->
                        <svg class="w-5 h-5 text-slate-600 group-hover:text-slate-400 transition-colors flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </div>
                </div>
            </template>
        </div>
    </div>
</div>
