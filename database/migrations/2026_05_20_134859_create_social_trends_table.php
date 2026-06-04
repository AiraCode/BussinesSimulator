<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('social_trends', function (Blueprint $table) {
            $table->id();
            $table->string('trend_name');
            $table->integer('popularity')->default(50); // 0-100
            $table->string('industry_effect')->default('neutral'); // positive, negative, neutral
            $table->integer('duration')->default(6); // turns remaining
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('social_trends');
    }
};
