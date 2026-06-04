<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('news', function (Blueprint $table) {
            $table->id();
            $table->string('headline');
            $table->text('content');
            $table->string('category')->default('general'); // economy, legal, market, media, tech
            $table->integer('popularity')->default(50);
            $table->string('impact')->default('neutral'); // positive, negative, neutral
            $table->integer('turn_number')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('news');
    }
};
