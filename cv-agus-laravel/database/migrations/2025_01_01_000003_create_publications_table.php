<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('publications', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->json('authors');
            $table->integer('year');
            $table->string('journal_or_conference');
            $table->string('publisher')->nullable();
            $table->enum('type', ['Jurnal', 'Prosiding', 'Buku', 'HKI']);
            $table->string('indexation');
            $table->string('doi')->nullable();
            $table->string('url')->nullable();
            $table->integer('citation_count')->default(0);
            $table->text('abstract');
            $table->json('keywords');
            $table->string('pdf_url')->nullable();
            $table->text('bibtex')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('publications');
    }
};
