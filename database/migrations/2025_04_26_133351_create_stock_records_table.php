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
        Schema::create('stock_records', function (Blueprint $table) {
            $table->id();
            $table->date('record_date')->unique();
            $table->decimal('cpo_tank_1', 10, 2);
            $table->decimal('cpo_tank_2', 10, 2);
            $table->decimal('cpo_tank_3', 10, 2);
            $table->decimal('cpo_tank_4', 10, 2);
            $table->decimal('pkn', 10, 2);
            $table->decimal('efb', 10, 2);
            $table->decimal('shell', 10, 2);
            $table->decimal('nut', 10, 2);
            $table->decimal('silo_1', 10, 2);
            $table->decimal('silo_2', 10, 2);
            $table->decimal('cpo_total', 10, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_records');
    }
};
