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
        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->string('date_coa');
            $table->string('SOPID');
            $table->string('coa_number');
            $table->string('coa_lot');
            $table->string('coa_tank');
            $table->string('result_FFA');
            $table->string('result_moisture');
            $table->string('result_IV');
            $table->string('result_dobi');
            $table->string('spec_FFA');
            $table->string('spec_moisture');
            $table->string('spec_IV');
            $table->string('spec_dobi');
            $table->string('coa_user');
            $table->string('coa_mgr');
            $table->string('status');
            $table->string('status_approve');
            $table->string('status_reject');
            $table->string('coa_remark');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('certificates');
    }
};
