import React from 'react';
import { motion } from 'motion/react';
import {
  BookOpen,
  ExternalLink,
  Building2,
  FileSpreadsheet,
  ArrowRight,
  CheckCircle2,
  Instagram,
  ShieldCheck,
  Cpu,
  Send,
  Share2,
  AtSign,
  Award,
} from 'lucide-react';
import { Profile } from '../types';
import { INSTAGRAM_URL, SOCIAL_CHANNELS } from '../data/socialLinks';

interface HeroProps {
  profile: Profile;
  onOpenCvModal: () => void;
}

export const Hero: React.FC<HeroProps> = ({ profile, onOpenCvModal }) => {
  const fullFront = profile.frontDegree || 'Ir.';
  const fullDegree = profile.degree?.includes('S.Kom.') ? profile.degree : 'S.Kom., M.Kom.';

  return (
    <section id="hero" className="relative pt-24 pb-12 sm:pt-28 sm:pb-16 md:pt-36 md:pb-24 overflow-x-clip">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
          {/* Left Column: Positioning, Value Proposition & Instagram Funnel */}
          <motion.div
            initial={{ opacity: 0, y: 20 }}
            animate={{ opacity: 1, y: 0 }}
            transition={{ duration: 0.55 }}
            className="lg:col-span-7 space-y-5 sm:space-y-6 min-w-0"
          >
            {/* Status & BNSP Assessor Badges */}
            <div className="flex flex-wrap items-center gap-2">
              <div className="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-amber-500/10 text-amber-400 border border-amber-500/30 shadow-sm backdrop-blur-sm">
                <span className="w-2 h-2 rounded-full bg-amber-400 animate-ping" />
                <Building2 className="w-3.5 h-3.5 text-amber-400" />
                <span>Dosen MI POLSRI</span>
              </div>
              <div className="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-emerald-500/10 text-emerald-400 border border-emerald-500/30">
                <ShieldCheck className="w-3.5 h-3.5" />
                <span>Asesor Kompetensi BNSP · Audit TI</span>
              </div>
              <div className="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-blue-500/10 text-blue-400 border border-blue-500/30">
                <Cpu className="w-3.5 h-3.5" />
                <span>AI & Multi-Agent Architect</span>
              </div>
            </div>

            {/* Name & Sharp Positioning Headline */}
            <div className="space-y-2.5 sm:space-y-3">
              <h1 className="text-2xl sm:text-4xl md:text-5xl lg:text-[3.25rem] font-extrabold text-white tracking-tight leading-[1.14] break-words">
                {fullFront} {profile.name},{' '}
                <span className="text-amber-400 font-serif-heading font-semibold">{fullDegree}</span>
              </h1>
              <p className="text-sm sm:text-lg md:text-xl font-semibold text-amber-200/90 leading-snug">
                Membangun Sistem AI Lokal, Pertahanan Siber & Arsitektur Web Enterprise yang Terukur.
              </p>
            </div>

            {/* Concise Bio */}
            <p className="text-slate-300 text-sm sm:text-base leading-relaxed max-w-2xl">
              Dosen Manajemen Informatika Politeknik Negeri Sriwijaya, Praktisi & Peneliti{' '}
              <strong className="text-white">Artificial Intelligence (Multi-Agent Systems & XAI)</strong>,{' '}
              <strong className="text-white">Cybersecurity & IT Audit (BNSP)</strong>, Konsultan Full-Stack Web Engineering, serta Pembicara AI & Digital Marketing.
            </p>

            {/* Primary CTA Funnel -> Instagram (@agraphies) + Secondary Actions */}
            <div className="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center gap-3 pt-1">
              <motion.a
                whileHover={{ y: -2, scale: 1.02 }}
                whileTap={{ scale: 0.98 }}
                href={INSTAGRAM_URL}
                target="_blank"
                rel="noopener noreferrer"
                className="keep-white w-full sm:w-auto flex items-center justify-center gap-2.5 px-5 sm:px-6 py-3 rounded-xl text-xs sm:text-sm font-bold bg-gradient-to-r from-pink-500 via-rose-500 to-amber-500 text-white shadow-lg shadow-pink-500/25 hover:shadow-pink-500/40 transition-all"
              >
                <Instagram className="w-4 h-4 shrink-0" />
                <span>Ikuti Insight AI & Tech di Instagram</span>
                <ArrowRight className="w-4 h-4 shrink-0" />
              </motion.a>

              <div className="grid grid-cols-2 sm:flex items-center gap-2.5 sm:gap-3">
                <a
                  href="#profesional"
                  className="flex items-center justify-center gap-2 px-4 sm:px-5 py-3 rounded-xl text-xs sm:text-sm font-semibold bg-amber-500 hover:bg-amber-400 text-slate-950 shadow-md shadow-amber-500/20 transition-all"
                >
                  <span>Proyek Unggulan</span>
                </a>

                <button
                  onClick={onOpenCvModal}
                  className="flex items-center justify-center gap-2 px-4 py-3 rounded-xl text-xs sm:text-sm font-semibold bg-slate-900 hover:bg-slate-800 text-slate-200 border border-slate-800 hover:border-amber-500/40 transition-all"
                >
                  <FileSpreadsheet className="w-4 h-4 text-amber-400 shrink-0" />
                  <span>Unduh CV</span>
                </button>
              </div>
            </div>

            {/* Active 4-Channel Social Strip */}
            <div className="pt-1 flex flex-wrap items-center gap-2">
              <span className="text-[11px] font-mono text-slate-400 uppercase tracking-wider mr-1">
                Kanal Aktif:
              </span>
              {SOCIAL_CHANNELS.map((ch) => (
                <a
                  key={ch.id}
                  href={ch.url}
                  target="_blank"
                  rel="noopener noreferrer"
                  className={`inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium border transition-all ${
                    ch.primary
                      ? 'bg-pink-500/10 text-pink-300 border-pink-500/35 hover:bg-pink-500/20'
                      : 'bg-slate-900/90 text-slate-300 border-slate-800 hover:border-amber-500/40 hover:text-amber-300'
                  }`}
                >
                  {ch.id === 'instagram' && <Instagram className="w-3.5 h-3.5" />}
                  {ch.id === 'threads' && <AtSign className="w-3.5 h-3.5" />}
                  {ch.id === 'facebook' && <Share2 className="w-3.5 h-3.5" />}
                  {ch.id === 'telegram' && <Send className="w-3.5 h-3.5" />}
                  <span>{ch.name}</span>
                </a>
              ))}
            </div>

            {/* Academic Indexation Badges */}
            <div className="pt-2">
              <p className="text-[11px] font-mono text-slate-400 mb-2 flex items-center gap-1.5">
                <BookOpen className="w-3.5 h-3.5 text-amber-400" />
                <span>INDEKSASI & PROFIL AKADEMIK RESMI</span>
              </p>

              <div className="flex flex-wrap items-center gap-2">
                <a
                  href={profile.profiles.googleScholar}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-medium bg-slate-900/90 hover:bg-slate-800 text-slate-200 border border-slate-800 hover:border-amber-500/50 transition-all group"
                >
                  <span className="w-2 h-2 rounded-full bg-blue-500" />
                  <span>Google Scholar</span>
                  <span className="text-[10px] font-mono bg-blue-500/20 text-blue-300 px-1.5 py-0.5 rounded">
                    Sitasi: {profile.scholarStats.citations}
                  </span>
                  <ExternalLink className="w-3 h-3 text-slate-400 group-hover:text-amber-400" />
                </a>

                <a
                  href={profile.profiles.sinta}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-medium bg-slate-900/90 hover:bg-slate-800 text-slate-200 border border-slate-800 hover:border-amber-500/50 transition-all group"
                >
                  <span className="w-2 h-2 rounded-full bg-amber-500" />
                  <span>SINTA</span>
                  <span className="text-[10px] font-mono bg-amber-500/20 text-amber-300 px-1.5 py-0.5 rounded">
                    Score: {profile.scholarStats.sintaScore3Yr}
                  </span>
                  <ExternalLink className="w-3 h-3 text-slate-400 group-hover:text-amber-400" />
                </a>

                <a
                  href={profile.profiles.scopus}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-medium bg-slate-900/90 hover:bg-slate-800 text-slate-200 border border-slate-800 hover:border-amber-500/50 transition-all group"
                >
                  <span className="w-2 h-2 rounded-full bg-orange-500" />
                  <span>Scopus</span>
                  <ExternalLink className="w-3 h-3 text-slate-400 group-hover:text-amber-400" />
                </a>

                <a
                  href={profile.profiles.orcid}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-medium bg-slate-900/90 hover:bg-slate-800 text-slate-200 border border-slate-800 hover:border-amber-500/50 transition-all group"
                >
                  <span className="w-2 h-2 rounded-full bg-emerald-500" />
                  <span>ORCID</span>
                  <ExternalLink className="w-3 h-3 text-slate-400 group-hover:text-amber-400" />
                </a>
              </div>
            </div>
          </motion.div>

          {/* Right Column: Studio Glass Profile Bento Card */}
          <motion.div
            initial={{ opacity: 0, scale: 0.96, y: 20 }}
            animate={{ opacity: 1, scale: 1, y: 0 }}
            transition={{ duration: 0.6, delay: 0.12 }}
            className="lg:col-span-5 relative"
          >
            <div className="relative mx-auto max-w-md lg:max-w-none">
              <div className="absolute -inset-1 rounded-3xl bg-gradient-to-r from-blue-500/25 via-amber-500/20 to-pink-500/20 blur-xl opacity-75 animate-pulse-slow" />

              <div className="relative bento-card rounded-2xl p-5 border border-slate-800 bg-slate-900/90 shadow-2xl overflow-hidden">
                {/* Profile Image */}
                <div className="relative rounded-xl overflow-hidden aspect-square bg-slate-950 mb-5 group">
                  <img
                    src={profile.heroImageUrl}
                    alt={`${fullFront} ${profile.name}, ${fullDegree}`}
                    width={1024}
                    height={1024}
                    loading="eager"
                    decoding="async"
                    fetchPriority="high"
                    className="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500"
                  />
                  <div className="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/20 to-transparent opacity-90" />

                  <div className="keep-white absolute bottom-3 left-3 right-3 p-3 rounded-xl bg-slate-950/85 backdrop-blur-md border border-slate-800/80 flex items-center justify-between gap-2">
                    <div>
                      <p className="text-xs font-bold text-white flex items-center gap-1.5">
                        <CheckCircle2 className="w-3.5 h-3.5 text-amber-400 shrink-0" />
                        POLITEKNIK NEGERI SRIWIJAYA
                      </p>
                      <p className="text-[11px] text-slate-300 font-mono">
                        D4 Manajemen Informatika · Kedukan Aksara
                      </p>
                    </div>
                    <span className="text-[10px] font-mono px-2 py-0.5 rounded bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 shrink-0">
                      Verified
                    </span>
                  </div>
                </div>

                {/* Key Identifiers Grid */}
                <div className="grid grid-cols-2 gap-2.5">
                  <div className="p-2.5 rounded-lg bg-slate-950/60 border border-slate-800/80">
                    <p className="text-[10px] font-mono text-slate-400 uppercase tracking-wider">NIDN Resmi</p>
                    <p className="text-xs font-bold font-mono text-amber-400 mt-0.5">{profile.nidn}</p>
                  </div>

                  <div className="p-2.5 rounded-lg bg-slate-950/60 border border-slate-800/80">
                    <p className="text-[10px] font-mono text-slate-400 uppercase tracking-wider">NIP ASN</p>
                    <p className="text-[11px] font-bold font-mono text-slate-200 mt-0.5 truncate" title={profile.nip}>
                      {profile.nip}
                    </p>
                  </div>

                  <div className="p-2.5 rounded-lg bg-slate-950/60 border border-slate-800/80">
                    <p className="text-[10px] font-mono text-slate-400 uppercase tracking-wider">Sertifikasi BNSP</p>
                    <p className="text-xs font-bold text-emerald-400 mt-0.5 flex items-center gap-1">
                      <Award className="w-3.5 h-3.5 shrink-0" />
                      <span className="truncate">Asesor Audit TI</span>
                    </p>
                  </div>

                  <div className="p-2.5 rounded-lg bg-slate-950/60 border border-slate-800/80">
                    <p className="text-[10px] font-mono text-slate-400 uppercase tracking-wider">Jabatan Fungsional</p>
                    <p className="text-xs font-bold text-slate-200 mt-0.5 flex items-center justify-between">
                      <span className="truncate">{profile.functionalRank}</span>
                      <span className="text-[10px] font-mono text-amber-400 bg-amber-500/10 px-1 rounded">
                        AK {profile.kumPoints}
                      </span>
                    </p>
                  </div>
                </div>

                {/* Quick Citation & Social Stats Bar */}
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
                    <p className="text-[10px] text-slate-400 font-mono">SINTA 3Yr</p>
                    <p className="font-extrabold text-sky-400 text-sm mt-0.5">{profile.scholarStats.sintaScore3Yr}</p>
                  </div>
                </div>
              </div>
            </div>
          </motion.div>
        </div>
      </div>
    </section>
  );
};
