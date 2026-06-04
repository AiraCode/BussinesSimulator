<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('investors', function (Blueprint $table) {
            $table->id();
            $table->string('investor_name');
            $table->integer('confidence')->default(50); // 0-100
            $table->integer('shares_owned')->default(0);
            $table->string('risk_tolerance')->default('medium'); // low, medium, high
            $table->decimal('investment_value', 15, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('investors');
    }
};
