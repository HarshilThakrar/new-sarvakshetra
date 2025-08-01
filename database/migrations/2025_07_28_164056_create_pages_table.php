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
       Schema::create('pages', function (Blueprint $table) {
        $table->id();
        $table->string('reg_title')->nullable();
        $table->string('reg_banner')->nullable();
        $table->string('reg_slogans1')->nullable();
        $table->string('reg_slogans2')->nullable();
        $table->string('reg_slogans3')->nullable();

        $table->string('title')->nullable();
        $table->string('banner')->nullable();
        $table->string('slogans1')->nullable();
        $table->string('slogans2')->nullable();
        $table->string('slogans3')->nullable();

        $table->string('forget_title')->nullable();
        $table->string('forget_banner')->nullable();
        $table->string('forget_slogans1')->nullable();
        $table->string('forget_slogans2')->nullable();
        $table->string('forget_slogans3')->nullable();

        $table->timestamps();
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};
