<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('degree');
            $table->string('title');
            $table->string('institution');
            $table->string('department');
            $table->string('study_program');
            $table->string('nidn');
            $table->string('nip');
            $table->string('functional_rank');
            $table->integer('kum_points')->default(0);
            $table->string('employment_status');
            $table->string('email');
            $table->text('office_location');
            $table->text('bio');
            $table->json('scholar_stats')->nullable();
            $table->json('profiles')->nullable();
            $table->string('avatar_url')->nullable();
            $table->string('hero_image_url')->nullable();
            $table->string('status_badge')->nullable();
            $table->string('academic_year')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
