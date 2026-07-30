import React, { useState, useEffect } from 'react';
import { Search, X, BookOpen, FileText, Users, BadgeCheck, ArrowRight } from 'lucide-react';
import { Course, Publication, PkMProject, Certification } from '../types';

interface SearchModalProps {
  courses: Course[];
  publications: Publication[];
  pkmProjects: PkMProject[];
  certifications: Certification[];
  isOpen: boolean;
  onClose: () => void;
  onSelectCourse: (c: Course) => void;
  onSelectPublication: (p: Publication) => void;
}

export const SearchModal: React.FC<SearchModalProps> = ({
  courses,
  publications,
  pkmProjects,
  certifications,
  isOpen,
  onClose,
  onSelectCourse,
  onSelectPublication
}) => {
  const [query, setQuery] = useState('');

  useEffect(() => {
    const handleKeyDown = (e: KeyboardEvent) => {
      if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
        e.preventDefault();
        if (isOpen) onClose();
        else {
          // Open handled by parent, but Esc works
        }
      }
      if (e.key === 'Escape' && isOpen) {
        onClose();
      }
    };
    window.addEventListener('keydown', handleKeyDown);
    return () => window.removeEventListener('keydown', handleKeyDown);
  }, [isOpen, onClose]);

  if (!isOpen) return null;

  const matchedCourses = courses.filter(c =>
    c.title.toLowerCase().includes(query.toLowerCase()) ||
    c.code.toLowerCase().includes(query.toLowerCase()) ||
    c.description.toLowerCase().includes(query.toLowerCase())
  );

  const matchedPublications = publications.filter(p =>
    p.title.toLowerCase().includes(query.toLowerCase()) ||
    p.authors.some(a => a.toLowerCase().includes(query.toLowerCase())) ||
    p.keywords.some(k => k.toLowerCase().includes(query.toLowerCase()))
  );

  const matchedPkm = pkmProjects.filter(p =>
    p.title.toLowerCase().includes(query.toLowerCase()) ||
    p.location.toLowerCase().includes(query.toLowerCase()) ||
    p.targetCommunity.toLowerCase().includes(query.toLowerCase())
  );

  const matchedCerts = certifications.filter(c =>
    c.title.toLowerCase().includes(query.toLowerCase()) ||
    c.issuer.toLowerCase().includes(query.toLowerCase())
  );

  const hasResults = query.trim() !== '' && (
    matchedCourses.length > 0 ||
    matchedPublications.length > 0 ||
    matchedPkm.length > 0 ||
    matchedCerts.length > 0
  );

  return (
    <div className="fixed inset-0 z-50 flex items-start justify-center pt-20 p-4 bg-slate-950/80 backdrop-blur-md animate-in fade-in duration-200">
      <div className="relative max-w-2xl w-full bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow-2xl flex flex-col">
        
        {/* Search Bar Input */}
        <div className="p-4 bg-slate-950 border-b border-slate-800 flex items-center gap-3">
          <Search className="w-5 h-5 text-amber-400 shrink-0" />
          <input
            type="text"
            autoFocus
            placeholder="Cari mata kuliah, paper riset, PkM, atau sertifikasi..."
            value={query}
            onChange={(e) => setQuery(e.target.value)}
            className="w-full bg-transparent text-sm text-white placeholder-slate-500 focus:outline-none font-medium"
          />
          <button
            onClick={onClose}
            className="p-1 rounded bg-slate-900 text-slate-400 hover:text-white border border-slate-800"
          >
            <X className="w-4 h-4" />
          </button>
        </div>

        {/* Results Body */}
        <div className="max-h-[60vh] overflow-y-auto p-4 space-y-4 text-xs">
          
          {query.trim() === '' && (
            <div className="py-8 text-center text-slate-500">
              <Search className="w-8 h-8 mx-auto mb-2 opacity-50 text-amber-400" />
              <p className="font-semibold text-slate-400">Ketik kata kunci pencarian</p>
              <p className="text-[11px] mt-0.5">Contoh: "Data Mining", "MongoDB", "PWA", "BNSP", "SINTA 2"</p>
            </div>
          )}

          {query.trim() !== '' && !hasResults && (
            <div className="py-8 text-center text-slate-500">
              <p className="font-semibold text-slate-300">Tidak ada hasil ditemukan untuk "{query}"</p>
              <p className="text-[11px] mt-0.5">Coba cari dengan kata kunci lain.</p>
            </div>
          )}

          {/* Matched Courses */}
          {matchedCourses.length > 0 && (
            <div className="space-y-2">
              <p className="font-mono text-[10px] text-amber-400 uppercase tracking-wider font-bold flex items-center gap-1.5">
                <BookOpen className="w-3.5 h-3.5" /> Mata Kuliah ({matchedCourses.length})
              </p>
              {matchedCourses.map(c => (
                <div
                  key={c.id}
                  onClick={() => { onClose(); onSelectCourse(c); }}
                  className="p-3 rounded-xl bg-slate-950/80 hover:bg-slate-800/80 border border-slate-800/80 cursor-pointer flex items-center justify-between group transition-colors"
                >
                  <div>
                    <span className="font-mono font-bold text-amber-400 text-[11px] mr-2">{c.code}</span>
                    <span className="font-bold text-white group-hover:text-amber-300">{c.title}</span>
                    <p className="text-[11px] text-slate-400">{c.program} • Semester {c.semester}</p>
                  </div>
                  <ArrowRight className="w-4 h-4 text-slate-500 group-hover:text-amber-400 group-hover:translate-x-0.5 transition-all" />
                </div>
              ))}
            </div>
          )}

          {/* Matched Publications */}
          {matchedPublications.length > 0 && (
            <div className="space-y-2">
              <p className="font-mono text-[10px] text-sky-400 uppercase tracking-wider font-bold flex items-center gap-1.5">
                <FileText className="w-3.5 h-3.5" /> Publikasi & Paper ({matchedPublications.length})
              </p>
              {matchedPublications.map(p => (
                <div
                  key={p.id}
                  onClick={() => { onClose(); onSelectPublication(p); }}
                  className="p-3 rounded-xl bg-slate-950/80 hover:bg-slate-800/80 border border-slate-800/80 cursor-pointer flex items-center justify-between group transition-colors"
                >
                  <div>
                    <span className="font-mono font-bold text-sky-400 text-[10px] mr-2 px-1.5 py-0.5 rounded bg-sky-500/10 border border-sky-500/30">
                      {p.indexation}
                    </span>
                    <span className="font-bold text-white group-hover:text-sky-300">{p.title}</span>
                    <p className="text-[11px] text-slate-400">{p.journalOrConference} ({p.year})</p>
                  </div>
                  <ArrowRight className="w-4 h-4 text-slate-500 group-hover:text-sky-400 group-hover:translate-x-0.5 transition-all" />
                </div>
              ))}
            </div>
          )}

          {/* Matched PkM */}
          {matchedPkm.length > 0 && (
            <div className="space-y-2">
              <p className="font-mono text-[10px] text-emerald-400 uppercase tracking-wider font-bold flex items-center gap-1.5">
                <Users className="w-3.5 h-3.5" /> Pengabdian Masyarakat ({matchedPkm.length})
              </p>
              {matchedPkm.map(p => (
                <div
                  key={p.id}
                  onClick={() => {
                    onClose();
                    const el = document.getElementById('pkm');
                    if (el) el.scrollIntoView({ behavior: 'smooth' });
                  }}
                  className="p-3 rounded-xl bg-slate-950/80 hover:bg-slate-800/80 border border-slate-800/80 cursor-pointer flex items-center justify-between group transition-colors"
                >
                  <div>
                    <span className="font-bold text-white group-hover:text-emerald-300">{p.title}</span>
                    <p className="text-[11px] text-slate-400">{p.location} ({p.year})</p>
                  </div>
                  <ArrowRight className="w-4 h-4 text-slate-500 group-hover:text-emerald-400 group-hover:translate-x-0.5 transition-all" />
                </div>
              ))}
            </div>
          )}

        </div>

        {/* Footer info */}
        <div className="p-3 bg-slate-950 border-t border-slate-800 flex items-center justify-between text-[11px] text-slate-500 font-mono">
          <span>Gunakan panah & tombol Esc untuk navigasi</span>
          <span>Pencarian Cepat Portal POLSRI</span>
        </div>

      </div>
    </div>
  );
};
