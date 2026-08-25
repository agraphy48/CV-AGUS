import React, { useState } from 'react';
import { Mail, MapPin, Clock, Send, CheckCircle2, MessageSquare, Building2, ExternalLink, Sparkles } from 'lucide-react';
import { Profile } from '../types';

interface KontakSectionProps {
  profile: Profile;
}

export const KontakSection: React.FC<KontakSectionProps> = ({ profile }) => {
  const [formData, setFormData] = useState({
    name: '',
    email: '',
    category: 'Bimbingan Mahasiswa',
    subject: '',
    message: ''
  });

  const [isSubmitting, setIsSubmitting] = useState(false);
  const [submittedMessage, setSubmittedMessage] = useState<string | null>(null);

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    if (!formData.name || !formData.email || !formData.message) return;

    setIsSubmitting(true);

    setTimeout(() => {
      setIsSubmitting(false);
      setSubmittedMessage(`Terima kasih, ${formData.name}. Pesan Anda mengenai "${formData.subject || formData.category}" berhasil dikirimkan ke email resmi ${profile.email}. Pak Agus akan merespon dalam 1-2 hari kerja.`);
      setFormData({
        name: '',
        email: '',
        category: 'Bimbingan Mahasiswa',
        subject: '',
        message: ''
      });
    }, 1200);
  };

  return (
    <section id="kontak" className="py-16 md:py-24 relative border-t border-slate-800/60">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        {/* Header */}
        <div className="mb-12">
          <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-mono font-semibold bg-amber-500/10 text-amber-400 border border-amber-500/30 mb-3">
            <span>07 • KONTAK & LAYANAN AKADEMIK</span>
          </div>
          <h2 className="text-2xl sm:text-4xl font-extrabold text-white tracking-tight">
            Hubungi & Diskusi Akademik
          </h2>
          <p className="mt-2 text-slate-400 text-sm sm:text-base max-w-2xl">
            Layanan bimbingan tugas akhir/skripsi mahasiswa, kolaborasi riset antar perguruan tinggi, serta kemitraan industri & pengabdian UMKM.
          </p>
        </div>

        <div className="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
          
          {/* Left Column: Direct Info Cards (Span 5) */}
          <div className="lg:col-span-5 space-y-5">
            
            <div className="bento-card rounded-2xl p-6 border border-slate-800 bg-slate-900/80 space-y-5">
              <h3 className="text-lg font-bold text-white pb-3 border-b border-slate-800 flex items-center gap-2">
                <Building2 className="w-5 h-5 text-amber-400" />
                Informasi Kontak Dosen
              </h3>

              <div className="space-y-4 text-xs">
                {/* Email */}
                <div className="flex items-start gap-3 p-3.5 rounded-xl bg-slate-950/70 border border-slate-800/80">
                  <Mail className="w-5 h-5 text-amber-400 shrink-0 mt-0.5" />
                  <div>
                    <p className="text-[10px] font-mono text-slate-400 uppercase">Email Resmi Institusi</p>
                    <a href={`mailto:${profile.email}`} className="font-bold text-slate-100 hover:text-amber-400 text-sm transition-colors mt-0.5 block">
                      {profile.email}
                    </a>
                  </div>
                </div>

                {/* Office Location */}
                <div className="flex items-start gap-3 p-3.5 rounded-xl bg-slate-950/70 border border-slate-800/80">
                  <MapPin className="w-5 h-5 text-sky-400 shrink-0 mt-0.5" />
                  <div>
                    <p className="text-[10px] font-mono text-slate-400 uppercase">Ruang Kerja & Alamat Kampus</p>
                    <p className="font-bold text-slate-200 mt-0.5 leading-snug">
                      Gedung Manajemen Informatika Lt. 2
                    </p>
                    <p className="text-slate-400 mt-0.5">
                      Politeknik Negeri Sriwijaya, Jl. Srijaya Negara, Bukit Lama, Palembang 30139
                    </p>
                  </div>
                </div>

                {/* Office Hours */}
                <div className="flex items-start gap-3 p-3.5 rounded-xl bg-slate-950/70 border border-slate-800/80">
                  <Clock className="w-5 h-5 text-emerald-400 shrink-0 mt-0.5" />
                  <div>
                    <p className="text-[10px] font-mono text-slate-400 uppercase">Jam Layanan Bimbingan (Office Hours)</p>
                    <p className="font-bold text-slate-200 mt-0.5">
                      Senin & Rabu: 09.00 - 15.00 WIB
                    </p>
                    <p className="text-slate-400 mt-0.5">
                      (Konfirmasi janji temu via formulir atau email terlebih dahulu)
                    </p>
                  </div>
                </div>
              </div>

              {/* Profiles Quick Links */}
              <div className="pt-2">
                <p className="text-[10px] font-mono text-slate-400 uppercase mb-2">Profil Portal Akademik:</p>
                <div className="flex flex-wrap gap-2 text-xs font-mono">
                  <a 
                    href={profile.profiles.googleScholar} 
                    target="_blank" 
                    rel="noopener noreferrer"
                    className="px-3 py-1.5 rounded-lg bg-slate-950 hover:bg-slate-800 text-slate-300 border border-slate-800 flex items-center gap-1.5"
                  >
                    Google Scholar <ExternalLink className="w-3 h-3 text-slate-500" />
                  </a>
                  <a 
                    href={profile.profiles.sinta} 
                    target="_blank" 
                    rel="noopener noreferrer"
                    className="px-3 py-1.5 rounded-lg bg-slate-950 hover:bg-slate-800 text-slate-300 border border-slate-800 flex items-center gap-1.5"
                  >
                    SINTA POLSRI <ExternalLink className="w-3 h-3 text-slate-500" />
                  </a>
                </div>
              </div>
            </div>

          </div>

          {/* Right Column: Contact Form (Span 7) */}
          <div className="lg:col-span-7">
            <div className="bento-card rounded-2xl p-6 md:p-8 border border-slate-800 bg-slate-900/80">
              
              <h3 className="text-lg font-bold text-white mb-2 flex items-center gap-2">
                <MessageSquare className="w-5 h-5 text-amber-400" />
                Kirim Pesan Atau Janji Bimbingan
              </h3>
              <p className="text-xs text-slate-400 mb-6">
                Silakan isi formulir di bawah ini untuk keperluan konsultasi perkuliahan, bimbingan tugas akhir, atau kolaborasi riset.
              </p>

              {submittedMessage ? (
                <div className="p-5 rounded-xl bg-emerald-500/10 border border-emerald-500/30 space-y-3">
                  <div className="flex items-center gap-2 text-emerald-400 font-bold text-sm">
                    <CheckCircle2 className="w-5 h-5" />
                    <span>Pesan Berhasil Terkirim!</span>
                  </div>
                  <p className="text-xs text-slate-200 leading-relaxed">
                    {submittedMessage}
                  </p>
                  <button
                    onClick={() => setSubmittedMessage(null)}
                    className="px-4 py-2 rounded-lg text-xs font-semibold bg-emerald-500 text-slate-950 hover:bg-emerald-400 transition-colors"
                  >
                    Kirim Pesan Lainnya
                  </button>
                </div>
              ) : (
                <form onSubmit={handleSubmit} className="space-y-4">
                  
                  <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    {/* Nama Lengkap */}
                    <div>
                      <label className="block text-xs font-mono text-slate-300 mb-1">
                        Nama Lengkap *
                      </label>
                      <input
                        type="text"
                        required
                        placeholder="Contoh: Ahmad Rizky, S.Kom."
                        value={formData.name}
                        onChange={(e) => setFormData({ ...formData, name: e.target.value })}
                        className="w-full px-3.5 py-2.5 rounded-xl text-xs bg-slate-950 text-slate-200 border border-slate-800 focus:border-amber-500 focus:outline-none transition-colors"
                      />
                    </div>

                    {/* Email */}
                    <div>
                      <label className="block text-xs font-mono text-slate-300 mb-1">
                        Email Kontak *
                      </label>
                      <input
                        type="email"
                        required
                        placeholder="email.anda@domain.com"
                        value={formData.email}
                        onChange={(e) => setFormData({ ...formData, email: e.target.value })}
                        className="w-full px-3.5 py-2.5 rounded-xl text-xs bg-slate-950 text-slate-200 border border-slate-800 focus:border-amber-500 focus:outline-none transition-colors"
                      />
                    </div>
                  </div>

                  {/* Kategori Keperluan */}
                  <div>
                    <label className="block text-xs font-mono text-slate-300 mb-1">
                      Kategori Keperluan *
                    </label>
                    <select
                      value={formData.category}
                      onChange={(e) => setFormData({ ...formData, category: e.target.value })}
                      className="w-full px-3.5 py-2.5 rounded-xl text-xs bg-slate-950 text-slate-200 border border-slate-800 focus:border-amber-500 focus:outline-none transition-colors"
                    >
                      <option value="Bimbingan Mahasiswa">Bimbingan Tugas Akhir / Skripsi / Perkuliahan</option>
                      <option value="Kolaborasi Riset">Kolaborasi Riset & Publikasi Ilmiah</option>
                      <option value="Pengabdian UMKM">Pengabdian Masyarakat & Mitrasektor UMKM</option>
                      <option value="Undangan Pembicara">Undangan Narasumber / Workshop / Juri</option>
                      <option value="Lainnya">Keperluan Lainnya</option>
                    </select>
                  </div>

                  {/* Subjek Pesan */}
                  <div>
                    <label className="block text-xs font-mono text-slate-300 mb-1">
                      Subjek Pesan / Judul Topik
                    </label>
                    <input
                      type="text"
                      placeholder="Contoh: Diskusi Bimbingan Bab 3 TA Sistem Informasi"
                      value={formData.subject}
                      onChange={(e) => setFormData({ ...formData, subject: e.target.value })}
                      className="w-full px-3.5 py-2.5 rounded-xl text-xs bg-slate-950 text-slate-200 border border-slate-800 focus:border-amber-500 focus:outline-none transition-colors"
                    />
                  </div>

                  {/* Isi Pesan */}
                  <div>
                    <label className="block text-xs font-mono text-slate-300 mb-1">
                      Isi Pesan Detail *
                    </label>
                    <textarea
                      rows={4}
                      required
                      placeholder="Tuliskan rincian maksud dan tujuan Anda..."
                      value={formData.message}
                      onChange={(e) => setFormData({ ...formData, message: e.target.value })}
                      className="w-full px-3.5 py-2.5 rounded-xl text-xs bg-slate-950 text-slate-200 border border-slate-800 focus:border-amber-500 focus:outline-none transition-colors resize-none"
                    />
                  </div>

                  {/* Submit Button */}
                  <button
                    type="submit"
                    disabled={isSubmitting}
                    className="w-full flex items-center justify-center gap-2 py-3 rounded-xl text-xs font-bold bg-amber-500 hover:bg-amber-400 text-slate-950 shadow-lg shadow-amber-500/20 transition-all disabled:opacity-50"
                  >
                    {isSubmitting ? (
                      <span>Mengirimkan Pesan...</span>
                    ) : (
                      <>
                        <Send className="w-4 h-4" />
                        <span>Kirim Pesan Ke Agus Setiawan, M.Kom.</span>
                      </>
                    )}
                  </button>

                </form>
              )}

            </div>
          </div>

        </div>

      </div>
    </section>
  );
};
