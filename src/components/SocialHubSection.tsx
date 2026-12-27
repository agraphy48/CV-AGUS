import React from 'react';
import { motion } from 'motion/react';
import {
  Instagram,
  ExternalLink,
  Play,
  Sparkles,
  Send,
  Share2,
  AtSign,
  ArrowUpRight,
  Gift,
} from 'lucide-react';
import {
  SOCIAL_CHANNELS,
  INSTAGRAM_URL,
  BIO_STORE_URL,
  INSTAGRAM_HIGHLIGHTS,
  SocialChannel,
} from '../data/socialLinks';

const themeStyles = {
  cobalt: {
    border: 'border-blue-500/30 hover:border-blue-400/60',
    glow: 'from-blue-600/25 via-indigo-900/15 to-slate-950',
    badge: 'bg-blue-500/15 text-blue-300 border-blue-500/30',
    pill: 'bg-blue-500/20 text-blue-300',
  },
  violet: {
    border: 'border-violet-500/30 hover:border-violet-400/60',
    glow: 'from-violet-600/25 via-purple-900/15 to-slate-950',
    badge: 'bg-violet-500/15 text-violet-300 border-violet-500/30',
    pill: 'bg-violet-500/20 text-violet-300',
  },
  emerald: {
    border: 'border-emerald-500/30 hover:border-emerald-400/60',
    glow: 'from-emerald-600/25 via-teal-900/15 to-slate-950',
    badge: 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30',
    pill: 'bg-emerald-500/20 text-emerald-300',
  },
};

function renderSocialIcon(id: SocialChannel['id'], className = 'w-5 h-5') {
  switch (id) {
    case 'instagram':
      return <Instagram className={className} />;
    case 'threads':
      return <AtSign className={className} />;
    case 'facebook':
      return <Share2 className={className} />;
    case 'telegram':
      return <Send className={className} />;
  }
}

export const SocialHubSection: React.FC = () => {
  return (
    <section
      id="instagram-hub"
      className="py-12 sm:py-16 md:py-24 relative border-t border-slate-800/60 overflow-x-clip"
    >
      {/* Subtle studio floor spotlight backdrop (responsive width -> zero mobile overflow) */}
      <div
        aria-hidden="true"
        className="pointer-events-none absolute inset-x-0 top-1/2 -translate-y-1/2 mx-auto w-[min(720px,95vw)] h-[280px] sm:h-[340px] rounded-full bg-gradient-to-r from-pink-500/10 via-blue-500/15 to-amber-500/10 blur-3xl"
      />

      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        {/* Top Conversion Banner: Latest on Instagram / Connect on IG */}
        <motion.div
          initial={{ opacity: 0, y: 24 }}
          whileInView={{ opacity: 1, y: 0 }}
          viewport={{ once: true, amount: 0.15 }}
          transition={{ duration: 0.5 }}
          className="rounded-3xl p-6 sm:p-10 border border-pink-500/25 bg-gradient-to-br from-slate-900/95 via-slate-950 to-slate-900/90 shadow-2xl relative overflow-hidden"
        >
          <div className="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-8">
            <div className="space-y-3 max-w-2xl">
              <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-mono font-semibold bg-pink-500/15 text-pink-300 border border-pink-500/30">
                <Instagram className="w-3.5 h-3.5" />
                <span>LATEST ON INSTAGRAM • @AGRAPHIES</span>
              </div>
              <h2 className="text-2xl sm:text-4xl font-extrabold text-white tracking-tight">
                Ikuti Insight AI, Cybersecurity & Prompt Gratis Setiap Hari
              </h2>
              <p className="text-slate-300 text-sm sm:text-base leading-relaxed">
                Saya membagikan video edukasi singkat bergaya Dark Studio Motion Graphics tentang{' '}
                <span className="text-amber-400 font-semibold">AI Agent lokal, audit keamanan web, Explainable AI, hingga trik produktivitas dosen & developer</span>.
                Komen kata kunci di Reels untuk menerima paket prompt otomatis ke DM Anda.
              </p>
            </div>

            <div className="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center gap-3 shrink-0 w-full lg:w-auto">
              <motion.a
                whileHover={{ y: -2, scale: 1.02 }}
                whileTap={{ scale: 0.98 }}
                href={INSTAGRAM_URL}
                target="_blank"
                rel="noopener noreferrer"
                className="keep-white w-full sm:w-auto inline-flex items-center justify-center gap-2.5 px-5 sm:px-6 py-3.5 rounded-2xl text-xs sm:text-sm font-bold bg-gradient-to-r from-pink-500 via-rose-500 to-amber-500 text-white shadow-lg shadow-pink-500/25 hover:shadow-pink-500/40 transition-all"
              >
                <Instagram className="w-5 h-5 shrink-0" />
                <span>Follow @agraphies di Instagram</span>
                <ArrowUpRight className="w-4 h-4 shrink-0" />
              </motion.a>

              <a
                href={BIO_STORE_URL}
                target="_blank"
                rel="noopener noreferrer"
                className="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-3.5 rounded-2xl text-xs sm:text-sm font-semibold bg-slate-900 hover:bg-slate-800 text-amber-300 border border-amber-500/35 transition-all"
              >
                <Gift className="w-4 h-4 shrink-0" />
                <span>Brankas Prompt & E-Book</span>
              </a>
            </div>
          </div>

          {/* 3 Featured Reels Preview Cards */}
          <div className="grid grid-cols-1 md:grid-cols-3 gap-5">
            {INSTAGRAM_HIGHLIGHTS.map((reel, idx) => {
              const st = themeStyles[reel.theme];
              return (
                <motion.a
                  key={reel.id}
                  href={reel.url}
                  target="_blank"
                  rel="noopener noreferrer"
                  initial={{ opacity: 0, y: 18 }}
                  whileInView={{ opacity: 1, y: 0 }}
                  viewport={{ once: true, amount: 0.2 }}
                  transition={{ duration: 0.4, delay: idx * 0.08 }}
                  whileHover={{ y: -5 }}
                  className={`group rounded-2xl p-5 border ${st.border} bg-gradient-to-b ${st.glow} flex flex-col justify-between transition-all shadow-lg`}
                >
                  <div>
                    <div className="flex items-center justify-between gap-2 mb-4">
                      <span className={`text-[10px] font-mono font-bold px-2.5 py-1 rounded-full border ${st.badge}`}>
                        {reel.tag}
                      </span>
                      <span className="w-8 h-8 rounded-full bg-white/10 group-hover:bg-pink-500 text-white flex items-center justify-center transition-colors">
                        <Play className="w-3.5 h-3.5 fill-current ml-0.5" />
                      </span>
                    </div>

                    <h3 className="text-base font-bold text-white group-hover:text-amber-300 transition-colors leading-snug">
                      {reel.title}
                    </h3>
                    <p className="text-xs text-slate-300 mt-2 leading-relaxed">
                      {reel.hook}
                    </p>
                  </div>

                  <div className="mt-5 pt-3.5 border-t border-slate-800/80 flex items-center justify-between text-xs">
                    <span className={`font-mono font-semibold px-2.5 py-1 rounded-lg ${st.pill}`}>
                      Komen &ldquo;{reel.ctaKeyword}&rdquo;
                    </span>
                    <span className="inline-flex items-center gap-1 text-slate-300 group-hover:text-white font-semibold">
                      Tonton Reel <ExternalLink className="w-3.5 h-3.5" />
                    </span>
                  </div>
                </motion.a>
              );
            })}
          </div>
        </motion.div>

        {/* All 4 Active Public Social Channels Hub (Balanced 4-col Desktop / 2x2 Tablet / 1-col Mobile) */}
        <div className="mt-10">
          <div className="flex items-center justify-between flex-wrap gap-3 mb-5">
            <div className="flex items-center gap-2">
              <Sparkles className="w-4 h-4 text-amber-400" />
              <h3 className="text-sm sm:text-base font-bold text-white uppercase tracking-wider font-mono">
                Hub Media Sosial Resmi (Terhubung Lintas Platform)
              </h3>
            </div>
            <span className="text-xs font-mono text-slate-400">
              Instagram · Threads · Facebook · Telegram
            </span>
          </div>

          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            {SOCIAL_CHANNELS.map((ch, idx) => (
              <motion.a
                key={ch.id}
                href={ch.url}
                target="_blank"
                rel="noopener noreferrer"
                initial={{ opacity: 0, y: 14 }}
                whileInView={{ opacity: 1, y: 0 }}
                viewport={{ once: true }}
                transition={{ duration: 0.35, delay: idx * 0.05 }}
                whileHover={{ y: -4 }}
                className={`bento-card rounded-2xl p-4 flex flex-col justify-between group ${
                  ch.primary ? 'ring-1 ring-pink-500/40' : ''
                }`}
              >
                <div>
                  <div className="flex items-center justify-between mb-3">
                    <div
                      className={`keep-white w-10 h-10 rounded-xl bg-gradient-to-br ${ch.accentGradient} text-white flex items-center justify-center shadow-md`}
                    >
                      {renderSocialIcon(ch.id, 'w-5 h-5')}
                    </div>
                    {ch.primary ? (
                      <span className="text-[10px] font-mono font-bold px-2 py-0.5 rounded-full bg-pink-500/15 text-pink-300 border border-pink-500/30">
                        UTAMA
                      </span>
                    ) : (
                      <ExternalLink className="w-3.5 h-3.5 text-slate-500 group-hover:text-amber-400 transition-colors" />
                    )}
                  </div>
                  <h4 className="text-sm font-bold text-white group-hover:text-amber-400 transition-colors">
                    {ch.name}
                  </h4>
                  <p className="text-[11px] font-mono text-amber-400/90 mt-0.5 truncate">{ch.handle}</p>
                  <p className="text-[11px] text-slate-400 mt-2 leading-relaxed">{ch.tagline}</p>
                </div>

                <div className="mt-4 pt-2.5 border-t border-slate-800/70 flex items-center justify-between text-[11px] font-semibold text-slate-200 group-hover:text-amber-300">
                  <span>{ch.cta}</span>
                  <ArrowUpRight className="w-3.5 h-3.5" />
                </div>
              </motion.a>
            ))}
          </div>
        </div>
      </div>
    </section>
  );
};
