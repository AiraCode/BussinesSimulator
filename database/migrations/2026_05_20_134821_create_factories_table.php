<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('factories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->string('factory_name');
            $table->integer('production_speed')->default(1); // multiplier
            $table->integer('efficiency')->default(80); // 0-100
            $table->decimal('maintenance_cost', 15, 2)->default(5000);
            $table->integer('worker_capacity')->default(50);
            $table->integer('energy_usage')->default(100); // kW
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('factories');
    }
};
