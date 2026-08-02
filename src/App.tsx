import React, { useState, useEffect, lazy, Suspense } from 'react';
import { Link } from 'react-router-dom';
import { Newspaper, ArrowRight } from 'lucide-react';
import { ShaderCanvas } from './components/ShaderCanvas';
import { Navbar } from './components/Navbar';
import { Hero } from './components/Hero';
import { ProfilSection } from './components/ProfilSection';
import { PengajaranSection } from './components/PengajaranSection';
import { PenelitianSection } from './components/PenelitianSection';
import { PkmSection } from './components/PkmSection';
import { PenunjangSection } from './components/PenunjangSection';
import { ProfesionalSection } from './components/ProfesionalSection';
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
  // State with Local Storage persistence
  const [profile, setProfile] = useState<Profile>(() => {
    const saved = localStorage.getItem('polsri_profile');
    return saved ? JSON.parse(saved) : initialProfile;
  });

  const [courses, setCourses] = useState<Course[]>(() => {
    const saved = localStorage.getItem('polsri_courses');
    return saved ? JSON.parse(saved) : initialCourses;
  });

  const [publications, setPublications] = useState<Publication[]>(() => {
    const saved = localStorage.getItem('polsri_publications');
    return saved ? JSON.parse(saved) : initialPublications;
  });

  const [booksAndHKI, setBooksAndHKI] = useState<BookHKI[]>(() => {
    const saved = localStorage.getItem('polsri_books');
    return saved ? JSON.parse(saved) : initialBooksAndHKI;
  });

  const [pkmProjects, setPkmProjects] = useState<PkMProject[]>(() => {
    const saved = localStorage.getItem('polsri_pkm');
    return saved ? JSON.parse(saved) : initialPkMProjects;
  });

  const [certifications, setCertifications] = useState<Certification[]>(() => {
    const saved = localStorage.getItem('polsri_certifications');
    return saved ? JSON.parse(saved) : initialCertifications;
  });

  const [awards, setAwards] = useState<Award[]>(() => {
    const saved = localStorage.getItem('polsri_awards');
    return saved ? JSON.parse(saved) : initialAwards;
  });

  const [organizations, setOrganizations] = useState<Organization[]>(() => {
    const saved = localStorage.getItem('polsri_organizations');
    return saved ? JSON.parse(saved) : initialOrganizations;
  });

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
            name: p.name, degree: p.degree, title: p.title,
            institution: p.institution, department: p.department,
            studyProgram: p.studyProgram, nidn: p.nidn, nip: p.nip,
            functionalRank: p.functionalRank, kumPoints: p.kumPoints,
            employmentStatus: p.employmentStatus, email: p.email,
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

  // Save to LocalStorage on updates
  useEffect(() => {
    localStorage.setItem('polsri_profile', JSON.stringify(profile));
  }, [profile]);

  useEffect(() => {
    localStorage.setItem('polsri_courses', JSON.stringify(courses));
  }, [courses]);

  useEffect(() => {
    localStorage.setItem('polsri_publications', JSON.stringify(publications));
  }, [publications]);

  useEffect(() => {
    localStorage.setItem('polsri_certifications', JSON.stringify(certifications));
  }, [certifications]);

  useEffect(() => {
    localStorage.setItem('polsri_awards', JSON.stringify(awards));
  }, [awards]);

  useEffect(() => {
    localStorage.setItem('polsri_organizations', JSON.stringify(organizations));
  }, [organizations]);

  useEffect(() => {
    localStorage.setItem('polsri_workExperiences', JSON.stringify(workExperiences));
  }, [workExperiences]);

  useEffect(() => {
    localStorage.setItem('polsri_projects', JSON.stringify(projects));
  }, [projects]);

  // Handlers
  const handleUpdateProfile = (newProfile: Profile) => {
    setProfile(newProfile);
  };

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
    <div className="min-h-screen bg-slate-950 text-slate-100 relative font-sans selection:bg-amber-500 selection:text-slate-950">
      
      {/* Dynamic Animated Canvas Shader Background */}
      <ShaderCanvas />

      {/* Navigation Header */}
      <Navbar
        profile={profile}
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

        {/* 02 • DHARMA 1: PENGAJARAN Section */}
        <PengajaranSection
          courses={courses}
          onSelectCourse={(c) => setSelectedCourse(c)}
        />

        {/* 03 • DHARMA 2: PENELITIAN Section */}
        <PenelitianSection
          publications={publications}
          booksAndHKI={booksAndHKI}
          onSelectPublication={(p) => setSelectedPublication(p)}
        />

        {/* 04 • DHARMA 3: PENGABDIAN Section */}
        <PkmSection pkmProjects={pkmProjects} />

        {/* 05 • PENUNJANG & PRESTASI Section */}
        <PenunjangSection
          certifications={certifications}
          awards={awards}
          organizations={organizations}
        />

        {/* 06 • RIWAYAT & PORTOFOLIO PROFESIONAL Section */}
        <ProfesionalSection
          workExperiences={workExperiences}
          projects={projects}
        />

        {/* 07 • PORTAL KABAR EDUKASI Section */}
        <section id="berita" className="py-16 md:py-24 relative border-t border-slate-800/60 bg-slate-950/50">
          <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-mono font-semibold bg-amber-500/10 text-amber-400 border border-amber-500/30 mb-4">
              <Newspaper className="w-3.5 h-3.5" /> KABAR EDUKASI
            </div>
            <h2 className="text-2xl sm:text-4xl font-extrabold text-white tracking-tight">Baca Berita &amp; Artikel Edukasi Terbaru</h2>
            <p className="mt-3 text-slate-400 text-sm sm:text-base max-w-2xl mx-auto">
              Informasi terkini seputar pendidikan, teknologi, penelitian, dan pengabdian masyarakat.
            </p>
            <Link
              to="/berita"
              className="inline-flex items-center gap-2 mt-6 px-6 py-3 rounded-xl bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-400 hover:to-amber-500 text-slate-950 text-sm font-bold shadow-md shadow-amber-500/20 hover:shadow-amber-500/30 transition-all"
            >
              <Newspaper className="w-4 h-4" /> Kunjungi Portal Berita
              <ArrowRight className="w-4 h-4" />
            </Link>
          </div>
        </section>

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
          profile={profile}
          courses={courses}
          publications={publications}
          workExperiences={workExperiences}
          projects={projects}
          onUpdateProfile={handleUpdateProfile}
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
