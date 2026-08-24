import React from 'react';
import { GraduationCap, BookOpen, Award, ExternalLink, Sparkles, Building2, UserCheck, Shield, FileSpreadsheet, ArrowRight, CheckCircle2 } from 'lucide-react';
import { Profile } from '../types';

interface HeroProps {
  profile: Profile;
  onOpenCvModal: () => void;
}

export const Hero: React.FC<HeroProps> = ({ profile, onOpenCvModal }) => {
  return (
    <section id="hero" className="relative pt-28 pb-16 md:pt-36 md:pb-24 overflow-hidden">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
          
          {/* Left Column: Title & Text Content */}
          <div className="lg:col-span-7 space-y-6">
            
            {/* Status Badge */}
            <div className="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-amber-500/10 text-amber-400 border border-amber-500/30 shadow-sm backdrop-blur-sm">
              <span className="w-2 h-2 rounded-full bg-amber-400 animate-ping"></span>
              <Building2 className="w-3.5 h-3.5 text-amber-400" />
              <span>{profile.statusBadge}</span>
            </div>

            {/* Main Name & Title */}
            <div className="space-y-2">
              <h1 className="text-3xl sm:text-5xl lg:text-6xl font-extrabold text-white tracking-tight leading-tight">
                {profile.frontDegree ? `${profile.frontDegree} ` : ''}{profile.name} <span className="text-amber-400 font-serif-heading font-normal">{profile.degree}</span>
              </h1>
              <p className="text-base sm:text-xl font-medium text-amber-200/90 leading-relaxed">
                {profile.title} • {profile.institution}
              </p>
            </div>

            {/* Bio Description */}
            <p className="text-slate-300 text-sm sm:text-base leading-relaxed max-w-2xl">
              {profile.bio}
            </p>

            {/* Expertise Tags */}
            <div className="flex flex-wrap items-center gap-2 pt-1">
              <span className="text-xs font-mono text-slate-400 uppercase tracking-wider mr-1">Fokus Utama:</span>
              {['Web Development', 'Database Systems', 'Data Analytics', 'Machine Learning'].map((tag, idx) => (
                <span 
                  key={idx} 
                  className="px-2.5 py-1 rounded-md text-xs font-medium bg-slate-900 text-slate-200 border border-slate-800 hover:border-amber-500/40 hover:text-amber-300 transition-colors"
                >
                  #{tag}
                </span>
              ))}
            </div>

            {/* Academic Indexation Links / Badges */}
            <div className="pt-2">
              <p className="text-xs font-mono text-slate-400 mb-2.5 flex items-center gap-1.5">
                <BookOpen className="w-3.5 h-3.5 text-amber-400" />
                <span>INDEXING & PROFIL AKADEMIK RESMI</span>
              </p>
              
              <div className="flex flex-wrap items-center gap-2.5">
                {/* Google Scholar */}
                <a
                  href={profile.profiles.googleScholar}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-medium bg-slate-900/90 hover:bg-slate-800 text-slate-200 border border-slate-800 hover:border-amber-500/50 transition-all shadow-sm group"
                >
                  <span className="w-2 h-2 rounded-full bg-blue-500"></span>
                  <span>Google Scholar</span>
                  <span className="text-[10px] font-mono bg-blue-500/20 text-blue-300 px-1.5 py-0.5 rounded">
                    Citasi: {profile.scholarStats.citations}
                  </span>
                  <ExternalLink className="w-3 h-3 text-slate-400 group-hover:text-amber-400" />
                </a>

                {/* SINTA */}
                <a
                  href={profile.profiles.sinta}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-medium bg-slate-900/90 hover:bg-slate-800 text-slate-200 border border-slate-800 hover:border-amber-500/50 transition-all shadow-sm group"
                >
                  <span className="w-2 h-2 rounded-full bg-amber-500"></span>
                  <span>SINTA</span>
                  <span className="text-[10px] font-mono bg-amber-500/20 text-amber-300 px-1.5 py-0.5 rounded">
                    Score: {profile.scholarStats.sintaScore3Yr}
                  </span>
                  <ExternalLink className="w-3 h-3 text-slate-400 group-hover:text-amber-400" />
                </a>

                {/* Scopus */}
                <a
                  href={profile.profiles.scopus}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-medium bg-slate-900/90 hover:bg-slate-800 text-slate-200 border border-slate-800 hover:border-amber-500/50 transition-all shadow-sm group"
                >
                  <span className="w-2 h-2 rounded-full bg-orange-500"></span>
                  <span>Scopus</span>
                  <span className="text-[10px] font-mono bg-orange-500/20 text-orange-300 px-1.5 py-0.5 rounded">
                    Indexed
                  </span>
                  <ExternalLink className="w-3 h-3 text-slate-400 group-hover:text-amber-400" />
                </a>

                {/* ORCID */}
                <a
                  href={profile.profiles.orcid}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-medium bg-slate-900/90 hover:bg-slate-800 text-slate-200 border border-slate-800 hover:border-amber-500/50 transition-all shadow-sm group"
                >
                  <span className="w-2 h-2 rounded-full bg-emerald-500"></span>
                  <span>ORCID</span>
                  <ExternalLink className="w-3 h-3 text-slate-400 group-hover:text-amber-400" />
                </a>
              </div>
            </div>

            {/* Quick CTAs */}
            <div className="flex flex-wrap items-center gap-3 pt-4">
              <a
                href="#penelitian"
                className="flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs sm:text-sm font-semibold bg-amber-500 hover:bg-amber-400 text-slate-950 shadow-lg shadow-amber-500/25 transition-all transform hover:-translate-y-0.5"
              >
                <span>Lihat Publikasi Riset</span>
                <ArrowRight className="w-4 h-4" />
              </a>

              <a
                href="#kontak"
                className="flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs sm:text-sm font-semibold bg-slate-900 hover:bg-slate-800 text-slate-200 border border-slate-800 hover:border-slate-700 transition-all"
              >
                <span>Hubungi / Konsultasi</span>
              </a>

              <button
                onClick={onOpenCvModal}
                className="flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs sm:text-sm font-medium text-amber-400 hover:text-amber-300 transition-colors ml-auto sm:ml-0"
              >
                <FileSpreadsheet className="w-4 h-4" />
                <span>Ringkasan CV (PDF)</span>
              </button>
            </div>

          </div>

          {/* Right Column: High-Res Bento Card Profile Frame */}
          <div className="lg:col-span-5 relative">
            <div className="relative mx-auto max-w-md lg:max-w-none">
              
              {/* Outer Glowing Effect */}
              <div className="absolute -inset-1 rounded-3xl bg-gradient-to-r from-amber-500/20 via-sky-500/20 to-amber-500/10 blur-xl opacity-75 animate-pulse-slow"></div>

              {/* Main Profile Bento Box */}
              <div className="relative bento-card rounded-2xl p-5 border border-slate-800 bg-slate-900/90 shadow-2xl overflow-hidden">
                
                {/* Image Container with Badge */}
                <div className="relative rounded-xl overflow-hidden aspect-square bg-slate-950 mb-5 group">
                  <img 
                    src={profile.heroImageUrl} 
                    alt={profile.name}
                    width={1024}
                    height={1024}
                    loading="eager"
                    decoding="async"
                    fetchPriority="high"
                    className="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500" 
                  />
                  <div className="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/20 to-transparent opacity-90"></div>
                  
                  {/* Floating Overlay Badge */}
                  <div className="absolute bottom-3 left-3 right-3 p-3 rounded-lg bg-slate-950/85 backdrop-blur-md border border-slate-800/80 flex items-center justify-between">
                    <div>
                      <p className="text-xs font-bold text-white flex items-center gap-1.5">
                        <CheckCircle2 className="w-3.5 h-3.5 text-amber-400" />
                        POLITEKNIK NEGERI SRIWIJAYA
                      </p>
                      <p className="text-[11px] text-slate-400 font-mono">Dosen D3 & D4 Manajemen Informatika</p>
                    </div>
                    <span className="text-[10px] font-mono px-2 py-0.5 rounded bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                      Aktif
                    </span>
                  </div>
                </div>

                {/* Key Identifiers Grid (NIDN, NIP, Jabatan, Status) */}
                <div className="grid grid-cols-2 gap-2.5">
                  <div className="p-2.5 rounded-lg bg-slate-950/60 border border-slate-800/80">
                    <p className="text-[10px] font-mono text-slate-400 uppercase tracking-wider">NIDN ResmI</p>
                    <p className="text-xs font-bold font-mono text-amber-400 mt-0.5">{profile.nidn}</p>
                  </div>

                  <div className="p-2.5 rounded-lg bg-slate-950/60 border border-slate-800/80">
                    <p className="text-[10px] font-mono text-slate-400 uppercase tracking-wider">NIP ASN</p>
                    <p className="text-[11px] font-bold font-mono text-slate-200 mt-0.5 truncate" title={profile.nip}>{profile.nip}</p>
                  </div>

                  <div className="p-2.5 rounded-lg bg-slate-950/60 border border-slate-800/80">
                    <p className="text-[10px] font-mono text-slate-400 uppercase tracking-wider">Jabatan Fungsional</p>
                    <p className="text-xs font-bold text-slate-200 mt-0.5 flex items-center justify-between">
                      <span>{profile.functionalRank}</span>
                      <span className="text-[10px] font-mono text-amber-400 bg-amber-500/10 px-1 rounded">AK {profile.kumPoints}</span>
                    </p>
                  </div>

                  <div className="p-2.5 rounded-lg bg-slate-950/60 border border-slate-800/80">
                    <p className="text-[10px] font-mono text-slate-400 uppercase tracking-wider">Status Pegawai</p>
                    <p className="text-xs font-bold text-emerald-400 mt-0.5 truncate">{profile.employmentStatus}</p>
                  </div>
                </div>

                {/* Academic Citation Quick Stat Summary Bar */}
                <div className="mt-3 pt-3 border-t border-slate-800/80 flex items-center justify-between text-xs">
                  <div className="text-center flex-1 border-r border-slate-800">
                    <p className="text-[10px] text-slate-400 font-mono">Total Sitasi</p>
                    <p className="font-extrabold text-white text-sm mt-0.5">{profile.scholarStats.citations}</p>
                  </div>
                  <div className="text-center flex-1 border-r border-slate-800">
                    <p className="text-[10px] text-slate-400 font-mono">h-index</p>
                    <p className="font-extrabold text-amber-400 text-sm mt-0.5">{profile.scholarStats.hIndex}</p>
                  </div>
                  <div className="text-center flex-1">
                    <p className="text-[10px] text-slate-400 font-mono">SINTA Score</p>
                    <p className="font-extrabold text-sky-400 text-sm mt-0.5">{profile.scholarStats.sintaScore3Yr}</p>
                  </div>
                </div>

              </div>
            </div>
          </div>

        </div>

      </div>
    </section>
  );
};
