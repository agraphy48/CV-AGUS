import React, { useState } from 'react';
import { X, Quote, Copy, Check, ExternalLink, FileText, Share2 } from 'lucide-react';
import { Publication } from '../types';

interface PublicationModalProps {
  publication: Publication | null;
  onClose: () => void;
}

export const PublicationModal: React.FC<PublicationModalProps> = ({ publication, onClose }) => {
  const [copied, setCopied] = useState(false);

  if (!publication) return null;

  const handleCopyBibtex = () => {
    if (publication.bibtex) {
      navigator.clipboard.writeText(publication.bibtex);
      setCopied(true);
      setTimeout(() => setCopied(false), 2000);
    }
  };

  return (
    <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-md animate-in fade-in duration-200">
      <div className="relative max-w-3xl w-full max-h-[90vh] bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow-2xl flex flex-col">
        
        {/* Header */}
        <div className="p-6 bg-slate-950 border-b border-slate-800 flex items-start justify-between">
          <div className="space-y-1">
            <div className="flex items-center gap-2">
              <span className="text-xs font-mono font-bold px-2.5 py-0.5 rounded bg-amber-500/20 text-amber-300 border border-amber-500/40">
                {publication.indexation}
              </span>
              <span className="text-xs font-mono text-slate-400">
                {publication.type} • {publication.year}
              </span>
            </div>

            <h3 className="text-lg font-bold text-white leading-snug">
              {publication.title}
            </h3>
          </div>

          <button
            onClick={onClose}
            className="p-2 rounded-lg bg-slate-900 text-slate-400 hover:text-white border border-slate-800 transition-colors"
          >
            <X className="w-5 h-5" />
          </button>
        </div>

        {/* Content */}
        <div className="p-6 overflow-y-auto space-y-5 text-xs text-slate-300">
          
          {/* Authors & Publisher */}
          <div className="p-4 rounded-xl bg-slate-950/80 border border-slate-800 space-y-1.5">
            <p className="font-bold text-white">
              Penulis: <span className="text-amber-400 font-normal">{publication.authors.join(', ')}</span>
            </p>
            <p className="text-slate-400">
              Penerbit / Jurnal: <span className="text-slate-200 font-medium">{publication.journalOrConference}</span>
            </p>
            {publication.doi && (
              <p className="font-mono text-slate-400">
                DOI: <a href={publication.url} target="_blank" rel="noopener noreferrer" className="text-amber-400 hover:underline">{publication.doi}</a>
              </p>
            )}
          </div>

          {/* Abstract */}
          <div className="space-y-2">
            <h4 className="font-bold text-white uppercase font-mono text-[11px] text-amber-400">
              Abstrak
            </h4>
            <p className="p-4 rounded-xl bg-slate-950/60 border border-slate-800/80 leading-relaxed text-slate-200">
              {publication.abstract}
            </p>
          </div>

          {/* BibTeX Box */}
          {publication.bibtex && (
            <div className="space-y-2">
              <div className="flex items-center justify-between">
                <h4 className="font-bold text-white uppercase font-mono text-[11px] text-amber-400 flex items-center gap-1.5">
                  <Quote className="w-3.5 h-3.5" /> Format Sitasi BibTeX
                </h4>
                <button
                  onClick={handleCopyBibtex}
                  className="flex items-center gap-1.5 px-3 py-1 rounded bg-slate-800 hover:bg-slate-700 text-amber-400 text-[11px] font-mono transition-colors"
                >
                  {copied ? <Check className="w-3 h-3 text-emerald-400" /> : <Copy className="w-3 h-3" />}
                  <span>{copied ? 'Tersalin!' : 'Salin BibTeX'}</span>
                </button>
              </div>

              <pre className="p-4 rounded-xl bg-slate-950 text-slate-300 font-mono text-[11px] overflow-x-auto border border-slate-800 leading-relaxed">
                {publication.bibtex}
              </pre>
            </div>
          )}

        </div>

        {/* Footer */}
        <div className="p-4 bg-slate-950 border-t border-slate-800 flex items-center justify-between">
          {publication.url && (
            <a
              href={publication.url}
              target="_blank"
              rel="noopener noreferrer"
              className="flex items-center gap-1.5 px-4 py-2 rounded-lg text-xs font-bold bg-amber-500 hover:bg-amber-400 text-slate-950 transition-colors"
            >
              <span>Buka Tautan Artikel Publikasi</span>
              <ExternalLink className="w-3.5 h-3.5" />
            </a>
          )}

          <button
            onClick={onClose}
            className="px-4 py-2 rounded-lg text-xs font-semibold bg-slate-900 hover:bg-slate-800 text-slate-300 border border-slate-800"
          >
            Tutup
          </button>
        </div>

      </div>
    </div>
  );
};
