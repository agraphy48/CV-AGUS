<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pkm_projects', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->integer('year');
            $table->string('location');
            $table->string('target_community');
            $table->string('partner');
            $table->text('description');
            $table->json('outcomes');
            $table->string('image_url')->nullable();
            $table->json('gallery_urls')->nullable();
            $table->string('funding_source')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pkm_projects');
    }
};
