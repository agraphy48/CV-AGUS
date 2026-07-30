<section id="kontak" class="relative py-24 lg:py-32">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-amber-500 font-mono text-sm tracking-widest">06 — KONTAK</span>
            <h2 class="text-3xl sm:text-4xl font-bold text-white mt-4">Kontak & Layanan Akademik</h2>
            <p class="text-slate-400 mt-2 max-w-2xl mx-auto">Hubungi untuk bimbingan akademik, kolaborasi riset, atau informasi perkuliahan</p>
            <div class="w-20 h-1 bg-amber-500/50 mx-auto mt-4 rounded-full"></div>
        </div>
        
        <div class="grid lg:grid-cols-2 gap-8">
            <!-- Contact Info -->
            <div class="space-y-6">
                <div class="bento-card rounded-2xl p-6">
                    <h3 class="text-lg font-semibold text-white mb-4">Informasi Kontak</h3>
                    <div class="space-y-4">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 rounded-xl bg-amber-500/10 flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-slate-400">Email</p>
                                <a href="mailto:{{ $profile->email }}" class="text-white hover:text-amber-400 transition-colors">{{ $profile->email }}</a>
                            </div>
                        </div>
                        
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 rounded-xl bg-amber-500/10 flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-slate-400">Lokasi Kantor</p>
                                <p class="text-white text-sm">{{ $profile->office_location }}</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 rounded-xl bg-amber-500/10 flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-slate-400">Institusi</p>
                                <p class="text-white text-sm">{{ $profile->institution }}</p>
                                <p class="text-slate-400 text-sm">{{ $profile->department }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Academic Profiles -->
                <div class="bento-card rounded-2xl p-6">
                    <h3 class="text-lg font-semibold text-white mb-4">Profil Akademik</h3>
                    <div class="grid grid-cols-2 gap-3">
                        <a href="{{ $profile->profiles['google_scholar'] ?? '#' }}" target="_blank" 
                           class="flex items-center gap-2 p-3 rounded-xl bg-slate-800/50 hover:bg-slate-800 transition-colors">
                            <svg class="w-5 h-5 text-blue-400" fill="currentColor" viewBox="0 0 24 24"><path d="M5.242 13.769L0 9.5 12 0l12 9.5-5.242 4.269C17.548 11.249 14.978 9.5 12 9.5c-2.977 0-5.548 1.748-6.758 4.269zM12 10a7 7 0 100 14 7 7 0 000-14z"/></svg>
                            <span class="text-xs text-slate-300">Google Scholar</span>
                        </a>
                        <a href="{{ $profile->profiles['sinta'] ?? '#' }}" target="_blank"
                           class="flex items-center gap-2 p-3 rounded-xl bg-slate-800/50 hover:bg-slate-800 transition-colors">
                            <svg class="w-5 h-5 text-emerald-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
                            <span class="text-xs text-slate-300">SINTA</span>
                        </a>
                        <a href="{{ $profile->profiles['scopus'] ?? '#' }}" target="_blank"
                           class="flex items-center gap-2 p-3 rounded-xl bg-slate-800/50 hover:bg-slate-800 transition-colors">
                            <svg class="w-5 h-5 text-orange-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z"/></svg>
                            <span class="text-xs text-slate-300">Scopus</span>
                        </a>
                        <a href="{{ $profile->profiles['orcid'] ?? '#' }}" target="_blank"
                           class="flex items-center gap-2 p-3 rounded-xl bg-slate-800/50 hover:bg-slate-800 transition-colors">
                            <svg class="w-5 h-5 text-green-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C5.372 0 0 5.372 0 12s5.372 12 12 12 12-5.372 12-12S18.628 0 12 0zM7.369 4.378c.525 0 .947.431.947.947s-.422.947-.947.947a.95.95 0 01-.947-.947c0-.525.422-.947.947-.947zm-.722 3.038h1.444v10.041H6.647V7.416zm3.562 0h3.9c3.712 0 5.344 2.653 5.344 5.025 0 2.578-2.016 5.025-5.325 5.025h-3.919V7.416zm1.444 1.303v7.444h2.297c3.272 0 4.022-2.484 4.022-3.722 0-2.016-1.284-3.722-3.903-3.722h-2.416z"/></svg>
                            <span class="text-xs text-slate-300">ORCID</span>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Contact Form -->
            <div class="bento-card rounded-2xl p-6">
                <h3 class="text-lg font-semibold text-white mb-4">Kirim Pesan</h3>
                <form action="{{ route('contact.send') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="name" class="block text-sm text-slate-400 mb-1">Nama Lengkap</label>
                        <input type="text" id="name" name="name" required
                               class="w-full px-4 py-2.5 bg-slate-800/50 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-colors">
                    </div>
                    <div>
                        <label for="email" class="block text-sm text-slate-400 mb-1">Email</label>
                        <input type="email" id="email" name="email" required
                               class="w-full px-4 py-2.5 bg-slate-800/50 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-colors">
                    </div>
                    <div>
                        <label for="subject" class="block text-sm text-slate-400 mb-1">Subjek</label>
                        <select id="subject" name="subject" required
                                class="w-full px-4 py-2.5 bg-slate-800/50 border border-slate-700 rounded-xl text-white focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-colors">
                            <option value="">Pilih subjek...</option>
                            <option value="Bimbingan Akademik">Bimbingan Akademik</option>
                            <option value="Kolaborasi Riset">Kolaborasi Riset</option>
                            <option value="Informasi Perkuliahan">Informasi Perkuliahan</option>
                            <option value="Pengabdian Masyarakat">Pengabdian Masyarakat</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div>
                        <label for="message" class="block text-sm text-slate-400 mb-1">Pesan</label>
                        <textarea id="message" name="message" rows="4" required
                                  class="w-full px-4 py-2.5 bg-slate-800/50 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-colors resize-none"></textarea>
                    </div>
                    <button type="submit"
                            class="w-full py-3 bg-amber-500 hover:bg-amber-400 text-slate-950 font-semibold rounded-xl transition-all duration-300 hover:shadow-lg hover:shadow-amber-500/25">
                        Kirim Pesan
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
