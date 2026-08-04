import React, { useState, useEffect } from 'react';
import { Link } from 'react-router-dom';
import { Newspaper, CalendarDays, Eye, ArrowRight } from 'lucide-react';
import { API_BASE } from '../config';
import { NewsArticleSummary } from '../types';

export const NewsTeaser: React.FC = () => {
  const [articles, setArticles] = useState<NewsArticleSummary[]>([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    (async () => {
      try {
        const res = await fetch(`${API_BASE}/api/news/?per_page=3`);
        const data = await res.json();
        setArticles(data.articles || []);
      } finally {
        setLoading(false);
      }
    })();
  }, []);

  const formatDate = (iso?: string) => {
    if (!iso) return '';
    return new Date(iso).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
  };

  return (
    <section id="berita" className="py-16 md:py-24 relative border-t border-slate-800/60 bg-slate-950/50">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {/* Header */}
        <div className="flex items-end justify-between mb-10 flex-wrap gap-4">
          <div>
            <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-mono font-semibold bg-amber-500/10 text-amber-400 border border-amber-500/30 mb-3">
              <Newspaper className="w-3.5 h-3.5" /> KABAR EDUKASI
            </div>
            <h2 className="text-2xl sm:text-4xl font-extrabold text-white tracking-tight">Kabar &amp; Artikel Edukasi</h2>
            <p className="mt-2 text-slate-400 text-sm sm:text-base max-w-2xl">
              Informasi terkini seputar pendidikan, teknologi, penelitian, dan pengabdian masyarakat.
            </p>
          </div>
          <Link
            to="/berita"
            className="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-amber-500/10 border border-amber-500/30 text-amber-400 text-xs font-semibold hover:bg-amber-500/20 transition-colors"
          >
            Lihat Semua <ArrowRight className="w-4 h-4" />
          </Link>
        </div>

        {/* Articles */}
        {loading ? (
          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            {[...Array(3)].map((_, i) => (
              <div key={i} className="h-72 rounded-2xl bg-slate-900/60 border border-slate-800 animate-pulse" />
            ))}
          </div>
        ) : articles.length === 0 ? (
          <p className="text-slate-500 text-sm">Belum ada berita. Kunjungi <Link to="/berita" className="text-amber-400 underline">portal berita</Link>.</p>
        ) : (
          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            {articles.map((a) => (
              <Link
                key={a.id}
                to={`/berita/${a.slug}`}
                className="group text-left rounded-2xl overflow-hidden border border-slate-800 bg-slate-900/80 hover:border-amber-500/40 hover:-translate-y-1 transition-all block"
              >
                {a.featured_image ? (
                  <img src={a.featured_image} alt={a.title} className="w-full h-44 object-cover" loading="lazy" />
                ) : (
                  <div className="w-full h-44 bg-gradient-to-br from-slate-800 to-slate-900 flex items-center justify-center">
                    <Newspaper className="w-8 h-8 text-slate-700" />
                  </div>
                )}
                <div className="p-4">
                  {a.category && (
                    <span className="text-[10px] font-mono font-bold px-2 py-0.5 rounded-full border"
                      style={{ color: a.category.color, borderColor: `${a.category.color}55`, background: `${a.category.color}11` }}>
                      {a.category.name}
                    </span>
                  )}
                  <h3 className="text-sm font-bold text-white mt-2 line-clamp-2 group-hover:text-amber-400 transition-colors leading-snug">
                    {a.title}
                  </h3>
                  {a.excerpt && <p className="text-[11px] text-slate-400 mt-1 line-clamp-2">{a.excerpt}</p>}
                  <div className="flex items-center gap-3 mt-3 text-[10px] text-slate-500">
                    <span className="flex items-center gap-1"><CalendarDays className="w-3 h-3" /> {formatDate(a.published_at)}</span>
                    <span className="flex items-center gap-1"><Eye className="w-3 h-3" /> {a.pageviews}</span>
                  </div>
                </div>
              </Link>
            ))}
          </div>
        )}
      </div>
    </section>
  );
};
