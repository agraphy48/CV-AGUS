<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ad_banners', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('position')->default('sidebar'); // sidebar, top, inline
            $table->string('image_url')->nullable();
            $table->string('link_url')->nullable();
            $table->text('html')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('clicks')->default(0);
            $table->integer('impressions')->default(0);
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ad_banners');
    }
};
