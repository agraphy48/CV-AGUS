import React from 'react';
import { GraduationCap, Building, Mail, MapPin, Award, BookMarked, Layers, CheckCircle2, Calendar } from 'lucide-react';
import { Profile } from '../types';

interface ProfilSectionProps {
  profile: Profile;
}

export const ProfilSection: React.FC<ProfilSectionProps> = ({ profile }) => {
  return (
    <section id="profil" className="py-16 md:py-24 relative border-t border-slate-800/60 bg-slate-950/50">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        {/* Section Header */}
        <div className="mb-12">
          <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-mono font-semibold bg-amber-500/10 text-amber-400 border border-amber-500/30 mb-3">
            <span>01 • PROFIL AKADEMIK</span>
          </div>
          <h2 className="text-2xl sm:text-4xl font-extrabold text-white tracking-tight">
            Akademisi & Praktisi Rekayasa Perangkat Lunak
          </h2>
          <p className="mt-2 text-slate-400 text-sm sm:text-base max-w-3xl">
            Dedikasi tinggi dalam peningkatan mutu pendidikan vokasi, riset teknologi informasi terapan, serta kolaborasi industri di Politeknik Negeri Sriwijaya.
          </p>
        </div>

        {/* Bento Grid Layout */}
        <div className="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-12 gap-5">
          
          {/* Bento Card 1: Riwayat Pendidikan (Span 6) */}
          <div className="lg:col-span-7 bento-card p-6 rounded-2xl border border-slate-800 bg-slate-900/80 flex flex-col justify-between">
            <div>
              <div className="flex items-center gap-2.5 mb-5 pb-3 border-b border-slate-800">
                <div className="p-2 rounded-lg bg-amber-500/10 text-amber-400 border border-amber-500/20">
                  <GraduationCap className="w-5 h-5" />
                </div>
                <div>
                  <h3 className="text-base font-bold text-white">Riwayat Pendidikan Formal</h3>
                  <p className="text-xs text-slate-400 font-mono">Gelar Akademik & Spesialisasi Ilmu</p>
                </div>
              </div>

              <div className="space-y-4">
                {/* Master Degree */}
                <div className="p-4 rounded-xl bg-slate-950/70 border border-slate-800/80 hover:border-amber-500/30 transition-colors">
                  <div className="flex items-start justify-between">
                    <div>
                      <span className="inline-block px-2 py-0.5 rounded text-[10px] font-mono bg-amber-500/20 text-amber-300 font-semibold mb-1">
                        S2 — Magister Ilmu Komputer (M.Kom.)
                      </span>
                      <h4 className="text-sm font-bold text-white">Universitas Bina Darma Palembang</h4>
                      <p className="text-xs text-slate-300 mt-1">Fokus Riset: Algoritma Data Mining & Sistem Informasi Manajemen</p>
                    </div>
                    <span className="text-xs font-mono text-slate-400 bg-slate-900 px-2 py-1 rounded border border-slate-800">
                      2014 - 2016
                    </span>
                  </div>
                </div>

                {/* Bachelor Degree */}
                <div className="p-4 rounded-xl bg-slate-950/70 border border-slate-800/80 hover:border-amber-500/30 transition-colors">
                  <div className="flex items-start justify-between">
                    <div>
                      <span className="inline-block px-2 py-0.5 rounded text-[10px] font-mono bg-sky-500/20 text-sky-300 font-semibold mb-1">
                        S1 — Teknik Informatika (S.Kom.)
                      </span>
                      <h4 className="text-sm font-bold text-white">Universitas Sriwijaya (UNSRI)</h4>
                      <p className="text-xs text-slate-300 mt-1">Fokus: Arsitektur Basis Data Relational & Web Engineering</p>
                    </div>
                    <span className="text-xs font-mono text-slate-400 bg-slate-900 px-2 py-1 rounded border border-slate-800">
                      2007 - 2011
                    </span>
                  </div>
                </div>
              </div>
            </div>

            <div className="mt-5 pt-4 border-t border-slate-800/80 flex items-center justify-between text-xs text-slate-400">
              <span className="flex items-center gap-1.5 font-mono">
                <CheckCircle2 className="w-3.5 h-3.5 text-emerald-400" />
                Ijazah & Transkrip Terverifikasi PDDIKTI
              </span>
              <span className="font-mono text-amber-400">Pendidikan Vokasi</span>
            </div>
          </div>

          {/* Bento Card 2: Afiliasi Institusi (Span 5) */}
          <div className="lg:col-span-5 bento-card p-6 rounded-2xl border border-slate-800 bg-slate-900/80 flex flex-col justify-between">
            <div>
              <div className="flex items-center gap-2.5 mb-5 pb-3 border-b border-slate-800">
                <div className="p-2 rounded-lg bg-sky-500/10 text-sky-400 border border-sky-500/20">
                  <Building className="w-5 h-5" />
                </div>
                <div>
                  <h3 className="text-base font-bold text-white">Afiliasi & Unit Kerja</h3>
                  <p className="text-xs text-slate-400 font-mono">Politeknik Negeri Sriwijaya</p>
                </div>
              </div>

              <div className="space-y-3.5 text-xs">
                <div className="p-3 rounded-lg bg-slate-950/60 border border-slate-800/80">
                  <p className="text-[10px] font-mono text-slate-400 uppercase">Perguruan Tinggi</p>
                  <p className="font-bold text-slate-100 text-sm mt-0.5">{profile.institution}</p>
                </div>

                <div className="p-3 rounded-lg bg-slate-950/60 border border-slate-800/80">
                  <p className="text-[10px] font-mono text-slate-400 uppercase">Jurusan / Program Studi</p>
                  <p className="font-bold text-slate-100 text-sm mt-0.5">{profile.department}</p>
                  <p className="text-slate-400 mt-0.5">{profile.studyProgram}</p>
                </div>

                <div className="p-3 rounded-lg bg-slate-950/60 border border-slate-800/80 flex items-start gap-2.5">
                  <MapPin className="w-4 h-4 text-amber-400 shrink-0 mt-0.5" />
                  <div>
                    <p className="text-[10px] font-mono text-slate-400 uppercase">Lokasi Kampus</p>
                    <p className="text-slate-200 mt-0.5 leading-snug">{profile.officeLocation}</p>
                  </div>
                </div>
              </div>
            </div>

            <div className="mt-5 pt-3 border-t border-slate-800/80 flex items-center justify-between text-xs text-slate-400">
              <span className="font-mono text-sky-400 flex items-center gap-1">
                <Mail className="w-3.5 h-3.5" /> {profile.email}
              </span>
            </div>
          </div>

          {/* Bento Card 3: Matriks Kompetensi Utama (Span 12) */}
          <div className="lg:col-span-12 bento-card p-6 rounded-2xl border border-slate-800 bg-slate-900/80">
            <div className="flex items-center gap-2.5 mb-5 pb-3 border-b border-slate-800">
              <div className="p-2 rounded-lg bg-amber-500/10 text-amber-400 border border-amber-500/20">
                <Layers className="w-5 h-5" />
              </div>
              <div>
                <h3 className="text-base font-bold text-white">Peta Kompetensi & Teknologi Yang Dikuasai</h3>
                <p className="text-xs text-slate-400 font-mono">Mendukung Pengajaran, Riset, dan Pengabdian Masyarakat</p>
              </div>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
              
              {/* Stack 1: Database & Data Engineering */}
              <div className="p-4 rounded-xl bg-slate-950/80 border border-slate-800 hover:border-amber-500/40 transition-all">
                <div className="flex items-center gap-2 mb-3">
                  <span className="w-2.5 h-2.5 rounded-full bg-amber-400"></span>
                  <h4 className="text-xs font-bold text-white uppercase tracking-wider font-mono">Basis Data & Data Engineering</h4>
                </div>
                <ul className="space-y-1.5 text-xs text-slate-300">
                  <li className="flex items-center gap-2">
                    <span className="text-amber-400">▸</span> PostgreSQL, MySQL & Query Optimization
                  </li>
                  <li className="flex items-center gap-2">
                    <span className="text-amber-400">▸</span> NoSQL Document Database (MongoDB)
                  </li>
                  <li className="flex items-center gap-2">
                    <span className="text-amber-400">▸</span> Data Warehousing & ETL Pipeline
                  </li>
                  <li className="flex items-center gap-2">
                    <span className="text-amber-400">▸</span> Redis Caching Layer & Indexing Strategy
                  </li>
                </ul>
              </div>

              {/* Stack 2: Web & Software Engineering */}
              <div className="p-4 rounded-xl bg-slate-950/80 border border-slate-800 hover:border-amber-500/40 transition-all">
                <div className="flex items-center gap-2 mb-3">
                  <span className="w-2.5 h-2.5 rounded-full bg-sky-400"></span>
                  <h4 className="text-xs font-bold text-white uppercase tracking-wider font-mono">Rekayasa Web & Software</h4>
                </div>
                <ul className="space-y-1.5 text-xs text-slate-300">
                  <li className="flex items-center gap-2">
                    <span className="text-sky-400">▸</span> React, TypeScript, Next.js, Vite
                  </li>
                  <li className="flex items-center gap-2">
                    <span className="text-sky-400">▸</span> Node.js, Express, RESTful APIs, JWT Auth
                  </li>
                  <li className="flex items-center gap-2">
                    <span className="text-sky-400">▸</span> Progressive Web Apps (PWA & Service Worker)
                  </li>
                  <li className="flex items-center gap-2">
                    <span className="text-sky-400">▸</span> Agile / Scrum Methodology & UML Modeling
                  </li>
                </ul>
              </div>

              {/* Stack 3: Data Mining & AI */}
              <div className="p-4 rounded-xl bg-slate-950/80 border border-slate-800 hover:border-amber-500/40 transition-all">
                <div className="flex items-center gap-2 mb-3">
                  <span className="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
                  <h4 className="text-xs font-bold text-white uppercase tracking-wider font-mono">Data Analytics & Machine Learning</h4>
                </div>
                <ul className="space-y-1.5 text-xs text-slate-300">
                  <li className="flex items-center gap-2">
                    <span className="text-emerald-400">▸</span> Python (Pandas, NumPy, Scikit-Learn)
                  </li>
                  <li className="flex items-center gap-2">
                    <span className="text-emerald-400">▸</span> Algoritma Klasifikasi & Clustering
                  </li>
                  <li className="flex items-center gap-2">
                    <span className="text-emerald-400">▸</span> Power BI & Interactive Dashboarding
                  </li>
                  <li className="flex items-center gap-2">
                    <span className="text-emerald-400">▸</span> NLP Basic & IndoBERT Sentiment Analysis
                  </li>
                </ul>
              </div>

            </div>
          </div>

        </div>

      </div>
    </section>
  );
};
