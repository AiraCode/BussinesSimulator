<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('logistics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->decimal('shipping_cost', 10, 2)->default(12.50);
            $table->decimal('delivery_speed', 5, 1)->default(3.0); // days
            $table->integer('warehouse_capacity')->default(5000); // units
            $table->integer('transportation_efficiency')->default(70); // 0-100
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('logistics');
    }
};
