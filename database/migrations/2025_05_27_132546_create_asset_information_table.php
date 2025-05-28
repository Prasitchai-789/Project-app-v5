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
        Schema::create('asset_information', function (Blueprint $table) {
            $table->id(); // id auto increment
            $table->string('asset_id')->unique(); // หมายเลขสินทรัพย์ (Asset ID)
            $table->string('asset_name'); // ชื่อสินทรัพย์ (Asset Name)
            $table->string('asset_type'); // ประเภทสินทรัพย์ (Asset Type)
            $table->string('owner'); // เจ้าของสินทรัพย์ (Owner)
            $table->string('location')->nullable(); // ที่ตั้ง (Location)
            $table->string('asset_model')->nullable();
            $table->string('serial_number')->nullable(); // หมายเลขซีเรียล/รหัส (Serial Number/Tag)
            $table->date('acquisition_date')->nullable(); // วันที่ได้มา (Acquisition Date)
            $table->string('status')->default('ใช้งาน'); // สถานะ (Status)
            $table->decimal('estimated_value', 15, 2)->nullable(); // มูลค่าสินทรัพย์โดยประมาณ
            $table->json('cia_rating')->nullable(); // ความสำคัญ (CIA Rating) เช่น {"confidentiality":"สูง", "integrity":"กลาง", "availability":"สูง"}
            $table->text('additional_details')->nullable(); // รายละเอียดเพิ่มเติม
            $table->string('record_responsible')->nullable(); // ผู้รับผิดชอบบันทึก
            $table->string('image_path')->nullable();
            $table->text('remarks')->nullable(); // หมายเหตุ (Remarks)
            $table->timestamps(); // created_at, updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asset_information');
    }
};
