import React, { useState } from 'react';
import { X, Plus, RotateCcw, Save, Settings, BookOpen, FileText, CheckCircle2 } from 'lucide-react';
import { Profile, Course, Publication, PkMProject } from '../types';

interface AdminModalProps {
  isOpen: boolean;
  onClose: () => void;
  profile: Profile;
  courses: Course[];
  publications: Publication[];
  onUpdateProfile: (p: Profile) => void;
  onAddCourse: (c: Course) => void;
  onAddPublication: (p: Publication) => void;
  onResetData: () => void;
}

export const AdminModal: React.FC<AdminModalProps> = ({
  isOpen,
  onClose,
  profile,
  courses,
  publications,
  onUpdateProfile,
  onAddCourse,
  onAddPublication,
  onResetData
}) => {
  const [activeTab, setActiveTab] = useState<'profile' | 'addPub' | 'addCourse'>('profile');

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

  const [message, setMessage] = useState<string | null>(null);

  if (!isOpen) return null;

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
    setMessage('Profil & Statistik berhasil diperbarui!');
    setTimeout(() => setMessage(null), 2500);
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
    setMessage('Publikasi baru berhasil ditambahkan!');
    setPubTitle('');
    setPubAbstract('');
    setTimeout(() => setMessage(null), 2500);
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
    setMessage('Mata kuliah baru berhasil ditambahkan!');
    setCourseTitle('');
    setTimeout(() => setMessage(null), 2500);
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
        <div className="flex border-b border-slate-800 bg-slate-950 px-4">
          <button
            onClick={() => setActiveTab('profile')}
            className={`px-4 py-2.5 text-xs font-semibold border-b-2 transition-colors ${
              activeTab === 'profile'
                ? 'border-amber-400 text-amber-400'
                : 'border-transparent text-slate-400 hover:text-white'
            }`}
          >
            Edit Bio Stats
          </button>
          <button
            onClick={() => setActiveTab('addPub')}
            className={`px-4 py-2.5 text-xs font-semibold border-b-2 transition-colors ${
              activeTab === 'addPub'
                ? 'border-amber-400 text-amber-400'
                : 'border-transparent text-slate-400 hover:text-white'
            }`}
          >
            + Tambah Publikasi
          </button>
          <button
            onClick={() => setActiveTab('addCourse')}
            className={`px-4 py-2.5 text-xs font-semibold border-b-2 transition-colors ${
              activeTab === 'addCourse'
                ? 'border-amber-400 text-amber-400'
                : 'border-transparent text-slate-400 hover:text-white'
            }`}
          >
            + Tambah Mata Kuliah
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
