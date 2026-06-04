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
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->decimal('cash', 20, 2)->default(100000); // 100k starting cash
            $table->decimal('debt', 20, 2)->default(0);
            $table->integer('reputation')->default(50);
            $table->decimal('stock_price', 10, 2)->default(10.00);
            $table->decimal('market_share', 5, 2)->default(0.00);
            $table->integer('public_trust')->default(50);
            $table->integer('innovation_score')->default(10);
            $table->integer('corruption_level')->default(0);
            $table->integer('sustainability_score')->default(50);
            $table->integer('employee_count')->default(0);
            $table->decimal('company_value', 20, 2)->default(100000);
            $table->integer('stability')->default(100);
            $table->integer('current_month')->default(1);
            $table->integer('current_year')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
