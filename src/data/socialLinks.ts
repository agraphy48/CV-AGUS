import { Project } from '../types';

export interface SocialChannel {
  id: 'instagram' | 'threads' | 'facebook' | 'whatsapp' | 'telegram';
  name: string;
  handle: string;
  url: string;
  tagline: string;
  cta: string;
  primary?: boolean;
  accentGradient: string;
}

/**
 * Single source of truth for all active social media & funnel links of
 * Ir. Agus Setiawan, S.Kom., M.Kom. (aGraphy · Kedukan Aksara · POLSRI).
 */
export const SOCIAL_CHANNELS: SocialChannel[] = [
  {
    id: 'instagram',
    name: 'Instagram',
    handle: '@agraphies',
    url: 'https://www.instagram.com/agraphies/',
    tagline: 'Reels harian seputar AI Agent, Cybersecurity, Full-Stack & Prompt Gratis',
    cta: 'Ikuti di Instagram',
    primary: true,
    accentGradient: 'from-pink-500 via-rose-500 to-amber-500',
  },
  {
    id: 'threads',
    name: 'Threads',
    handle: '@agraphies',
    url: 'https://www.threads.net/@agraphies',
    tagline: 'Diskusi cepat tren AI, keamanan siber, & catatan teknis singkat setiap hari',
    cta: 'Buka Threads',
    accentGradient: 'from-slate-600 via-slate-700 to-slate-900',
  },
  {
    id: 'facebook',
    name: 'Facebook',
    handle: 'aGraphy · Kedukan Aksara',
    url: 'https://www.facebook.com/895280280345662',
    tagline: 'Video edukasi teknologi, dokumentasi seminar, & komunitas praktisi IT',
    cta: 'Ikuti Facebook',
    accentGradient: 'from-blue-600 to-indigo-600',
  },
  {
    id: 'whatsapp',
    name: 'WhatsApp',
    handle: '+62 853-7858-7299',
    url: 'https://wa.me/6285378587299?text=Halo%20Pak%20Agus%2C%20saya%20melihat%20profil%20Bapak%20di%20agus.portal-egn.com%20dan%20ingin%20berdiskusi.',
    tagline: 'Konsultasi proyek AI/Web, Audit TI BNSP, & undangan pembicara/workshop',
    cta: 'Chat WhatsApp',
    accentGradient: 'from-emerald-500 to-green-600',
  },
  {
    id: 'telegram',
    name: 'Telegram',
    handle: '@aGraphybot',
    url: 'https://t.me/aGraphybot',
    tagline: 'Update konten lengkap, catatan teknis riset, & katalog sumber belajar',
    cta: 'Gabung Telegram',
    accentGradient: 'from-sky-500 to-cyan-500',
  },
];

export const INSTAGRAM_URL = 'https://www.instagram.com/agraphies/';
export const BIO_STORE_URL = 'https://sosmed.kedukanaksara.com/bio';

export interface ExpertisePillar {
  id: string;
  title: string;
  badge: string;
  color: 'cobalt' | 'emerald' | 'violet' | 'amber';
  summary: string;
  skills: string[];
}

export const EXPERTISE_PILLARS: ExpertisePillar[] = [
  {
    id: 'ai-multi-agent',
    title: 'AI & Multi-Agent Engineering',
    badge: 'OFFLINE-FIRST & ENTERPRISE',
    color: 'cobalt',
    summary: 'Merancang arsitektur AI otonom lokal & hybrid yang aman privasi, anti-halusinasi, dan siap produksi.',
    skills: [
      'Local-first LLM & Multi-Agent Orchestration',
      'RAG / LightRAG & Knowledge Graph Indexing',
      'LangGraph, MCP Protocol & Tool-Use Pipelines',
      'Explainable AI (XAI / SHAP) untuk Riset Terapan',
    ],
  },
  {
    id: 'fullstack-web',
    title: 'Full-Stack Web Development',
    badge: 'ENTERPRISE & PENDIDIKAN',
    color: 'violet',
    summary: 'Pengembangan sistem informasi modern berkinerja tinggi dari arsitektur basis data hingga antarmuka interaktif.',
    skills: [
      'React 19, Next.js, TypeScript & Tailwind CSS',
      'Python / FastAPI & Laravel 13 Enterprise API',
      'Arsitektur Sistem Informasi Skala Korporasi & Kampus',
      'PostgreSQL, MySQL, Redis & Optimasi Query',
    ],
  },
  {
    id: 'cybersecurity-audit',
    title: 'Cybersecurity & IT Audit',
    badge: 'ASESOR KOMPETENSI BNSP',
    color: 'emerald',
    summary: 'Pertahanan siber berlapis, penetration testing terotorisasi, dan audit tata kelola TI berstandar nasional.',
    skills: [
      'Audit Teknologi Informasi (Skema Asesor BNSP)',
      'Web & Server Penetration Testing (OWASP Top 10/ASVS)',
      'Security Hygiene, Hardening VPS & Zero-Trust',
      'Supply Chain Security, WAF & Incident Response',
    ],
  },
  {
    id: 'academic-speaking',
    title: 'Academic & Public Speaking',
    badge: 'TRIDHARMA & NARASUMBER',
    color: 'amber',
    summary: 'Menjembatani riset akademik bereputasi dengan implementasi industri melalui publikasi dan pelatihan praktis.',
    skills: [
      'Publikasi Jurnal Ilmiah (Scopus, IEEE, SINTA)',
      'Pengajaran Vokasi D3/D4 Manajemen Informatika POLSRI',
      'Pengabdian Masyarakat & Digitalisasi UMKM/Sekolah',
      'Pembicara Seminar AI, Cybersecurity & Digital Marketing',
    ],
  },
];

export interface FlagshipProject extends Project {
  impact: string;
  featured: boolean;
}

export const FLAGSHIP_PROJECTS: FlagshipProject[] = [
  {
    id: 'flagship-hermes-agraphies',
    title: 'Hermes Tridarma / Agraphies Multi-Agent AI',
    client: 'Kedukan Aksara · Riset & Ekosistem Lokal',
    year: '2025–2026',
    category: 'AI & Multi-Agent',
    status: 'Aktif Produksi',
    description: 'Ekosistem Multi-Agent AI lokal (offline-first) dengan 9+ sub-agen spesialis untuk akselerasi riset jurnal, pengajaran, penulisan buku, pemrograman, dan keamanan siber.',
    impact: 'Mengotomasi sintesis 1.850+ literatur ilmiah, audit integritas naskah, & produksi konten lintas platform 24/7.',
    techStack: ['Python', 'Local LLM', 'LightRAG', 'LangGraph', 'MCP', 'Node.js'],
    link: 'https://www.instagram.com/agraphies/',
    featured: true,
  },
  {
    id: 'flagship-pupuk-indonesia',
    title: 'Proyek Pengembangan Web Pupuk Indonesia',
    client: 'PT Pupuk Indonesia (Korporasi)',
    year: '2025',
    category: 'Enterprise Web',
    status: 'Fase 1 Selesai',
    description: 'Perancangan dan pengembangan sistem aplikasi web korporasi skala enterprise dengan arsitektur modular, performa tinggi, dan standar keamanan produksi.',
    impact: 'Fase 1 rampung tepat waktu dengan integrasi alur bisnis digital yang terukur dan siap ekspansi fase berikutnya.',
    techStack: ['React', 'Laravel', 'Enterprise API', 'PostgreSQL', 'Security Hardening'],
    featured: true,
  },
  {
    id: 'flagship-manajemen-sekolah',
    title: 'Aplikasi Manajemen Sekolah Terintegrasi',
    client: 'Institusi Pendidikan & Sekolah Mitra',
    year: '2025–2026',
    category: 'Enterprise Web',
    status: 'Produksi',
    description: 'Platform sekolah menyeluruh: presensi geolokasi (radius 1 km) dengan kompresi foto otomatis, penjadwalan otomatis bebas bentrok, portal orang tua, rapor kurikulum, hingga cetak ijazah.',
    impact: 'Memangkas administrasi presensi & penyusunan jadwal hingga 80% dengan validasi lokasi akurat.',
    techStack: ['Laravel', 'React', 'GPS Geofencing 1 km', 'Auto-Scheduler', 'PDF Engine'],
    featured: true,
  },
  {
    id: 'flagship-pentest-bughunting',
    title: 'Aplikasi Penetration Testing & Bug Hunting',
    client: 'Riset & Operasional SecOps',
    year: '2025–2026',
    category: 'Cybersecurity',
    status: 'Aktif Produksi',
    description: 'Sistem audit keamanan aplikasi dan server dengan mekanisme pembaruan skill otomatis berbasis OWASP Top 10/ASVS serta pemantauan respons insiden Zero-Trust.',
    impact: 'Mendeteksi kerentanan konfigurasi, kebocoran kredensial, dan celah web secara cepat dengan panduan remediasi otomatis.',
    techStack: ['Python', 'OWASP ASVS', 'Automated Recon', 'Trivy/SBOM', 'Zero-Trust'],
    featured: true,
  },
  {
    id: 'flagship-xai-malaria',
    title: 'Riset Explainable AI (XAI) Prediksi Kerentanan Malaria',
    client: 'Riset Ilmiah · Kesehatan Masyarakat × AI',
    year: '2025–2026',
    category: 'Riset XAI',
    status: 'Publikasi Riset',
    description: 'Penelitian pemodelan faktor lingkungan, spasial, dan iklim untuk memprediksi tingkat kerentanan malaria berbasis Explainable AI (XAI) agar dapat ditafsirkan tenaga kesehatan.',
    impact: 'Menghasilkan model prediktif transparan berbasis kontribusi fitur (SHAP) untuk mendukung intervensi epidemiologi dini.',
    techStack: ['Python', 'Explainable AI', 'SHAP', 'Spatial ML', 'Epidemiology'],
    featured: true,
  },
];

export interface InstagramHighlight {
  id: string;
  tag: string;
  theme: 'cobalt' | 'violet' | 'emerald';
  title: string;
  hook: string;
  ctaKeyword: string;
  url: string;
}

export const INSTAGRAM_HIGHLIGHTS: InstagramHighlight[] = [
  {
    id: 'reel-v4-debut',
    tag: 'AI AGENT · REELS TERBARU',
    theme: 'cobalt',
    title: 'AI Agent Bikin Video Otomatis: HyperFrames, Whisper & FFmpeg',
    hook: 'Biaya Rp 0 (GRATIS) — jalan lokal 100% aman di komputer sendiri.',
    ctaKeyword: 'KIRIM',
    url: 'https://www.instagram.com/reel/Dhahoe6Ntm6/',
  },
  {
    id: 'reel-cyber-audit',
    tag: 'CYBERSECURITY · OWASP',
    theme: 'emerald',
    title: 'Checklist Audit Keamanan Web & Server Sebelum Diserang Hacker',
    hook: 'Tutup celah XSS, SSRF, header keamanan & brute-force dalam 10 menit.',
    ctaKeyword: 'SECOPS',
    url: 'https://www.instagram.com/agraphies/',
  },
  {
    id: 'reel-xai-health',
    tag: 'DIGITAL HEALTH × AI',
    theme: 'violet',
    title: 'Explainable AI & Interoperabilitas Kesehatan Digital (FHIR)',
    hook: 'Bagaimana AI membaca risiko epidemiologi secara transparan & aman UU PDP.',
    ctaKeyword: 'FHIR',
    url: 'https://www.instagram.com/agraphies/',
  },
];
