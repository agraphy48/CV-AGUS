import React, { useState, useEffect } from 'react';
import { ShaderCanvas } from './components/ShaderCanvas';
import { Navbar } from './components/Navbar';
import { LoginModal } from './components/LoginModal';
import { Hero } from './components/Hero';
import { ProfilSection } from './components/ProfilSection';
import { PengajaranSection } from './components/PengajaranSection';
import { PenelitianSection } from './components/PenelitianSection';
import { PkmSection } from './components/PkmSection';
import { PenunjangSection } from './components/PenunjangSection';
import { KontakSection } from './components/KontakSection';
import { Footer } from './components/Footer';

// Modals
import { CourseModal } from './components/CourseModal';
import { PublicationModal } from './components/PublicationModal';
import { CvModal } from './components/CvModal';
import { SearchModal } from './components/SearchModal';
import { AdminModal } from './components/AdminModal';

// Types & Initial Data
import { Course, Publication, Profile, PkMProject, BookHKI } from './types';
import {
  initialProfile,
  initialCourses,
  initialPublications,
  initialBooksAndHKI,
  initialPkMProjects,
  initialCertifications,
  initialAwards,
  initialOrganizations
} from './data/portfolioData';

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

  // Modal active states
  const [selectedCourse, setSelectedCourse] = useState<Course | null>(null);
  const [selectedPublication, setSelectedPublication] = useState<Publication | null>(null);
  const [isCvModalOpen, setIsCvModalOpen] = useState(false);
  const [isSearchModalOpen, setIsSearchModalOpen] = useState(false);
  const [isAdminModalOpen, setIsAdminModalOpen] = useState(false);
  const [isAdmin, setIsAdmin] = useState(false);
  const [isLoginModalOpen, setIsLoginModalOpen] = useState(false);
  const [loggedInUser, setLoggedInUser] = useState<{ name: string; email: string; role: string } | null>(null);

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

  const handleResetData = () => {
    localStorage.clear();
    setProfile(initialProfile);
    setCourses(initialCourses);
    setPublications(initialPublications);
    setBooksAndHKI(initialBooksAndHKI);
    setPkmProjects(initialPkMProjects);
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
          certifications={initialCertifications}
          awards={initialAwards}
          organizations={initialOrganizations}
        />

        {/* 06 • KONTAK & LAYANAN AKADEMIK Section */}
        <KontakSection profile={profile} />

      </main>

      {/* Footer */}
      <Footer profile={profile} />

      {/* Modals */}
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
          certifications={initialCertifications}
          onClose={() => setIsCvModalOpen(false)}
        />
      )}

      <SearchModal
        courses={courses}
        publications={publications}
        pkmProjects={pkmProjects}
        certifications={initialCertifications}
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
        onUpdateProfile={handleUpdateProfile}
        onAddCourse={handleAddCourse}
        onAddPublication={handleAddPublication}
        onResetData={handleResetData}
      />

      <LoginModal
        isOpen={isLoginModalOpen}
        onClose={() => setIsLoginModalOpen(false)}
        onLoginSuccess={(user) => setLoggedInUser(user)}
      />

    </div>
  );
}
