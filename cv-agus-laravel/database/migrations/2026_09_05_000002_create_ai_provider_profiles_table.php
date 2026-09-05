<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_provider_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // admin-facing label, e.g. "DeepSeek Utama"
            // Only "openai_compatible" is supported for now (covers OpenAI, DeepSeek,
            // and any custom endpoint via base_url) since they share the chat-completions API shape.
            $table->string('vendor')->default('openai_compatible');
            $table->string('base_url')->nullable(); // optional override, e.g. https://api.deepseek.com/v1
            $table->string('model'); // e.g. gpt-4o-mini, deepseek-chat
            $table->text('api_key'); // encrypted via Eloquent cast, never plaintext at rest
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_provider_profiles');
    }
};
