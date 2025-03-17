<?php

namespace App\Models\PRO;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CountTrainHD extends Model
{
    use HasFactory;
    protected $table = 'Webapp_CountTrainHD';
    protected $primaryKey = 'CTID';
    protected $fillable = [
        'CTID',
        'CTNo',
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
