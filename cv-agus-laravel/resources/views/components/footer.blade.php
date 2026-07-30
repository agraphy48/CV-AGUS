<footer class="relative border-t border-slate-800/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid md:grid-cols-3 gap-8">
            <!-- Brand -->
            <div>
                <h3 class="text-lg font-bold text-white">{{ $profile->name }}</h3>
                <p class="text-sm text-slate-400 mt-1">{{ $profile->title }}</p>
                <p class="text-sm text-slate-500 mt-2">{{ $profile->institution }}</p>
            </div>
            
            <!-- Quick Links -->
            <div>
                <h4 class="text-sm font-semibold text-white uppercase tracking-wider mb-4">Navigasi</h4>
                <ul class="space-y-2">
                    <li><a href="#profil" class="text-sm text-slate-400 hover:text-amber-400 transition-colors">Profil</a></li>
                    <li><a href="#pengajaran" class="text-sm text-slate-400 hover:text-amber-400 transition-colors">Pengajaran</a></li>
                    <li><a href="#penelitian" class="text-sm text-slate-400 hover:text-amber-400 transition-colors">Penelitian</a></li>
                    <li><a href="#pkm" class="text-sm text-slate-400 hover:text-amber-400 transition-colors">Pengabdian</a></li>
                    <li><a href="#penunjang" class="text-sm text-slate-400 hover:text-amber-400 transition-colors">Penunjang</a></li>
                    <li><a href="#kontak" class="text-sm text-slate-400 hover:text-amber-400 transition-colors">Kontak</a></li>
                </ul>
            </div>
            
            <!-- Academic Profiles -->
            <div>
                <h4 class="text-sm font-semibold text-white uppercase tracking-wider mb-4">Profil Akademik</h4>
                <ul class="space-y-2">
                    <li>
                        <a href="{{ $profile->profiles['google_scholar'] ?? '#' }}" target="_blank" 
                           class="text-sm text-slate-400 hover:text-blue-400 transition-colors">Google Scholar</a>
                    </li>
                    <li>
                        <a href="{{ $profile->profiles['sinta'] ?? '#' }}" target="_blank"
                           class="text-sm text-slate-400 hover:text-emerald-400 transition-colors">SINTA</a>
                    </li>
                    <li>
                        <a href="{{ $profile->profiles['scopus'] ?? '#' }}" target="_blank"
                           class="text-sm text-slate-400 hover:text-orange-400 transition-colors">Scopus</a>
                    </li>
                    <li>
                        <a href="{{ $profile->profiles['orcid'] ?? '#' }}" target="_blank"
                           class="text-sm text-slate-400 hover:text-green-400 transition-colors">ORCID</a>
                    </li>
                </ul>
            </div>
        </div>
        
        <div class="mt-12 pt-8 border-t border-slate-800/50 text-center">
            <p class="text-sm text-slate-500">
                &copy; {{ date('Y') }} {{ $profile->name }}. All rights reserved.
            </p>
            <p class="text-xs text-slate-600 mt-1">
                Built with Laravel • Politeknik Negeri Sriwijaya
            </p>
        </div>
    </div>
</footer>
