<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->integer('citations')->default(0);
            $table->integer('h_index')->default(0);
            $table->integer('i10_index')->default(0);
            $table->decimal('sinta_score_3yr', 8, 2)->nullable();
            $table->decimal('sinta_score_overall', 8, 2)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->dropColumn(['citations', 'h_index', 'i10_index', 'sinta_score_3yr', 'sinta_score_overall']);
        });
    }
};