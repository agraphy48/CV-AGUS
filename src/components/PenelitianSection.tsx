import React, { useState } from 'react';
import { BookOpen, Search, Filter, ExternalLink, Quote, FileText, Bookmark, ShieldCheck, Award, ArrowUpRight, Copy, Check } from 'lucide-react';
import { Publication, BookHKI } from '../types';

interface PenelitianSectionProps {
  publications: Publication[];
  booksAndHKI: BookHKI[];
  onSelectPublication: (pub: Publication) => void;
}

export const PenelitianSection: React.FC<PenelitianSectionProps> = ({
  publications,
  booksAndHKI,
  onSelectPublication
}) => {
  const [searchTerm, setSearchTerm] = useState('');
  const [yearFilter, setYearFilter] = useState<number | 'All'>('All');
  const [indexFilter, setIndexFilter] = useState<string>('All');
  const [activeTab, setActiveTab] = useState<'paper' | 'book'>('paper');

  const filteredPublications = publications.filter(pub => {
    const matchesSearch = pub.title.toLowerCase().includes(searchTerm.toLowerCase()) ||
                          pub.authors.some(a => a.toLowerCase().includes(searchTerm.toLowerCase())) ||
                          pub.journalOrConference.toLowerCase().includes(searchTerm.toLowerCase()) ||
                          pub.keywords.some(k => k.toLowerCase().includes(searchTerm.toLowerCase()));
    
    const matchesYear = yearFilter === 'All' || pub.year === yearFilter;
    const matchesIndex = indexFilter === 'All' || pub.indexation === indexFilter;

    return matchesSearch && matchesYear && matchesIndex;
  });

  const getIndexationBadgeStyle = (indexation: string) => {
    switch (indexation) {
      case 'Scopus':
        return 'bg-orange-500/20 text-orange-300 border-orange-500/40';
      case 'SINTA 1':
      case 'SINTA 2':
        return 'bg-amber-500/20 text-amber-300 border-amber-500/40';
      case 'SINTA 3':
      case 'SINTA 4':
        return 'bg-sky-500/20 text-sky-300 border-sky-500/40';
      default:
        return 'bg-slate-800 text-slate-300 border-slate-700';
    }
  };

  return (
    <section id="penelitian" className="py-16 md:py-24 relative border-t border-slate-800/60 bg-slate-950/40">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        {/* Section Header */}
        <div className="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-6">
          <div>
            <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-mono font-semibold bg-amber-500/10 text-amber-400 border border-amber-500/30 mb-3">
              <span>04 • DHARMA 2 — PENELITIAN & PUBLIKASI</span>
            </div>
            <h2 className="text-2xl sm:text-4xl font-extrabold text-white tracking-tight">
              Publikasi Ilmiah, Buku & HKI
            </h2>
            <p className="mt-2 text-slate-400 text-sm sm:text-base max-w-2xl">
              Artikel jurnal terindeks Scopus & SINTA, prosiding konferensi internasional, buku ajar, dan Sertifikat Hak Cipta Kemenkumham RI.
            </p>
          </div>

          {/* Tab Switch (Makalah vs Buku & HKI) */}
          <div className="flex items-center bg-slate-900 p-1.5 rounded-xl border border-slate-800 shrink-0">
            <button
              onClick={() => setActiveTab('paper')}
              className={`flex items-center gap-2 px-4 py-2 rounded-lg text-xs font-semibold transition-all ${
                activeTab === 'paper'
                  ? 'bg-amber-500 text-slate-950 shadow-md'
                  : 'text-slate-400 hover:text-white'
              }`}
            >
              <FileText className="w-3.5 h-3.5" />
              <span>Jurnal & Prosiding ({publications.length})</span>
            </button>

            <button
              onClick={() => setActiveTab('book')}
              className={`flex items-center gap-2 px-4 py-2 rounded-lg text-xs font-semibold transition-all ${
                activeTab === 'book'
                  ? 'bg-amber-500 text-slate-950 shadow-md'
                  : 'text-slate-400 hover:text-white'
              }`}
            >
              <Bookmark className="w-3.5 h-3.5" />
              <span>Buku & HKI ({booksAndHKI.length})</span>
            </button>
          </div>
        </div>

        {/* Tab 1: Publications List */}
        {activeTab === 'paper' && (
          <div>
            
            {/* Search & Filter Toolbars */}
            <div className="flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-4 mb-8 p-4 rounded-2xl bg-slate-900/80 border border-slate-800">
              
              {/* Search Box */}
              <div className="relative flex-1">
                <Search className="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" />
                <input
                  type="text"
                  placeholder="Cari judul paper, penulis, jurnal, atau kata kunci..."
                  value={searchTerm}
                  onChange={(e) => setSearchTerm(e.target.value)}
                  className="w-full pl-10 pr-4 py-2 rounded-xl text-xs bg-slate-950 text-slate-200 border border-slate-800 focus:border-amber-500/60 focus:outline-none transition-colors"
                />
              </div>

              {/* Filters Group */}
              <div className="flex flex-wrap items-center gap-2">
                
                {/* Filter Tahun */}
                <span className="text-[11px] font-mono text-slate-400 mr-1">Tahun:</span>
                {['All', 2024, 2023, 2022].map((yr) => (
                  <button
                    key={yr}
                    onClick={() => setYearFilter(yr as any)}
                    className={`px-2.5 py-1 rounded-lg text-xs font-medium font-mono transition-all ${
                      yearFilter === yr
                        ? 'bg-amber-500/20 text-amber-300 border border-amber-500/40'
                        : 'bg-slate-950 text-slate-400 hover:text-white border border-slate-800'
                    }`}
                  >
                    {yr === 'All' ? 'Semua' : yr}
                  </button>
                ))}

                <div className="h-4 w-px bg-slate-800 mx-1 hidden sm:block"></div>

                {/* Filter Indeksasi */}
                <span className="text-[11px] font-mono text-slate-400 mr-1">Indeks:</span>
                {['All', 'Scopus', 'SINTA 2', 'SINTA 3', 'SINTA 4'].map((idx) => (
                  <button
                    key={idx}
                    onClick={() => setIndexFilter(idx)}
                    className={`px-2.5 py-1 rounded-lg text-xs font-medium font-mono transition-all ${
                      indexFilter === idx
                        ? 'bg-sky-500/20 text-sky-300 border border-sky-500/40'
                        : 'bg-slate-950 text-slate-400 hover:text-white border border-slate-800'
                    }`}
                  >
                    {idx === 'All' ? 'Semua' : idx}
                  </button>
                ))}

              </div>

            </div>

            {/* Publication Cards List */}
            <div className="space-y-4">
              {filteredPublications.map((pub) => (
                <div
                  key={pub.id}
                  className="bento-card rounded-2xl p-6 border border-slate-800 bg-slate-900/80 hover:border-amber-500/40 transition-all duration-200"
                >
                  <div className="flex flex-col lg:flex-row lg:items-start justify-between gap-4 mb-3">
                    
                    <div className="space-y-1.5 flex-1">
                      
                      {/* Meta Tags Bar */}
                      <div className="flex flex-wrap items-center gap-2">
                        <span className={`text-[10px] font-mono font-bold px-2.5 py-0.5 rounded-md border ${getIndexationBadgeStyle(pub.indexation)}`}>
                          {pub.indexation}
                        </span>
                        <span className="text-[10px] font-mono px-2 py-0.5 rounded bg-slate-800 text-slate-300 border border-slate-700">
                          {pub.type} • {pub.year}
                        </span>
                        {pub.citationCount > 0 && (
                          <span className="text-[10px] font-mono px-2 py-0.5 rounded bg-amber-500/10 text-amber-400 border border-amber-500/30 flex items-center gap-1">
                            <Quote className="w-2.5 h-2.5" /> {pub.citationCount} Citations
                          </span>
                        )}
                      </div>

                      {/* Title */}
                      <h3 className="text-base sm:text-lg font-bold text-white hover:text-amber-400 transition-colors leading-snug">
                        {pub.title}
                      </h3>

                      {/* Authors */}
                      <p className="text-xs text-slate-300 font-medium">
                        {pub.authors.map((author, index) => (
                          <span key={index}>
                            {author === 'Agus Setiawan' ? (
                              <strong className="text-amber-400 underline underline-offset-2">Agus Setiawan</strong>
                            ) : (
                              author
                            )}
                            {index < pub.authors.length - 1 ? ', ' : ''}
                          </span>
                        ))}
                      </p>

                      {/* Journal Name */}
                      <p className="text-xs text-slate-400 italic">
                        {pub.journalOrConference} {pub.publisher && `• ${pub.publisher}`}
                      </p>

                    </div>

                    {/* Action buttons */}
                    <div className="flex sm:flex-col items-center sm:items-end gap-2 shrink-0">
                      <button
                        onClick={() => onSelectPublication(pub)}
                        className="flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-amber-500/10 hover:bg-amber-500/20 text-amber-400 border border-amber-500/30 transition-colors"
                      >
                        <Quote className="w-3.5 h-3.5" />
                        <span>Kutip (BibTeX)</span>
                      </button>

                      {pub.url && (
                        <a
                          href={pub.url}
                          target="_blank"
                          rel="noopener noreferrer"
                          className="flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-medium bg-slate-950 text-slate-300 hover:text-white border border-slate-800 hover:border-slate-700 transition-colors"
                        >
                          <span>Publisher</span>
                          <ExternalLink className="w-3 h-3 text-slate-400" />
                        </a>
                      )}
                    </div>

                  </div>

                  {/* Abstract preview */}
                  <p className="text-xs text-slate-400 leading-relaxed line-clamp-2 my-3 bg-slate-950/60 p-3 rounded-xl border border-slate-800/80">
                    <span className="font-mono text-amber-400/90 mr-1 font-semibold">Abstrak:</span> {pub.abstract}
                  </p>

                  {/* Keywords */}
                  <div className="flex flex-wrap items-center gap-1.5 pt-1">
                    {pub.keywords.map((kw, idx) => (
                      <span key={idx} className="text-[10px] font-mono px-2 py-0.5 rounded bg-slate-950 text-slate-400 border border-slate-800/80">
                        #{kw}
                      </span>
                    ))}
                  </div>

                </div>
              ))}
            </div>

            {filteredPublications.length === 0 && (
              <div className="text-center py-12 bg-slate-900/50 rounded-2xl border border-slate-800">
                <FileText className="w-10 h-10 text-slate-500 mx-auto mb-3" />
                <p className="text-sm text-slate-300 font-semibold">Tidak ada publikasi yang cocok dengan kriteria filter.</p>
                <p className="text-xs text-slate-500 mt-1">Reset filter tahun atau indeksasi untuk melihat seluruh artikel.</p>
              </div>
            )}

          </div>
        )}

        {/* Tab 2: Books & HKI */}
        {activeTab === 'book' && (
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            {booksAndHKI.map((item) => (
              <div
                key={item.id}
                className="bento-card rounded-2xl p-6 border border-slate-800 bg-slate-900/80 flex flex-col justify-between"
              >
                <div>
                  <div className="flex items-center justify-between mb-3">
                    <span className="text-[10px] font-mono font-bold px-2.5 py-1 rounded bg-amber-500/10 text-amber-400 border border-amber-500/30">
                      {item.type}
                    </span>
                    <span className="text-xs font-mono text-slate-400">{item.year}</span>
                  </div>

                  <h3 className="text-base font-bold text-white mb-2 leading-snug">
                    {item.title}
                  </h3>

                  {item.registrationNumber && (
                    <p className="text-xs font-mono font-semibold text-emerald-400 mb-2">
                      {item.registrationNumber}
                    </p>
                  )}

                  <p className="text-xs font-mono text-slate-400 mb-3">
                    {item.publisherOrAgency}
                  </p>

                  <p className="text-xs text-slate-300 leading-relaxed">
                    {item.description}
                  </p>
                </div>

                {item.link && (
                  <div className="pt-4 border-t border-slate-800/80 mt-4 flex items-center justify-end">
                    <a
                      href={item.link}
                      target="_blank"
                      rel="noopener noreferrer"
                      className="inline-flex items-center gap-1.5 text-xs font-semibold text-amber-400 hover:text-amber-300 transition-colors"
                    >
                      <span>Verifikasi Resmi</span>
                      <ExternalLink className="w-3.5 h-3.5" />
                    </a>
                  </div>
                )}
              </div>
            ))}
          </div>
        )}

      </div>
    </section>
  );
};
