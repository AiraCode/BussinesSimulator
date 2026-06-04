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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('category');
            $table->integer('quality')->default(50);
            $table->decimal('price', 10, 2)->default(0);
            $table->integer('popularity')->default(0);
            $table->decimal('production_cost', 10, 2)->default(0);
            $table->integer('demand')->default(50);
            $table->string('lifecycle_stage')->default('launch'); // launch, growth, peak, decline, obsolete
            $table->integer('technology_level')->default(1);
            $table->integer('brand_strength')->default(10);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
