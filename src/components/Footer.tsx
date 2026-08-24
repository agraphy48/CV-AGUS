import React from 'react';
import { GraduationCap, ArrowUp, Mail, Building2, BookOpen } from 'lucide-react';
import { Profile } from '../types';

interface FooterProps {
  profile: Profile;
}

export const Footer: React.FC<FooterProps> = ({ profile }) => {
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
                className="w-10 h-10 rounded-full object-cover object-top border border-amber-500/60"
              />
              <div>
                <span className="font-bold text-white text-base block">{profile.frontDegree ? `${profile.frontDegree} ` : ''}{profile.name} {profile.degree}</span>
                <span className="text-amber-400 font-mono text-xs">{profile.title}</span>
              </div>
            </div>

            <p className="text-slate-400 text-xs leading-relaxed max-w-sm">
              Portofolio resmi Tridharma Perguruan Tinggi Jurusan Manajemen Informatika, Politeknik Negeri Sriwijaya (Polsri) Palembang.
            </p>

            <div className="pt-1 text-[11px] font-mono text-slate-500 space-y-1">
              <p>NIDN: {profile.nidn} | NIP: {profile.nip}</p>
              <p>Jabatan: {profile.functionalRank} ({profile.employmentStatus})</p>
            </div>
          </div>

          {/* Navigation Links (Span 3) */}
          <div className="md:col-span-3 space-y-3">
            <h4 className="font-bold text-white font-mono uppercase tracking-wider text-xs">Navigasi Halaman</h4>
            <ul className="space-y-2">
              <li><a href="#hero" className="hover:text-amber-400 transition-colors">Beranda Utama</a></li>
              <li><a href="#profil" className="hover:text-amber-400 transition-colors">Profil Akademik</a></li>
              <li><a href="#pengajaran" className="hover:text-amber-400 transition-colors">Pengajaran & RPS</a></li>
              <li><a href="#penelitian" className="hover:text-amber-400 transition-colors">Publikasi Riset & HKI</a></li>
              <li><a href="#pkm" className="hover:text-amber-400 transition-colors">Pengabdian Masyarakat</a></li>
              <li><a href="#penunjang" className="hover:text-amber-400 transition-colors">Sertifikasi & Prestasi</a></li>
              <li><a href="#kontak" className="hover:text-amber-400 transition-colors">Kontak & Layanan</a></li>
            </ul>
          </div>

          {/* Academic Portals (Span 4) */}
          <div className="md:col-span-4 space-y-3">
            <h4 className="font-bold text-white font-mono uppercase tracking-wider text-xs">Indeksasi Akademik Resmi</h4>
            <div className="space-y-2">
              <a
                href={profile.profiles.googleScholar}
                target="_blank"
                rel="noopener noreferrer"
                className="p-2.5 rounded-xl bg-slate-900 border border-slate-800 hover:border-amber-500/40 block transition-colors"
              >
                <span className="font-bold text-white block">Google Scholar</span>
                <span className="text-slate-400 text-[11px]">Citasi: {profile.scholarStats.citations} • h-index: {profile.scholarStats.hIndex}</span>
              </a>

              <a
                href={profile.profiles.sinta}
                target="_blank"
                rel="noopener noreferrer"
                className="p-2.5 rounded-xl bg-slate-900 border border-slate-800 hover:border-amber-500/40 block transition-colors"
              >
                <span className="font-bold text-white block">SINTA Kemendikbudristek</span>
                <span className="text-slate-400 text-[11px]">ID: 6712390 • Score: {profile.scholarStats.sintaScore3Yr}</span>
              </a>
            </div>
          </div>

        </div>

        {/* Bottom Bar */}
        <div className="pt-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-slate-500 text-[11px] font-mono">
          <p>© {new Date().getFullYear()} {profile.frontDegree ? `${profile.frontDegree} ` : ''}{profile.name} {profile.degree}. Politeknik Negeri Sriwijaya (POLSRI).</p>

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
