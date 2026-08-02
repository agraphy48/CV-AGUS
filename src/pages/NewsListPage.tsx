import React, { useState, useEffect, useCallback } from 'react';
import { Link } from 'react-router-dom';
import {
  Newspaper, Search, ChevronLeft, CalendarDays, Eye,
  ArrowLeft, ImageOff, Home
} from 'lucide-react';
import { API_BASE } from '../config';
import { NewsArticleSummary, NewsCategory } from '../types';

export const NewsListPage: React.FC = () => {
  const [articles, setArticles] = useState<NewsArticleSummary[]>([]);
  const [categories, setCategories] = useState<NewsCategory[]>([]);
  const [activeCategory, setActiveCategory] = useState('');
  const [search, setSearch] = useState('');
  const [loading, setLoading] = useState(true);
  const [page, setPage] = useState(1);
  const [lastPage, setLastPage] = useState(1);

  const fetchList = useCallback(async (category = '', query = '', pageNo = 1) => {
    setLoading(true);
    try {
      const params = new URLSearchParams({ page: String(pageNo), per_page: '9' });
      if (category) params.set('category', category);
      if (query) params.set('search', query);
      const res = await fetch(`${API_BASE}/api/news/?${params}`);
      const data = await res.json();
      setArticles(data.articles || []);
      setCategories(data.categories || []);
      setLastPage(data.meta?.last_page || 1);
      setPage(data.meta?.current_page || 1);
      window.scrollTo({ top: 0, behavior: 'smooth' });
    } finally {
      setLoading(false);
    }
  }, []);

  useEffect(() => {
    fetchList();
  }, [fetchList]);

  const formatDate = (iso?: string) => {
    if (!iso) return '';
    return new Date(iso).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
  };

  return (
    <div className="min-h-screen bg-slate-950 text-slate-100 relative">
      {/* Top bar */}
      <header className="sticky top-0 z-30 border-b border-slate-800 bg-slate-950/90 backdrop-blur">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
          <Link to="/" className="flex items-center gap-2 text-xs font-semibold text-slate-300 hover:text-amber-400 transition-colors">
            <ArrowLeft className="w-4 h-4" /> <span>Kembali ke Beranda</span>
          </Link>
          <div className="flex items-center gap-2">
            <span className="text-sm font-extrabold text-white tracking-tight">
              Kabar <span className="text-amber-400">Edukasi</span>
            </span>
            <Newspaper className="w-5 h-5 text-amber-400" />
          </div>
        </div>
      </header>

      <main className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

        {/* Header */}
        <div className="mb-8">
          <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-mono font-semibold bg-amber-500/10 text-amber-400 border border-amber-500/30 mb-3">
            <Home className="w-3.5 h-3.5" /> PORTAL KABAR EDUKASI
          </div>
          <h1 className="text-3xl sm:text-5xl font-extrabold text-white tracking-tight">Kabar &amp; Artikel Edukasi</h1>
          <p className="mt-3 text-slate-400 max-w-2xl">
            Berita terbaru seputar dunia pendidikan, teknologi, penelitian, dan pengabdian masyarakat.
          </p>
        </div>

        {/* Search */}
        <form
          onSubmit={(e) => { e.preventDefault(); fetchList(activeCategory, search, 1); }}
          className="flex items-center gap-2 mb-6 max-w-xl"
        >
          <div className="relative flex-1">
            <Search className="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-500" />
            <input
              value={search}
              onChange={(e) => setSearch(e.target.value)}
              placeholder="Cari berita..."
              className="w-full pl-10 pr-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-white text-sm focus:border-amber-500/60 focus:outline-none"
            />
          </div>
          <button type="submit" className="px-4 py-2.5 rounded-xl bg-amber-500 text-slate-950 text-xs font-semibold hover:bg-amber-400">
            Cari
          </button>
        </form>

        {/* Category filter */}
        <div className="flex flex-wrap gap-2 mb-8">
          <button
            onClick={() => { setActiveCategory(''); fetchList('', search, 1); }}
            className={`px-3 py-1.5 rounded-full text-xs font-semibold border transition-colors ${
              activeCategory === '' ? 'bg-amber-500 text-slate-950 border-amber-500' : 'bg-slate-900 text-slate-400 border-slate-800 hover:text-white'
            }`}
          >
            Semua
          </button>
          {categories.map((cat) => (
            <button
              key={cat.id}
              onClick={() => { setActiveCategory(cat.slug); fetchList(cat.slug, search, 1); }}
              className={`px-3 py-1.5 rounded-full text-xs font-semibold border transition-colors ${
                activeCategory === cat.slug ? 'bg-amber-500 text-slate-950 border-amber-500' : 'bg-slate-900 text-slate-400 border-slate-800 hover:text-white'
              }`}
            >
              {cat.name}
            </button>
          ))}
        </div>

        {/* Articles */}
        {loading ? (
          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            {[...Array(6)].map((_, i) => (
              <div key={i} className="h-80 rounded-2xl bg-slate-900/60 border border-slate-800 animate-pulse" />
            ))}
          </div>
        ) : articles.length === 0 ? (
          <div className="text-center py-16 text-slate-500">
            <ImageOff className="w-10 h-10 mx-auto mb-3 opacity-50" />
            <p className="text-sm">Tidak ada berita ditemukan.</p>
          </div>
        ) : (
          <>
            {/* Featured */}
            {page === 1 && articles[0] && (
              <Link
                to={`/berita/${articles[0].slug}`}
                className="group w-full text-left mb-6 rounded-2xl overflow-hidden border border-slate-800 bg-slate-900/80 hover:border-amber-500/40 transition-colors block"
              >
                <div className="grid grid-cols-1 md:grid-cols-2">
                  {articles[0].featured_image ? (
                    <img src={articles[0].featured_image} alt={articles[0].title} className="w-full h-56 md:h-72 object-cover" loading="lazy" />
                  ) : (
                    <div className="w-full h-56 md:h-72 bg-gradient-to-br from-slate-800 to-slate-900 flex items-center justify-center">
                      <Newspaper className="w-12 h-12 text-slate-700" />
                    </div>
                  )}
                  <div className="p-6 md:p-8 flex flex-col justify-center">
                    {articles[0].category && (
                      <span className="text-[10px] font-mono font-bold px-2 py-0.5 rounded-full border mb-3 w-fit"
                        style={{ color: articles[0].category.color, borderColor: `${articles[0].category.color}55`, background: `${articles[0].category.color}11` }}>
                        {articles[0].category.name}
                      </span>
                    )}
                    <h2 className="text-xl md:text-2xl font-extrabold text-white group-hover:text-amber-400 transition-colors leading-snug">
                      {articles[0].title}
                    </h2>
                    {articles[0].excerpt && <p className="text-sm text-slate-400 mt-2 line-clamp-3">{articles[0].excerpt}</p>}
                    <div className="flex items-center gap-4 mt-4 text-xs text-slate-500">
                      <span className="flex items-center gap-1"><CalendarDays className="w-3.5 h-3.5" /> {formatDate(articles[0].published_at)}</span>
                      <span className="flex items-center gap-1"><Eye className="w-3.5 h-3.5" /> {articles[0].pageviews}</span>
                    </div>
                  </div>
                </div>
              </Link>
            )}

            {/* Grid */}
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
                    <div className="flex items-center gap-3 mt-3 text-[10px] text-slate-500">
                      <span className="flex items-center gap-1"><CalendarDays className="w-3 h-3" /> {formatDate(a.published_at)}</span>
                      <span className="flex items-center gap-1"><Eye className="w-3 h-3" /> {a.pageviews}</span>
                    </div>
                  </div>
                </Link>
              ))}
            </div>

            {/* Pagination */}
            {lastPage > 1 && (
              <div className="flex items-center justify-center gap-2 mt-10">
                <button
                  onClick={() => fetchList(activeCategory, search, page - 1)}
                  disabled={page <= 1}
                  className="px-3 py-2 rounded-lg text-xs bg-slate-900 border border-slate-800 text-slate-300 hover:text-amber-400 disabled:opacity-40"
                >
                  <ChevronLeft className="w-4 h-4" />
                </button>
                {Array.from({ length: lastPage }, (_, i) => i + 1).map((p) => (
                  <button
                    key={p}
                    onClick={() => fetchList(activeCategory, search, p)}
                    className={`w-9 h-9 rounded-lg text-xs font-semibold border transition-colors ${
                      page === p ? 'bg-amber-500 text-slate-950 border-amber-500' : 'bg-slate-900 text-slate-400 border-slate-800 hover:text-white'
                    }`}
                  >
                    {p}
                  </button>
                ))}
                <button
                  onClick={() => fetchList(activeCategory, search, page + 1)}
                  disabled={page >= lastPage}
                  className="px-3 py-2 rounded-lg text-xs bg-slate-900 border border-slate-800 text-slate-300 hover:text-amber-400 disabled:opacity-40"
                >
                  <ChevronLeft className="w-4 h-4 rotate-180" />
                </button>
              </div>
            )}
          </>
        )}
      </main>

      <footer className="border-t border-slate-800 py-6">
        <div className="max-w-7xl mx-auto px-4 text-center text-xs text-slate-500">
          © {new Date().getFullYear()} Agus Setiawan, M.Kom. — Portal Kabar Edukasi
        </div>
      </footer>
    </div>
  );
};
