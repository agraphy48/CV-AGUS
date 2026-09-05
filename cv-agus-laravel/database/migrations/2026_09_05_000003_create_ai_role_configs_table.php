<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_role_configs', function (Blueprint $table) {
            $table->id();
            $table->enum('role', ['writer', 'editor'])->unique();
            $table->boolean('is_active')->default(false);
            $table->foreignId('provider_profile_id')->nullable()
                ->constrained('ai_provider_profiles')->nullOnDelete();
            $table->text('prompt')->nullable(); // "Prompt Default Penulisan" / "Aturan Tambahan Review"
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_role_configs');
    }
};
