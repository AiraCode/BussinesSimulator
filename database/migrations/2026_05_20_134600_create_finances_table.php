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
        Schema::create('finances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->decimal('revenue', 20, 2)->default(0);
            $table->decimal('expense', 20, 2)->default(0);
            $table->decimal('profit', 20, 2)->default(0);
            $table->decimal('tax', 20, 2)->default(0);
            $table->decimal('investment', 20, 2)->default(0);
            $table->decimal('loan', 20, 2)->default(0);
            $table->decimal('cashflow', 20, 2)->default(0);
            $table->decimal('operating_cost', 20, 2)->default(0);
            $table->decimal('networth', 20, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('finances');
    }
};
