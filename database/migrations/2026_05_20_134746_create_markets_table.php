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
        Schema::create('markets', function (Blueprint $table) {
            $table->id();
            $table->string('industry_name');
            $table->decimal('market_size', 20, 2)->default(1000000);
            $table->decimal('growth_rate', 5, 2)->default(1.0);
            $table->string('trend')->default('stable');
            $table->integer('competition_level')->default(50);
            $table->integer('customer_interest')->default(50);
            $table->string('regional_demand')->default('global');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('markets');
    }
};
