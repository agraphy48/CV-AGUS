<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('code');
            $table->string('title');
            $table->string('english_title');
            $table->integer('semester');
            $table->integer('sks');
            $table->enum('category', ['Teori', 'Praktikum', 'Teori & Praktikum']);
            $table->string('program');
            $table->text('description');
            $table->string('prerequisites')->nullable();
            $table->json('learning_outcomes');
            $table->json('syllabus');
            $table->json('recommended_textbooks');
            $table->string('materials_url')->nullable();
            $table->string('icon_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
