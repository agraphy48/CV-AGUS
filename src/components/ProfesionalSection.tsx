import React from 'react';
import { Briefcase, FolderKanban, GraduationCap, Code, CheckCircle2, ExternalLink, MapPin } from 'lucide-react';
import { WorkExperience, Project } from '../types';

interface ProfesionalSectionProps {
  workExperiences: WorkExperience[];
  projects: Project[];
}

export const ProfesionalSection: React.FC<ProfesionalSectionProps> = ({
  workExperiences,
  projects
}) => {
  return (
    <section id="profesional" className="py-16 md:py-24 relative border-t border-slate-800/60 bg-slate-950/50">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {/* Header */}
        <div className="mb-12">
          <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-mono font-semibold bg-amber-500/10 text-amber-400 border border-amber-500/30 mb-3">
            <span>02 • RIWAYAT & PORTOFOLIO PROFESIONAL</span>
          </div>
          <h2 className="text-2xl sm:text-4xl font-extrabold text-white tracking-tight">
            Pengalaman Kerja & Proyek yang Dikerjakan
          </h2>
          <p className="mt-2 text-slate-400 text-sm sm:text-base max-w-2xl">
            Riwayat pekerjaan sebagai tenaga profesional dan daftar proyek sistem informasi serta aplikasi yang pernah dikerjakan.
          </p>
        </div>

        <div className="grid grid-cols-1 lg:grid-cols-12 gap-8">

          {/* Left Column: Riwayat Pekerjaan (Span 6) */}
          <div className="lg:col-span-6 space-y-6">
            <div className="flex items-center gap-2.5 pb-2 border-b border-slate-800">
              <div className="p-2 rounded-lg bg-amber-500/10 text-amber-400 border border-amber-500/20">
                <Briefcase className="w-5 h-5" />
              </div>
              <h3 className="text-lg font-bold text-white">Riwayat Pekerjaan Profesional</h3>
            </div>

            <div className="relative pl-6 space-y-6 border-l border-slate-800/70">
              {workExperiences.map((work) => (
                <div key={work.id} className="relative">
                  <span className="absolute -left-[26px] top-1.5 w-2.5 h-2.5 rounded-full bg-amber-400 ring-4 ring-amber-500/20"></span>

                  <div className="bento-card rounded-2xl p-5 border border-slate-800 bg-slate-900/80 hover:border-amber-500/40 transition-colors">
                    <div className="flex items-center justify-between mb-2 flex-wrap gap-2">
                      <span className="inline-flex items-center gap-1.5 text-[10px] font-mono font-bold px-2 py-0.5 rounded bg-amber-500/10 text-amber-400 border border-amber-500/30">
                        {work.type === 'Pendidikan' ? <GraduationCap className="w-3 h-3" /> : <Code className="w-3 h-3" />}
                        {work.type}
                      </span>
                      <span className="text-xs font-mono text-slate-400">
                        {work.startDate} - {work.isCurrent ? 'Sekarang' : work.endDate}
                      </span>
                    </div>

                    <h4 className="text-sm font-bold text-white">{work.position}</h4>
                    <p className="text-xs text-amber-300 font-medium mt-0.5">{work.company}</p>

                    {work.location && (
                      <p className="flex items-center gap-1 text-[11px] text-slate-400 mt-1">
                        <MapPin className="w-3 h-3" /> {work.location}
                      </p>
                    )}

                    {work.description && (
                      <p className="text-xs text-slate-300 leading-relaxed mt-2">{work.description}</p>
                    )}

                    {work.achievements && work.achievements.length > 0 && (
                      <ul className="mt-3 space-y-1.5">
                        {work.achievements.map((achievement, idx) => (
                          <li key={idx} className="flex items-start gap-1.5 text-[11px] text-slate-300">
                            <CheckCircle2 className="w-3.5 h-3.5 text-emerald-400 mt-0.5 shrink-0" />
                            <span>{achievement}</span>
                          </li>
                        ))}
                      </ul>
                    )}
                  </div>
                </div>
              ))}
            </div>
          </div>

          {/* Right Column: Proyek yang Dikerjakan (Span 6) */}
          <div className="lg:col-span-6 space-y-6">
            <div className="flex items-center gap-2.5 pb-2 border-b border-slate-800">
              <div className="p-2 rounded-lg bg-sky-500/10 text-sky-400 border border-sky-500/20">
                <FolderKanban className="w-5 h-5" />
              </div>
              <h3 className="text-lg font-bold text-white">Proyek yang Sudah Dikerjakan</h3>
            </div>

            <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
              {projects.map((project) => (
                <div
                  key={project.id}
                  className="bento-card rounded-2xl p-5 border border-slate-800 bg-slate-900/80 hover:border-sky-500/40 transition-colors flex flex-col"
                >
                  <div className="flex items-center justify-between mb-3 flex-wrap gap-2">
                    <span className="text-[10px] font-mono font-bold px-2 py-0.5 rounded bg-sky-500/10 text-sky-400 border border-sky-500/30">
                      {project.category}
                    </span>
                    <div className="flex items-center gap-2">
                      {project.year && (
                        <span className="text-xs font-mono text-slate-400">{project.year}</span>
                      )}
                      {project.status && (
                        <span className="text-[10px] font-mono px-2 py-0.5 rounded bg-emerald-500/15 text-emerald-300 border border-emerald-500/30">
                          {project.status}
                        </span>
                      )}
                    </div>
                  </div>

                  <h4 className="text-sm font-bold text-white leading-snug">{project.title}</h4>

                  {project.client && (
                    <p className="text-[11px] text-slate-400 mt-0.5">Klien: {project.client}</p>
                  )}

                  {project.description && (
                    <p className="text-xs text-slate-300 leading-relaxed mt-2">{project.description}</p>
                  )}

                  {project.techStack && project.techStack.length > 0 && (
                    <div className="flex flex-wrap gap-1.5 mt-3">
                      {project.techStack.map((tech, idx) => (
                        <span
                          key={idx}
                          className="text-[10px] font-mono px-2 py-0.5 rounded bg-slate-950 text-slate-300 border border-slate-800"
                        >
                          {tech}
                        </span>
                      ))}
                    </div>
                  )}

                  {project.link && (
                    <a
                      href={project.link}
                      target="_blank"
                      rel="noopener noreferrer"
                      className="inline-flex items-center gap-1.5 text-[11px] font-semibold text-sky-400 hover:text-sky-300 mt-3 pt-3 border-t border-slate-800/80"
                    >
                      Lihat Detail <ExternalLink className="w-3 h-3" />
                    </a>
                  )}
                </div>
              ))}
            </div>
          </div>

        </div>

      </div>
    </section>
  );
};
