<?php

namespace App\Models\QAC;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CalculateOil extends Model
{
    use HasFactory;
    protected $table = 'calculate_oil';
    protected $fillable = [
        'sample_name',
        'petriDishWeight',
        'sampleWeight',
        'weightAfterDrying',
        'moisture',
        'cup_name',
        'cupOilWeight',
        'cupWeight',
        'driedSampleWeight',
        'oil_dry',
        'oil_wet',
        'nos',
        'status',
        'remark',
    ];
}
