import React, { useState } from 'react';
import { MapPin, Users, Calendar, CheckCircle2, Image as ImageIcon, Sparkles, X } from 'lucide-react';
import { PkMProject } from '../types';

interface PkmSectionProps {
  pkmProjects: PkMProject[];
}

export const PkmSection: React.FC<PkmSectionProps> = ({ pkmProjects }) => {
  const [selectedGalleryImage, setSelectedGalleryImage] = useState<string | null>(null);

  return (
    <section id="pkm" className="py-16 md:py-24 relative border-t border-slate-800/60">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        {/* Header */}
        <div className="mb-12">
          <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-mono font-semibold bg-amber-500/10 text-amber-400 border border-amber-500/30 mb-3">
            <span>05 • DHARMA 3 — PENGABDIAN KEPADA MASYARAKAT</span>
          </div>
          <h2 className="text-2xl sm:text-4xl font-extrabold text-white tracking-tight">
            PkM Untuk Masyarakat & UMKM Sumsel
          </h2>
          <p className="mt-2 text-slate-400 text-sm sm:text-base max-w-2xl">
            Penerapan teknologi tepat guna, pelatihan pemasaran digital, dan pendampingan transformasi sistem informasi daerah.
          </p>
        </div>

        {/* PkM Projects Grid */}
        <div className="grid grid-cols-1 lg:grid-cols-2 gap-8">
          {pkmProjects.map((project) => (
            <div
              key={project.id}
              className="bento-card rounded-2xl border border-slate-800 bg-slate-900/80 overflow-hidden flex flex-col justify-between hover:border-amber-500/40 transition-all duration-300 group"
            >
              <div>
                
                {/* Project Image Header */}
                <div 
                  className="relative aspect-square overflow-hidden bg-slate-950 cursor-pointer group/img"
                  onClick={() => setSelectedGalleryImage(project.imageUrl)}
                >
                  <img
                    src={project.imageUrl}
                    alt={project.title}
                    className="w-full h-full object-cover object-center group-hover/img:scale-105 transition-transform duration-500"
                    loading="lazy"
                  />
                  <div className="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/30 to-transparent"></div>
                  
                  {/* Top Badges */}
                  <div className="absolute top-3 left-3 right-3 flex items-center justify-between">
                    <span className="text-[10px] font-mono font-bold px-2.5 py-1 rounded-full bg-slate-950/80 backdrop-blur-md text-amber-400 border border-amber-500/30">
                      Tahun {project.year}
                    </span>
                    
                    <span className="text-[10px] font-mono px-2.5 py-1 rounded-full bg-slate-950/80 backdrop-blur-md text-slate-200 border border-slate-700/80 flex items-center gap-1">
                      <ImageIcon className="w-3 h-3 text-amber-400" />
                      Galeri Foto
                    </span>
                  </div>

                  {/* Bottom Image Overlay Title */}
                  <div className="absolute bottom-3 left-3 right-3">
                    <h3 className="text-base sm:text-lg font-bold text-white group-hover:text-amber-400 transition-colors leading-snug">
                      {project.title}
                    </h3>
                  </div>
                </div>

                {/* Content Details */}
                <div className="p-6 space-y-4">
                  
                  {/* Location & Partner badges */}
                  <div className="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
                    <div className="p-2.5 rounded-lg bg-slate-950/60 border border-slate-800/80 flex items-start gap-2">
                      <MapPin className="w-4 h-4 text-amber-400 shrink-0 mt-0.5" />
                      <div>
                        <p className="text-[10px] font-mono text-slate-400 uppercase">Lokasi Kegiatan</p>
                        <p className="text-slate-200 mt-0.5 font-medium">{project.location}</p>
                      </div>
                    </div>

                    <div className="p-2.5 rounded-lg bg-slate-950/60 border border-slate-800/80 flex items-start gap-2">
                      <Users className="w-4 h-4 text-sky-400 shrink-0 mt-0.5" />
                      <div>
                        <p className="text-[10px] font-mono text-slate-400 uppercase">Mitra / Sasaran</p>
                        <p className="text-slate-200 mt-0.5 font-medium">{project.targetCommunity}</p>
                      </div>
                    </div>
                  </div>

                  {/* Description */}
                  <p className="text-xs text-slate-300 leading-relaxed">
                    {project.description}
                  </p>

                  {/* Key Outcomes */}
                  <div className="space-y-2 pt-2">
                    <p className="text-[11px] font-mono text-slate-400 uppercase tracking-wider font-semibold">
                      Dampak & Luaran Utama Kegiatan:
                    </p>
                    <ul className="space-y-1.5">
                      {project.outcomes.map((outcome, idx) => (
                        <li key={idx} className="text-xs text-slate-300 flex items-start gap-2">
                          <CheckCircle2 className="w-4 h-4 text-emerald-400 shrink-0 mt-0.5" />
                          <span>{outcome}</span>
                        </li>
                      ))}
                    </ul>
                  </div>

                </div>

              </div>

              {/* Funding Footer */}
              {project.fundingSource && (
                <div className="p-4 bg-slate-950/80 border-t border-slate-800/80 flex items-center justify-between text-xs text-slate-400">
                  <span className="font-mono text-[11px]">Sumber Pendanaan:</span>
                  <span className="font-mono text-amber-400 text-[11px] font-semibold">{project.fundingSource}</span>
                </div>
              )}

            </div>
          ))}
        </div>

      </div>

      {/* Image Modal Lightbox */}
      {selectedGalleryImage && (
        <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/90 backdrop-blur-md animate-in fade-in duration-200">
          <div className="relative max-w-4xl w-full bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow-2xl">
            
            <button
              onClick={() => setSelectedGalleryImage(null)}
              className="absolute top-4 right-4 p-2 rounded-full bg-slate-950/80 text-slate-300 hover:text-white border border-slate-800 z-10"
            >
              <X className="w-5 h-5" />
            </button>

            <div className="p-2">
              <img
                src={selectedGalleryImage}
                alt="Dokumentasi PkM POLSRI"
                className="w-full max-h-[80vh] object-contain rounded-xl bg-slate-950"
              />
            </div>

            <div className="p-4 bg-slate-950 border-t border-slate-800 flex items-center justify-between text-xs text-slate-300">
              <span className="font-mono text-amber-400 flex items-center gap-1.5">
                <Sparkles className="w-4 h-4" />
                Dokumentasi Resmi Kegiatan Pengabdian Masyarakat POLSRI
              </span>
              <button
                onClick={() => setSelectedGalleryImage(null)}
                className="px-3 py-1 rounded bg-slate-800 hover:bg-slate-700 text-white font-medium"
              >
                Tutup
              </button>
            </div>

          </div>
        </div>
      )}

    </section>
  );
};
