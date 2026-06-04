<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->decimal('stock_price', 10, 2)->default(10.00);
            $table->integer('volatility')->default(20); // 0-100
            $table->string('market_sentiment')->default('neutral'); // bearish, neutral, bullish
            $table->integer('total_shares')->default(100000);
            $table->integer('buy_volume')->default(0);
            $table->integer('sell_volume')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stocks');
    }
};
