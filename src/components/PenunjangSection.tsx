import React from 'react';
import { BadgeCheck, Award, ShieldCheck, Users, GraduationCap, CheckCircle2 } from 'lucide-react';
import { Certification, Award as AwardType, Organization } from '../types';

interface PenunjangSectionProps {
  certifications: Certification[];
  awards: AwardType[];
  organizations: Organization[];
}

export const PenunjangSection: React.FC<PenunjangSectionProps> = ({
  certifications,
  awards,
  organizations
}) => {
  return (
    <section id="penunjang" className="py-16 md:py-24 relative border-t border-slate-800/60 bg-slate-950/50">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        {/* Header */}
        <div className="mb-12">
          <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-mono font-semibold bg-amber-500/10 text-amber-400 border border-amber-500/30 mb-3">
            <span>06 • PENUNJANG TRIDHARMA & PRESTASI</span>
          </div>
          <h2 className="text-2xl sm:text-4xl font-extrabold text-white tracking-tight">
            Sertifikasi Profesi, Penghargaan & Organisasi
          </h2>
          <p className="mt-2 text-slate-400 text-sm sm:text-base max-w-2xl">
            Sertifikasi pendidik nasional, lisensi kompetensi industri, penganugerahan ilmiah, dan keaktifan organisasi profesi IT.
          </p>
        </div>

        <div className="grid grid-cols-1 lg:grid-cols-12 gap-8">
          
          {/* Left Column: Sertifikasi Profesi (Span 7) */}
          <div className="lg:col-span-7 space-y-6">
            
            <div className="flex items-center gap-2.5 pb-2 border-b border-slate-800">
              <div className="p-2 rounded-lg bg-amber-500/10 text-amber-400 border border-amber-500/20">
                <BadgeCheck className="w-5 h-5" />
              </div>
              <h3 className="text-lg font-bold text-white">Sertifikasi Profesi & Pendidik Terverifikasi</h3>
            </div>

            <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
              {certifications.map((cert) => (
                <div
                  key={cert.id}
                  className="bento-card rounded-2xl p-5 border border-slate-800 bg-slate-900/80 hover:border-amber-500/40 transition-colors flex flex-col justify-between"
                >
                  <div>
                    <div className="flex items-center justify-between mb-3">
                      <span className="text-[10px] font-mono font-bold px-2 py-0.5 rounded bg-amber-500/10 text-amber-400 border border-amber-500/30">
                        {cert.type}
                      </span>
                      <span className="text-xs font-mono text-slate-400">{cert.year}</span>
                    </div>

                    <h4 className="text-sm font-bold text-white mb-1.5 leading-snug">
                      {cert.title}
                    </h4>

                    <p className="text-xs text-slate-400 font-medium mb-3">
                      {cert.issuer}
                    </p>

                    {cert.certificateNo && (
                      <p className="text-[10px] font-mono text-slate-400 bg-slate-950 p-2 rounded border border-slate-800/80 truncate">
                        No: {cert.certificateNo}
                      </p>
                    )}
                  </div>

                  {cert.validUntil && (
                    <div className="pt-3 border-t border-slate-800/80 mt-3 flex items-center justify-between text-[11px] text-slate-400 font-mono">
                      <span>Masa Berlaku:</span>
                      <span className="text-emerald-400 font-semibold">s.d. {cert.validUntil}</span>
                    </div>
                  )}
                </div>
              ))}
            </div>

          </div>

          {/* Right Column: Penghargaan & Organisasi (Span 5) */}
          <div className="lg:col-span-5 space-y-8">
            
            {/* Awards Section */}
            <div className="space-y-4">
              <div className="flex items-center gap-2.5 pb-2 border-b border-slate-800">
                <div className="p-2 rounded-lg bg-sky-500/10 text-sky-400 border border-sky-500/20">
                  <Award className="w-5 h-5" />
                </div>
                <h3 className="text-lg font-bold text-white">Penghargaan & Penganugerahan</h3>
              </div>

              <div className="space-y-3">
                {awards.map((award) => (
                  <div
                    key={award.id}
                    className="p-4 rounded-xl bg-slate-900/90 border border-slate-800 hover:border-amber-500/30 transition-colors"
                  >
                    <div className="flex items-start justify-between gap-2 mb-1">
                      <span className="text-[10px] font-mono font-bold px-2 py-0.5 rounded bg-amber-500/20 text-amber-300">
                        {award.category}
                      </span>
                      <span className="text-xs font-mono text-slate-400">{award.year}</span>
                    </div>
                    <h4 className="text-sm font-bold text-white mt-1">{award.title}</h4>
                    <p className="text-xs text-slate-300 mt-0.5">{award.event}</p>
                    <p className="text-[11px] text-slate-400 font-mono mt-1">Penerbit: {award.issuer}</p>
                  </div>
                ))}
              </div>
            </div>

            {/* Organizations Section */}
            <div className="space-y-4">
              <div className="flex items-center gap-2.5 pb-2 border-b border-slate-800">
                <div className="p-2 rounded-lg bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                  <Users className="w-5 h-5" />
                </div>
                <h3 className="text-lg font-bold text-white">Organisasi & Keanggotaan Profesi</h3>
              </div>

              <div className="space-y-3">
                {organizations.map((org) => (
                  <div
                    key={org.id}
                    className="p-3.5 rounded-xl bg-slate-900/90 border border-slate-800 flex items-start gap-3"
                  >
                    <div className="w-2 h-2 rounded-full bg-emerald-400 mt-2 shrink-0"></div>
                    <div className="flex-1">
                      <div className="flex items-center justify-between">
                        <span className="text-xs font-bold text-white">{org.role}</span>
                        <span className="text-[10px] font-mono text-slate-400 bg-slate-950 px-2 py-0.5 rounded border border-slate-800">
                          {org.period}
                        </span>
                      </div>
                      <p className="text-xs text-slate-300 mt-0.5">{org.organizationName}</p>
                    </div>
                  </div>
                ))}
              </div>
            </div>

          </div>

        </div>

      </div>
    </section>
  );
};
