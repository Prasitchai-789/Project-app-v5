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
        Schema::create('videos', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // ชื่อวิดีโอ
            $table->text('description')->nullable(); // คำอธิบาย
            $table->string('embed_id')->nullable(); // ID จาก YouTube/Vimeo หรือแหล่งอื่น
            $table->string('file_path');
            $table->string('thumbnail_url')->nullable(); // URL รูป thumbnail
            $table->string('duration')->nullable(); // ระยะเวลา 00:10:45
            $table->integer('views')->default(0); // จำนวนการดู
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('videos');
    }
};
