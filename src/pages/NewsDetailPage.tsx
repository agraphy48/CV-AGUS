import React, { useState, useEffect } from 'react';
import { Link, useParams } from 'react-router-dom';
import {
  Newspaper, ArrowLeft, CalendarDays, Eye, Share2, Send,
  Clock, TrendingUp, User as UserIcon
} from 'lucide-react';
import { API_BASE } from '../config';
import { NewsArticleDetail, NewsArticleSummary, NewsComment, NewsAdBanner } from '../types';

/**
 * Client-side defense-in-depth HTML sanitizer (paired with backend App\Support\HtmlSanitizer)
 * to strip script/iframe/object/svg tags, inline on* handlers, and javascript:/data: URLs.
 */
function sanitizeHtmlClient(raw: string): string {
  if (!raw || typeof window === 'undefined') return '';
  const doc = new DOMParser().parseFromString(raw, 'text/html');
  doc.querySelectorAll('script, style, iframe, object, embed, form, svg, math, link, meta').forEach((el) => el.remove());
  doc.querySelectorAll('*').forEach((el) => {
    for (const attr of Array.from(el.attributes)) {
      const name = attr.name.toLowerCase();
      const val = attr.value.trim().toLowerCase();
      if (name.startsWith('on') || name === 'srcdoc') {
        el.removeAttribute(attr.name);
      } else if ((name === 'href' || name === 'src') && /^(javascript|vbscript|data):/i.test(val)) {
        el.removeAttribute(attr.name);
      }
    }
    if (el.tagName === 'A' && el.hasAttribute('href')) {
      el.setAttribute('rel', 'noopener noreferrer nofollow');
      el.setAttribute('target', '_blank');
    }
  });
  return doc.body.innerHTML;
}

export const NewsDetailPage: React.FC = () => {
  const { slug } = useParams<{ slug: string }>();
  const [article, setArticle] = useState<NewsArticleDetail | null>(null);
  const [related, setRelated] = useState<NewsArticleSummary[]>([]);
  const [adBanners, setAdBanners] = useState<NewsAdBanner[]>([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    setLoading(true);
    (async () => {
      try {
        const res = await fetch(`${API_BASE}/api/news/${slug}`);
        if (!res.ok) { setLoading(false); return; }
        const data = await res.json();
        setArticle(data.article);
        setRelated(data.related || []);
        setAdBanners(data.ad_banners || []);
      } finally {
        setLoading(false);
      }
    })();
    window.scrollTo({ top: 0 });
  }, [slug]);

  const submitComment = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!article) return;
    const form = e.target as HTMLFormElement;
    const body = (form.elements.namedItem('body') as HTMLTextAreaElement).value.trim();
    const name = (form.elements.namedItem('name') as HTMLInputElement)?.value.trim();
    if (!body) return;
    try {
      const res = await fetch(`${API_BASE}/api/news/${article.slug}/comments`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ body, name }),
      });
      if (!res.ok) return;
      const data = await res.json();
      setArticle({ ...article, comments: [...article.comments, data.comment] });
      form.reset();
    } catch { /* ignore */ }
  };

  const formatDate = (iso?: string) => {
    if (!iso) return '';
    return new Date(iso).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
  };

  if (loading) {
    return (
      <div className="min-h-screen bg-slate-950 flex items-center justify-center">
        <div className="w-10 h-10 rounded-full border-2 border-slate-700 border-t-amber-400 animate-spin" />
      </div>
    );
  }

  if (!article) {
    return (
      <div className="min-h-screen bg-slate-950 flex flex-col items-center justify-center text-center px-4">
        <Newspaper className="w-12 h-12 text-slate-700 mb-4" />
        <h1 className="text-xl font-bold text-white">Artikel tidak ditemukan</h1>
        <Link to="/berita" className="mt-4 inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-amber-500 text-slate-950 text-xs font-semibold">
          <ArrowLeft className="w-4 h-4" /> Kembali ke Berita
        </Link>
      </div>
    );
  }

  return (
    <div className="min-h-screen bg-slate-950 text-slate-100 relative">
      {/* Top bar */}
      <header className="sticky top-0 z-30 border-b border-slate-800 bg-slate-950/90 backdrop-blur">
        <div className="max-w-5xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
          <Link to="/berita" className="flex items-center gap-2 text-xs font-semibold text-slate-300 hover:text-amber-400 transition-colors">
            <ArrowLeft className="w-4 h-4" /> <span>Kembali ke Berita</span>
          </Link>
          <Link to="/" className="flex items-center gap-2">
            <span className="text-sm font-extrabold text-white">Kabar <span className="text-amber-400">Edukasi</span></span>
            <Newspaper className="w-5 h-5 text-amber-400" />
          </Link>
        </div>
      </header>

      <main className="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-8">

          {/* Article */}
          <article className="lg:col-span-8">
            {article.category && (
              <span className="inline-block text-[10px] font-mono font-bold px-2.5 py-1 rounded-full border mb-3"
                style={{ color: article.category.color, borderColor: `${article.category.color}55`, background: `${article.category.color}11` }}>
                {article.category.name}
              </span>
            )}

            <h1 className="text-2xl sm:text-4xl font-extrabold text-white tracking-tight leading-tight">
              {article.title}
            </h1>

            <div className="flex flex-wrap items-center gap-4 mt-4 text-xs text-slate-400">
              <span className="flex items-center gap-1.5"><UserIcon className="w-3.5 h-3.5 text-amber-400" /> {article.author || 'Redaksi'}</span>
              <span className="flex items-center gap-1.5"><CalendarDays className="w-3.5 h-3.5 text-amber-400" /> {formatDate(article.published_at)}</span>
              <span className="flex items-center gap-1.5"><Eye className="w-3.5 h-3.5 text-amber-400" /> {article.pageviews.toLocaleString()} views</span>
            </div>

            {article.featured_image && (
              <img src={article.featured_image} alt={article.title} className="w-full h-64 sm:h-96 object-cover rounded-2xl border border-slate-800 mt-6" loading="lazy" />
            )}

            {article.video_url && (
              <div className="aspect-video rounded-2xl overflow-hidden border border-slate-800 mt-6">
                <iframe src={article.video_url.replace('watch?v=', 'embed/')} title="Video" className="w-full h-full"
                  allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowFullScreen />
              </div>
            )}

            <div className="prose prose-invert prose-amber max-w-none mt-8 text-slate-300 leading-relaxed news-content"
              dangerouslySetInnerHTML={{ __html: sanitizeHtmlClient(article.content) }} />

            {/* Share */}
            <div className="flex items-center gap-3 mt-8 pt-6 border-t border-slate-800">
              <span className="text-xs font-semibold text-slate-400">Bagikan:</span>
              <button
                onClick={() => navigator.share?.({ title: article.title, url: window.location.href })}
                className="p-2 rounded-lg bg-slate-900 text-slate-300 hover:text-amber-400 border border-slate-800"
              >
                <Share2 className="w-4 h-4" />
              </button>
            </div>

            {/* Comments */}
            <div className="mt-10">
              <h3 className="text-lg font-bold text-white mb-4 flex items-center gap-2">
                <Clock className="w-5 h-5 text-amber-400" /> Komentar ({article.comments.length})
              </h3>

              <div className="space-y-3 mb-6">
                {article.comments.length === 0 && (
                  <p className="text-sm text-slate-500">Belum ada komentar. Jadilah yang pertama!</p>
                )}
                {article.comments.map((c: NewsComment) => (
                  <div key={c.id} className="p-4 rounded-xl bg-slate-900/70 border border-slate-800">
                    <div className="flex items-center gap-2 mb-1">
                      <span className="w-7 h-7 rounded-full bg-amber-500/20 text-amber-400 flex items-center justify-center text-xs font-bold">
                        {c.name.charAt(0).toUpperCase()}
                      </span>
                      <span className="text-xs font-bold text-white">{c.name}</span>
                      <span className="text-[10px] text-slate-500">{formatDate(c.created_at)}</span>
                    </div>
                    <p className="text-sm text-slate-300">{c.body}</p>
                  </div>
                ))}
              </div>

              <form onSubmit={submitComment} className="p-4 rounded-xl bg-slate-900/70 border border-slate-800 space-y-3">
                <p className="text-xs font-bold text-white">Tulis Komentar</p>
                <input name="name" placeholder="Nama Anda" className="w-full p-2.5 rounded-lg bg-slate-950 border border-slate-800 text-white text-sm" />
                <textarea name="body" rows={3} required placeholder="Tulis tanggapan Anda..." className="w-full p-2.5 rounded-lg bg-slate-950 border border-slate-800 text-white text-sm" />
                <button type="submit" className="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-xs font-semibold bg-amber-500 hover:bg-amber-400 text-slate-950">
                  <Send className="w-3.5 h-3.5" /> Kirim Komentar
                </button>
              </form>
            </div>
          </article>

          {/* Sidebar */}
          <aside className="lg:col-span-4 space-y-6">
            {adBanners.map((ad, i) => (
              <div key={i} className="rounded-2xl overflow-hidden border border-slate-800 bg-slate-900/80">
                {ad.image_url ? (
                  <a href={ad.link_url || '#'} target="_blank" rel="noopener noreferrer">
                    <img src={ad.image_url} alt={ad.title || 'Iklan'} className="w-full h-40 object-cover" loading="lazy" />
                  </a>
                ) : ad.html ? (
                  <div dangerouslySetInnerHTML={{ __html: sanitizeHtmlClient(ad.html) }} />
                ) : (
                  <div className="h-40 flex items-center justify-center text-slate-600 text-xs">Ad Space</div>
                )}
              </div>
            ))}

            {related.length > 0 && (
              <div className="rounded-2xl border border-slate-800 bg-slate-900/80 p-5">
                <h4 className="text-sm font-bold text-white mb-4 flex items-center gap-2">
                  <TrendingUp className="w-4 h-4 text-amber-400" /> Berita Terkait
                </h4>
                <div className="space-y-3">
                  {related.map((a) => (
                    <Link key={a.id} to={`/berita/${a.slug}`} className="block group">
                      <p className="text-xs font-semibold text-slate-200 group-hover:text-amber-400 line-clamp-2 leading-snug transition-colors">{a.title}</p>
                      <p className="text-[10px] text-slate-500 mt-1">{formatDate(a.published_at)}</p>
                    </Link>
                  ))}
                </div>
              </div>
            )}

            <Link to="/berita" className="block w-full py-3 rounded-xl bg-slate-900 border border-slate-800 text-center text-xs font-semibold text-slate-300 hover:text-amber-400 hover:border-amber-500/40 transition-colors">
              Lihat Semua Berita
            </Link>
          </aside>

        </div>
      </main>

      <footer className="border-t border-slate-800 py-6">
        <div className="max-w-5xl mx-auto px-4 text-center text-xs text-slate-500">
          © {new Date().getFullYear()} Agus Setiawan, M.Kom. — Portal Kabar Edukasi
        </div>
      </footer>
    </div>
  );
};
