import React, { useState, useEffect } from 'react';
import { Link } from 'react-router-dom';
import { motion } from 'motion/react';
import {
  Instagram,
  AtSign,
  Share2,
  Send,
  ArrowLeft,
  ArrowUpRight,
  BookOpen,
  ShieldCheck,
  Mic,
  Gift,
  Copy,
  Check,
  Sparkles,
  Mail,
  Sun,
  Moon,
  Globe,
  CheckCircle2,
  Flame,
} from 'lucide-react';
import { SOCIAL_CHANNELS, INSTAGRAM_URL } from '../data/socialLinks';

interface DigitalProduct {
  id: string;
  category: string;
  tag: string;
  title: string;
  description: string;
  price: string;
  originalPrice: string;
}

interface FreePrompt {
  id: string;
  tag: string;
  title: string;
  content: string;
}

const FEATURED_BUNDLE = {
  badge: 'PALING LARIS · HEMAT 33%',
  title: 'All-in-One Bundle: 3 E-Book Premium + 50+ Prompt Siap Pakai',
  subtitle:
    'Agentic AI + Cybersecurity Enterprise + Digital Marketing AI + Koleksi Prompt Riset Scopus/SINTA & Industri',
  originalPrice: 'Rp 147.000',
  price: 'Rp 99.000',
  highlights: [
    '3 E-Book PDF Lengkap (Agentic AI, Cybersecurity Enterprise, Digital Marketing AI)',
    '50+ Prompt Teruji (Riset Jurnal, Coding, Audit Keamanan, Kesehatan Digital)',
    'Pembaruan berkala & konsultasi singkat melalui DM Instagram / Email',
  ],
};

const PRODUCTS: DigitalProduct[] = [
  {
    id: 'ebook-agentic-ai',
    category: 'E-Book PDF',
    tag: 'AI & AUTOMASI',
    title: 'Panduan Komprehensif Agentic AI',
    description:
      'Rancang AI Agent otonom lokal & hybrid: arsitektur tool-use, MCP, RAG anti-halusinasi, hingga orkestrasi multi-agen siap produksi.',
    price: 'Rp 49.000',
    originalPrice: 'Rp 79.000',
  },
  {
    id: 'ebook-cybersecurity',
    category: 'E-Book PDF',
    tag: 'CYBERSECURITY',
    title: 'Panduan Lengkap Cybersecurity Enterprise',
    description:
      'Standar pertahanan siber mendalam: OWASP Top 10, Zero-Trust, penetration testing legal, hardening server Linux/Web, & anti-ransomware.',
    price: 'Rp 49.000',
    originalPrice: 'Rp 79.000',
  },
  {
    id: 'ebook-digital-marketing-ai',
    category: 'E-Book PDF',
    tag: 'AI MARKETING',
    title: 'Panduan Digital Marketing Berbasis AI',
    description:
      'Strategi pertumbuhan organik Reels/Threads, SEO modern, copywriting konversi, dan sistem otomatisasi Comment-to-DM berbasis AI.',
    price: 'Rp 49.000',
    originalPrice: 'Rp 79.000',
  },
];

const FREE_PROMPTS: FreePrompt[] = [
  {
    id: 'free-ai-agent',
    tag: 'AI AGENT',
    title: 'Prompt Arsitek AI Agent Anti-Halusinasi',
    content:
      'Bertindaklah sebagai AI Systems Architect. Bantu saya merancang AI Agent untuk [TUGAS ANDA]: (1) definisikan peran & batasan keamanan; (2) pecah alur kerja menjadi 4 langkah terukur; (3) tentukan format output terstruktur dan checklist verifikasi fakta sebelum jawaban diberikan.',
  },
  {
    id: 'free-cyber-audit',
    tag: 'CYBERSECURITY',
    title: 'Prompt Audit Keamanan Kode & Server (OWASP)',
    content:
      'Bertindaklah sebagai Senior AppSec Auditor. Audit kode/konfigurasi berikut berdasarkan OWASP Top 10: (1) temukan celah autentikasi, IDOR, SQLi/XSS, dan kebocoran secret; (2) beri tingkat risiko; (3) tuliskan patch kode siap pakai dan langkah hardening tanpa downtime.',
  },
  {
    id: 'free-kesmas-fhir',
    tag: 'DIGITAL HEALTH',
    title: 'Prompt Integrasi RME HL7 FHIR & Keamanan UU PDP',
    content:
      'Rancang pemetaan data kunjungan pasien (Patient, Encounter, Condition ICD-10, Observation LOINC) ke HL7 FHIR R4 Bundle lengkap dengan skema retry queue, enkripsi data kesehatan sesuai UU PDP, dan audit trail anti-manipulasi.',
  },
  {
    id: 'free-jurnal-3pass',
    tag: 'RISET & JURNAL',
    title: 'Prompt Bedah Jurnal Ilmiah 3-Pass',
    content:
      'Bedah teks jurnal berikut dalam 3 tahap: (1) masalah inti, celah riset, & kontribusi utama; (2) metodologi, dataset, rumus kunci, & metrik evaluasi lengkap dengan nomor halaman/seksi; (3) keterbatasan studi dan ide riset lanjutan. Jangan mengarang angka atau sitasi.',
  },
];

const SERVICES = [
  {
    id: 'service-journal',
    icon: BookOpen,
    title: 'Mentoring Jurnal Scopus / SINTA & Riset AI',
    description:
      'Pendampingan terstruktur SLR PRISMA 2020, metodologi Explainable AI, validasi rujukan anti-halusinasi, dan kesiapan publikasi.',
  },
  {
    id: 'service-audit',
    icon: ShieldCheck,
    title: 'Audit TI (BNSP), Pentest Web & Setup AI-Server Lokal',
    description:
      'Audit tata kelola TI, pentest terotorisasi berbasis OWASP ASVS, hardening server, & pembangunan ekosistem AI-Server privat.',
  },
  {
    id: 'service-speaker',
    icon: Mic,
    title: 'Undangan Pembicara & Workshop Kampus / Instansi',
    description:
      'Pelatihan praktis Agentic AI, Cybersecurity, Full-Stack Web Engineering, dan Digital Marketing berbasis AI.',
  },
];

export const BioStorePage: React.FC = () => {
  const [copiedId, setCopiedId] = useState<string | null>(null);
  const [expandedPrompt, setExpandedPrompt] = useState<string | null>(FREE_PROMPTS[0].id);
  const [theme, setTheme] = useState<'dark' | 'light'>(() => {
    const saved = localStorage.getItem('agus_theme');
    return saved === 'light' ? 'light' : 'dark';
  });

  useEffect(() => {
    document.documentElement.classList.toggle('theme-light', theme === 'light');
    localStorage.setItem('agus_theme', theme);
    document.title = 'Link Bio, Brankas Prompt Gratis & E-Book — Ir. Agus Setiawan, S.Kom., M.Kom.';
    window.scrollTo({ top: 0 });
  }, [theme]);

  const handleCopy = async (id: string, text: string) => {
    try {
      await navigator.clipboard.writeText(text);
      setCopiedId(id);
      setTimeout(() => setCopiedId(null), 2000);
    } catch {
      // Fallback
    }
  };

  const buildOrderMailto = (productTitle: string, price: string) => {
    const subject = encodeURIComponent(`[Order E-Book] ${productTitle}`);
    const body = encodeURIComponent(
      `Halo Pak Agus,\n\nSaya tertarik memesan:\nProduk: ${productTitle}\nHarga: ${price}\n\nMohon informasi langkah pembayaran dan akses unduhannya. Terima kasih!`
    );
    return `mailto:agus48@polsri.ac.id?subject=${subject}&body=${body}`;
  };

  return (
    <div className="theme-root min-h-screen overflow-x-clip bg-slate-950 text-slate-100 font-sans selection:bg-amber-500 selection:text-slate-950 transition-colors duration-300">
      {/* Subtle Ambient Glow */}
      <div
        aria-hidden="true"
        className="pointer-events-none fixed inset-x-0 top-0 mx-auto w-[min(780px,96vw)] h-[320px] rounded-full bg-gradient-to-r from-blue-600/15 via-pink-500/15 to-amber-500/15 blur-3xl"
      />

      {/* Sticky Top Bar */}
      <header className="sticky top-0 z-30 border-b border-slate-800/80 bg-slate-950/85 backdrop-blur-md">
        <div className="max-w-3xl mx-auto px-4 h-14 flex items-center justify-between gap-2">
          <Link
            to="/"
            className="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-300 hover:text-amber-400 transition-colors"
          >
            <ArrowLeft className="w-4 h-4" />
            <span>Portofolio Utama</span>
          </Link>

          <div className="flex items-center gap-2">
            <span className="hidden sm:inline-block text-[11px] font-mono text-slate-400">
              agus.portal-egn.com/bio
            </span>
            <button
              onClick={() => setTheme((prev) => (prev === 'dark' ? 'light' : 'dark'))}
              aria-label="Ubah tema"
              className="p-2 rounded-lg bg-slate-900 text-amber-400 border border-slate-800 hover:border-amber-500/50 transition-all"
            >
              {theme === 'dark' ? <Sun className="w-4 h-4" /> : <Moon className="w-4 h-4" />}
            </button>
          </div>
        </div>
      </header>

      <main className="max-w-3xl mx-auto px-4 py-8 sm:py-12 relative z-10 space-y-8">
        {/* 1. Profile Hero Card */}
        <motion.section
          initial={{ opacity: 0, y: 16 }}
          animate={{ opacity: 1, y: 0 }}
          transition={{ duration: 0.45 }}
          className="text-center space-y-4"
        >
          <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full text-[11px] font-mono font-semibold bg-amber-500/10 text-amber-400 border border-amber-500/30">
            <Sparkles className="w-3.5 h-3.5" />
            <span>OFFICIAL LINK BIO & DIGITAL VAULT</span>
          </div>

          <h1 className="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">
            Ir. Agus Setiawan, <span className="text-amber-400">S.Kom., M.Kom.</span>
          </h1>
          <p className="text-xs sm:text-sm text-slate-300 max-w-xl mx-auto leading-relaxed">
            Dosen D4 Manajemen Informatika POLSRI · Asesor Kompetensi BNSP (Audit TI) · AI & Multi-Agent Architect · Cybersecurity Auditor
          </p>

          {/* Primary Action Buttons (Instagram + Portfolio) */}
          <div className="flex flex-col sm:flex-row items-stretch sm:items-center justify-center gap-2.5 pt-1">
            <a
              href={INSTAGRAM_URL}
              target="_blank"
              rel="noopener noreferrer"
              className="keep-white inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl text-xs sm:text-sm font-bold bg-gradient-to-r from-pink-500 via-rose-500 to-amber-500 text-white shadow-lg shadow-pink-500/25 hover:opacity-95 transition-all"
            >
              <Instagram className="w-4 h-4 shrink-0" />
              <span>Ikuti @agraphies di Instagram</span>
              <ArrowUpRight className="w-4 h-4 shrink-0" />
            </a>
            <Link
              to="/"
              className="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl text-xs sm:text-sm font-semibold bg-slate-900 hover:bg-slate-800 text-slate-200 border border-slate-800 hover:border-amber-500/40 transition-all"
            >
              <Globe className="w-4 h-4 text-amber-400 shrink-0" />
              <span>Buka Website Portofolio</span>
            </Link>
          </div>

          {/* 4 Active Public Social Links */}
          <div className="grid grid-cols-2 sm:grid-cols-4 gap-2.5 pt-2">
            {SOCIAL_CHANNELS.map((ch) => (
              <a
                key={ch.id}
                href={ch.url}
                target="_blank"
                rel="noopener noreferrer"
                className={`bento-card rounded-xl p-3 flex items-center justify-center gap-2 text-xs font-semibold transition-all ${
                  ch.primary ? 'border-pink-500/40 text-pink-300' : 'text-slate-200 hover:text-amber-300'
                }`}
              >
                {ch.id === 'instagram' && <Instagram className="w-4 h-4 shrink-0" />}
                {ch.id === 'threads' && <AtSign className="w-4 h-4 shrink-0" />}
                {ch.id === 'facebook' && <Share2 className="w-4 h-4 shrink-0" />}
                {ch.id === 'telegram' && <Send className="w-4 h-4 shrink-0" />}
                <span>{ch.name}</span>
              </a>
            ))}
          </div>
        </motion.section>

        {/* 2. Brankas Prompt Gratis (1-Click Copy) */}
        <section id="prompt-gratis" className="space-y-4">
          <div className="flex items-center justify-between flex-wrap gap-2">
            <h2 className="text-base sm:text-lg font-extrabold text-white flex items-center gap-2">
              <Gift className="w-5 h-5 text-emerald-400" />
              <span>Brankas Prompt AI Gratis (1-Klik Salin)</span>
            </h2>
            <span className="text-[11px] font-mono text-emerald-400 bg-emerald-500/10 border border-emerald-500/30 px-2.5 py-0.5 rounded-full">
              Rp 0 · GRATIS
            </span>
          </div>

          <div className="space-y-3">
            {FREE_PROMPTS.map((pr) => {
              const isOpen = expandedPrompt === pr.id;
              const isCopied = copiedId === pr.id;
              return (
                <div key={pr.id} className="bento-card rounded-2xl p-4 sm:p-5 border border-slate-800">
                  <div className="flex items-start justify-between gap-3">
                    <button
                      type="button"
                      onClick={() => setExpandedPrompt(isOpen ? null : pr.id)}
                      className="text-left flex-1 min-w-0"
                    >
                      <span className="inline-block text-[10px] font-mono font-bold px-2 py-0.5 rounded bg-blue-500/15 text-blue-300 border border-blue-500/30 mb-1.5">
                        {pr.tag}
                      </span>
                      <h3 className="text-sm sm:text-base font-bold text-white leading-snug">
                        {pr.title}
                      </h3>
                    </button>

                    <button
                      type="button"
                      onClick={() => handleCopy(pr.id, pr.content)}
                      className={`shrink-0 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold transition-all ${
                        isCopied
                          ? 'bg-emerald-500 text-slate-950'
                          : 'bg-slate-900 hover:bg-slate-800 text-amber-400 border border-slate-700'
                      }`}
                    >
                      {isCopied ? <Check className="w-3.5 h-3.5" /> : <Copy className="w-3.5 h-3.5" />}
                      <span>{isCopied ? 'Tersalin!' : 'Salin'}</span>
                    </button>
                  </div>

                  {isOpen && (
                    <p className="mt-3 p-3.5 rounded-xl bg-slate-950/80 border border-slate-800 text-xs sm:text-sm text-slate-300 font-mono leading-relaxed break-words">
                      {pr.content}
                    </p>
                  )}
                </div>
              );
            })}
          </div>
        </section>

        {/* 3. Featured Bundle E-Book */}
        <section id="ebook" className="space-y-4">
          <div className="rounded-3xl p-5 sm:p-7 border border-amber-500/40 bg-gradient-to-br from-slate-900 via-slate-950 to-slate-900 shadow-2xl space-y-4">
            <div className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-mono font-bold bg-amber-500/15 text-amber-300 border border-amber-500/35">
              <Flame className="w-3.5 h-3.5" />
              <span>{FEATURED_BUNDLE.badge}</span>
            </div>

            <div>
              <h2 className="text-lg sm:text-2xl font-extrabold text-white leading-snug">
                {FEATURED_BUNDLE.title}
              </h2>
              <p className="text-xs sm:text-sm text-slate-300 mt-1.5 leading-relaxed">
                {FEATURED_BUNDLE.subtitle}
              </p>
            </div>

            <ul className="space-y-2 text-xs sm:text-sm text-slate-200">
              {FEATURED_BUNDLE.highlights.map((h, i) => (
                <li key={i} className="flex items-start gap-2">
                  <CheckCircle2 className="w-4 h-4 text-emerald-400 shrink-0 mt-0.5" />
                  <span>{h}</span>
                </li>
              ))}
            </ul>

            <div className="pt-2 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-t border-slate-800">
              <div>
                <span className="text-xs text-slate-400 line-through font-mono block">
                  {FEATURED_BUNDLE.originalPrice}
                </span>
                <span className="text-2xl font-extrabold text-amber-400">{FEATURED_BUNDLE.price}</span>
              </div>

              <div className="flex flex-col sm:flex-row gap-2.5 w-full sm:w-auto">
                <a
                  href={INSTAGRAM_URL}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="keep-white inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl text-xs sm:text-sm font-bold bg-gradient-to-r from-pink-500 via-rose-500 to-amber-500 text-white shadow-lg"
                >
                  <Instagram className="w-4 h-4" />
                  <span>Pesan via DM Instagram</span>
                </a>
                <a
                  href={buildOrderMailto(FEATURED_BUNDLE.title, FEATURED_BUNDLE.price)}
                  className="inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl text-xs sm:text-sm font-semibold bg-slate-900 hover:bg-slate-800 text-amber-300 border border-amber-500/40"
                >
                  <Mail className="w-4 h-4" />
                  <span>Via Email</span>
                </a>
              </div>
            </div>
          </div>

          {/* Individual E-Books */}
          <div className="grid grid-cols-1 sm:grid-cols-3 gap-4">
            {PRODUCTS.map((prod) => (
              <div
                key={prod.id}
                className="bento-card rounded-2xl p-5 border border-slate-800 flex flex-col justify-between space-y-4"
              >
                <div>
                  <span className="inline-block text-[10px] font-mono font-bold px-2 py-0.5 rounded bg-sky-500/15 text-sky-300 border border-sky-500/30 mb-2">
                    {prod.tag}
                  </span>
                  <h3 className="text-sm font-bold text-white leading-snug">{prod.title}</h3>
                  <p className="text-xs text-slate-400 mt-2 leading-relaxed">{prod.description}</p>
                </div>

                <div className="pt-3 border-t border-slate-800 space-y-3">
                  <div className="flex items-baseline gap-2">
                    <span className="text-base font-extrabold text-amber-400">{prod.price}</span>
                    <span className="text-[11px] text-slate-500 line-through font-mono">
                      {prod.originalPrice}
                    </span>
                  </div>
                  <a
                    href={buildOrderMailto(prod.title, prod.price)}
                    className="w-full inline-flex items-center justify-center gap-1.5 py-2 px-3 rounded-xl text-xs font-bold bg-amber-500 hover:bg-amber-400 text-slate-950 transition-colors"
                  >
                    <span>Ambil E-Book</span>
                    <ArrowUpRight className="w-3.5 h-3.5" />
                  </a>
                </div>
              </div>
            ))}
          </div>
        </section>

        {/* 4. Layanan Akademik & Profesional */}
        <section id="layanan" className="space-y-4">
          <h2 className="text-base sm:text-lg font-extrabold text-white">
            Layanan Konsultasi, Audit TI & Undangan Pembicara
          </h2>
          <div className="space-y-3">
            {SERVICES.map((srv) => {
              const Icon = srv.icon;
              return (
                <div
                  key={srv.id}
                  className="bento-card rounded-2xl p-4 sm:p-5 border border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-4"
                >
                  <div className="flex items-start gap-3 min-w-0">
                    <div className="p-2.5 rounded-xl bg-amber-500/10 text-amber-400 border border-amber-500/30 shrink-0">
                      <Icon className="w-5 h-5" />
                    </div>
                    <div className="min-w-0">
                      <h3 className="text-sm font-bold text-white">{srv.title}</h3>
                      <p className="text-xs text-slate-400 mt-1 leading-relaxed">{srv.description}</p>
                    </div>
                  </div>
                  <Link
                    to="/#kontak"
                    className="w-full sm:w-auto shrink-0 inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl text-xs font-semibold bg-slate-900 hover:bg-slate-800 text-amber-300 border border-amber-500/40 transition-colors"
                  >
                    <span>Hubungi</span>
                    <ArrowUpRight className="w-3.5 h-3.5" />
                  </Link>
                </div>
              );
            })}
          </div>
        </section>
      </main>

      <footer className="border-t border-slate-800 py-6 text-center text-[11px] font-mono text-slate-500 px-4">
        © {new Date().getFullYear()} Ir. Agus Setiawan, S.Kom., M.Kom. · Politeknik Negeri Sriwijaya (POLSRI)
      </footer>
    </div>
  );
};
