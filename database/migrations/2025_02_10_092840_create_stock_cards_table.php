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
        Schema::create('stock_cards', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('stock_code');
            $table->string('stock_name')-> required();
            $table->integer('stock_volume')-> required();
            $table->string('stock_unit');
            $table->string('user_id')-> required();
            $table->string('department_id');
            $table->string('status');
            $table->string('stock_balance');


        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_cards');
    }
};
