import React from 'react';
import { X, BookOpen, Clock, GraduationCap, CheckCircle2, FileText, ExternalLink, Calendar, ListChecks, Bookmark } from 'lucide-react';
import { Course } from '../types';

interface CourseModalProps {
  course: Course | null;
  onClose: () => void;
}

export const CourseModal: React.FC<CourseModalProps> = ({ course, onClose }) => {
  if (!course) return null;

  return (
    <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-md animate-in fade-in duration-200">
      <div className="relative max-w-3xl w-full max-h-[90vh] bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow-2xl flex flex-col">
        
        {/* Modal Header */}
        <div className="p-6 bg-slate-950 border-b border-slate-800 flex items-start justify-between">
          <div>
            <div className="flex items-center gap-2 mb-2">
              <span className="text-xs font-mono font-bold px-2.5 py-0.5 rounded bg-amber-500/10 text-amber-400 border border-amber-500/30">
                {course.code}
              </span>
              <span className="text-xs font-mono text-slate-400">
                Semester {course.semester} • {course.sks} SKS
              </span>
              <span className="text-xs font-mono text-emerald-400 bg-emerald-500/10 px-2 py-0.5 rounded">
                {course.category}
              </span>
            </div>

            <h3 className="text-xl font-bold text-white leading-tight">
              {course.title}
            </h3>
            <p className="text-xs text-slate-400 italic mt-0.5 font-serif-heading">
              {course.englishTitle} — {course.program}
            </p>
          </div>

          <button
            onClick={onClose}
            className="p-2 rounded-lg bg-slate-900 text-slate-400 hover:text-white border border-slate-800 transition-colors"
          >
            <X className="w-5 h-5" />
          </button>
        </div>

        {/* Modal Scrollable Body */}
        <div className="p-6 overflow-y-auto space-y-6 text-xs text-slate-300">
          
          {/* Deskripsi & Syarat */}
          <div className="p-4 rounded-xl bg-slate-950/80 border border-slate-800 space-y-2">
            <h4 className="font-bold text-white uppercase font-mono text-[11px] text-amber-400 flex items-center gap-1.5">
              <BookOpen className="w-4 h-4" /> Deskripsi Mata Kuliah
            </h4>
            <p className="leading-relaxed">{course.description}</p>
            {course.prerequisites && (
              <p className="text-[11px] text-slate-400 font-mono pt-1">
                <strong className="text-slate-300">Prasyarat:</strong> {course.prerequisites}
              </p>
            )}
          </div>

          {/* Capaian Pembelajaran Lulusan (CPL) */}
          <div className="space-y-2">
            <h4 className="font-bold text-white uppercase font-mono text-[11px] text-amber-400 flex items-center gap-1.5">
              <ListChecks className="w-4 h-4" /> Capaian Pembelajaran Mata Kuliah (CPMK)
            </h4>
            <div className="grid grid-cols-1 gap-2">
              {course.learningOutcomes.map((cpl, idx) => (
                <div key={idx} className="p-3 rounded-lg bg-slate-950/60 border border-slate-800 flex items-start gap-2.5">
                  <CheckCircle2 className="w-4 h-4 text-emerald-400 shrink-0 mt-0.5" />
                  <span className="leading-snug">{cpl}</span>
                </div>
              ))}
            </div>
          </div>

          {/* Rencana Pembelajaran Mingguan (RPS) */}
          {course.syllabus && course.syllabus.length > 0 && (
            <div className="space-y-3">
              <h4 className="font-bold text-white uppercase font-mono text-[11px] text-amber-400 flex items-center gap-1.5">
                <Calendar className="w-4 h-4" /> Rencana Pembelajaran Semester (RPS)
              </h4>
              <div className="space-y-2.5">
                {course.syllabus.map((weekItem) => (
                  <div key={weekItem.week} className="p-3.5 rounded-xl bg-slate-950/80 border border-slate-800">
                    <div className="flex items-center justify-between mb-1.5">
                      <span className="text-[10px] font-mono font-bold bg-amber-500/20 text-amber-300 px-2 py-0.5 rounded">
                        Minggu ke-{weekItem.week}
                      </span>
                      <span className="text-[11px] font-medium text-slate-200">{weekItem.topic}</span>
                    </div>
                    <p className="text-slate-400 text-[11px] mb-2">{weekItem.outcomes}</p>
                    <div className="flex flex-wrap gap-1">
                      {weekItem.subTopics.map((st, sIdx) => (
                        <span key={sIdx} className="text-[10px] font-mono bg-slate-900 text-slate-300 px-2 py-0.5 rounded border border-slate-800">
                          • {st}
                        </span>
                      ))}
                    </div>
                  </div>
                ))}
              </div>
            </div>
          )}

          {/* Buku Teks Referensi */}
          {course.recommendedTextbooks && (
            <div className="space-y-2">
              <h4 className="font-bold text-white uppercase font-mono text-[11px] text-amber-400 flex items-center gap-1.5">
                <Bookmark className="w-4 h-4" /> Buku Referensi Utama
              </h4>
              <ul className="list-disc list-inside space-y-1 text-slate-400">
                {course.recommendedTextbooks.map((tb, idx) => (
                  <li key={idx} className="leading-relaxed">{tb}</li>
                ))}
              </ul>
            </div>
          )}

        </div>

        {/* Modal Footer */}
        <div className="p-4 bg-slate-950 border-t border-slate-800 flex items-center justify-between">
          {course.materialsUrl ? (
            <a
              href={course.materialsUrl}
              target="_blank"
              rel="noopener noreferrer"
              className="flex items-center gap-1.5 px-4 py-2 rounded-lg text-xs font-bold bg-amber-500 hover:bg-amber-400 text-slate-950 transition-colors"
            >
              <span>Akses Materi E-Learning Polsri</span>
              <ExternalLink className="w-3.5 h-3.5" />
            </a>
          ) : (
            <span className="text-xs font-mono text-slate-500">Materi Perkuliahan Terbatas</span>
          )}

          <button
            onClick={onClose}
            className="px-4 py-2 rounded-lg text-xs font-semibold bg-slate-900 hover:bg-slate-800 text-slate-300 border border-slate-800"
          >
            Tutup
          </button>
        </div>

      </div>
    </div>
  );
};
