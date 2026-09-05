<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Holds both "Jadwal Pembuatan Otomatis (AI Writer)" and "Jadwal Publish Otomatis" rows,
        // distinguished by `type`. Creation rows use mode/category_id/max_articles; publish rows
        // only need `time` + is_active. Combined into one table (rather than two near-identical
        // tables) since the only difference is a few nullable columns.
        Schema::create('ai_generation_schedules', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['creation', 'publish']);
            $table->time('time');
            $table->enum('mode', ['draft', 'auto_publish'])->nullable(); // creation only
            $table->foreignId('category_id')->nullable()->constrained('news_categories')->nullOnDelete();
            $table->unsignedInteger('max_articles')->nullable(); // creation only, e.g. default 7
            $table->boolean('is_active')->default(true);
            // Dedupe guard so the per-minute scheduler command doesn't double-fire the same slot.
            $table->string('last_run_key')->nullable(); // e.g. "2026-09-05 08:00"
            $table->timestamp('last_run_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_generation_schedules');
    }
};
