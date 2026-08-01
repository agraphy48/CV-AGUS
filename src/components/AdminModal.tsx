import React, { useState } from 'react';
import { X, Plus, RotateCcw, Save, Settings, BookOpen, FileText, Briefcase, FolderKanban, Trash2, CheckCircle2, PenLine, CloudUpload } from 'lucide-react';
import { Profile, Course, Publication, PkMProject, WorkExperience, Project } from '../types';

interface AdminModalProps {
  isOpen: boolean;
  onClose: () => void;
  profile: Profile;
  courses: Course[];
  publications: Publication[];
  workExperiences: WorkExperience[];
  projects: Project[];
  onUpdateProfile: (p: Profile) => void;
  onAddCourse: (c: Course) => void;
  onAddPublication: (p: Publication) => void;
  onAddWorkExperience: (w: WorkExperience) => void;
  onDeleteWorkExperience: (id: string) => void;
  onAddProject: (p: Project) => void;
  onDeleteProject: (id: string) => void;
  onUpdateWorkExperience: (w: WorkExperience) => void;
  onUpdateProject: (p: Project) => void;
  onSyncProfesional: () => Promise<{ success: boolean; error: string | null }>;
  isLoggedIn: boolean;
  onResetData: () => void;
}

export const AdminModal: React.FC<AdminModalProps> = ({
  isOpen,
  onClose,
  profile,
  courses,
  publications,
  workExperiences,
  projects,
  onUpdateProfile,
  onAddCourse,
  onAddPublication,
  onAddWorkExperience,
  onDeleteWorkExperience,
  onAddProject,
  onDeleteProject,
  onUpdateWorkExperience,
  onUpdateProject,
  onSyncProfesional,
  isLoggedIn,
  onResetData
}) => {
  const [activeTab, setActiveTab] = useState<'profile' | 'addPub' | 'addCourse' | 'profesional'>('profile');
  const [proTab, setProTab] = useState<'work' | 'project'>('work');

  // Profile Form
  const [bioInput, setBioInput] = useState(profile.bio);
  const [citationsInput, setCitationsInput] = useState(profile.scholarStats.citations);
  const [hIndexInput, setHIndexInput] = useState(profile.scholarStats.hIndex);

  // New Pub Form
  const [pubTitle, setPubTitle] = useState('');
  const [pubAuthors, setPubAuthors] = useState('Agus Setiawan');
  const [pubYear, setPubYear] = useState(2025);
  const [pubJournal, setPubJournal] = useState('Jurnal Teknologi Informasi POLSRI');
  const [pubIndex, setPubIndex] = useState<'Scopus' | 'SINTA 2' | 'SINTA 3' | 'SINTA 4' | 'Unindexed'>('SINTA 2');
  const [pubAbstract, setPubAbstract] = useState('');

  // New Course Form
  const [courseCode, setCourseCode] = useState('MI5101');
  const [courseTitle, setCourseTitle] = useState('');
  const [courseEnglish, setCourseEnglish] = useState('');
  const [courseSemester, setCourseSemester] = useState(6);
  const [courseSks, setCourseSks] = useState(3);

  // New Work Experience Form
  const [workPosition, setWorkPosition] = useState('');
  const [workCompany, setWorkCompany] = useState('');
  const [workLocation, setWorkLocation] = useState('');
  const [workStartDate, setWorkStartDate] = useState('');
  const [workEndDate, setWorkEndDate] = useState('');
  const [workIsCurrent, setWorkIsCurrent] = useState(true);
  const [workType, setWorkType] = useState('Profesional');
  const [workDescription, setWorkDescription] = useState('');
  const [workAchievements, setWorkAchievements] = useState('');

  // New Project Form
  const [projTitle, setProjTitle] = useState('');
  const [projClient, setProjClient] = useState('');
  const [projYear, setProjYear] = useState('');
  const [projCategory, setProjCategory] = useState('');
  const [projStatus, setProjStatus] = useState('Selesai');
  const [projDescription, setProjDescription] = useState('');
  const [projTechStack, setProjTechStack] = useState('');

  // Editing state
  const [editingWorkId, setEditingWorkId] = useState<string | null>(null);
  const [editingProjectId, setEditingProjectId] = useState<string | null>(null);
  const [syncLoading, setSyncLoading] = useState(false);
  const [syncMessage, setSyncMessage] = useState<string | null>(null);

  const [message, setMessage] = useState<string | null>(null);

  if (!isOpen) return null;

  const showMessage = (text: string) => {
    setMessage(text);
    setTimeout(() => setMessage(null), 2500);
  };

  const startEditWork = (w: WorkExperience) => {
    setEditingWorkId(w.id);
    setWorkPosition(w.position);
    setWorkCompany(w.company);
    setWorkLocation(w.location || '');
    setWorkStartDate(w.startDate);
    setWorkEndDate(w.endDate || '');
    setWorkIsCurrent(w.isCurrent);
    setWorkType(w.type || 'Profesional');
    setWorkDescription(w.description || '');
    setWorkAchievements((w.achievements || []).join('\n'));
  };

  const cancelEditWork = () => {
    setEditingWorkId(null);
    setWorkPosition('');
    setWorkCompany('');
    setWorkLocation('');
    setWorkStartDate('');
    setWorkEndDate('');
    setWorkIsCurrent(true);
    setWorkType('Profesional');
    setWorkDescription('');
    setWorkAchievements('');
  };

  const startEditProject = (p: Project) => {
    setEditingProjectId(p.id);
    setProjTitle(p.title);
    setProjClient(p.client || '');
    setProjYear(p.year || '');
    setProjCategory(p.category || '');
    setProjStatus(p.status || 'Selesai');
    setProjDescription(p.description || '');
    setProjTechStack((p.techStack || []).join(', '));
  };

  const cancelEditProject = () => {
    setEditingProjectId(null);
    setProjTitle('');
    setProjClient('');
    setProjYear('');
    setProjCategory('');
    setProjStatus('Selesai');
    setProjDescription('');
    setProjTechStack('');
  };

  const handleSync = async () => {
    setSyncLoading(true);
    setSyncMessage(null);
    const res = await onSyncProfesional();
    setSyncLoading(false);
    setSyncMessage(res.success ? 'Data Profesional berhasil disinkronkan ke server!' : res.error);
    setTimeout(() => setSyncMessage(null), 3500);
  };

  const handleSaveProfile = (e: React.FormEvent) => {
    e.preventDefault();
    onUpdateProfile({
      ...profile,
      bio: bioInput,
      scholarStats: {
        ...profile.scholarStats,
        citations: Number(citationsInput),
        hIndex: Number(hIndexInput)
      }
    });
    showMessage('Profil & Statistik berhasil diperbarui!');
  };

  const handleCreatePub = (e: React.FormEvent) => {
    e.preventDefault();
    if (!pubTitle || !pubJournal) return;

    const newPub: Publication = {
      id: `pub-${Date.now()}`,
      title: pubTitle,
      authors: pubAuthors.split(',').map(a => a.trim()),
      year: Number(pubYear),
      journalOrConference: pubJournal,
      type: 'Jurnal',
      indexation: pubIndex,
      citationCount: 0,
      abstract: pubAbstract || 'Penelitian terapan di bidang teknologi informasi dan sistem komputer.',
      keywords: ['POLSRI', 'Sistem Informasi', 'Riset Terapan'],
      bibtex: `@article{setiawan${pubYear},\n  title={${pubTitle}},\n  author={${pubAuthors}},\n  journal={${pubJournal}},\n  year={${pubYear}}\n}`
    };

    onAddPublication(newPub);
    showMessage('Publikasi baru berhasil ditambahkan!');
    setPubTitle('');
    setPubAbstract('');
  };

  const handleCreateCourse = (e: React.FormEvent) => {
    e.preventDefault();
    if (!courseTitle || !courseCode) return;

    const newCourse: Course = {
      id: `course-${Date.now()}`,
      code: courseCode,
      title: courseTitle,
      englishTitle: courseEnglish || courseTitle,
      semester: Number(courseSemester),
      sks: Number(courseSks),
      category: 'Teori & Praktikum',
      program: 'D4 Manajemen Informatika',
      description: 'Mata kuliah pengembangan kurikulum vokasi berbasis proyek industri.',
      learningOutcomes: ['Memahami prinsip dasar mata kuliah.', 'Mengimplementasikan studi kasus praktikum.'],
      syllabus: [],
      recommendedTextbooks: ['Modul Ajar POLSRI'],
      iconName: 'BookOpen'
    };

    onAddCourse(newCourse);
    showMessage('Mata kuliah baru berhasil ditambahkan!');
    setCourseTitle('');
  };

  const handleCreateWork = (e: React.FormEvent) => {
    e.preventDefault();
    if (!workPosition || !workCompany) return;

    const work: WorkExperience = {
      id: editingWorkId || `work-${Date.now()}`,
      position: workPosition,
      company: workCompany,
      location: workLocation || undefined,
      startDate: workStartDate || 'Tahun',
      endDate: workIsCurrent ? 'Sekarang' : workEndDate,
      isCurrent: workIsCurrent,
      type: workType,
      description: workDescription || undefined,
      achievements: workAchievements ? workAchievements.split('\n').map(a => a.trim()).filter(Boolean) : undefined
    };

    if (editingWorkId) {
      onUpdateWorkExperience(work);
      showMessage('Riwayat pekerjaan berhasil diperbarui!');
    } else {
      onAddWorkExperience(work);
      showMessage('Riwayat pekerjaan berhasil ditambahkan!');
    }
    cancelEditWork();
  };

  const handleCreateProject = (e: React.FormEvent) => {
    e.preventDefault();
    if (!projTitle) return;

    const project: Project = {
      id: editingProjectId || `project-${Date.now()}`,
      title: projTitle,
      client: projClient || undefined,
      year: projYear || undefined,
      category: projCategory || undefined,
      status: projStatus,
      description: projDescription || undefined,
      techStack: projTechStack ? projTechStack.split(',').map(t => t.trim()).filter(Boolean) : undefined
    };

    if (editingProjectId) {
      onUpdateProject(project);
      showMessage('Proyek berhasil diperbarui!');
    } else {
      onAddProject(project);
      showMessage('Proyek berhasil ditambahkan!');
    }
    cancelEditProject();
  };

  return (
    <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-md animate-in fade-in duration-200">
      <div className="relative max-w-2xl w-full max-h-[90vh] bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow-2xl flex flex-col">
        
        {/* Header */}
        <div className="p-4 bg-slate-950 border-b border-slate-800 flex items-center justify-between">
          <div className="flex items-center gap-2">
            <Settings className="w-5 h-5 text-amber-400" />
            <h3 className="text-sm font-bold text-white">Editor Data Portfolio (Local Storage)</h3>
          </div>

          <button
            onClick={onClose}
            className="p-1 rounded bg-slate-900 text-slate-400 hover:text-white border border-slate-800"
          >
            <X className="w-4 h-4" />
          </button>
        </div>

        {/* Tab Selection */}
        <div className="flex flex-wrap gap-x-1 border-b border-slate-800 bg-slate-950 px-4">
          <button
            onClick={() => setActiveTab('profile')}
            className={`px-4 py-2.5 text-xs font-semibold border-b-2 transition-colors whitespace-nowrap ${
              activeTab === 'profile'
                ? 'border-amber-400 text-amber-400'
                : 'border-transparent text-slate-400 hover:text-white'
            }`}
          >
            Edit Bio Stats
          </button>
          <button
            onClick={() => setActiveTab('addPub')}
            className={`px-4 py-2.5 text-xs font-semibold border-b-2 transition-colors whitespace-nowrap ${
              activeTab === 'addPub'
                ? 'border-amber-400 text-amber-400'
                : 'border-transparent text-slate-400 hover:text-white'
            }`}
          >
            + Tambah Publikasi
          </button>
          <button
            onClick={() => setActiveTab('addCourse')}
            className={`px-4 py-2.5 text-xs font-semibold border-b-2 transition-colors whitespace-nowrap ${
              activeTab === 'addCourse'
                ? 'border-amber-400 text-amber-400'
                : 'border-transparent text-slate-400 hover:text-white'
            }`}
          >
            + Tambah Mata Kuliah
          </button>
          <button
            onClick={() => setActiveTab('profesional')}
            className={`px-4 py-2.5 text-xs font-semibold border-b-2 transition-colors whitespace-nowrap ${
              activeTab === 'profesional'
                ? 'border-amber-400 text-amber-400'
                : 'border-transparent text-slate-400 hover:text-white'
            }`}
          >
            Profesional
          </button>
        </div>

        {/* Form Body */}
        <div className="p-6 overflow-y-auto space-y-4 text-xs text-slate-300">
          
          {message && (
            <div className="p-3 rounded-lg bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 flex items-center gap-2">
              <CheckCircle2 className="w-4 h-4 text-emerald-400" />
              <span>{message}</span>
            </div>
          )}

          {activeTab === 'profile' && (
            <form onSubmit={handleSaveProfile} className="space-y-4">
              <div>
                <label className="block text-slate-300 font-mono mb-1">Bio Dosen Ringkas</label>
                <textarea
                  rows={4}
                  value={bioInput}
                  onChange={(e) => setBioInput(e.target.value)}
                  className="w-full p-3 rounded-xl bg-slate-950 border border-slate-800 text-white focus:border-amber-500 focus:outline-none"
                />
              </div>

              <div className="grid grid-cols-2 gap-4">
                <div>
                  <label className="block text-slate-300 font-mono mb-1">Jumlah Citasi Google Scholar</label>
                  <input
                    type="number"
                    value={citationsInput}
                    onChange={(e) => setCitationsInput(Number(e.target.value))}
                    className="w-full p-2.5 rounded-xl bg-slate-950 border border-slate-800 text-white"
                  />
                </div>
                <div>
                  <label className="block text-slate-300 font-mono mb-1">h-Index Scholar</label>
                  <input
                    type="number"
                    value={hIndexInput}
                    onChange={(e) => setHIndexInput(Number(e.target.value))}
                    className="w-full p-2.5 rounded-xl bg-slate-950 border border-slate-800 text-white"
                  />
                </div>
              </div>

              <button
                type="submit"
                className="w-full py-2.5 rounded-xl bg-amber-500 text-slate-950 font-bold hover:bg-amber-400"
              >
                Simpan Perubahan Bio
              </button>
            </form>
          )}

          {activeTab === 'addPub' && (
            <form onSubmit={handleCreatePub} className="space-y-3">
              <div>
                <label className="block text-slate-300 font-mono mb-1">Judul Artikel / Paper *</label>
                <input
                  type="text"
                  required
                  placeholder="Judul karya ilmiah..."
                  value={pubTitle}
                  onChange={(e) => setPubTitle(e.target.value)}
                  className="w-full p-2.5 rounded-xl bg-slate-950 border border-slate-800 text-white"
                />
              </div>

              <div className="grid grid-cols-2 gap-3">
                <div>
                  <label className="block text-slate-300 font-mono mb-1">Penulis (pisah koma)</label>
                  <input
                    type="text"
                    value={pubAuthors}
                    onChange={(e) => setPubAuthors(e.target.value)}
                    className="w-full p-2.5 rounded-xl bg-slate-950 border border-slate-800 text-white"
                  />
                </div>

                <div>
                  <label className="block text-slate-300 font-mono mb-1">Tahun Terbit</label>
                  <input
                    type="number"
                    value={pubYear}
                    onChange={(e) => setPubYear(Number(e.target.value))}
                    className="w-full p-2.5 rounded-xl bg-slate-950 border border-slate-800 text-white"
                  />
                </div>
              </div>

              <div className="grid grid-cols-2 gap-3">
                <div>
                  <label className="block text-slate-300 font-mono mb-1">Nama Jurnal / Seminar</label>
                  <input
                    type="text"
                    required
                    value={pubJournal}
                    onChange={(e) => setPubJournal(e.target.value)}
                    className="w-full p-2.5 rounded-xl bg-slate-950 border border-slate-800 text-white"
                  />
                </div>

                <div>
                  <label className="block text-slate-300 font-mono mb-1">Indeksasi</label>
                  <select
                    value={pubIndex}
                    onChange={(e) => setPubIndex(e.target.value as any)}
                    className="w-full p-2.5 rounded-xl bg-slate-950 border border-slate-800 text-white"
                  >
                    <option value="Scopus">Scopus</option>
                    <option value="SINTA 2">SINTA 2</option>
                    <option value="SINTA 3">SINTA 3</option>
                    <option value="SINTA 4">SINTA 4</option>
                    <option value="Unindexed">Unindexed</option>
                  </select>
                </div>
              </div>

              <div>
                <label className="block text-slate-300 font-mono mb-1">Abstrak Ringkas</label>
                <textarea
                  rows={3}
                  value={pubAbstract}
                  onChange={(e) => setPubAbstract(e.target.value)}
                  className="w-full p-2.5 rounded-xl bg-slate-950 border border-slate-800 text-white"
                />
              </div>

              <button
                type="submit"
                className="w-full py-2.5 rounded-xl bg-amber-500 text-slate-950 font-bold hover:bg-amber-400"
              >
                + Tambah Publikasi Riset
              </button>
            </form>
          )}

          {activeTab === 'addCourse' && (
            <form onSubmit={handleCreateCourse} className="space-y-3">
              <div className="grid grid-cols-2 gap-3">
                <div>
                  <label className="block text-slate-300 font-mono mb-1">Kode MK *</label>
                  <input
                    type="text"
                    required
                    value={courseCode}
                    onChange={(e) => setCourseCode(e.target.value)}
                    className="w-full p-2.5 rounded-xl bg-slate-950 border border-slate-800 text-white"
                  />
                </div>
                <div>
                  <label className="block text-slate-300 font-mono mb-1">Nama Mata Kuliah *</label>
                  <input
                    type="text"
                    required
                    value={courseTitle}
                    onChange={(e) => setCourseTitle(e.target.value)}
                    className="w-full p-2.5 rounded-xl bg-slate-950 border border-slate-800 text-white"
                  />
                </div>
              </div>

              <div className="grid grid-cols-2 gap-3">
                <div>
                  <label className="block text-slate-300 font-mono mb-1">Semester</label>
                  <input
                    type="number"
                    value={courseSemester}
                    onChange={(e) => setCourseSemester(Number(e.target.value))}
                    className="w-full p-2.5 rounded-xl bg-slate-950 border border-slate-800 text-white"
                  />
                </div>
                <div>
                  <label className="block text-slate-300 font-mono mb-1">SKS</label>
                  <input
                    type="number"
                    value={courseSks}
                    onChange={(e) => setCourseSks(Number(e.target.value))}
                    className="w-full p-2.5 rounded-xl bg-slate-950 border border-slate-800 text-white"
                  />
                </div>
              </div>

              <button
                type="submit"
                className="w-full py-2.5 rounded-xl bg-amber-500 text-slate-950 font-bold hover:bg-amber-400"
              >
                + Tambah Mata Kuliah
              </button>
            </form>
          )}

          {activeTab === 'profesional' && (
            <div className="space-y-5">
              {/* Sync to server */}
              <div className="p-3 rounded-xl bg-slate-950 border border-slate-800 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2">
                <div>
                  <p className="text-xs font-semibold text-white flex items-center gap-1.5">
                    <CloudUpload className="w-4 h-4 text-sky-400" /> Sinkronisasi ke Server
                  </p>
                  <p className="text-[10px] text-slate-400 mt-0.5">
                    {isLoggedIn
                      ? 'Simpan perubahan Profesional ke database Laravel.'
                      : 'Anda belum login. Data hanya tersimpan di browser (localStorage).'}
                  </p>
                </div>
                <button
                  onClick={handleSync}
                  disabled={syncLoading || !isLoggedIn}
                  className="flex items-center gap-1.5 px-3 py-2 rounded-lg text-xs font-semibold bg-sky-500/15 text-sky-400 border border-sky-500/40 hover:bg-sky-500/25 disabled:opacity-40 disabled:cursor-not-allowed shrink-0"
                >
                  {syncLoading ? 'Menyimpan...' : 'Sinkronkan ke Server'}
                </button>
              </div>

              {syncMessage && (
                <div className={`p-3 rounded-lg border flex items-center gap-2 text-xs ${
                  syncMessage.includes('berhasil')
                    ? 'bg-emerald-500/20 text-emerald-300 border-emerald-500/30'
                    : 'bg-rose-500/15 text-rose-300 border-rose-500/30'
                }`}>
                  <CheckCircle2 className="w-4 h-4 shrink-0" />
                  <span>{syncMessage}</span>
                </div>
              )}

              {/* Sub-tab selector */}
              <div className="flex gap-2">
                <button
                  onClick={() => setProTab('work')}
                  className={`flex items-center gap-1.5 px-3 py-2 rounded-lg text-xs font-semibold border transition-colors ${
                    proTab === 'work'
                      ? 'bg-amber-500/15 text-amber-400 border-amber-500/40'
                      : 'bg-slate-950 text-slate-400 border-slate-800 hover:text-white'
                  }`}
                >
                  <Briefcase className="w-3.5 h-3.5" /> Riwayat Pekerjaan ({workExperiences.length})
                </button>
                <button
                  onClick={() => setProTab('project')}
                  className={`flex items-center gap-1.5 px-3 py-2 rounded-lg text-xs font-semibold border transition-colors ${
                    proTab === 'project'
                      ? 'bg-amber-500/15 text-amber-400 border-amber-500/40'
                      : 'bg-slate-950 text-slate-400 border-slate-800 hover:text-white'
                  }`}
                >
                  <FolderKanban className="w-3.5 h-3.5" /> Proyek ({projects.length})
                </button>
              </div>

              {proTab === 'work' && (
                <>
                  {/* Add/Edit form */}
                  <form onSubmit={handleCreateWork} className="space-y-3 p-4 rounded-2xl bg-slate-950 border border-slate-800">
                    <div className="flex items-center justify-between">
                      <p className="font-mono text-[10px] text-amber-400 uppercase tracking-wider font-bold">
                        {editingWorkId ? '✏️ Edit Riwayat Pekerjaan' : '+ Tambah Riwayat Pekerjaan'}
                      </p>
                      {editingWorkId && (
                        <button
                          type="button"
                          onClick={cancelEditWork}
                          className="text-[10px] font-semibold text-rose-400 hover:text-rose-300 border border-rose-500/30 px-2 py-1 rounded"
                        >
                          Batal Edit
                        </button>
                      )}
                    </div>
                    <div className="grid grid-cols-2 gap-3">
                      <div>
                        <label className="block text-slate-300 font-mono mb-1">Jabatan / Posisi *</label>
                        <input type="text" required value={workPosition} onChange={(e) => setWorkPosition(e.target.value)} className="w-full p-2.5 rounded-xl bg-slate-900 border border-slate-800 text-white" />
                      </div>
                      <div>
                        <label className="block text-slate-300 font-mono mb-1">Perusahaan / Instansi *</label>
                        <input type="text" required value={workCompany} onChange={(e) => setWorkCompany(e.target.value)} className="w-full p-2.5 rounded-xl bg-slate-900 border border-slate-800 text-white" />
                      </div>
                    </div>
                    <div>
                      <label className="block text-slate-300 font-mono mb-1">Lokasi</label>
                      <input type="text" value={workLocation} onChange={(e) => setWorkLocation(e.target.value)} className="w-full p-2.5 rounded-xl bg-slate-900 border border-slate-800 text-white" />
                    </div>
                    <div className="grid grid-cols-3 gap-3">
                      <div>
                        <label className="block text-slate-300 font-mono mb-1">Tahun Mulai</label>
                        <input type="text" placeholder="2019" value={workStartDate} onChange={(e) => setWorkStartDate(e.target.value)} className="w-full p-2.5 rounded-xl bg-slate-900 border border-slate-800 text-white" />
                      </div>
                      <div>
                        <label className="block text-slate-300 font-mono mb-1">Tahun Selesai</label>
                        <input type="text" placeholder="2022" value={workEndDate} disabled={workIsCurrent} onChange={(e) => setWorkEndDate(e.target.value)} className="w-full p-2.5 rounded-xl bg-slate-900 border border-slate-800 text-white disabled:opacity-40" />
                      </div>
                      <div className="flex items-end pb-1">
                        <label className="flex items-center gap-2 text-slate-300">
                          <input type="checkbox" checked={workIsCurrent} onChange={(e) => setWorkIsCurrent(e.target.checked)} className="accent-amber-500" />
                          Masih bekerja
                        </label>
                      </div>
                    </div>
                    <div className="grid grid-cols-2 gap-3">
                      <div>
                        <label className="block text-slate-300 font-mono mb-1">Tipe</label>
                        <select value={workType} onChange={(e) => setWorkType(e.target.value)} className="w-full p-2.5 rounded-xl bg-slate-900 border border-slate-800 text-white">
                          <option value="Profesional">Profesional</option>
                          <option value="Pendidikan">Pendidikan</option>
                          <option value="Konsultan">Konsultan</option>
                          <option value="Lainnya">Lainnya</option>
                        </select>
                      </div>
                    </div>
                    <div>
                      <label className="block text-slate-300 font-mono mb-1">Deskripsi</label>
                      <textarea rows={2} value={workDescription} onChange={(e) => setWorkDescription(e.target.value)} className="w-full p-2.5 rounded-xl bg-slate-900 border border-slate-800 text-white" />
                    </div>
                    <div>
                      <label className="block text-slate-300 font-mono mb-1">Pencapaian (satu per baris)</label>
                      <textarea rows={3} placeholder={'Membangun sistem X\nMemimpin tim Y'} value={workAchievements} onChange={(e) => setWorkAchievements(e.target.value)} className="w-full p-2.5 rounded-xl bg-slate-900 border border-slate-800 text-white" />
                    </div>
                    <button type="submit" className="w-full py-2.5 rounded-xl bg-amber-500 text-slate-950 font-bold hover:bg-amber-400">
                      {editingWorkId ? 'Simpan Perubahan Pekerjaan' : '+ Tambah Riwayat Pekerjaan'}
                    </button>
                  </form>

                  {/* Existing list */}
                  <div className="space-y-2">
                    <p className="font-mono text-[10px] text-slate-400 uppercase tracking-wider font-bold">Daftar Riwayat Pekerjaan</p>
                    {workExperiences.length === 0 && (
                      <p className="text-slate-500">Belum ada data.</p>
                    )}
                    {workExperiences.map((w) => (
                      <div key={w.id} className="p-3 rounded-xl bg-slate-900/80 border border-slate-800 flex items-start justify-between gap-3">
                        <div className="min-w-0">
                          <p className="font-bold text-white text-xs truncate">{w.position}</p>
                          <p className="text-[11px] text-amber-300 font-medium">{w.company}</p>
                          <p className="text-[10px] font-mono text-slate-400 mt-0.5">{w.startDate} - {w.isCurrent ? 'Sekarang' : w.endDate} • {w.type}</p>
                        </div>
                        <div className="flex items-center gap-1.5 shrink-0">
                          <button
                            onClick={() => startEditWork(w)}
                            className="p-1.5 rounded-lg bg-sky-500/10 text-sky-400 hover:text-sky-300 border border-sky-500/30"
                            title="Edit"
                          >
                            <PenLine className="w-3.5 h-3.5" />
                          </button>
                          <button
                            onClick={() => onDeleteWorkExperience(w.id)}
                            className="p-1.5 rounded-lg bg-rose-500/10 text-rose-400 hover:text-rose-300 border border-rose-500/30"
                            title="Hapus"
                          >
                            <Trash2 className="w-3.5 h-3.5" />
                          </button>
                        </div>
                      </div>
                    ))}
                  </div>
                </>
              )}

              {proTab === 'project' && (
                <>
                  {/* Add/Edit form */}
                  <form onSubmit={handleCreateProject} className="space-y-3 p-4 rounded-2xl bg-slate-950 border border-slate-800">
                    <div className="flex items-center justify-between">
                      <p className="font-mono text-[10px] text-amber-400 uppercase tracking-wider font-bold">
                        {editingProjectId ? '✏️ Edit Proyek' : '+ Tambah Proyek'}
                      </p>
                      {editingProjectId && (
                        <button
                          type="button"
                          onClick={cancelEditProject}
                          className="text-[10px] font-semibold text-rose-400 hover:text-rose-300 border border-rose-500/30 px-2 py-1 rounded"
                        >
                          Batal Edit
                        </button>
                      )}
                    </div>
                    <div>
                      <label className="block text-slate-300 font-mono mb-1">Judul Proyek *</label>
                      <input type="text" required value={projTitle} onChange={(e) => setProjTitle(e.target.value)} className="w-full p-2.5 rounded-xl bg-slate-900 border border-slate-800 text-white" />
                    </div>
                    <div className="grid grid-cols-2 gap-3">
                      <div>
                        <label className="block text-slate-300 font-mono mb-1">Klien</label>
                        <input type="text" value={projClient} onChange={(e) => setProjClient(e.target.value)} className="w-full p-2.5 rounded-xl bg-slate-900 border border-slate-800 text-white" />
                      </div>
                      <div>
                        <label className="block text-slate-300 font-mono mb-1">Tahun</label>
                        <input type="text" placeholder="2024" value={projYear} onChange={(e) => setProjYear(e.target.value)} className="w-full p-2.5 rounded-xl bg-slate-900 border border-slate-800 text-white" />
                      </div>
                    </div>
                    <div className="grid grid-cols-2 gap-3">
                      <div>
                        <label className="block text-slate-300 font-mono mb-1">Kategori</label>
                        <input type="text" placeholder="Sistem Informasi" value={projCategory} onChange={(e) => setProjCategory(e.target.value)} className="w-full p-2.5 rounded-xl bg-slate-900 border border-slate-800 text-white" />
                      </div>
                      <div>
                        <label className="block text-slate-300 font-mono mb-1">Status</label>
                        <select value={projStatus} onChange={(e) => setProjStatus(e.target.value)} className="w-full p-2.5 rounded-xl bg-slate-900 border border-slate-800 text-white">
                          <option value="Selesai">Selesai</option>
                          <option value="Berjalan">Berjalan</option>
                          <option value="Ditunda">Ditunda</option>
                        </select>
                      </div>
                    </div>
                    <div>
                      <label className="block text-slate-300 font-mono mb-1">Deskripsi</label>
                      <textarea rows={2} value={projDescription} onChange={(e) => setProjDescription(e.target.value)} className="w-full p-2.5 rounded-xl bg-slate-900 border border-slate-800 text-white" />
                    </div>
                    <div>
                      <label className="block text-slate-300 font-mono mb-1">Teknologi (pisah koma)</label>
                      <input type="text" placeholder="Laravel, MySQL, React" value={projTechStack} onChange={(e) => setProjTechStack(e.target.value)} className="w-full p-2.5 rounded-xl bg-slate-900 border border-slate-800 text-white" />
                    </div>
                    <button type="submit" className="w-full py-2.5 rounded-xl bg-amber-500 text-slate-950 font-bold hover:bg-amber-400">
                      {editingProjectId ? 'Simpan Perubahan Proyek' : '+ Tambah Proyek'}
                    </button>
                  </form>

                  {/* Existing list */}
                  <div className="space-y-2">
                    <p className="font-mono text-[10px] text-slate-400 uppercase tracking-wider font-bold">Daftar Proyek</p>
                    {projects.length === 0 && (
                      <p className="text-slate-500">Belum ada data.</p>
                    )}
                    {projects.map((p) => (
                      <div key={p.id} className="p-3 rounded-xl bg-slate-900/80 border border-slate-800 flex items-start justify-between gap-3">
                        <div className="min-w-0">
                          <p className="font-bold text-white text-xs truncate">{p.title}</p>
                          {p.client && <p className="text-[11px] text-slate-300">{p.client}</p>}
                          <p className="text-[10px] font-mono text-slate-400 mt-0.5">{p.year || '-'} • {p.category || '-'} • {p.status}</p>
                        </div>
                        <div className="flex items-center gap-1.5 shrink-0">
                          <button
                            onClick={() => startEditProject(p)}
                            className="p-1.5 rounded-lg bg-sky-500/10 text-sky-400 hover:text-sky-300 border border-sky-500/30"
                            title="Edit"
                          >
                            <PenLine className="w-3.5 h-3.5" />
                          </button>
                          <button
                            onClick={() => onDeleteProject(p.id)}
                            className="p-1.5 rounded-lg bg-rose-500/10 text-rose-400 hover:text-rose-300 border border-rose-500/30"
                            title="Hapus"
                          >
                            <Trash2 className="w-3.5 h-3.5" />
                          </button>
                        </div>
                      </div>
                    ))}
                  </div>
                </>
              )}
            </div>
          )}

        </div>

        {/* Footer with Reset Data Option */}
        <div className="p-4 bg-slate-950 border-t border-slate-800 flex items-center justify-between">
          <button
            onClick={onResetData}
            className="flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs text-rose-400 hover:text-rose-300 bg-rose-500/10 border border-rose-500/30"
          >
            <RotateCcw className="w-3.5 h-3.5" />
            <span>Reset Data Ke Bawaan</span>
          </button>

          <button
            onClick={onClose}
            className="px-4 py-2 rounded-lg text-xs font-semibold bg-slate-900 text-slate-300 border border-slate-800"
          >
            Tutup
          </button>
        </div>

      </div>
    </div>
  );
};
