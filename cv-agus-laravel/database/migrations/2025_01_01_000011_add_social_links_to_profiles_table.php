<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->string('google_scholar')->nullable();
            $table->string('sinta')->nullable();
            $table->string('scopus')->nullable();
            $table->string('orcid')->nullable();
            $table->string('research_gate')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->dropColumn(['google_scholar', 'sinta', 'scopus', 'orcid', 'research_gate']);
        });
    }
};