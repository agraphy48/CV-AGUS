<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('book_hkis', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['Buku Ajar', 'Buku Referensi', 'Hak Cipta HKI', 'Paten']);
            $table->string('title');
            $table->integer('year');
            $table->string('registration_number')->nullable();
            $table->string('publisher_or_agency');
            $table->text('description');
            $table->string('link')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('book_hkis');
    }
};
