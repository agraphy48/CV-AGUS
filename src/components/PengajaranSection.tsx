import React, { useState } from 'react';
import { BookOpen, Search, Filter, ExternalLink, BrainCircuit, BarChart3, CodeXml, Database, Globe, Cpu, ArrowUpRight, GraduationCap, CheckCircle2 } from 'lucide-react';
import { Course } from '../types';

interface PengajaranSectionProps {
  courses: Course[];
  onSelectCourse: (course: Course) => void;
}

export const PengajaranSection: React.FC<PengajaranSectionProps> = ({ courses, onSelectCourse }) => {
  const [searchTerm, setSearchTerm] = useState('');
  const [programFilter, setProgramFilter] = useState<'All' | 'D3' | 'D4'>('All');

  const filteredCourses = courses.filter(course => {
    const matchesSearch = course.title.toLowerCase().includes(searchTerm.toLowerCase()) ||
                          course.code.toLowerCase().includes(searchTerm.toLowerCase()) ||
                          course.description.toLowerCase().includes(searchTerm.toLowerCase());
    
    const matchesProgram = programFilter === 'All' || course.program.includes(programFilter);

    return matchesSearch && matchesProgram;
  });

  const getCourseIcon = (iconName: string) => {
    switch (iconName) {
      case 'BrainCircuit': return <BrainCircuit className="w-5 h-5 text-amber-400" />;
      case 'BarChart3': return <BarChart3 className="w-5 h-5 text-sky-400" />;
      case 'CodeXml': return <CodeXml className="w-5 h-5 text-emerald-400" />;
      case 'Database': return <Database className="w-5 h-5 text-purple-400" />;
      case 'Globe': return <Globe className="w-5 h-5 text-blue-400" />;
      case 'Cpu': return <Cpu className="w-5 h-5 text-orange-400" />;
      default: return <BookOpen className="w-5 h-5 text-amber-400" />;
    }
  };

  return (
    <section id="pengajaran" className="py-16 md:py-24 relative border-t border-slate-800/60">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        {/* Header */}
        <div className="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-6">
          <div>
            <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-mono font-semibold bg-amber-500/10 text-amber-400 border border-amber-500/30 mb-3">
              <span>03 • DHARMA 1 — PENDIDIKAN & PENGAJARAN</span>
            </div>
            <h2 className="text-2xl sm:text-4xl font-extrabold text-white tracking-tight">
              Mata Kuliah Yang Diampu
            </h2>
            <p className="mt-2 text-slate-400 text-sm sm:text-base max-w-2xl">
              Model pengajaran berbasis Case Method & Project-Based Learning (PBL) untuk membentuk skill teknis industri vokasi POLSRI.
            </p>
          </div>

          {/* Search & Program Filter */}
          <div className="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
            
            {/* Search Input */}
            <div className="relative">
              <Search className="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" />
              <input
                type="text"
                placeholder="Cari mata kuliah atau kode..."
                value={searchTerm}
                onChange={(e) => setSearchTerm(e.target.value)}
                className="w-full sm:w-64 pl-9 pr-4 py-2 rounded-xl text-xs bg-slate-900 text-slate-200 border border-slate-800 focus:border-amber-500/60 focus:outline-none transition-colors"
              />
            </div>

            {/* Filter Pills */}
            <div className="flex items-center gap-1 bg-slate-900 p-1 rounded-xl border border-slate-800">
              {(['All', 'D3', 'D4'] as const).map((filter) => (
                <button
                  key={filter}
                  onClick={() => setProgramFilter(filter)}
                  className={`px-3 py-1.5 rounded-lg text-xs font-medium transition-all ${
                    programFilter === filter
                      ? 'bg-amber-500 text-slate-950 font-semibold shadow-sm'
                      : 'text-slate-400 hover:text-white'
                  }`}
                >
                  {filter === 'All' ? 'Semua Prodi' : filter}
                </button>
              ))}
            </div>

          </div>
        </div>

        {/* Course Cards Grid */}
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          {filteredCourses.map((course) => (
            <div
              key={course.id}
              className="bento-card rounded-2xl p-6 border border-slate-800 bg-slate-900/80 flex flex-col justify-between hover:border-amber-500/40 transition-all duration-300 group"
            >
              <div>
                
                {/* Top Badge Info */}
                <div className="flex items-start justify-between gap-3 mb-4">
                  <div className="flex items-center gap-3">
                    <div className="p-2.5 rounded-xl bg-slate-950 border border-slate-800 group-hover:border-amber-500/30 transition-colors">
                      {getCourseIcon(course.iconName)}
                    </div>
                    <div>
                      <span className="text-xs font-mono font-bold text-amber-400">{course.code}</span>
                      <p className="text-[11px] text-slate-400 font-mono">Semester {course.semester} • {course.sks} SKS</p>
                    </div>
                  </div>

                  <span className="text-[10px] font-mono px-2.5 py-1 rounded-full bg-slate-800 text-slate-300 border border-slate-700/80 shrink-0">
                    {course.category}
                  </span>
                </div>

                {/* Course Title & English Subtitle */}
                <h3 className="text-lg font-bold text-white group-hover:text-amber-400 transition-colors leading-snug">
                  {course.title}
                </h3>
                <p className="text-xs text-slate-400 italic mb-3 font-serif-heading">
                  {course.englishTitle}
                </p>

                {/* Description */}
                <p className="text-xs text-slate-300 leading-relaxed line-clamp-3 mb-4">
                  {course.description}
                </p>

                {/* Learning Outcomes Badges */}
                <div className="space-y-1.5 mb-5">
                  <p className="text-[10px] font-mono text-slate-400 uppercase tracking-wider">Capaian Pembelajaran (CPL):</p>
                  <div className="space-y-1">
                    {course.learningOutcomes.slice(0, 2).map((cpl, idx) => (
                      <p key={idx} className="text-[11px] text-slate-300 flex items-start gap-1.5 line-clamp-1">
                        <CheckCircle2 className="w-3.5 h-3.5 text-emerald-400 shrink-0 mt-0.5" />
                        <span>{cpl}</span>
                      </p>
                    ))}
                  </div>
                </div>

              </div>

              {/* Bottom Footer Actions */}
              <div className="pt-4 border-t border-slate-800/80 flex items-center justify-between mt-auto">
                <span className="text-[11px] font-mono text-slate-400">
                  {course.program}
                </span>

                <button
                  onClick={() => onSelectCourse(course)}
                  className="flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-amber-500/10 hover:bg-amber-500/20 text-amber-400 border border-amber-500/30 transition-all"
                >
                  <span>Silabus & RPS</span>
                  <ArrowUpRight className="w-3.5 h-3.5" />
                </button>
              </div>

            </div>
          ))}
        </div>

        {filteredCourses.length === 0 && (
          <div className="text-center py-12 bg-slate-900/50 rounded-2xl border border-slate-800">
            <BookOpen className="w-10 h-10 text-slate-500 mx-auto mb-3" />
            <p className="text-sm text-slate-300 font-semibold">Tidak ada mata kuliah yang cocok dengan kata kunci.</p>
            <p className="text-xs text-slate-500 mt-1">Coba gunakan kata kunci lain atau pilih filter 'Semua Prodi'.</p>
          </div>
        )}

      </div>
    </section>
  );
};
