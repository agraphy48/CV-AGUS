<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rss_sources', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('url');
            $table->foreignId('category_id')->nullable()->constrained('news_categories')->nullOnDelete();
            $table->boolean('is_active')->default(true);
            // Per-source schedule override (AI Generator > tab "Jadwal"): if set, this source is only
            // considered at this specific time-of-day instead of every creation-schedule run.
            $table->time('schedule_override_time')->nullable();
            $table->timestamp('last_fetched_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rss_sources');
    }
};
