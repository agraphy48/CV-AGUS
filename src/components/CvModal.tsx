import React, { useRef, useState } from 'react';
import html2pdf from 'html2pdf.js';
import { X, Printer, Download, FileText, CheckCircle2, GraduationCap, Building2, BookOpen, Award, Briefcase, FolderKanban, Users } from 'lucide-react';
import { Profile, Course, Publication, PkMProject, Certification, BookHKI, Award as AwardType, Organization, WorkExperience, Project } from '../types';

interface CvModalProps {
  profile: Profile;
  courses: Course[];
  publications: Publication[];
  pkmProjects: PkMProject[];
  certifications: Certification[];
  booksAndHKI: BookHKI[];
  awards: AwardType[];
  organizations: Organization[];
  workExperiences: WorkExperience[];
  projects: Project[];
  onClose: () => void;
}

export const CvModal: React.FC<CvModalProps> = ({
  profile,
  courses,
  publications,
  pkmProjects,
  certifications,
  booksAndHKI,
  awards,
  organizations,
  workExperiences,
  projects,
  onClose
}) => {
  const contentRef = useRef<HTMLDivElement>(null);
  const [downloading, setDownloading] = useState(false);
  const [statusMsg, setStatusMsg] = useState<string | null>(null);

  const handlePrint = () => {
    window.print();
  };

  const handleDownload = async () => {
    const source = contentRef.current;
    if (!source) return;

    setDownloading(true);
    setStatusMsg('Menyiapkan PDF...');

    // Clone the CV content into a hidden, non-scrolling, normally-flowed element.
    // Rendering directly from a position:fixed / overflow container breaks html2canvas.
    const cloneContainer = document.createElement('div');
    cloneContainer.style.cssText = 'position:absolute;left:-9999px;top:0;width:794px;background:#020617;z-index:-1;';
    const clone = source.cloneNode(true) as HTMLElement;
    clone.style.cssText = 'width:794px;overflow:visible;max-height:none;padding:32px;';
    // Hide the cross-origin avatar image in the clone so html2canvas doesn't fail on CORS.
    clone.querySelectorAll('img').forEach((img) => {
      img.removeAttribute('src');
      img.style.display = 'none';
    });
    cloneContainer.appendChild(clone);
    document.body.appendChild(cloneContainer);

    try {
      const opt = {
        margin: [10, 10, 12, 10] as [number, number, number, number],
        filename: `CV-Agus-Setiawan.pdf`,
        image: { type: 'jpeg', quality: 0.95 },
        html2canvas: {
          scale: 2,
          useCORS: true,
          allowTaint: true,
          backgroundColor: '#020617',
          logging: false,
          windowWidth: 794,
        },
        jsPDF: {
          unit: 'mm',
          format: 'a4',
          orientation: 'portrait' as const,
        },
        pagebreak: { mode: ['avoid-all', 'css', 'legacy'] },
      };

      await html2pdf().set(opt as any).from(clone).save();
      setStatusMsg('PDF berhasil diunduh!');
    } catch (e) {
      console.error('PDF generation error:', e);
      setStatusMsg('Gagal membuat PDF. Coba lagi.');
    } finally {
      document.body.removeChild(cloneContainer);
      setDownloading(false);
      setTimeout(() => setStatusMsg(null), 3000);
    }
  };

  return (
    <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-md animate-in fade-in duration-200">
      <div className="relative max-w-4xl w-full max-h-[90vh] bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow-2xl flex flex-col">
        
        {/* Modal Header Actions */}
        <div className="p-4 bg-slate-950 border-b border-slate-800 flex items-center justify-between no-print">
          <div className="flex items-center gap-2">
            <FileText className="w-5 h-5 text-amber-400" />
            <h3 className="text-sm font-bold text-white">Curriculum Vitae (CV) Akademik Dosen</h3>
          </div>

          <div className="flex items-center gap-2">
            {statusMsg && (
              <span className={`flex items-center gap-1 text-[11px] font-semibold ${
                statusMsg.includes('berhasil') ? 'text-emerald-400' : 'text-amber-400'
              }`}>
                <CheckCircle2 className="w-3.5 h-3.5" />
                {statusMsg}
              </span>
            )}

            <button
              onClick={handleDownload}
              disabled={downloading}
              className="flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-amber-500 hover:bg-amber-400 text-slate-950 transition-colors disabled:opacity-60"
            >
              <Download className="w-3.5 h-3.5" />
              <span>{downloading ? 'Membuat PDF...' : 'Unduh PDF'}</span>
            </button>

            <button
              onClick={handlePrint}
              className="flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-900 text-slate-300 border border-slate-800 hover:border-amber-500/50 hover:text-amber-400 transition-colors"
            >
              <Printer className="w-3.5 h-3.5" />
              <span>Cetak</span>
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
        <div ref={contentRef} className="print-area p-8 overflow-y-auto space-y-6 text-slate-200 text-xs bg-slate-950">
          
          {/* Header CV */}
          <div className="border-b border-slate-800 pb-6">
            <div className="flex justify-between items-start">
              <div>
                <h1 className="text-2xl font-extrabold text-white">
                  {profile.name}, {profile.degree}
                </h1>
                <p className="text-sm font-semibold text-amber-400 mt-0.5">
                  {profile.title} • {profile.institution}
                </p>
                <p className="text-slate-400 mt-1">
                  NIDN: {profile.nidn} | NIP: {profile.nip} | Jabatan: {profile.functionalRank} ({profile.employmentStatus})
                </p>
                <p className="text-slate-400">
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
            <h2 className="text-sm font-bold font-mono text-amber-400 uppercase tracking-wider border-b border-slate-800/80 pb-1">
              I. Ringkasan Kualifikasi Akademik
            </h2>
            <p className="leading-relaxed text-slate-300">
              {profile.bio}
            </p>
          </div>

          {/* Pendidikan */}
          <div className="space-y-2">
            <h2 className="text-sm font-bold font-mono text-amber-400 uppercase tracking-wider border-b border-slate-800/80 pb-1">
              II. Riwayat Pendidikan Formal
            </h2>
            <div className="space-y-2">
              <div className="flex justify-between">
                <div>
                  <p className="font-bold text-white">S2 — Magister Ilmu Komputer (M.Kom.)</p>
                  <p className="text-slate-400">Universitas Bina Darma Palembang (Fokus: Data Mining & SI)</p>
                </div>
                <span className="font-mono text-slate-400">2014 - 2016</span>
              </div>

              <div className="flex justify-between">
                <div>
                  <p className="font-bold text-white">S1 — Teknik Informatika (S.Kom.)</p>
                  <p className="text-slate-400">Universitas Sriwijaya (Fokus: Basis Data Relasional)</p>
                </div>
                <span className="font-mono text-slate-400">2007 - 2011</span>
              </div>
            </div>
          </div>

          {/* Pengajaran */}
          <div className="space-y-2">
            <h2 className="text-sm font-bold font-mono text-amber-400 uppercase tracking-wider border-b border-slate-800/80 pb-1">
              III. Pengampu Mata Kuliah (D3 / D4 POLSRI)
            </h2>
            <div className="grid grid-cols-2 gap-2">
              {courses.map((c) => (
                <div key={c.id} className="p-2 rounded bg-slate-900/60 border border-slate-800/80">
                  <p className="font-bold text-white">{c.code} — {c.title}</p>
                  <p className="text-[10px] text-slate-400">{c.program} • {c.sks} SKS</p>
                </div>
              ))}
            </div>
          </div>

          {/* Publikasi Utama */}
          <div className="space-y-2">
            <h2 className="text-sm font-bold font-mono text-amber-400 uppercase tracking-wider border-b border-slate-800/80 pb-1">
              IV. Publikasi Ilmiah Terpilih
            </h2>
            <ul className="list-disc list-inside space-y-1.5 text-slate-300">
              {publications.map((p) => (
                <li key={p.id} className="leading-snug">
                  <strong>{p.title}</strong> ({p.year}). <em>{p.journalOrConference}</em>. [{p.indexation}]
                </li>
              ))}
            </ul>
          </div>

          {/* PkM */}
          <div className="space-y-2">
            <h2 className="text-sm font-bold font-mono text-amber-400 uppercase tracking-wider border-b border-slate-800/80 pb-1">
              V. Pengabdian Kepada Masyarakat (PkM)
            </h2>
            <ul className="list-disc list-inside space-y-1.5 text-slate-300">
              {pkmProjects.map((pkm) => (
                <li key={pkm.id} className="leading-snug">
                  <strong>{pkm.title}</strong> ({pkm.year}) — Mitra: {pkm.partner} ({pkm.location}).
                </li>
              ))}
            </ul>
          </div>

          {/* Sertifikasi */}
          <div className="space-y-2">
            <h2 className="text-sm font-bold font-mono text-amber-400 uppercase tracking-wider border-b border-slate-800/80 pb-1">
              VI. Sertifikasi Pendidik & Profesi
            </h2>
            <div className="grid grid-cols-2 gap-2">
              {certifications.map((cert) => (
                <p key={cert.id} className="text-slate-300 font-medium">
                  • {cert.title} ({cert.issuer}, {cert.year})
                </p>
              ))}
            </div>
          </div>

          {/* Pengalaman Profesional */}
          <div className="space-y-2">
            <h2 className="text-sm font-bold font-mono text-amber-400 uppercase tracking-wider border-b border-slate-800/80 pb-1">
              VII. Pengalaman Profesional
            </h2>
            <div className="space-y-3">
              {workExperiences.map((w) => (
                <div key={w.id} className="p-2 rounded bg-slate-900/60 border border-slate-800/80">
                  <div className="flex justify-between items-start gap-2">
                    <div>
                      <p className="font-bold text-white">{w.position} — {w.company}</p>
                      {w.location && <p className="text-[10px] text-slate-400">{w.location}</p>}
                    </div>
                    <span className="font-mono text-slate-400 shrink-0">
                      {w.startDate} - {w.isCurrent ? 'Sekarang' : w.endDate}
                    </span>
                  </div>
                  {w.description && <p className="text-[11px] text-slate-300 mt-1 leading-snug">{w.description}</p>}
                  {w.achievements && w.achievements.length > 0 && (
                    <ul className="list-disc list-inside text-[10px] text-slate-400 mt-1 space-y-0.5">
                      {w.achievements.map((a, i) => <li key={i}>{a}</li>)}
                    </ul>
                  )}
                </div>
              ))}
            </div>
          </div>

          {/* Proyek yang Dikerjakan */}
          <div className="space-y-2">
            <h2 className="text-sm font-bold font-mono text-amber-400 uppercase tracking-wider border-b border-slate-800/80 pb-1">
              VIII. Proyek yang Dikerjakan
            </h2>
            <div className="space-y-2">
              {projects.map((p) => (
                <div key={p.id} className="p-2 rounded bg-slate-900/60 border border-slate-800/80">
                  <div className="flex justify-between items-start gap-2">
                    <p className="font-bold text-white">{p.title}</p>
                    <span className="font-mono text-slate-400 shrink-0">{p.year || p.status}</span>
                  </div>
                  {p.client && <p className="text-[10px] text-slate-400">Klien: {p.client}</p>}
                  {p.description && <p className="text-[11px] text-slate-300 mt-0.5 leading-snug">{p.description}</p>}
                  {p.techStack && p.techStack.length > 0 && (
                    <p className="text-[10px] font-mono text-amber-400/80 mt-1">
                      Teknologi: {p.techStack.join(', ')}
                    </p>
                  )}
                </div>
              ))}
            </div>
          </div>

          {/* Buku & HKI */}
          <div className="space-y-2">
            <h2 className="text-sm font-bold font-mono text-amber-400 uppercase tracking-wider border-b border-slate-800/80 pb-1">
              IX. Buku & HKI
            </h2>
            <ul className="list-disc list-inside space-y-1.5 text-slate-300">
              {booksAndHKI.map((b) => (
                <li key={b.id} className="leading-snug">
                  <strong>{b.title}</strong> ({b.year}) — {b.type}. {b.publisherOrAgency}
                  {b.registrationNumber ? ` • ${b.registrationNumber}` : ''}
                </li>
              ))}
            </ul>
          </div>

          {/* Penghargaan */}
          <div className="space-y-2">
            <h2 className="text-sm font-bold font-mono text-amber-400 uppercase tracking-wider border-b border-slate-800/80 pb-1">
              X. Penghargaan
            </h2>
            <ul className="list-disc list-inside space-y-1.5 text-slate-300">
              {awards.map((a) => (
                <li key={a.id} className="leading-snug">
                  <strong>{a.title}</strong> ({a.year}) — {a.event}. Pemberi: {a.issuer}
                </li>
              ))}
            </ul>
          </div>

          {/* Organisasi */}
          <div className="space-y-2">
            <h2 className="text-sm font-bold font-mono text-amber-400 uppercase tracking-wider border-b border-slate-800/80 pb-1">
              XI. Organisasi & Keanggotaan Profesi
            </h2>
            <ul className="list-disc list-inside space-y-1.5 text-slate-300">
              {organizations.map((o) => (
                <li key={o.id} className="leading-snug">
                  <strong>{o.role}</strong> — {o.organizationName} ({o.period}).
                </li>
              ))}
            </ul>
          </div>

        </div>

        {/* Footer */}
        <div className="p-4 bg-slate-950 border-t border-slate-800 flex justify-end no-print">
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
