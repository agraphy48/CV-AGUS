<?php

namespace App\Services\Ai;

use App\Models\AiRoleConfig;
use App\Models\AiSetting;

class ArticleWriterService
{
    /**
     * Ask the configured AI Writer to produce an original Indonesian-language article from an
     * RSS item. Returns a normalized array or an error.
     *
     * @param array{title: string, summary: string, link: string} $item
     * @return array{ok: bool, data?: array, error?: string, usage?: array}
     */
    public function write(AiRoleConfig $writer, AiSetting $settings, array $item, ?string $categoryHint = null): array
    {
        if (! $writer->isUsable()) {
            return ['ok' => false, 'error' => 'AI Writer belum aktif atau provider belum diatur.'];
        }

        $client = new OpenAiCompatibleClient($writer->provider);

        $system = $this->buildSystemPrompt($writer, $settings, $categoryHint);
        $user = $this->buildUserPrompt($item);

        return $client->chatJson($system, $user, temperature: 0.8, maxTokens: 4000);
    }

    protected function buildSystemPrompt(AiRoleConfig $writer, AiSetting $settings, ?string $categoryHint): string
    {
        $lines = [];
        $lines[] = 'Anda adalah jurnalis AI untuk sebuah portal berita berbahasa Indonesia.';
        $lines[] = 'Tugas Anda: menulis artikel berita ORIGINAL berbahasa Indonesia berdasarkan sebuah item RSS sumber (judul, ringkasan, dan tautan) yang diberikan pengguna.';
        $lines[] = 'Artikel HARUS ditulis ulang dengan gaya dan struktur sendiri (bukan terjemahan atau salinan langsung dari sumber), mengalir seperti tulisan manusia, dan menyertakan referensi/daftar pustaka yang menunjuk kembali ke sumber asli.';

        if (! empty($writer->prompt)) {
            $lines[] = "Instruksi tambahan dari admin (Prompt Default Penulisan):\n" . $writer->prompt;
        }

        if ($settings->seo_enabled && ! empty($settings->seo_keywords)) {
            $lines[] = 'Selipkan secara alami (jangan dipaksakan) topik/kata kunci niche situs berikut jika relevan: ' . $settings->seo_keywords;
        }

        if ($categoryHint) {
            $lines[] = "Artikel ini dimaksudkan untuk kategori: {$categoryHint}.";
        }

        $seoFields = '';
        if ($settings->seo_enabled) {
            $seoFields = ', "meta_title": string (maksimal 60 karakter, memuat kata kunci utama, tanpa clickbait), "meta_description": string (maksimal 155 karakter), "focus_keyword": string (satu frasa kata kunci utama)';
        }

        $lines[] = <<<TXT
        Balas HANYA dengan sebuah objek JSON valid (tanpa markdown, tanpa teks lain di luar JSON) dengan struktur persis:
        {
          "title": string (judul artikel, menarik namun tidak clickbait),
          "excerpt": string (ringkasan 1-2 kalimat),
          "content": string (isi artikel lengkap dalam HTML sederhana, gunakan tag <p>, <h2>, <ul> secukupnya),
          "category_suggestion": string (nama kategori berita yang paling sesuai),
          "references": array of { "title": string, "url": string } (daftar pustaka/referensi, minimal memuat sumber asli){$seoFields}
        }
        TXT;

        return implode("\n\n", $lines);
    }

    protected function buildUserPrompt(array $item): string
    {
        return "Item RSS sumber:\n"
            . "Judul: {$item['title']}\n"
            . "Ringkasan: {$item['summary']}\n"
            . "Tautan sumber: {$item['link']}\n\n"
            . 'Tulis artikel berita baru berdasarkan informasi di atas sesuai instruksi sistem.';
    }
}
