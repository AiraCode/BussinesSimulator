<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('legals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->string('lawsuit')->nullable();
            $table->integer('compliance_level')->default(90); // 0-100
            $table->boolean('corruption_case')->default(false);
            $table->integer('legal_risk')->default(10); // 0-100
            $table->string('patent_issue')->nullable();
            $table->integer('government_pressure')->default(0); // 0-100
            $table->string('status')->default('active'); // active, resolved, dismissed
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('legals');
    }
};
