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
        Schema::create('employees', function (Blueprint $table) {
            $table->id('EmpID');
            $table->string('IDCardNumber', 13)->collation('Thai_CI_AS');
            $table->integer('EmpCode');
            $table->string('EmpTitle', 15)->nullable()->collation('Thai_CI_AS');
            $table->string('EmpName', 100)->nullable()->collation('Thai_CI_AS');
            $table->string('Position', 100)->nullable()->collation('Thai_CI_AS');
            $table->integer('DeptID')->nullable();
            $table->dateTime('BeginWorkDate', 7)->nullable();
            $table->dateTime('BirthDay', 7)->nullable();
            $table->integer('EduID')->nullable();
            $table->integer('ReligionID')->nullable();
            $table->string('Address', 100)->nullable()->collation('Thai_CI_AS');
            $table->integer('SubDistID')->nullable();
            $table->integer('DistID')->nullable();
            $table->integer('ProvinceID')->nullable();
            $table->string('ZipCode', 5)->nullable()->collation('Thai_CI_AS');
            $table->string('Image', 255)->nullable()->collation('Thai_CI_AS');
            $table->integer('Status')->nullable();
            $table->string('Email', 255)->nullable()->collation('Thai_CI_AS');
            $table->string('Tel', 20)->nullable()->collation('Thai_CI_AS');
            $table->string('Company', 50)->nullable()->collation('Thai_CI_AS');
            $table->string('Ban', 50)->nullable()->collation('Thai_CI_AS');
            $table->string('Nationality', 10)->nullable()->collation('Thai_CI_AS');
            $table->string('Ethnicity', 10)->nullable()->collation('Thai_CI_AS');
            $table->string('BloodGroup', 5)->nullable()->collation('Thai_CI_AS');
            $table->string('FamilyMembers', 255)->nullable()->collation('Thai_CI_AS');
            $table->string('Latitude', 50)->nullable()->collation('Thai_CI_AS');
            $table->string('Longitude', 50)->nullable()->collation('Thai_CI_AS');
            $table->string('Out', 10)->nullable()->collation('Thai_CI_AS');
            $table->string('FamilyName', 255)->nullable()->collation('Thai_CI_AS');
            $table->integer('DayOff')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
