import React, { useState } from 'react';
import {
  Mail,
  MapPin,
  Clock,
  Send,
  CheckCircle2,
  MessageSquare,
  Building2,
  ExternalLink,
  Instagram,
  MessageCircle,
  AlertCircle,
} from 'lucide-react';
import { Profile } from '../types';
import { API_BASE } from '../config';
import { INSTAGRAM_URL, SOCIAL_CHANNELS } from '../data/socialLinks';

interface KontakSectionProps {
  profile: Profile;
}

export const KontakSection: React.FC<KontakSectionProps> = ({ profile }) => {
  const [formData, setFormData] = useState({
    name: '',
    email: '',
    category: 'Konsultasi AI / Web / Audit TI',
    subject: '',
    message: '',
    website: '', // anti-bot honeypot (must stay empty)
  });

  const [isSubmitting, setIsSubmitting] = useState(false);
  const [submittedMessage, setSubmittedMessage] = useState<string | null>(null);
  const [errorMessage, setErrorMessage] = useState<string | null>(null);

  const whatsappUrl =
    SOCIAL_CHANNELS.find((c) => c.id === 'whatsapp')?.url || 'https://wa.me/6285378587299';
  const contactEmail = 'agus48@polsri.ac.id';

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!formData.name || !formData.email || !formData.message) return;

    setIsSubmitting(true);
    setErrorMessage(null);

    try {
      const res = await fetch(`${API_BASE}/api/contact`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          Accept: 'application/json',
        },
        body: JSON.stringify({
          name: formData.name.trim(),
          email: formData.email.trim(),
          category: formData.category,
          subject: formData.subject.trim() || formData.category,
          message: formData.message.trim(),
          website: formData.website,
        }),
      });

      if (res.status === 429) {
        setErrorMessage('Terlalu banyak pengiriman pesan. Mohon tunggu beberapa menit atau hubungi via WhatsApp.');
        return;
      }

      const data = await res.json().catch(() => ({}));
      if (!res.ok) {
        setErrorMessage(data.message || 'Gagal mengirim pesan. Periksa kembali isian Anda.');
        return;
      }

      setSubmittedMessage(
        data.message ||
          `Terima kasih, ${formData.name}. Pesan Anda berhasil dikirimkan ke ${contactEmail}. Pak Agus akan merespons dalam 1–2 hari kerja.`
      );
      setFormData({
        name: '',
        email: '',
        category: 'Konsultasi AI / Web / Audit TI',
        subject: '',
        message: '',
        website: '',
      });
    } catch {
      setErrorMessage('Koneksi ke server terputus. Silakan kirim pesan langsung melalui WhatsApp atau email.');
    } finally {
      setIsSubmitting(false);
    }
  };

  return (
    <section id="kontak" className="py-16 md:py-24 relative border-t border-slate-800/60">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {/* Header */}
        <div className="mb-12">
          <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-mono font-semibold bg-amber-500/10 text-amber-400 border border-amber-500/30 mb-3">
            <span>08 • KONTAK, KONSULTASI & UNDANGAN</span>
          </div>
          <h2 className="text-2xl sm:text-4xl font-extrabold text-white tracking-tight">
            Diskusi Proyek, Audit TI, Riset & Undangan Pembicara
          </h2>
          <p className="mt-2 text-slate-400 text-sm sm:text-base max-w-2xl">
            Terbuka untuk kolaborasi riset AI/Cybersecurity, asesmen & Audit TI (BNSP), pengembangan sistem informasi, undangan narasumber, serta bimbingan mahasiswa POLSRI.
          </p>
        </div>

        <div className="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
          {/* Left Column: Direct Info Cards */}
          <div className="lg:col-span-5 space-y-5">
            <div className="bento-card rounded-2xl p-6 border border-slate-800 space-y-5">
              <h3 className="text-lg font-bold text-white pb-3 border-b border-slate-800 flex items-center gap-2">
                <Building2 className="w-5 h-5 text-amber-400" />
                Kontak Langsung & Institusi
              </h3>

              <div className="space-y-3.5 text-xs">
                <div className="flex items-start gap-3 p-3.5 rounded-xl bg-slate-950/70 border border-slate-800/80">
                  <Mail className="w-5 h-5 text-amber-400 shrink-0 mt-0.5" />
                  <div>
                    <p className="text-[10px] font-mono text-slate-400 uppercase">Email Resmi Akademik</p>
                    <a
                      href={`mailto:${contactEmail}`}
                      className="font-bold text-slate-100 hover:text-amber-400 text-sm transition-colors mt-0.5 block"
                    >
                      {contactEmail}
                    </a>
                  </div>
                </div>

                <div className="flex items-start gap-3 p-3.5 rounded-xl bg-slate-950/70 border border-slate-800/80">
                  <MapPin className="w-5 h-5 text-sky-400 shrink-0 mt-0.5" />
                  <div>
                    <p className="text-[10px] font-mono text-slate-400 uppercase">Kampus & Unit Kerja</p>
                    <p className="font-bold text-slate-200 mt-0.5 leading-snug">
                      Program Studi D4 Manajemen Informatika
                    </p>
                    <p className="text-slate-400 mt-0.5">
                      Politeknik Negeri Sriwijaya, Jl. Srijaya Negara, Bukit Lama, Palembang 30139
                    </p>
                  </div>
                </div>

                <div className="flex items-start gap-3 p-3.5 rounded-xl bg-slate-950/70 border border-slate-800/80">
                  <Clock className="w-5 h-5 text-emerald-400 shrink-0 mt-0.5" />
                  <div>
                    <p className="text-[10px] font-mono text-slate-400 uppercase">Jam Layanan & Konsultasi</p>
                    <p className="font-bold text-slate-200 mt-0.5">Senin – Jumat: 09.00 – 16.00 WIB</p>
                    <p className="text-slate-400 mt-0.5">Respons tercepat via WhatsApp & DM Instagram @agraphies</p>
                  </div>
                </div>
              </div>

              <div className="grid grid-cols-1 sm:grid-cols-2 gap-2.5 pt-2">
                <a
                  href={whatsappUrl}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="keep-white flex items-center justify-center gap-2 py-2.5 px-3 rounded-xl text-xs font-bold bg-emerald-600 hover:bg-emerald-500 text-white transition-all"
                >
                  <MessageCircle className="w-4 h-4" />
                  <span>Chat WhatsApp</span>
                </a>
                <a
                  href={INSTAGRAM_URL}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="keep-white flex items-center justify-center gap-2 py-2.5 px-3 rounded-xl text-xs font-bold bg-gradient-to-r from-pink-500 to-amber-500 text-white transition-all"
                >
                  <Instagram className="w-4 h-4" />
                  <span>DM Instagram</span>
                </a>
              </div>

              <div className="pt-1">
                <p className="text-[10px] font-mono text-slate-400 uppercase mb-2">Portal Akademik:</p>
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

          {/* Right Column: Hardened Contact Form */}
          <div className="lg:col-span-7">
            <div className="bento-card rounded-2xl p-6 md:p-8 border border-slate-800">
              <h3 className="text-lg font-bold text-white mb-2 flex items-center gap-2">
                <MessageSquare className="w-5 h-5 text-amber-400" />
                Kirim Pesan Resmi
              </h3>
              <p className="text-xs text-slate-400 mb-6">
                Formulir dilindungi validasi server, proteksi anti-spam, dan rate limiting otomatis.
              </p>

              {submittedMessage ? (
                <div className="p-5 rounded-xl bg-emerald-500/10 border border-emerald-500/30 space-y-3">
                  <div className="flex items-center gap-2 text-emerald-400 font-bold text-sm">
                    <CheckCircle2 className="w-5 h-5" />
                    <span>Pesan Berhasil Terkirim!</span>
                  </div>
                  <p className="text-xs text-slate-200 leading-relaxed">{submittedMessage}</p>
                  <button
                    onClick={() => setSubmittedMessage(null)}
                    className="px-4 py-2 rounded-lg text-xs font-semibold bg-emerald-500 text-slate-950 hover:bg-emerald-400 transition-colors"
                  >
                    Kirim Pesan Lainnya
                  </button>
                </div>
              ) : (
                <form onSubmit={handleSubmit} className="space-y-4">
                  {/* Anti-bot honeypot field (hidden from humans) */}
                  <input
                    type="text"
                    name="website"
                    tabIndex={-1}
                    autoComplete="off"
                    value={formData.website}
                    onChange={(e) => setFormData({ ...formData, website: e.target.value })}
                    className="hidden"
                    aria-hidden="true"
                  />

                  {errorMessage && (
                    <div className="p-3 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-xs flex items-center gap-2">
                      <AlertCircle className="w-4 h-4 shrink-0" />
                      <span>{errorMessage}</span>
                    </div>
                  )}

                  <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                      <label className="block text-xs font-mono text-slate-300 mb-1">Nama Lengkap *</label>
                      <input
                        type="text"
                        required
                        maxLength={120}
                        placeholder="Contoh: Ahmad Rizky, S.Kom."
                        value={formData.name}
                        onChange={(e) => setFormData({ ...formData, name: e.target.value })}
                        className="w-full px-3.5 py-2.5 rounded-xl text-xs bg-slate-950 text-slate-200 border border-slate-800 focus:border-amber-500 focus:outline-none transition-colors"
                      />
                    </div>

                    <div>
                      <label className="block text-xs font-mono text-slate-300 mb-1">Email Kontak *</label>
                      <input
                        type="email"
                        required
                        maxLength={180}
                        placeholder="email.anda@domain.com"
                        value={formData.email}
                        onChange={(e) => setFormData({ ...formData, email: e.target.value })}
                        className="w-full px-3.5 py-2.5 rounded-xl text-xs bg-slate-950 text-slate-200 border border-slate-800 focus:border-amber-500 focus:outline-none transition-colors"
                      />
                    </div>
                  </div>

                  <div>
                    <label className="block text-xs font-mono text-slate-300 mb-1">Kategori Keperluan *</label>
                    <select
                      value={formData.category}
                      onChange={(e) => setFormData({ ...formData, category: e.target.value })}
                      className="w-full px-3.5 py-2.5 rounded-xl text-xs bg-slate-950 text-slate-200 border border-slate-800 focus:border-amber-500 focus:outline-none transition-colors"
                    >
                      <option value="Konsultasi AI / Web / Audit TI">Konsultasi AI, Web Enterprise & Audit TI (BNSP)</option>
                      <option value="Undangan Pembicara">Undangan Pembicara Seminar / Workshop AI & Digital Marketing</option>
                      <option value="Kolaborasi Riset">Kolaborasi Riset & Publikasi Jurnal Ilmiah</option>
                      <option value="Bimbingan Mahasiswa">Bimbingan Tugas Akhir / Skripsi / Perkuliahan POLSRI</option>
                      <option value="Lainnya">Keperluan Lainnya</option>
                    </select>
                  </div>

                  <div>
                    <label className="block text-xs font-mono text-slate-300 mb-1">Subjek Pesan *</label>
                    <input
                      type="text"
                      required
                      maxLength={180}
                      placeholder="Contoh: Undangan Workshop Agentic AI & Cybersecurity"
                      value={formData.subject}
                      onChange={(e) => setFormData({ ...formData, subject: e.target.value })}
                      className="w-full px-3.5 py-2.5 rounded-xl text-xs bg-slate-950 text-slate-200 border border-slate-800 focus:border-amber-500 focus:outline-none transition-colors"
                    />
                  </div>

                  <div>
                    <label className="block text-xs font-mono text-slate-300 mb-1">Isi Pesan Detail *</label>
                    <textarea
                      rows={4}
                      required
                      maxLength={3000}
                      placeholder="Tuliskan rincian maksud, tujuan, atau kebutuhan proyek/acara Anda..."
                      value={formData.message}
                      onChange={(e) => setFormData({ ...formData, message: e.target.value })}
                      className="w-full px-3.5 py-2.5 rounded-xl text-xs bg-slate-950 text-slate-200 border border-slate-800 focus:border-amber-500 focus:outline-none transition-colors resize-none"
                    />
                  </div>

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
                        <span>Kirim Pesan ke Ir. Agus Setiawan, S.Kom., M.Kom.</span>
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
