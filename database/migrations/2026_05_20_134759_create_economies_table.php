<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('economies', function (Blueprint $table) {
            $table->id();
            $table->decimal('inflation', 5, 2)->default(2.5);
            $table->integer('recession_level')->default(10); // 0-100
            $table->decimal('interest_rate', 5, 2)->default(5.0);
            $table->decimal('oil_price', 10, 2)->default(75.00);
            $table->integer('purchasing_power')->default(80); // 0-100
            $table->decimal('unemployment_rate', 5, 2)->default(4.5);
            $table->integer('global_confidence')->default(60); // 0-100
            $table->string('cycle')->default('stable'); // boom, stable, slowdown, recession, recovery
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('economies');
    }
};
