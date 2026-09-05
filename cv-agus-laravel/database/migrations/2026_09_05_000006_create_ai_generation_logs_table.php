<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_generation_logs', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['creation', 'review', 'publish', 'error']);
            $table->foreignId('news_article_id')->nullable()->constrained('news_articles')->nullOnDelete();
            $table->foreignId('ai_provider_profile_id')->nullable()->constrained('ai_provider_profiles')->nullOnDelete();
            $table->string('role')->nullable(); // writer | editor | scheduler
            $table->enum('status', ['success', 'failed'])->default('success');
            $table->text('message')->nullable();
            $table->json('context')->nullable(); // extra debug detail; api keys are always redacted
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_generation_logs');
    }
};
