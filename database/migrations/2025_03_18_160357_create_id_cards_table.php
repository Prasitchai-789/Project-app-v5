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
        Schema::create('id_cards', function (Blueprint $table) {
            $table->id();
            $table->string('citizen_id')->unique();
            $table->string('prefix');
            $table->string('first_name');
            $table->string('last_name');
            $table->date('dob');
            $table->string('gender');
            $table->string('house_no');
            $table->string('village')->nullable();
            $table->string('alley')->nullable();
            $table->string('street')->nullable();
            $table->string('subdistrict');
            $table->string('district');
            $table->string('province');
            $table->date('issue_date');
            $table->date('expiry_date');
            $table->string('religion');
            $table->integer('age');
            $table->string('phone')->nullable();
            $table->string('photo')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('id_cards');
    }
};
