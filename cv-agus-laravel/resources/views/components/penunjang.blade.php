<section id="penunjang" class="relative py-24 lg:py-32">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-amber-500 font-mono text-sm tracking-widest">05 — PENUNJANG</span>
            <h2 class="text-3xl sm:text-4xl font-bold text-white mt-4">Penunjang & Prestasi</h2>
            <p class="text-slate-400 mt-2 max-w-2xl mx-auto">Sertifikasi, penghargaan, dan organisasi profesional</p>
            <div class="w-20 h-1 bg-amber-500/50 mx-auto mt-4 rounded-full"></div>
        </div>
        
        <div class="grid lg:grid-cols-3 gap-8">
            <!-- Certifications -->
            <div class="lg:col-span-1">
                <h3 class="text-lg font-semibold text-white mb-6 flex items-center gap-2">
                    <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                    </svg>
                    Sertifikasi
                </h3>
                <div class="space-y-3">
                    @forelse($certifications as $cert)
                    <div class="bento-card rounded-xl p-4">
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-lg bg-amber-500/10 flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-sm font-medium text-white">{{ $cert->title }}</h4>
                                <p class="text-xs text-slate-400">{{ $cert->issuer }} ({{ $cert->year }})</p>
                                @if($cert->certificate_no)
                                <p class="text-xs text-slate-500 mt-0.5">No. {{ $cert->certificate_no }}</p>
                                @endif
                                @if($cert->valid_until)
                                <p class="text-xs text-slate-500">Berlaku s.d. {{ $cert->valid_until }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                    @empty
                    <p class="text-sm text-slate-400">Belum ada data sertifikasi.</p>
                    @endforelse
                </div>
            </div>
            
            <!-- Awards -->
            <div class="lg:col-span-1">
                <h3 class="text-lg font-semibold text-white mb-6 flex items-center gap-2">
                    <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                    </svg>
                    Penghargaan
                </h3>
                <div class="space-y-3">
                    @forelse($awards as $award)
                    <div class="bento-card rounded-xl p-4">
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-lg bg-amber-500/10 flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-sm font-medium text-white">{{ $award->title }}</h4>
                                <p class="text-xs text-slate-400">{{ $award->event }}</p>
                                <p class="text-xs text-slate-500 mt-0.5">{{ $award->issuer }} ({{ $award->year }})</p>
                                <span class="inline-block mt-1 px-2 py-0.5 bg-amber-500/10 text-amber-400 text-xs rounded-full">{{ $award->category }}</span>
                            </div>
                        </div>
                    </div>
                    @empty
                    <p class="text-sm text-slate-400">Belum ada data penghargaan.</p>
                    @endforelse
                </div>
            </div>
            
            <!-- Organizations -->
            <div class="lg:col-span-1">
                <h3 class="text-lg font-semibold text-white mb-6 flex items-center gap-2">
                    <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    Organisasi
                </h3>
                <div class="space-y-3">
                    @forelse($organizations as $org)
                    <div class="bento-card rounded-xl p-4">
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-lg bg-amber-500/10 flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-sm font-medium text-white">{{ $org->role }}</h4>
                                <p class="text-xs text-slate-400">{{ $org->organization_name }}</p>
                                <div class="flex items-center gap-2 mt-1">
                                    <span class="text-xs text-slate-500">{{ $org->period }}</span>
                                    <span class="px-1.5 py-0.5 text-xs rounded-full 
                                        @if($org->level == 'Internasional') bg-purple-500/10 text-purple-400
                                        @elseif($org->level == 'Nasional') bg-blue-500/10 text-blue-400
                                        @else bg-slate-500/10 text-slate-400
                                        @endif">{{ $org->level }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <p class="text-sm text-slate-400">Belum ada data organisasi.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>
