<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('supplier_name');
            $table->integer('reliability')->default(80); // 0-100
            $table->decimal('material_cost', 10, 2)->default(50);
            $table->integer('shipping_time')->default(3); // days
            $table->integer('quality_level')->default(3); // 1-5
            $table->integer('disruption_risk')->default(10); // 0-100
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('suppliers');
    }
};
