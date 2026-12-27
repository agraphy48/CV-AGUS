import React from 'react';
import { motion } from 'motion/react';
import {
  GraduationCap,
  Building,
  Mail,
  MapPin,
  Layers,
  CheckCircle2,
  Cpu,
  Code2,
  ShieldCheck,
  Mic,
} from 'lucide-react';
import { Profile } from '../types';
import { EXPERTISE_PILLARS, ExpertisePillar } from '../data/socialLinks';

interface ProfilSectionProps {
  profile: Profile;
}

const pillarStyles: Record<
  ExpertisePillar['color'],
  { iconBg: string; badge: string; bullet: string; borderHover: string }
> = {
  cobalt: {
    iconBg: 'bg-blue-500/15 text-blue-400 border-blue-500/30',
    badge: 'bg-blue-500/10 text-blue-300 border-blue-500/30',
    bullet: 'text-blue-400',
    borderHover: 'hover:border-blue-500/45',
  },
  violet: {
    iconBg: 'bg-violet-500/15 text-violet-400 border-violet-500/30',
    badge: 'bg-violet-500/10 text-violet-300 border-violet-500/30',
    bullet: 'text-violet-400',
    borderHover: 'hover:border-violet-500/45',
  },
  emerald: {
    iconBg: 'bg-emerald-500/15 text-emerald-400 border-emerald-500/30',
    badge: 'bg-emerald-500/10 text-emerald-300 border-emerald-500/30',
    bullet: 'text-emerald-400',
    borderHover: 'hover:border-emerald-500/45',
  },
  amber: {
    iconBg: 'bg-amber-500/15 text-amber-400 border-amber-500/30',
    badge: 'bg-amber-500/10 text-amber-300 border-amber-500/30',
    bullet: 'text-amber-400',
    borderHover: 'hover:border-amber-500/45',
  },
};

function renderPillarIcon(id: string) {
  switch (id) {
    case 'ai-multi-agent':
      return <Cpu className="w-5 h-5" />;
    case 'fullstack-web':
      return <Code2 className="w-5 h-5" />;
    case 'cybersecurity-audit':
      return <ShieldCheck className="w-5 h-5" />;
    default:
      return <Mic className="w-5 h-5" />;
  }
}

export const ProfilSection: React.FC<ProfilSectionProps> = ({ profile }) => {
  return (
    <section id="profil" className="py-12 sm:py-16 md:py-24 relative border-t border-slate-800/60 bg-slate-950/50">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {/* Section Header */}
        <motion.div
          initial={{ opacity: 0, y: 18 }}
          whileInView={{ opacity: 1, y: 0 }}
          viewport={{ once: true, amount: 0.2 }}
          transition={{ duration: 0.45 }}
          className="mb-12"
        >
          <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-mono font-semibold bg-amber-500/10 text-amber-400 border border-amber-500/30 mb-3">
            <span>01 • PROFIL & KEAHLIAN INTI (BENTO GRID)</span>
          </div>
          <h2 className="text-2xl sm:text-4xl font-extrabold text-white tracking-tight">
            Akademisi, AI Architect & Cybersecurity Auditor
          </h2>
          <p className="mt-2 text-slate-400 text-sm sm:text-base max-w-3xl">
            Memadukan Tridharma Perguruan Tinggi, sertifikasi Asesor Kompetensi BNSP (Audit TI), rekayasa Multi-Agent AI lokal, serta pengembangan web skala korporasi & pendidikan.
          </p>
        </motion.div>

        {/* 4 Interactive Bento Expertise Pillars */}
        <div className="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">
          {EXPERTISE_PILLARS.map((pillar, idx) => {
            const st = pillarStyles[pillar.color];
            return (
              <motion.div
                key={pillar.id}
                initial={{ opacity: 0, y: 18 }}
                whileInView={{ opacity: 1, y: 0 }}
                viewport={{ once: true, amount: 0.15 }}
                transition={{ duration: 0.4, delay: idx * 0.06 }}
                whileHover={{ y: -4 }}
                className={`bento-card p-6 rounded-2xl border border-slate-800 ${st.borderHover} flex flex-col justify-between`}
              >
                <div>
                  <div className="flex items-start justify-between gap-3 mb-4">
                    <div className={`p-2.5 rounded-xl border ${st.iconBg}`}>
                      {renderPillarIcon(pillar.id)}
                    </div>
                    <span className={`text-[10px] font-mono font-bold px-2.5 py-1 rounded-full border ${st.badge}`}>
                      {pillar.badge}
                    </span>
                  </div>

                  <h3 className="text-lg font-bold text-white">{pillar.title}</h3>
                  <p className="text-xs sm:text-sm text-slate-400 mt-1.5 leading-relaxed">
                    {pillar.summary}
                  </p>

                  <ul className="mt-4 space-y-2 text-xs sm:text-sm text-slate-300">
                    {pillar.skills.map((skill, sIdx) => (
                      <li key={sIdx} className="flex items-start gap-2">
                        <span className={`${st.bullet} font-bold mt-0.5`}>▸</span>
                        <span>{skill}</span>
                      </li>
                    ))}
                  </ul>
                </div>
              </motion.div>
            );
          })}
        </div>

        {/* Education & Institutional Affiliation Row */}
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-5">
          {/* Formal Education */}
          <div className="lg:col-span-7 bento-card p-6 rounded-2xl border border-slate-800 flex flex-col justify-between">
            <div>
              <div className="flex items-center gap-2.5 mb-5 pb-3 border-b border-slate-800">
                <div className="p-2 rounded-lg bg-amber-500/10 text-amber-400 border border-amber-500/20">
                  <GraduationCap className="w-5 h-5" />
                </div>
                <div>
                  <h3 className="text-base font-bold text-white">Riwayat Pendidikan & Profesi Insinyur</h3>
                  <p className="text-xs text-slate-400 font-mono">Gelar Akademik & Kompetensi Nasional</p>
                </div>
              </div>

              <div className="space-y-3.5">
                <div className="p-4 rounded-xl bg-slate-950/70 border border-slate-800/80 hover:border-emerald-500/35 transition-colors">
                  <div className="flex flex-col sm:flex-row sm:items-start justify-between gap-2">
                    <div>
                      <span className="inline-block px-2 py-0.5 rounded text-[10px] font-mono bg-emerald-500/20 text-emerald-300 font-semibold mb-1">
                        Profesi Insinyur (Ir.) & Asesor Kompetensi BNSP
                      </span>
                      <h4 className="text-sm font-bold text-white">Skema Audit Teknologi Informasi & Rekayasa Informatika</h4>
                      <p className="text-xs text-slate-300 mt-1">
                        Sertifikasi kompetensi asesor nasional BNSP untuk evaluasi tata kelola, audit keamanan, dan standar mutu sistem TI.
                      </p>
                    </div>
                    <span className="self-start text-xs font-mono text-emerald-400 bg-slate-900 px-2 py-1 rounded border border-slate-800 shrink-0">
                      Aktif
                    </span>
                  </div>
                </div>

                <div className="p-4 rounded-xl bg-slate-950/70 border border-slate-800/80 hover:border-amber-500/35 transition-colors">
                  <div className="flex flex-col sm:flex-row sm:items-start justify-between gap-2">
                    <div>
                      <span className="inline-block px-2 py-0.5 rounded text-[10px] font-mono bg-amber-500/20 text-amber-300 font-semibold mb-1">
                        S2 — Magister Ilmu Komputer (M.Kom.)
                      </span>
                      <h4 className="text-sm font-bold text-white">Universitas Bina Darma Palembang</h4>
                      <p className="text-xs text-slate-300 mt-1">Fokus Riset: Algoritma Data Mining, AI & Sistem Informasi Manajemen</p>
                    </div>
                    <span className="self-start text-xs font-mono text-slate-400 bg-slate-900 px-2 py-1 rounded border border-slate-800 shrink-0">
                      2014 - 2016
                    </span>
                  </div>
                </div>

                <div className="p-4 rounded-xl bg-slate-950/70 border border-slate-800/80 hover:border-sky-500/35 transition-colors">
                  <div className="flex flex-col sm:flex-row sm:items-start justify-between gap-2">
                    <div>
                      <span className="inline-block px-2 py-0.5 rounded text-[10px] font-mono bg-sky-500/20 text-sky-300 font-semibold mb-1">
                        S1 — Teknik Informatika (S.Kom.)
                      </span>
                      <h4 className="text-sm font-bold text-white">Universitas Sriwijaya (UNSRI)</h4>
                      <p className="text-xs text-slate-300 mt-1">Fokus: Arsitektur Basis Data & Rekayasa Web</p>
                    </div>
                    <span className="self-start text-xs font-mono text-slate-400 bg-slate-900 px-2 py-1 rounded border border-slate-800 shrink-0">
                      2007 - 2011
                    </span>
                  </div>
                </div>
              </div>
            </div>

            <div className="mt-5 pt-4 border-t border-slate-800/80 flex items-center justify-between text-xs text-slate-400">
              <span className="flex items-center gap-1.5 font-mono">
                <CheckCircle2 className="w-3.5 h-3.5 text-emerald-400" />
                Terverifikasi PDDIKTI & BNSP
              </span>
              <span className="font-mono text-amber-400">Pendidikan Vokasi</span>
            </div>
          </div>

          {/* Institutional Affiliation */}
          <div className="lg:col-span-5 bento-card p-6 rounded-2xl border border-slate-800 flex flex-col justify-between">
            <div>
              <div className="flex items-center gap-2.5 mb-5 pb-3 border-b border-slate-800">
                <div className="p-2 rounded-lg bg-sky-500/10 text-sky-400 border border-sky-500/20">
                  <Building className="w-5 h-5" />
                </div>
                <div>
                  <h3 className="text-base font-bold text-white">Afiliasi & Peran Profesional</h3>
                  <p className="text-xs text-slate-400 font-mono">Politeknik Negeri Sriwijaya · Kedukan Aksara</p>
                </div>
              </div>

              <div className="space-y-3 text-xs">
                <div className="p-3 rounded-lg bg-slate-950/60 border border-slate-800/80">
                  <p className="text-[10px] font-mono text-slate-400 uppercase">Perguruan Tinggi & Program Studi</p>
                  <p className="font-bold text-slate-100 text-sm mt-0.5">{profile.institution}</p>
                  <p className="text-slate-400 mt-0.5">{profile.department} ({profile.studyProgram})</p>
                </div>

                <div className="p-3 rounded-lg bg-slate-950/60 border border-slate-800/80">
                  <p className="text-[10px] font-mono text-slate-400 uppercase">Laboratorium & Riset Mandiri</p>
                  <p className="font-bold text-slate-100 text-sm mt-0.5">Kedukan Aksara · AI-Server & SecOps Lab</p>
                  <p className="text-slate-400 mt-0.5">Pengembangan Multi-Agent AI Lokal, Audit Keamanan & Konsultasi Sistem Informasi</p>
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
              <span className="font-mono text-sky-400 flex items-center gap-1.5">
                <Mail className="w-3.5 h-3.5" /> agus48@polsri.ac.id
              </span>
              <span className="font-mono text-slate-500 flex items-center gap-1">
                <Layers className="w-3.5 h-3.5" /> Palembang
              </span>
            </div>
          </div>
        </div>
      </div>
    </section>
  );
};
