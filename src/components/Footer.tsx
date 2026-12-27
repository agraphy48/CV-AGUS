import React from 'react';
import {
  ArrowUp,
  Instagram,
  AtSign,
  Share2,
  MessageCircle,
  Send,
  ShieldCheck,
} from 'lucide-react';
import { Profile } from '../types';
import { SOCIAL_CHANNELS, INSTAGRAM_URL } from '../data/socialLinks';

interface FooterProps {
  profile: Profile;
}

export const Footer: React.FC<FooterProps> = ({ profile }) => {
  const fullFront = profile.frontDegree || 'Ir.';
  const fullDegree = profile.degree?.includes('S.Kom.') ? profile.degree : 'S.Kom., M.Kom.';

  const scrollToTop = () => {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  };

  return (
    <footer className="bg-slate-950 border-t border-slate-800 text-slate-400 py-12 relative z-10 text-xs">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div className="grid grid-cols-1 md:grid-cols-12 gap-8 pb-10 border-b border-slate-800/80">
          {/* Brand & Institution Info (Span 5) */}
          <div className="md:col-span-5 space-y-3">
            <div className="flex items-center gap-3">
              <img
                src={profile.avatarUrl}
                alt={profile.name}
                className="w-11 h-11 rounded-full object-cover object-top border border-amber-500/60"
              />
              <div>
                <span className="font-bold text-white text-base block">
                  {fullFront} {profile.name}, {fullDegree}
                </span>
                <span className="text-amber-400 font-mono text-xs">
                  Dosen MI POLSRI · AI Architect · Asesor BNSP Audit TI
                </span>
              </div>
            </div>

            <p className="text-slate-400 text-xs leading-relaxed max-w-sm">
              Portofolio resmi akademik, riset Artificial Intelligence & Multi-Agent, Cybersecurity & Audit TI (BNSP), serta pengembangan sistem informasi — Politeknik Negeri Sriwijaya & Kedukan Aksara.
            </p>

            <div className="pt-1 text-[11px] font-mono text-slate-500 space-y-1">
              <p>NIDN: {profile.nidn} | NIP: {profile.nip}</p>
              <p className="inline-flex items-center gap-1 text-emerald-400">
                <ShieldCheck className="w-3.5 h-3.5" /> Protected by OWASP Security Headers & TLS
              </p>
            </div>
          </div>

          {/* Navigation Links (Span 3) */}
          <div className="md:col-span-3 space-y-3">
            <h4 className="font-bold text-white font-mono uppercase tracking-wider text-xs">
              Navigasi Cepat
            </h4>
            <ul className="space-y-2">
              <li><a href="#hero" className="hover:text-amber-400 transition-colors">Beranda Utama</a></li>
              <li><a href="#profil" className="hover:text-amber-400 transition-colors">Keahlian & Profil</a></li>
              <li><a href="#profesional" className="hover:text-amber-400 transition-colors">Proyek Unggulan</a></li>
              <li><a href="#instagram-hub" className="hover:text-pink-400 transition-colors font-semibold text-pink-300">Instagram & Hub Sosmed</a></li>
              <li><a href="#pengajaran" className="hover:text-amber-400 transition-colors">Pengajaran & RPS</a></li>
              <li><a href="#penelitian" className="hover:text-amber-400 transition-colors">Publikasi Riset & HKI</a></li>
              <li><a href="#kontak" className="hover:text-amber-400 transition-colors">Kontak & Konsultasi</a></li>
            </ul>
          </div>

          {/* Social Channels & Instagram Priority CTA (Span 4) */}
          <div className="md:col-span-4 space-y-3">
            <h4 className="font-bold text-white font-mono uppercase tracking-wider text-xs">
              Terhubung di Media Sosial
            </h4>
            <div className="flex flex-wrap gap-2">
              {SOCIAL_CHANNELS.map((ch) => (
                <a
                  key={ch.id}
                  href={ch.url}
                  target="_blank"
                  rel="noopener noreferrer"
                  className={`inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold border transition-all ${
                    ch.primary
                      ? 'keep-white bg-gradient-to-r from-pink-500 to-amber-500 text-white border-transparent shadow-md'
                      : 'bg-slate-900 hover:bg-slate-800 text-slate-200 border-slate-800 hover:border-amber-500/40'
                  }`}
                >
                  {ch.id === 'instagram' && <Instagram className="w-3.5 h-3.5" />}
                  {ch.id === 'threads' && <AtSign className="w-3.5 h-3.5" />}
                  {ch.id === 'facebook' && <Share2 className="w-3.5 h-3.5" />}
                  {ch.id === 'whatsapp' && <MessageCircle className="w-3.5 h-3.5" />}
                  {ch.id === 'telegram' && <Send className="w-3.5 h-3.5" />}
                  <span>{ch.name}</span>
                </a>
              ))}
            </div>

            <a
              href={INSTAGRAM_URL}
              target="_blank"
              rel="noopener noreferrer"
              className="mt-2 p-3 rounded-xl bg-slate-900 border border-pink-500/30 hover:border-pink-400 block transition-colors"
            >
              <span className="font-bold text-white block">Instagram Utama: @agraphies</span>
              <span className="text-slate-400 text-[11px]">
                Dapatkan Reels AI, Cybersecurity & Prompt Gratis langsung ke DM Anda →
              </span>
            </a>
          </div>
        </div>

        {/* Bottom Bar */}
        <div className="pt-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-slate-500 text-[11px] font-mono">
          <p>
            © {new Date().getFullYear()} {fullFront} {profile.name}, {fullDegree} · Politeknik Negeri Sriwijaya (POLSRI).
          </p>

          <button
            onClick={scrollToTop}
            className="flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-900 text-slate-300 hover:text-white border border-slate-800 transition-colors"
          >
            <span>Kembali Ke Atas</span>
            <ArrowUp className="w-3.5 h-3.5" />
          </button>
        </div>
      </div>
    </footer>
  );
};
