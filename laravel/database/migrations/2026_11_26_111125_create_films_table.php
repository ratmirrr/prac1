<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('films', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->foreignId('country_id')->constrained()->cascadeOnDelete();
        $table->integer('duration')->default(0);
        $table->year('year_of_issue');
        $table->integer('age')->default(0);
        $table->string('link_img')->nullable();
        $table->string('link_kinopoisk')->nullable();
        $table->string('link_video')->nullable();
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('films');
    }
};
