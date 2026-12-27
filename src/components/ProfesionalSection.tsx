import React, { useMemo, useState } from 'react';
import { motion } from 'motion/react';
import {
  Briefcase,
  FolderKanban,
  GraduationCap,
  Code,
  CheckCircle2,
  ExternalLink,
  MapPin,
  Sparkles,
  TrendingUp,
} from 'lucide-react';
import { WorkExperience, Project } from '../types';
import { FLAGSHIP_PROJECTS, FlagshipProject } from '../data/socialLinks';

interface ProfesionalSectionProps {
  workExperiences: WorkExperience[];
  projects: Project[];
}

export const ProfesionalSection: React.FC<ProfesionalSectionProps> = ({
  workExperiences,
  projects,
}) => {
  const [selectedCategory, setSelectedCategory] = useState<string>('Semua');

  // Merge the 5 core flagship projects with any extra projects managed in Laravel/Filament (deduped by title)
  const mergedProjects = useMemo<(FlagshipProject | Project)[]>(() => {
    const seen = new Set(FLAGSHIP_PROJECTS.map((p) => p.title.toLowerCase()));
    const extras = (projects || []).filter((p) => !seen.has(p.title.toLowerCase()));
    return [...FLAGSHIP_PROJECTS, ...extras];
  }, [projects]);

  const categories = useMemo(() => {
    const cats = Array.from(new Set(mergedProjects.map((p) => p.category || 'Lainnya')));
    return ['Semua', ...cats];
  }, [mergedProjects]);

  const filteredProjects = useMemo(() => {
    if (selectedCategory === 'Semua') return mergedProjects;
    return mergedProjects.filter((p) => (p.category || 'Lainnya') === selectedCategory);
  }, [mergedProjects, selectedCategory]);

  return (
    <section
      id="profesional"
      className="py-12 sm:py-16 md:py-24 relative border-t border-slate-800/60 bg-slate-950/50"
    >
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {/* Header */}
        <motion.div
          initial={{ opacity: 0, y: 18 }}
          whileInView={{ opacity: 1, y: 0 }}
          viewport={{ once: true, amount: 0.2 }}
          transition={{ duration: 0.45 }}
          className="mb-10"
        >
          <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-mono font-semibold bg-amber-500/10 text-amber-400 border border-amber-500/30 mb-3">
            <span>02 • PORTOFOLIO PROYEK UNGGULAN & PENGALAMAN</span>
          </div>
          <h2 className="text-2xl sm:text-4xl font-extrabold text-white tracking-tight">
            Proyek Nyata & Rekam Jejak Profesional
          </h2>
          <p className="mt-2 text-slate-400 text-sm sm:text-base max-w-3xl">
            Implementasi langsung di sektor korporasi, pendidikan, keamanan siber, dan riset AI terapan — dirancang dengan arsitektur aman dan dampak terukur.
          </p>
        </motion.div>

        {/* Featured Projects Showcase (Full Width Priority) */}
        <div className="mb-14">
          <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 mb-6 border-b border-slate-800">
            <div className="flex items-center gap-2.5">
              <div className="p-2 rounded-lg bg-sky-500/10 text-sky-400 border border-sky-500/20">
                <FolderKanban className="w-5 h-5" />
              </div>
              <div>
                <h3 className="text-lg font-bold text-white">Proyek Unggulan (Featured Projects)</h3>
                <p className="text-xs text-slate-400">AI Multi-Agent, Enterprise Web, Cybersecurity & Explainable AI</p>
              </div>
            </div>

            {/* Category Filter Pills */}
            <div className="flex flex-wrap gap-1.5">
              {categories.map((cat) => (
                <button
                  key={cat}
                  onClick={() => setSelectedCategory(cat)}
                  className={`px-3 py-1.5 rounded-full text-xs font-medium transition-all border ${
                    selectedCategory === cat
                      ? 'bg-amber-500 text-slate-950 font-bold border-amber-400'
                      : 'bg-slate-900 text-slate-300 border-slate-800 hover:border-amber-500/40'
                  }`}
                >
                  {cat}
                </button>
              ))}
            </div>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            {filteredProjects.map((project, idx) => {
              const isFlagship = 'featured' in project && project.featured;
              const impact = 'impact' in project ? project.impact : null;
              return (
                <motion.div
                  key={project.id}
                  initial={{ opacity: 0, y: 18 }}
                  whileInView={{ opacity: 1, y: 0 }}
                  viewport={{ once: true, amount: 0.1 }}
                  transition={{ duration: 0.35, delay: Math.min(idx * 0.05, 0.25) }}
                  whileHover={{ y: -5 }}
                  className={`bento-card rounded-2xl p-5 flex flex-col justify-between ${
                    isFlagship ? 'border-amber-500/30 ring-1 ring-amber-500/10' : 'border-slate-800'
                  }`}
                >
                  <div>
                    <div className="flex items-center justify-between mb-3 flex-wrap gap-2">
                      <span className="inline-flex items-center gap-1 text-[10px] font-mono font-bold px-2.5 py-0.5 rounded-full bg-sky-500/15 text-sky-300 border border-sky-500/30">
                        {isFlagship && <Sparkles className="w-3 h-3 text-amber-400" />}
                        {project.category || 'Sistem Informasi'}
                      </span>
                      <div className="flex items-center gap-1.5">
                        {project.year && (
                          <span className="text-[11px] font-mono text-slate-400">{project.year}</span>
                        )}
                        {project.status && (
                          <span className="text-[10px] font-mono px-2 py-0.5 rounded bg-emerald-500/15 text-emerald-300 border border-emerald-500/30">
                            {project.status}
                          </span>
                        )}
                      </div>
                    </div>

                    <h4 className="text-base font-bold text-white leading-snug">{project.title}</h4>

                    {project.client && (
                      <p className="text-[11px] font-mono text-amber-400/90 mt-1">{project.client}</p>
                    )}

                    {project.description && (
                      <p className="text-xs text-slate-300 leading-relaxed mt-2.5">{project.description}</p>
                    )}

                    {impact && (
                      <div className="mt-3 p-2.5 rounded-xl bg-emerald-500/10 border border-emerald-500/20 flex items-start gap-2">
                        <TrendingUp className="w-3.5 h-3.5 text-emerald-400 shrink-0 mt-0.5" />
                        <p className="text-[11px] text-emerald-200 leading-snug">{impact}</p>
                      </div>
                    )}
                  </div>

                  <div className="mt-4 pt-3 border-t border-slate-800/80">
                    {project.techStack && project.techStack.length > 0 && (
                      <div className="flex flex-wrap gap-1.5">
                        {project.techStack.map((tech, tIdx) => (
                          <span
                            key={tIdx}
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
                        className="inline-flex items-center gap-1.5 text-[11px] font-semibold text-amber-400 hover:text-amber-300 mt-3"
                      >
                        Lihat Showcase / Detail <ExternalLink className="w-3 h-3" />
                      </a>
                    )}
                  </div>
                </motion.div>
              );
            })}
          </div>
        </div>

        {/* Work Experience Timeline */}
        <div>
          <div className="flex items-center gap-2.5 pb-3 mb-6 border-b border-slate-800">
            <div className="p-2 rounded-lg bg-amber-500/10 text-amber-400 border border-amber-500/20">
              <Briefcase className="w-5 h-5" />
            </div>
            <h3 className="text-lg font-bold text-white">Riwayat Pekerjaan & Peran Profesional</h3>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-3 gap-5">
            {workExperiences.map((work) => (
              <div
                key={work.id}
                className="bento-card rounded-2xl p-5 border border-slate-800 flex flex-col justify-between"
              >
                <div>
                  <div className="flex items-center justify-between mb-2.5 flex-wrap gap-2">
                    <span className="inline-flex items-center gap-1.5 text-[10px] font-mono font-bold px-2 py-0.5 rounded bg-amber-500/10 text-amber-400 border border-amber-500/30">
                      {work.type === 'Pendidikan' ? (
                        <GraduationCap className="w-3 h-3" />
                      ) : (
                        <Code className="w-3 h-3" />
                      )}
                      {work.type || 'Profesional'}
                    </span>
                    <span className="text-[11px] font-mono text-slate-400">
                      {work.startDate} – {work.isCurrent ? 'Sekarang' : work.endDate}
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
                    <p className="text-xs text-slate-300 leading-relaxed mt-2.5">{work.description}</p>
                  )}
                </div>

                {work.achievements && work.achievements.length > 0 && (
                  <ul className="mt-4 pt-3 border-t border-slate-800/70 space-y-1.5">
                    {work.achievements.map((achievement, idx) => (
                      <li key={idx} className="flex items-start gap-1.5 text-[11px] text-slate-300">
                        <CheckCircle2 className="w-3.5 h-3.5 text-emerald-400 mt-0.5 shrink-0" />
                        <span>{achievement}</span>
                      </li>
                    ))}
                  </ul>
                )}
              </div>
            ))}
          </div>
        </div>
      </div>
    </section>
  );
};
