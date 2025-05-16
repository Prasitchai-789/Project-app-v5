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
        Schema::create('document_aids', function (Blueprint $table) {
            $table->id();
            $table->string('code_aid');
            $table->date('date_in');
            $table->date('date_doc');
            $table->string('title_aid');
            $table->string('list_aid');
            $table->string('agency_aid');
            $table->string('group_aid');
            $table->string('amount_aid');
            $table->date('date_out');
            $table->string('file_aid');
            $table->string('image_aid');
            $table->string('user_receive');
            $table->string('type_aid');
            $table->string('status_aid');
            $table->string('user_dept');
            $table->string('dept_aid');
            $table->string('remark');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('document_aids');
    }
};