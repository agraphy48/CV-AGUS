import React, { useState, useEffect } from 'react';
import { Link } from 'react-router-dom';
import { FileText, Search, Menu, X, Settings, GraduationCap, LogIn, LogOut, User, Newspaper, KeyRound } from 'lucide-react';
import { Profile } from '../types';
import { API_BASE } from '../config';

interface NavbarProps {
  profile: Profile;
  onOpenCvModal: () => void;
  onOpenSearchModal: () => void;
  onToggleAdminModal: () => void;
  onOpenLoginModal: () => void;
  isAdmin: boolean;
  loggedInUser: { name: string; email: string; role: string } | null;
}

export const Navbar: React.FC<NavbarProps> = ({
  profile,
  onOpenCvModal,
  onOpenSearchModal,
  onToggleAdminModal,
  onOpenLoginModal,
  isAdmin,
  loggedInUser
}) => {
  const [activeSection, setActiveSection] = useState('hero');
  const [isScrolled, setIsScrolled] = useState(false);
  const [mobileMenuOpen, setMobileMenuOpen] = useState(false);

  useEffect(() => {
    const handleScroll = () => {
      setIsScrolled(window.scrollY > 30);

      const sections = ['hero', 'profil', 'profesional', 'pengajaran', 'penelitian', 'pkm', 'penunjang', 'berita', 'kontak'];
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

    window.addEventListener('scroll', handleScroll);
    return () => window.removeEventListener('scroll', handleScroll);
  }, []);

  const navLinks = [
    { id: 'hero', label: 'Beranda' },
    { id: 'profil', label: 'Profil' },
    { id: 'profesional', label: 'Profesional' },
    { id: 'pengajaran', label: 'Pengajaran' },
    { id: 'penelitian', label: 'Penelitian' },
    { id: 'pkm', label: 'PkM' },
    { id: 'penunjang', label: 'Penunjang' },
    { id: 'kontak', label: 'Kontak' },
  ];

  // News menu item is a routed page (not an in-page section).
  const newsLink = { id: 'berita', label: 'Kabar Edukasi', to: '/berita' };

  const scrollTo = (id: string) => {
    setMobileMenuOpen(false);
    const element = document.getElementById(id);
    if (element) {
      element.scrollIntoView({ behavior: 'smooth' });
    }
  };

  return (
    <header className={`fixed top-0 left-0 right-0 z-40 transition-all duration-300 ${
      isScrolled 
        ? 'bg-slate-950/85 backdrop-blur-md border-b border-slate-800/80 py-3 shadow-2xl shadow-slate-950/50' 
        : 'bg-transparent py-5'
    }`}>
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div className="flex items-center justify-between">
          
          {/* Logo & Brand */}
          <a 
            href="#hero" 
            onClick={(e) => { e.preventDefault(); scrollTo('hero'); }}
            className="flex items-center gap-3 group"
          >
            <div className="relative">
              <img 
                src={profile.avatarUrl} 
                alt={profile.name}
                width={40}
                height={40}
                loading="lazy"
                decoding="async"
                className="w-10 h-10 rounded-full object-cover object-top border-2 border-amber-500/60 group-hover:border-amber-400 transition-colors shadow-md shadow-amber-500/10" 
              />
              <span className="absolute bottom-0 right-0 w-3 h-3 bg-emerald-500 rounded-full border-2 border-slate-950" title="Aktif Mengajar Semester Ini"></span>
            </div>
            <div>
              <div className="flex items-center gap-1.5">
                <span className="font-bold text-slate-100 text-sm sm:text-base group-hover:text-amber-400 transition-colors tracking-tight">
                  {profile.frontDegree ? `${profile.frontDegree} ` : ''}{profile.name} <span className="text-amber-400 font-semibold">{profile.degree}</span>
                </span>
              </div>
              <p className="text-[11px] text-slate-400 font-mono tracking-tight flex items-center gap-1">
                <GraduationCap className="w-3 h-3 text-amber-500/80" />
                POLSRI • Manajemen Informatika
              </p>
            </div>
          </a>

          {/* Desktop Nav Items */}
          <nav className="hidden lg:flex items-center gap-1 bg-slate-900/80 p-1.5 rounded-full border border-slate-800/80 backdrop-blur-md shadow-inner">
            {navLinks.map((link) => {
              const isActive = activeSection === link.id;
              return (
                <button
                  key={link.id}
                  onClick={() => scrollTo(link.id)}
                  className={`px-3.5 py-1.5 rounded-full text-xs font-medium transition-all duration-200 relative ${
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
              to={newsLink.to}
              className="px-3.5 py-1.5 rounded-full text-xs font-medium transition-all duration-200 text-amber-400 font-semibold bg-amber-500/10 border border-amber-500/30 hover:bg-amber-500/20"
            >
              <span className="inline-flex items-center gap-1.5">
                <Newspaper className="w-3.5 h-3.5" /> {newsLink.label}
              </span>
            </Link>
          </nav>

          {/* Action Buttons */}
          <div className="hidden lg:flex items-center gap-2.5">
            {/* Login / User Button */}
            {loggedInUser ? (
              <div className="flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium bg-amber-500/10 text-amber-400 border border-amber-500/30">
                <User className="w-3.5 h-3.5" />
                <span className="hidden md:inline">{loggedInUser.name}</span>
              </div>
            ) : (
              <>
                <a
                  href={`${API_BASE}/login`}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium bg-slate-900/90 text-slate-300 border border-slate-800 hover:border-amber-500/50 hover:text-amber-400 transition-all"
                  title="Login ke Dashboard Admin"
                >
                  <LogIn className="w-3.5 h-3.5" />
                  <span className="hidden md:inline">Login</span>
                </a>
                <button
                  onClick={onOpenLoginModal}
                  className="p-2 rounded-lg text-slate-500 bg-slate-900/90 border border-slate-800 hover:border-amber-500/50 hover:text-amber-400 transition-all"
                  title="Login Editor Lokal (sinkron Riwayat Pekerjaan/Proyek)"
                >
                  <KeyRound className="w-3.5 h-3.5" />
                </button>
              </>
            )}

            {/* Search Palette Button */}
            <button
              onClick={onOpenSearchModal}
              className="flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-medium bg-slate-900/90 text-slate-300 border border-slate-800 hover:border-slate-700 hover:text-white transition-all shadow-sm group"
              title="Cari publikasi, mata kuliah, atau PkM (Ctrl + K)"
            >
              <Search className="w-3.5 h-3.5 text-amber-400 group-hover:scale-110 transition-transform" />
              <span className="hidden md:inline">Cari...</span>
              <kbd className="hidden md:inline-block px-1.5 py-0.5 text-[10px] font-mono text-slate-400 bg-slate-800 rounded border border-slate-700">
                Ctrl K
              </kbd>
            </button>

            {/* Admin Toggle — only visible to logged-in users */}
            {loggedInUser && (
              <button
                onClick={onToggleAdminModal}
                className={`p-2 rounded-lg text-xs transition-all border ${
                  isAdmin 
                    ? 'bg-amber-500/20 text-amber-400 border-amber-500/50 shadow-lg shadow-amber-500/20' 
                    : 'bg-slate-900 text-slate-400 border-slate-800 hover:text-white hover:border-slate-700'
                }`}
                title="Kelola Data Portfolio"
              >
                <Settings className="w-4 h-4" />
              </button>
            )}

            {/* Download CV */}
            <button
              onClick={onOpenCvModal}
              className="flex items-center gap-2 px-4 py-2 rounded-lg text-xs font-semibold bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-400 hover:to-amber-500 text-slate-950 shadow-md shadow-amber-500/20 hover:shadow-amber-500/30 transition-all transform hover:-translate-y-0.5 active:translate-y-0"
            >
              <FileText className="w-3.5 h-3.5" />
              <span>Unduh CV</span>
            </button>
          </div>

          {/* Mobile Menu Button */}
          <div className="flex lg:hidden items-center gap-2">
            <button
              onClick={onOpenSearchModal}
              className="p-2 text-slate-300 hover:text-white bg-slate-900 rounded-lg border border-slate-800"
            >
              <Search className="w-4 h-4 text-amber-400" />
            </button>
            <button
              onClick={() => setMobileMenuOpen(!mobileMenuOpen)}
              className="p-2 text-slate-300 hover:text-white bg-slate-900 rounded-lg border border-slate-800"
            >
              {mobileMenuOpen ? <X className="w-5 h-5" /> : <Menu className="w-5 h-5" />}
            </button>
          </div>

        </div>
      </div>

      {/* Mobile Drawer Navigation */}
      {mobileMenuOpen && (
        <div className="lg:hidden bg-slate-950/95 border-b border-slate-800 px-4 py-4 backdrop-blur-xl animate-in slide-in-from-top duration-200">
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
              className="flex items-center gap-2 text-left px-4 py-2.5 rounded-lg text-sm font-medium text-amber-400 font-semibold bg-amber-500/10 border-l-4 border-amber-400"
            >
              <Newspaper className="w-4 h-4" /> Kabar Edukasi
            </Link>
          </div>

          <div className="flex flex-col gap-2 pt-3 border-t border-slate-800">
            {loggedInUser ? (
              <div className="w-full flex items-center justify-center gap-2 py-2 rounded-lg text-xs text-amber-400 bg-amber-500/10 border border-amber-500/30">
                <User className="w-4 h-4" />
                <span>{loggedInUser.name}</span>
              </div>
            ) : (
              <>
                <a
                  href={`${API_BASE}/login`}
                  target="_blank"
                  rel="noopener noreferrer"
                  onClick={() => setMobileMenuOpen(false)}
                  className="w-full flex items-center justify-center gap-2 py-2 rounded-lg text-xs text-slate-300 bg-slate-900 border border-slate-800 hover:border-amber-500/50 hover:text-amber-400 transition-all"
                >
                  <LogIn className="w-4 h-4" />
                  <span>Login Dashboard Admin</span>
                </a>
                <button
                  onClick={() => { setMobileMenuOpen(false); onOpenLoginModal(); }}
                  className="w-full flex items-center justify-center gap-2 py-2 rounded-lg text-[11px] text-slate-500 bg-slate-900/60 border border-slate-800"
                >
                  <KeyRound className="w-3.5 h-3.5" />
                  <span>Login Editor Lokal (sinkron data)</span>
                </button>
              </>
            )}

            <button
              onClick={() => { setMobileMenuOpen(false); onOpenCvModal(); }}
              className="w-full flex items-center justify-center gap-2 py-2.5 rounded-lg text-xs font-semibold bg-amber-500 text-slate-950"
            >
              <FileText className="w-4 h-4" />
              <span>Unduh Curriculum Vitae (CV)</span>
            </button>

            {loggedInUser && (
              <button
                onClick={() => { setMobileMenuOpen(false); onToggleAdminModal(); }}
                className="w-full flex items-center justify-center gap-2 py-2 rounded-lg text-xs text-slate-300 bg-slate-900 border border-slate-800"
              >
                <Settings className="w-4 h-4 text-amber-400" />
                <span>{isAdmin ? 'Mode Editor Aktif' : 'Kelola Data Portfolio'}</span>
              </button>
            )}
          </div>
        </div>
      )}
    </header>
  );
};
