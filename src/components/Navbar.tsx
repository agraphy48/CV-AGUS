import React, { useState, useEffect } from 'react';
import { Link } from 'react-router-dom';
import {
  FileText,
  Search,
  Menu,
  X,
  Settings,
  GraduationCap,
  LogIn,
  User,
  Newspaper,
  KeyRound,
  Sun,
  Moon,
  Instagram,
} from 'lucide-react';
import { Profile } from '../types';
import { API_BASE } from '../config';
import { INSTAGRAM_URL } from '../data/socialLinks';

interface NavbarProps {
  profile: Profile;
  theme: 'dark' | 'light';
  onToggleTheme: () => void;
  onOpenCvModal: () => void;
  onOpenSearchModal: () => void;
  onToggleAdminModal: () => void;
  onOpenLoginModal: () => void;
  isAdmin: boolean;
  loggedInUser: { name: string; email: string; role: string } | null;
}

export const Navbar: React.FC<NavbarProps> = ({
  profile,
  theme,
  onToggleTheme,
  onOpenCvModal,
  onOpenSearchModal,
  onToggleAdminModal,
  onOpenLoginModal,
  isAdmin,
  loggedInUser,
}) => {
  const [activeSection, setActiveSection] = useState('hero');
  const [isScrolled, setIsScrolled] = useState(false);
  const [mobileMenuOpen, setMobileMenuOpen] = useState(false);

  const fullFront = profile.frontDegree || 'Ir.';
  const fullDegree = profile.degree?.includes('S.Kom.') ? profile.degree : 'S.Kom., M.Kom.';

  useEffect(() => {
    const handleScroll = () => {
      setIsScrolled(window.scrollY > 30);

      const sections = [
        'hero',
        'profil',
        'profesional',
        'instagram-hub',
        'pengajaran',
        'penelitian',
        'pkm',
        'penunjang',
        'kontak',
      ];
      const scrollPosition = window.scrollY + 200;

      for (const section of sections) {
        const el = document.getElementById(section);
        if (el) {
          const top = el.offsetTop;
          const height = el.offsetHeight;
          if (scrollPosition >= top && scrollPosition < top + height) {
            setActiveSection(section);
            break;
          }
        }
      }
    };

    window.addEventListener('scroll', handleScroll, { passive: true });
    return () => window.removeEventListener('scroll', handleScroll);
  }, []);

  const navLinks = [
    { id: 'hero', label: 'Beranda' },
    { id: 'profil', label: 'Keahlian' },
    { id: 'profesional', label: 'Proyek' },
    { id: 'instagram-hub', label: 'IG & Sosmed' },
    { id: 'pengajaran', label: 'Pengajaran' },
    { id: 'penelitian', label: 'Riset' },
    { id: 'kontak', label: 'Kontak' },
  ];

  const scrollTo = (id: string) => {
    setMobileMenuOpen(false);
    const element = document.getElementById(id);
    if (element) {
      element.scrollIntoView({ behavior: 'smooth' });
    }
  };

  return (
    <header
      className={`fixed top-0 left-0 right-0 z-40 transition-all duration-300 ${
        isScrolled
          ? 'bg-slate-950/85 backdrop-blur-md border-b border-slate-800/80 py-3 shadow-2xl shadow-slate-950/40'
          : 'bg-transparent py-4'
      }`}
    >
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div className="flex items-center justify-between gap-2">
          {/* Logo & Brand */}
          <a
            href="#hero"
            onClick={(e) => {
              e.preventDefault();
              scrollTo('hero');
            }}
            className="flex items-center gap-2.5 sm:gap-3 group min-w-0 max-w-[calc(100vw-9.5rem)] lg:max-w-[260px] xl:max-w-none"
          >
            <div className="relative shrink-0">
              <img
                src={profile.avatarUrl}
                alt={profile.name}
                width={40}
                height={40}
                loading="lazy"
                decoding="async"
                className="w-10 h-10 rounded-full object-cover object-top border-2 border-amber-500/60 group-hover:border-amber-400 transition-colors shadow-md"
              />
              <span
                className="absolute bottom-0 right-0 w-3 h-3 bg-emerald-500 rounded-full border-2 border-slate-950"
                title="Aktif · POLSRI & Kedukan Aksara"
              />
            </div>
            <div className="min-w-0">
              <div className="flex items-center gap-1 truncate">
                <span className="font-bold text-slate-100 text-xs sm:text-sm group-hover:text-amber-400 transition-colors tracking-tight truncate">
                  {fullFront} {profile.name},{' '}
                  <span className="text-amber-400 font-semibold">{fullDegree}</span>
                </span>
              </div>
              <p className="text-[10px] text-slate-400 font-mono tracking-tight flex items-center gap-1 truncate">
                <GraduationCap className="w-3 h-3 text-amber-500/80 shrink-0" />
                POLSRI • AI, Cybersecurity & Audit TI
              </p>
            </div>
          </a>

          {/* Desktop Nav Items (visible cleanly from lg:1024px+ so zero missing nav gap!) */}
          <nav className="hidden lg:flex items-center gap-0.5 xl:gap-1 bg-slate-900/80 p-1 xl:p-1.5 rounded-full border border-slate-800/80 backdrop-blur-md shrink-0">
            {navLinks.map((link) => {
              const isActive = activeSection === link.id;
              return (
                <button
                  key={link.id}
                  onClick={() => scrollTo(link.id)}
                  className={`px-2.5 xl:px-3 py-1.5 rounded-full text-[11px] xl:text-xs font-medium transition-all duration-200 whitespace-nowrap ${
                    isActive
                      ? 'text-amber-400 font-semibold bg-amber-500/10 border border-amber-500/30'
                      : 'text-slate-300 hover:text-white hover:bg-slate-800/50'
                  }`}
                >
                  {link.label}
                </button>
              );
            })}
            <Link
              to="/berita"
              className="px-2.5 xl:px-3 py-1.5 rounded-full text-[11px] xl:text-xs font-semibold text-amber-400 bg-amber-500/10 border border-amber-500/30 hover:bg-amber-500/20 transition-all inline-flex items-center gap-1 whitespace-nowrap"
            >
              <Newspaper className="w-3.5 h-3.5" /> Berita
            </Link>
          </nav>

          {/* Action Buttons */}
          <div className="hidden lg:flex items-center gap-2">
            {/* Dark / Light Theme Toggle */}
            <button
              onClick={onToggleTheme}
              aria-label="Ubah mode terang atau gelap"
              title={theme === 'dark' ? 'Beralih ke Mode Terang' : 'Beralih ke Mode Gelap'}
              className="p-2 rounded-lg bg-slate-900/90 text-amber-400 border border-slate-800 hover:border-amber-500/50 transition-all"
            >
              {theme === 'dark' ? <Sun className="w-4 h-4" /> : <Moon className="w-4 h-4" />}
            </button>

            {/* Quick Search */}
            <button
              onClick={onOpenSearchModal}
              className="p-2 rounded-lg bg-slate-900/90 text-slate-300 border border-slate-800 hover:border-slate-700 hover:text-white transition-all"
              title="Cari publikasi, mata kuliah, atau PkM (Ctrl + K)"
            >
              <Search className="w-4 h-4 text-amber-400" />
            </button>

            {/* Primary Instagram Funnel Button in Sticky Header */}
            <a
              href={INSTAGRAM_URL}
              target="_blank"
              rel="noopener noreferrer"
              className="keep-white inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs font-bold bg-gradient-to-r from-pink-500 via-rose-500 to-amber-500 text-white shadow-md shadow-pink-500/20 hover:opacity-95 transition-all"
              title="Ikuti @agraphies di Instagram"
            >
              <Instagram className="w-3.5 h-3.5" />
              <span>@agraphies</span>
            </a>

            {/* Unduh CV */}
            <button
              onClick={onOpenCvModal}
              className="flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs font-semibold bg-amber-500 hover:bg-amber-400 text-slate-950 shadow-md transition-all"
            >
              <FileText className="w-3.5 h-3.5" />
              <span>CV</span>
            </button>

            {/* Login / Admin Controls */}
            {loggedInUser ? (
              <div className="flex items-center gap-1.5">
                <div className="flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-xs font-medium bg-amber-500/10 text-amber-400 border border-amber-500/30">
                  <User className="w-3.5 h-3.5" />
                </div>
                <button
                  onClick={onToggleAdminModal}
                  className={`p-2 rounded-lg text-xs transition-all border ${
                    isAdmin
                      ? 'bg-amber-500/20 text-amber-400 border-amber-500/50'
                      : 'bg-slate-900 text-slate-400 border-slate-800 hover:text-white'
                  }`}
                  title="Kelola Data Portfolio"
                >
                  <Settings className="w-4 h-4" />
                </button>
              </div>
            ) : (
              <div className="flex items-center gap-1.5">
                <a
                  href={`${API_BASE}/login`}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="p-2 rounded-lg bg-slate-900/90 text-slate-300 border border-slate-800 hover:border-amber-500/50 hover:text-amber-400 transition-all"
                  title="Login Dashboard Admin"
                >
                  <LogIn className="w-4 h-4" />
                </a>
                <button
                  onClick={onOpenLoginModal}
                  className="p-2 rounded-lg text-slate-500 bg-slate-900/90 border border-slate-800 hover:border-amber-500/50 hover:text-amber-400 transition-all"
                  title="Login Editor Lokal"
                >
                  <KeyRound className="w-3.5 h-3.5" />
                </button>
              </div>
            )}
          </div>

          {/* Mobile Controls */}
          <div className="flex lg:hidden items-center gap-1.5">
            <button
              onClick={onToggleTheme}
              aria-label="Toggle tema"
              className="p-2 text-amber-400 bg-slate-900 rounded-lg border border-slate-800"
            >
              {theme === 'dark' ? <Sun className="w-4 h-4" /> : <Moon className="w-4 h-4" />}
            </button>
            <a
              href={INSTAGRAM_URL}
              target="_blank"
              rel="noopener noreferrer"
              aria-label="Instagram @agraphies"
              className="keep-white p-2 rounded-lg bg-gradient-to-r from-pink-500 to-amber-500 text-white"
            >
              <Instagram className="w-4 h-4" />
            </a>
            <button
              onClick={() => setMobileMenuOpen(!mobileMenuOpen)}
              aria-label="Menu navigasi"
              className="p-2 text-slate-300 hover:text-white bg-slate-900 rounded-lg border border-slate-800"
            >
              {mobileMenuOpen ? <X className="w-5 h-5" /> : <Menu className="w-5 h-5" />}
            </button>
          </div>
        </div>
      </div>

      {/* Mobile & Tablet Drawer Navigation (<1024px) */}
      {mobileMenuOpen && (
        <div className="lg:hidden bg-slate-950/95 border-b border-slate-800 px-4 py-4 backdrop-blur-xl max-h-[calc(100vh-4.5rem)] overflow-y-auto shadow-2xl">
          <div className="flex flex-col gap-1.5 mb-4">
            {navLinks.map((link) => (
              <button
                key={link.id}
                onClick={() => scrollTo(link.id)}
                className={`text-left px-4 py-2.5 rounded-lg text-sm font-medium transition-colors ${
                  activeSection === link.id
                    ? 'bg-amber-500/15 text-amber-400 font-semibold border-l-4 border-amber-400'
                    : 'text-slate-300 hover:bg-slate-900'
                }`}
              >
                {link.label}
              </button>
            ))}
            <Link
              to="/berita"
              onClick={() => setMobileMenuOpen(false)}
              className="flex items-center gap-2 text-left px-4 py-2.5 rounded-lg text-sm font-semibold text-amber-400 bg-amber-500/10 border-l-4 border-amber-400"
            >
              <Newspaper className="w-4 h-4" /> Kabar Edukasi
            </Link>
          </div>

          <div className="flex flex-col gap-2 pt-3 border-t border-slate-800">
            <a
              href={INSTAGRAM_URL}
              target="_blank"
              rel="noopener noreferrer"
              className="keep-white w-full flex items-center justify-center gap-2 py-2.5 rounded-lg text-xs font-bold bg-gradient-to-r from-pink-500 via-rose-500 to-amber-500 text-white"
            >
              <Instagram className="w-4 h-4" />
              <span>Ikuti @agraphies di Instagram</span>
            </a>

            <button
              onClick={() => {
                setMobileMenuOpen(false);
                onOpenCvModal();
              }}
              className="w-full flex items-center justify-center gap-2 py-2.5 rounded-lg text-xs font-semibold bg-amber-500 text-slate-950"
            >
              <FileText className="w-4 h-4" />
              <span>Unduh Curriculum Vitae (CV)</span>
            </button>

            <button
              onClick={() => {
                setMobileMenuOpen(false);
                onOpenSearchModal();
              }}
              className="w-full flex items-center justify-center gap-2 py-2 rounded-lg text-xs text-slate-300 bg-slate-900 border border-slate-800"
            >
              <Search className="w-4 h-4 text-amber-400" />
              <span>Cari Konten & Publikasi</span>
            </button>
          </div>
        </div>
      )}
    </header>
  );
};
