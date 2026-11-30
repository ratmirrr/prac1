<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('genders', function (Blueprint $table) {
            $table->tinyIncrements('id');
            $table->string('name', 10);
        });

        DB::table('genders')->insert([
            ['name' => 'Мужской'],
            ['name' => 'Женский'],
        ]);

        Schema::table('users', function (Blueprint $table) {
            $table->date('birthday')->nullable();
            $table->unsignedTinyInteger('gender_id')->nullable()->index();
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->unsignedBigInteger('parent_id')->nullable()->index();
            $table->softDeletes();
        });

        Schema::table('films', function (Blueprint $table) {
            $table->softDeletes();
        });

        Schema::table('review_films', function (Blueprint $table) {
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('review_films', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('films', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->dropIndex(['parent_id']);
            $table->dropColumn('parent_id');
            $table->dropSoftDeletes();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['gender_id']);
            $table->dropColumn(['birthday', 'gender_id']);
        });

        Schema::dropIfExists('genders');
    }
};