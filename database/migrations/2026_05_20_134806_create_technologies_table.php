<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('technologies', function (Blueprint $table) {
            $table->id();
            $table->string('technology_name');
            $table->integer('level')->default(1);
            $table->decimal('unlock_cost', 15, 2)->default(10000);
            $table->integer('efficiency_bonus')->default(5); // percent
            $table->integer('automation_bonus')->default(0); // percent
            $table->integer('research_time')->default(3); // turns needed
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('technologies');
    }
};
