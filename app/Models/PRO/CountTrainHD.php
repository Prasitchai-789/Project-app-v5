<?php

namespace App\Models\PRO;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CountTrainHD extends Model
{
    use HasFactory;
    protected $table = 'Webapp_CountTrainHD';
    public $timestamps = false;
    protected $fillable = [
        'CTID',
        'CTNo',
        'created_at',
        'updated_at',
        'CTDateStart',
        'CTDateEnd',
        'CTTimeStart',
        'CTTimeEnd',
        'CTAmnt',
        'CTGroupWork',
        'CTShift',
        'CTRemarks',
    ];
}
