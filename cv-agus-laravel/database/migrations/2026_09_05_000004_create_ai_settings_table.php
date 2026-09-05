<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Singleton settings row (id = 1) for AUTO KOREKSI + SEO toggles shared across the AI Generator.
        Schema::create('ai_settings', function (Blueprint $table) {
            $table->id();
            $table->boolean('auto_koreksi')->default(false);
            $table->boolean('seo_enabled')->default(false);
            $table->text('seo_keywords')->nullable(); // "Fokus Kata Kunci / Niche Situs", comma-separated
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_settings');
    }
};
