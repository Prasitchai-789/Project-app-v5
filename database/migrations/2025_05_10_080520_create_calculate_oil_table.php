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
        Schema::create('calculate_oil', function (Blueprint $table) {
            $table->id();
            $table->string('sample_name')->nullable();
            $table->decimal('petriDishWeight', 10, 2);
            $table->decimal('sampleWeight', 10, 2);
            $table->decimal('weightAfterDrying', 10, 2);
            $table->decimal('moisture', 10, 2)->nullable();
            $table->string('cup_name')->nullable();
            $table->decimal('cupOilWeight', 10, 2)->nullable();
            $table->decimal('cupWeight', 10, 2)->nullable();
            $table->decimal('driedSampleWeight', 10, 2)->nullable();
            $table->decimal('oil_dry', 10, 2)->nullable();
            $table->decimal('oil_wet', 10, 2)->nullable();
            $table->decimal('nos', 10, 2)->nullable();
            $table->string('status')->nullable();
            $table->string('remark')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('calculate_oil');
    }
};
