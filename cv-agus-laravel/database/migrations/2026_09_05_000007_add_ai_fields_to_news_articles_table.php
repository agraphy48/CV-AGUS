<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('news_articles', function (Blueprint $table) {
            $table->boolean('ai_generated')->default(false)->after('status');
            $table->string('source_url')->nullable()->after('video_url');
            $table->foreignId('rss_source_id')->nullable()->after('source_url')
                ->constrained('rss_sources')->nullOnDelete();
            // AI Editor's structured notes: meta_notes on review/publish, rejection_reason on reject.
            // Kept separate from the human `editor_note` column used by the manual review workflow.
            $table->text('ai_notes')->nullable()->after('editor_note');
            $table->text('visual_suggestions')->nullable()->after('ai_notes');
            $table->string('focus_keyword')->nullable()->after('meta_keywords');
            $table->json('reference_list')->nullable()->after('focus_keyword'); // AI-generated daftar pustaka
        });

        // Existing status enum is draft/pending_review/published/rejected, which already covers every
        // review_status state this feature needs (draft-produced, awaiting human review, live, hard-rejected) -
        // reused as-is instead of adding a redundant parallel `review_status` column. We only add one new
        // value: 'scheduled', used when an article is approved/auto-approved but is queued to go live at the
        // next "Jadwal Publish Otomatis" slot instead of immediately.
        DB::statement("ALTER TABLE news_articles MODIFY status ENUM('draft','pending_review','scheduled','published','rejected') NOT NULL DEFAULT 'draft'");
    }

    public function down(): void
    {
        Schema::table('news_articles', function (Blueprint $table) {
            $table->dropConstrainedForeignId('rss_source_id');
            $table->dropColumn([
                'ai_generated', 'source_url', 'ai_notes', 'visual_suggestions',
                'focus_keyword', 'reference_list',
            ]);
        });

        DB::statement("ALTER TABLE news_articles MODIFY status ENUM('draft','pending_review','published','rejected') NOT NULL DEFAULT 'draft'");
    }
};
