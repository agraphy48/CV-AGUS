import React from 'react';
import { X, Printer, Download, FileText, CheckCircle2, GraduationCap, Building2, BookOpen, Award } from 'lucide-react';
import { Profile, Course, Publication, PkMProject, Certification } from '../types';

interface CvModalProps {
  profile: Profile;
  courses: Course[];
  publications: Publication[];
  pkmProjects: PkMProject[];
  certifications: Certification[];
  onClose: () => void;
}

export const CvModal: React.FC<CvModalProps> = ({
  profile,
  courses,
  publications,
  pkmProjects,
  certifications,
  onClose
}) => {
  const handlePrint = () => {
    window.print();
  };

  return (
    <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-md animate-in fade-in duration-200">
      <div className="relative max-w-4xl w-full max-h-[90vh] bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow-2xl flex flex-col">
        
        {/* Modal Header Actions */}
        <div className="p-4 bg-slate-950 border-b border-slate-800 flex items-center justify-between">
          <div className="flex items-center gap-2">
            <FileText className="w-5 h-5 text-amber-400" />
            <h3 className="text-sm font-bold text-white">Curriculum Vitae (CV) Akademik Dosen</h3>
          </div>

          <div className="flex items-center gap-2">
            <button
              onClick={handlePrint}
              className="flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-amber-500 hover:bg-amber-400 text-slate-950 transition-colors"
            >
              <Printer className="w-3.5 h-3.5" />
              <span>Cetak / Simpan PDF</span>
            </button>

            <button
              onClick={onClose}
              className="p-1.5 rounded-lg bg-slate-900 text-slate-400 hover:text-white border border-slate-800 transition-colors"
            >
              <X className="w-5 h-5" />
            </button>
          </div>
        </div>

        {/* Printable CV Content Document Body */}
        <div className="p-8 overflow-y-auto space-y-6 text-slate-200 text-xs bg-slate-950 print:bg-white print:text-slate-900">
          
          {/* Header CV */}
          <div className="border-b border-slate-800 pb-6 print:border-slate-300">
            <div className="flex justify-between items-start">
              <div>
                <h1 className="text-2xl font-extrabold text-white print:text-slate-900">
                  {profile.name}, {profile.degree}
                </h1>
                <p className="text-sm font-semibold text-amber-400 print:text-slate-700 mt-0.5">
                  {profile.title} • {profile.institution}
                </p>
                <p className="text-slate-400 print:text-slate-600 mt-1">
                  NIDN: {profile.nidn} | NIP: {profile.nip} | Jabatan: {profile.functionalRank} ({profile.employmentStatus})
                </p>
                <p className="text-slate-400 print:text-slate-600">
                  Email: {profile.email} | Lokasi: Kampus POLSRI Palembang
                </p>
              </div>

              <img
                src={profile.avatarUrl}
                alt={profile.name}
                className="w-16 h-16 rounded-full object-cover object-top border-2 border-amber-500/80 shrink-0"
              />
            </div>
          </div>

          {/* Ringkasan Profil */}
          <div className="space-y-2">
            <h2 className="text-sm font-bold font-mono text-amber-400 uppercase tracking-wider print:text-slate-900 border-b border-slate-800/80 pb-1">
              I. Ringkasan Kualifikasi Akademik
            </h2>
            <p className="leading-relaxed text-slate-300 print:text-slate-800">
              {profile.bio}
            </p>
          </div>

          {/* Pendidikan */}
          <div className="space-y-2">
            <h2 className="text-sm font-bold font-mono text-amber-400 uppercase tracking-wider print:text-slate-900 border-b border-slate-800/80 pb-1">
              II. Riwayat Pendidikan Formal
            </h2>
            <div className="space-y-2">
              <div className="flex justify-between">
                <div>
                  <p className="font-bold text-white print:text-slate-900">S2 — Magister Ilmu Komputer (M.Kom.)</p>
                  <p className="text-slate-400 print:text-slate-600">Universitas Bina Darma Palembang (Fokus: Data Mining & SI)</p>
                </div>
                <span className="font-mono text-slate-400">2014 - 2016</span>
              </div>

              <div className="flex justify-between">
                <div>
                  <p className="font-bold text-white print:text-slate-900">S1 — Teknik Informatika (S.Kom.)</p>
                  <p className="text-slate-400 print:text-slate-600">Universitas Sriwijaya (Fokus: Basis Data Relasional)</p>
                </div>
                <span className="font-mono text-slate-400">2007 - 2011</span>
              </div>
            </div>
          </div>

          {/* Pengajaran */}
          <div className="space-y-2">
            <h2 className="text-sm font-bold font-mono text-amber-400 uppercase tracking-wider print:text-slate-900 border-b border-slate-800/80 pb-1">
              III. Pengampu Mata Kuliah (D3 / D4 POLSRI)
            </h2>
            <div className="grid grid-cols-2 gap-2">
              {courses.map((c) => (
                <div key={c.id} className="p-2 rounded bg-slate-900/60 print:bg-slate-100 border border-slate-800/80 print:border-slate-200">
                  <p className="font-bold text-white print:text-slate-900">{c.code} — {c.title}</p>
                  <p className="text-[10px] text-slate-400 print:text-slate-600">{c.program} • {c.sks} SKS</p>
                </div>
              ))}
            </div>
          </div>

          {/* Publikasi Utama */}
          <div className="space-y-2">
            <h2 className="text-sm font-bold font-mono text-amber-400 uppercase tracking-wider print:text-slate-900 border-b border-slate-800/80 pb-1">
              IV. Publikasi Ilmiah Terpilih
            </h2>
            <ul className="list-disc list-inside space-y-1.5 text-slate-300 print:text-slate-800">
              {publications.map((p) => (
                <li key={p.id} className="leading-snug">
                  <strong>{p.title}</strong> ({p.year}). <em>{p.journalOrConference}</em>. [{p.indexation}]
                </li>
              ))}
            </ul>
          </div>

          {/* PkM */}
          <div className="space-y-2">
            <h2 className="text-sm font-bold font-mono text-amber-400 uppercase tracking-wider print:text-slate-900 border-b border-slate-800/80 pb-1">
              V. Pengabdian Kepada Masyarakat (PkM)
            </h2>
            <ul className="list-disc list-inside space-y-1.5 text-slate-300 print:text-slate-800">
              {pkmProjects.map((pkm) => (
                <li key={pkm.id} className="leading-snug">
                  <strong>{pkm.title}</strong> ({pkm.year}) — Mitra: {pkm.partner} ({pkm.location}).
                </li>
              ))}
            </ul>
          </div>

          {/* Sertifikasi */}
          <div className="space-y-2">
            <h2 className="text-sm font-bold font-mono text-amber-400 uppercase tracking-wider print:text-slate-900 border-b border-slate-800/80 pb-1">
              VI. Sertifikasi Pendidik & Profesi
            </h2>
            <div className="grid grid-cols-2 gap-2">
              {certifications.map((cert) => (
                <p key={cert.id} className="text-slate-300 print:text-slate-800 font-medium">
                  • {cert.title} ({cert.issuer}, {cert.year})
                </p>
              ))}
            </div>
          </div>

        </div>

        {/* Footer */}
        <div className="p-4 bg-slate-950 border-t border-slate-800 flex justify-end">
          <button
            onClick={onClose}
            className="px-4 py-2 rounded-lg text-xs font-semibold bg-slate-900 hover:bg-slate-800 text-slate-300 border border-slate-800"
          >
            Tutup Preview
          </button>
        </div>

      </div>
    </div>
  );
};
