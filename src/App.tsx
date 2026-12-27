import React, { useState, useEffect, lazy, Suspense } from 'react';
import { ShaderCanvas } from './components/ShaderCanvas';
import { Navbar } from './components/Navbar';
import { Hero } from './components/Hero';
import { ProfilSection } from './components/ProfilSection';
import { PengajaranSection } from './components/PengajaranSection';
import { PenelitianSection } from './components/PenelitianSection';
import { PkmSection } from './components/PkmSection';
import { PenunjangSection } from './components/PenunjangSection';
import { ProfesionalSection } from './components/ProfesionalSection';
import { SocialHubSection } from './components/SocialHubSection';
import { NewsTeaser } from './components/NewsTeaser';
import { KontakSection } from './components/KontakSection';
import { Footer } from './components/Footer';

// Modals (lazy-loaded to keep initial bundle small)
const CourseModal = lazy(() => import('./components/CourseModal').then(m => ({ default: m.CourseModal })));
const PublicationModal = lazy(() => import('./components/PublicationModal').then(m => ({ default: m.PublicationModal })));
const CvModal = lazy(() => import('./components/CvModal').then(m => ({ default: m.CvModal })));
const SearchModal = lazy(() => import('./components/SearchModal').then(m => ({ default: m.SearchModal })));
const AdminModal = lazy(() => import('./components/AdminModal').then(m => ({ default: m.AdminModal })));
const LoginModal = lazy(() => import('./components/LoginModal').then(m => ({ default: m.LoginModal })));

// Types & Initial Data
import { Course, Publication, Profile, PkMProject, BookHKI, Certification, Award, Organization, WorkExperience, Project } from './types';
import {
  initialProfile,
  initialCourses,
  initialPublications,
  initialBooksAndHKI,
  initialPkMProjects,
  initialCertifications,
  initialAwards,
  initialOrganizations,
  initialWorkExperiences,
  initialProjects
} from './data/portfolioData';

import { API_BASE } from './config';

export default function App() {
  // Profile & content are owned by the Laravel backend (edited via the admin
  // CRUD) — always start from the bundled defaults and let the mount-time
  // fetch below fill in the real data, so a stale local cache can never mask
  // a fresh admin edit.
  const [profile, setProfile] = useState<Profile>({
    ...initialProfile,
    frontDegree: initialProfile.frontDegree || 'Ir.',
    degree: 'S.Kom., M.Kom.',
    email: 'agus48@polsri.ac.id',
  });
  const [theme, setTheme] = useState<'dark' | 'light'>(() => {
    const saved = localStorage.getItem('agus_theme');
    return saved === 'light' ? 'light' : 'dark';
  });

  useEffect(() => {
    document.documentElement.classList.toggle('theme-light', theme === 'light');
    localStorage.setItem('agus_theme', theme);
  }, [theme]);
  const [courses, setCourses] = useState<Course[]>(initialCourses);
  const [publications, setPublications] = useState<Publication[]>(initialPublications);
  const [booksAndHKI, setBooksAndHKI] = useState<BookHKI[]>(initialBooksAndHKI);
  const [pkmProjects, setPkmProjects] = useState<PkMProject[]>(initialPkMProjects);
  const [certifications, setCertifications] = useState<Certification[]>(initialCertifications);
  const [awards, setAwards] = useState<Award[]>(initialAwards);
  const [organizations, setOrganizations] = useState<Organization[]>(initialOrganizations);

  // Work experience & projects support a local-draft-then-sync workflow
  // (Profesional tab in AdminModal), so keep persisting drafts locally.
  const [workExperiences, setWorkExperiences] = useState<WorkExperience[]>(() => {
    const saved = localStorage.getItem('polsri_workExperiences');
    return saved ? JSON.parse(saved) : initialWorkExperiences;
  });

  const [projects, setProjects] = useState<Project[]>(() => {
    const saved = localStorage.getItem('polsri_projects');
    return saved ? JSON.parse(saved) : initialProjects;
  });

  // Sync data from Laravel on mount
  useEffect(() => {
    fetch(`${API_BASE}/api/portfolio`)
      .then(res => res.ok ? res.json() : null)
      .then(data => {
        if (!data) return;
        const p = data.profile;
        if (p) {
          setProfile({
            name: p.name, frontDegree: p.frontDegree || 'Ir.', degree: p.degree?.includes('S.Kom.') ? p.degree : 'S.Kom., M.Kom.', title: p.title,
            institution: p.institution, department: p.department,
            studyProgram: p.studyProgram, nidn: p.nidn, nip: p.nip,
            functionalRank: p.functionalRank, kumPoints: p.kumPoints,
            employmentStatus: p.employmentStatus, email: 'agus48@polsri.ac.id',
            officeLocation: p.officeLocation, bio: p.bio,
            scholarStats: p.scholarStats, profiles: p.profiles,
            avatarUrl: p.avatarUrl, heroImageUrl: p.heroImageUrl,
            statusBadge: p.statusBadge, academicYear: p.academicYear,
          });
        }
        if (data.courses) setCourses(data.courses);
        if (data.publications) setPublications(data.publications);
        if (data.booksAndHKI) setBooksAndHKI(data.booksAndHKI);
        if (data.pkmProjects) setPkmProjects(data.pkmProjects);
        if (data.certifications) setCertifications(data.certifications);
        if (data.awards) setAwards(data.awards);
        if (data.organizations) setOrganizations(data.organizations);
        if (data.workExperiences) setWorkExperiences(data.workExperiences);
        if (data.projects) setProjects(data.projects);
      })
      .catch(() => {});
  }, []);

  // Modal active states
  const [selectedCourse, setSelectedCourse] = useState<Course | null>(null);
  const [selectedPublication, setSelectedPublication] = useState<Publication | null>(null);
  const [isCvModalOpen, setIsCvModalOpen] = useState(false);
  const [isSearchModalOpen, setIsSearchModalOpen] = useState(false);
  const [isAdminModalOpen, setIsAdminModalOpen] = useState(false);
  const [isAdmin, setIsAdmin] = useState(false);
  const [isLoginModalOpen, setIsLoginModalOpen] = useState(false);
  const [loggedInUser, setLoggedInUser] = useState<{ name: string; email: string; role: string } | null>(null);
  const [apiToken, setApiToken] = useState<string | null>(() => localStorage.getItem('polsri_token'));

  // Save local drafts (work experience & projects only — see note above).
  useEffect(() => {
    localStorage.setItem('polsri_workExperiences', JSON.stringify(workExperiences));
  }, [workExperiences]);

  useEffect(() => {
    localStorage.setItem('polsri_projects', JSON.stringify(projects));
  }, [projects]);

  // Handlers
  const handleAddCourse = (newCourse: Course) => {
    setCourses([newCourse, ...courses]);
  };

  const handleAddPublication = (newPub: Publication) => {
    setPublications([newPub, ...publications]);
  };

  const handleAddWorkExperience = (newWork: WorkExperience) => {
    setWorkExperiences([newWork, ...workExperiences]);
  };

  const handleDeleteWorkExperience = (id: string) => {
    setWorkExperiences(workExperiences.filter((w) => w.id !== id));
  };

  const handleAddProject = (newProject: Project) => {
    setProjects([newProject, ...projects]);
  };

  const handleDeleteProject = (id: string) => {
    setProjects(projects.filter((p) => p.id !== id));
  };

  const handleUpdateWorkExperience = (updated: WorkExperience) => {
    setWorkExperiences(workExperiences.map((w) => (w.id === updated.id ? updated : w)));
  };

  const handleUpdateProject = (updated: Project) => {
    setProjects(projects.map((p) => (p.id === updated.id ? updated : p)));
  };

  const handleLoginSuccess = (user: { name: string; email: string; role: string }, token: string) => {
    setLoggedInUser(user);
    setApiToken(token);
    localStorage.setItem('polsri_token', token);
  };

  const handleSyncProfesional = async () => {
    if (!apiToken) return { success: false, error: 'Anda belum login.' };
    const headers = {
      'Content-Type': 'application/json',
      'Accept': 'application/json',
      'Authorization': `Bearer ${apiToken}`,
    };

    try {
      const [workRes, projRes] = await Promise.all([
        fetch(`${API_BASE}/api/sync/work-experiences`, {
          method: 'POST',
          headers,
          body: JSON.stringify({ items: workExperiences }),
        }),
        fetch(`${API_BASE}/api/sync/projects`, {
          method: 'POST',
          headers,
          body: JSON.stringify({ items: projects }),
        }),
      ]);

      if (!workRes.ok || !projRes.ok) {
        return { success: false, error: 'Gagal menyimpan ke server. Periksa koneksi dan status login.' };
      }
      return { success: true, error: null };
    } catch {
      return { success: false, error: 'Gagal terhubung ke server.' };
    }
  };

  const handleResetData = () => {
    localStorage.clear();
    setProfile(initialProfile);
    setCourses(initialCourses);
    setPublications(initialPublications);
    setBooksAndHKI(initialBooksAndHKI);
    setPkmProjects(initialPkMProjects);
    setWorkExperiences(initialWorkExperiences);
    setProjects(initialProjects);
  };

  return (
    <div className="theme-root min-h-screen overflow-x-clip bg-slate-950 text-slate-100 relative font-sans selection:bg-amber-500 selection:text-slate-950 transition-colors duration-300">
      
      {/* Dynamic Animated Canvas Shader Background */}
      <ShaderCanvas />

      {/* Navigation Header */}
      <Navbar
        profile={profile}
        theme={theme}
        onToggleTheme={() => setTheme((prev) => (prev === 'dark' ? 'light' : 'dark'))}
        onOpenCvModal={() => setIsCvModalOpen(true)}
        onOpenSearchModal={() => setIsSearchModalOpen(true)}
        onToggleAdminModal={() => {
          setIsAdminModalOpen(!isAdminModalOpen);
          setIsAdmin(!isAdmin);
        }}
        onOpenLoginModal={() => setIsLoginModalOpen(true)}
        isAdmin={isAdmin}
        loggedInUser={loggedInUser}
      />

      {/* Main Page Content */}
      <main className="relative z-10">
        
        {/* Hero Section */}
        <Hero
          profile={profile}
          onOpenCvModal={() => setIsCvModalOpen(true)}
        />

        {/* 01 • PROFIL Section */}
        <ProfilSection profile={profile} />

        {/* 02 • RIWAYAT & PORTOFOLIO PROFESIONAL Section */}
        <ProfesionalSection
          workExperiences={workExperiences}
          projects={projects}
        />

        {/* 03 • LATEST ON INSTAGRAM & SOCIAL MEDIA HUB (Conversion Funnel) */}
        <SocialHubSection />

        {/* 03 • DHARMA 1: PENGAJARAN Section */}
        <PengajaranSection
          courses={courses}
          onSelectCourse={(c) => setSelectedCourse(c)}
        />

        {/* 04 • DHARMA 2: PENELITIAN Section */}
        <PenelitianSection
          publications={publications}
          booksAndHKI={booksAndHKI}
          onSelectPublication={(p) => setSelectedPublication(p)}
        />

        {/* 05 • DHARMA 3: PENGABDIAN Section */}
        <PkmSection pkmProjects={pkmProjects} />

        {/* 06 • PENUNJANG & PRESTASI Section */}
        <PenunjangSection
          certifications={certifications}
          awards={awards}
          organizations={organizations}
        />

        {/* 07 • PORTAL KABAR EDUKASI Section */}
        <NewsTeaser />

        {/* 08 • KONTAK & LAYANAN AKADEMIK Section */}
        <KontakSection profile={profile} />

      </main>

      {/* Footer */}
      <Footer profile={profile} />

      {/* Modals */}
      <Suspense fallback={null}>
        <CourseModal
          course={selectedCourse}
          onClose={() => setSelectedCourse(null)}
        />

        <PublicationModal
          publication={selectedPublication}
          onClose={() => setSelectedPublication(null)}
        />

        {isCvModalOpen && (
          <CvModal
            profile={profile}
            courses={courses}
            publications={publications}
            pkmProjects={pkmProjects}
            certifications={certifications}
            booksAndHKI={booksAndHKI}
            awards={awards}
            organizations={organizations}
            workExperiences={workExperiences}
            projects={projects}
            onClose={() => setIsCvModalOpen(false)}
          />
        )}

        <SearchModal
          courses={courses}
          publications={publications}
          pkmProjects={pkmProjects}
          certifications={certifications}
          isOpen={isSearchModalOpen}
          onClose={() => setIsSearchModalOpen(false)}
          onSelectCourse={(c) => setSelectedCourse(c)}
          onSelectPublication={(p) => setSelectedPublication(p)}
        />

        <AdminModal
          isOpen={isAdminModalOpen}
          onClose={() => setIsAdminModalOpen(false)}
          courses={courses}
          publications={publications}
          workExperiences={workExperiences}
          projects={projects}
          onAddCourse={handleAddCourse}
          onAddPublication={handleAddPublication}
          onAddWorkExperience={handleAddWorkExperience}
          onDeleteWorkExperience={handleDeleteWorkExperience}
          onAddProject={handleAddProject}
          onDeleteProject={handleDeleteProject}
          onUpdateWorkExperience={handleUpdateWorkExperience}
          onUpdateProject={handleUpdateProject}
          onSyncProfesional={handleSyncProfesional}
          isLoggedIn={!!apiToken}
          onResetData={handleResetData}
        />

        <LoginModal
          isOpen={isLoginModalOpen}
          onClose={() => setIsLoginModalOpen(false)}
          onLoginSuccess={handleLoginSuccess}
        />
      </Suspense>

    </div>
  );
}
