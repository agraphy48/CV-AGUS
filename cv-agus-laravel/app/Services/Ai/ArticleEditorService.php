<?php

namespace App\Services\Ai;

use App\Models\AiRoleConfig;
use App\Models\NewsArticle;

class ArticleEditorService
{
    /**
     * Ask the configured AI Editor to review a draft article against its original RSS source.
     * This single structured call covers every AUTO KOREKSI sub-task from the spec: language/style
     * editing, plagiarism-check-and-humanize, fact-check, newsworthiness, headline/lead rewrite,
     * ethics/legality check, and visual-suggestion generation - deliberately implemented as one
     * well-structured prompt + parsed JSON response rather than seven separate mini-features.
     *
     * @return array{ok: bool, data?: array, error?: string, usage?: array}
     */
    public function review(AiRoleConfig $editor, NewsArticle $article, string $sourceSummary): array
    {
        if (! $editor->isUsable()) {
            return ['ok' => false, 'error' => 'AI Editor belum aktif atau provider belum diatur.'];
        }

        $client = new OpenAiCompatibleClient($editor->provider);

        $system = $this->buildSystemPrompt($editor);
        $user = $this->buildUserPrompt($article, $sourceSummary);

        return $client->chatJson($system, $user, temperature: 0.4, maxTokens: 4000);
    }

    protected function buildSystemPrompt(AiRoleConfig $editor): string
    {
        $lines = [];
        $lines[] = 'Anda adalah editor/pengoreksi fakta AI (fact-checker) untuk sebuah portal berita berbahasa Indonesia.';
        $lines[] = 'Anda menerima draf artikel yang ditulis oleh AI Writer beserta ringkasan sumber aslinya. Lakukan SEMUA hal berikut dalam satu evaluasi:';
        $lines[] = "1. Sunting bahasa dan gaya penulisan agar sesuai kaidah PUEBI/EYD bahasa Indonesia yang baik dan enak dibaca.\n"
            . "2. Periksa potensi plagiarisme terhadap sumber asli - parafrasekan bagian yang terlalu mirip agar terbaca alami seperti tulisan manusia, bukan hasil AI.\n"
            . "3. Cek fakta (fact-check) isi artikel terhadap ringkasan sumber asli yang diberikan.\n"
            . "4. Nilai kelayakan berita (newsworthiness).\n"
            . "5. Tulis ulang judul dan paragraf pembuka (lead) agar lebih kuat jika perlu.\n"
            . "6. Periksa etika jurnalistik dan legalitas: TOLAK TEGAS (verdict=reject) konten yang mengandung unsur SARA, fitnah/pencemaran nama baik, atau tidak berimbang secara serius. Jika ada keraguan namun tidak jelas-jelas melanggar, kirim ke review manusia (verdict=review) - JANGAN langsung menolak kasus yang meragukan.\n"
            . "7. Sarankan ide foto/infografis untuk tim desain manusia (visual_suggestions).";

        if (! empty($editor->prompt)) {
            $lines[] = "Aturan tambahan dari admin (Aturan Tambahan Review):\n" . $editor->prompt;
        }

        $lines[] = <<<TXT
        Balas HANYA dengan sebuah objek JSON valid (tanpa markdown, tanpa teks lain di luar JSON) dengan struktur persis:
        {
          "verdict": "publish" | "review" | "reject",
          "edited_title": string (judul final, boleh sama dengan draf jika sudah baik),
          "edited_content": string (isi artikel final dalam HTML, boleh sama dengan draf jika sudah baik),
          "meta_notes": string (catatan editor untuk admin/tim redaksi, ringkas),
          "visual_suggestions": string (ide foto/infografis untuk tim desain),
          "rejection_reason": string (WAJIB diisi jika verdict="reject", kosongkan jika tidak)
        }

        Panduan verdict:
        - "publish": artikel lolos semua pemeriksaan dan siap tayang tanpa catatan serius.
        - "review": ada keraguan/hal yang perlu dicek manusia (etika, akurasi, dsb) tapi tidak jelas melanggar berat.
        - "reject": pelanggaran berat yang jelas (SARA, fitnah, atau sangat tidak berimbang).
        TXT;

        return implode("\n\n", $lines);
    }

    protected function buildUserPrompt(NewsArticle $article, string $sourceSummary): string
    {
        return "Judul draf: {$article->title}\n\n"
            . "Isi draf (HTML):\n{$article->content}\n\n"
            . "Ringkasan sumber asli:\n{$sourceSummary}\n\n"
            . "Tautan sumber asli: {$article->source_url}\n\n"
            . 'Evaluasi draf ini sesuai instruksi sistem dan balas dengan JSON yang diminta.';
    }
}
