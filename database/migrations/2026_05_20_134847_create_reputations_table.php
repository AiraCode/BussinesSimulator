<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reputations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->integer('public_trust')->default(50);
            $table->integer('customer_satisfaction')->default(50);
            $table->string('media_sentiment')->default('neutral');
            $table->integer('brand_strength')->default(30);
            $table->integer('controversy_level')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reputations');
    }
};
