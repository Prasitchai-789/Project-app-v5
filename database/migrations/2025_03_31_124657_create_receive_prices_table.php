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
        Schema::create('receive_prices', function (Blueprint $table) {
            $table->id();
            $table->decimal('previous_balance', 12, 2)->default(0)->comment('ยอดยกมา');
            $table->decimal('receive_amount', 12, 2)->default(0)->comment('รับเข้า');
            $table->decimal('payment_amount', 12, 2)->default(0)->comment('จ่ายออก');
            $table->decimal('current_balance', 12, 2)->default(0)->comment('คงเหลือ');
            $table->string('receiver_name', 100)->nullable()->comment('ผู้รับ');
            $table->date('transaction_date')->useCurrent()->comment('วันที่ทำรายการ');
            $table->text('description')->nullable()->comment('รายละเอียดเพิ่มเติม');
            $table->foreignId('user_id')->constrained()->comment('ผู้ทำรายการ');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('receive_prices');
    }
};
