export interface Profile {
  name: string;
  frontDegree?: string;
  degree: string;
  title: string;
  institution: string;
  department: string;
  studyProgram: string;
  nidn: string;
  nip: string;
  functionalRank: string;
  kumPoints: number;
  employmentStatus: string;
  email: string;
  officeLocation: string;
  bio: string;
  scholarStats: {
    citations: number;
    hIndex: number;
    i10Index: number;
    sintaScore3Yr: number;
    sintaScoreOverall: number;
  };
  profiles: {
    googleScholar: string;
    sinta: string;
    scopus: string;
    orcid: string;
    researchGate: string;
  };
  avatarUrl: string;
  heroImageUrl: string;
  statusBadge: string;
  academicYear: string;
}

export interface SyllabusWeek {
  week: number;
  topic: string;
  outcomes: string;
  subTopics: string[];
}

export interface Course {
  id: string;
  code: string;
  title: string;
  englishTitle: string;
  semester: number;
  sks: number;
  category: 'Teori' | 'Praktikum' | 'Teori & Praktikum';
  program: string;
  description: string;
  prerequisites?: string;
  learningOutcomes: string[];
  syllabus: SyllabusWeek[];
  recommendedTextbooks: string[];
  materialsUrl?: string;
  iconName: string;
}

export interface Publication {
  id: string;
  title: string;
  authors: string[];
  year: number;
  journalOrConference: string;
  publisher?: string;
  type: 'Jurnal' | 'Prosiding' | 'Buku' | 'HKI';
  indexation: 'Scopus' | 'SINTA 1' | 'SINTA 2' | 'SINTA 3' | 'SINTA 4' | 'SINTA 5' | 'Unindexed';
  doi?: string;
  url?: string;
  citationCount: number;
  abstract: string;
  keywords: string[];
  pdfUrl?: string;
  bibtex?: string;
}

export interface BookHKI {
  id: string;
  type: 'Buku Ajar' | 'Buku Referensi' | 'Hak Cipta HKI' | 'Paten';
  title: string;
  year: number;
  registrationNumber?: string; // ISBN or EC Number
  publisherOrAgency: string;
  description: string;
  link?: string;
}

export interface PkMProject {
  id: string;
  title: string;
  year: number;
  location: string;
  targetCommunity: string;
  partner: string;
  description: string;
  outcomes: string[];
  imageUrl: string;
  galleryUrls?: string[];
  fundingSource?: string;
}

export interface Certification {
  id: string;
  title: string;
  issuer: string;
  year: number;
  validUntil?: string;
  certificateNo?: string;
  type: 'Profesi' | 'Pendidik' | 'Teknis';
  icon: string;
}

export interface Award {
  id: string;
  title: string;
  event: string;
  issuer: string;
  year: number;
  category: string;
}

export interface Organization {
  id: string;
  role: string;
  organizationName: string;
  period: string;
  level: 'Nasional' | 'Internasional' | 'Institusi';
}

export interface WorkExperience {
  id: string;
  position: string;
  company: string;
  location?: string;
  startDate: string;
  endDate?: string;
  isCurrent: boolean;
  type?: string;
  description?: string;
  achievements?: string[];
  icon?: string;
}

export interface Project {
  id: string;
  title: string;
  client?: string;
  year?: string;
  category?: string;
  status?: string;
  description?: string;
  techStack?: string[];
  imageUrl?: string;
  link?: string;
}

export interface NewsCategory {
  id: string;
  name: string;
  slug: string;
  color?: string;
}

export interface NewsArticleSummary {
  id: string;
  title: string;
  slug: string;
  excerpt?: string;
  featured_image?: string;
  category?: NewsCategory | null;
  author?: string | null;
  published_at?: string;
  pageviews: number;
}

export interface NewsComment {
  id: string;
  name: string;
  body: string;
  created_at?: string;
}

export interface NewsArticleDetail extends NewsArticleSummary {
  content: string;
  video_url?: string | null;
  meta_title?: string | null;
  meta_description?: string | null;
  comments: NewsComment[];
}

export interface NewsAdBanner {
  title?: string;
  image_url?: string | null;
  link_url?: string | null;
  html?: string | null;
}
