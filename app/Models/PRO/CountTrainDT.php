<?php

namespace App\Models\PRO;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CountTrainDT extends Model
{
    use HasFactory;
    protected $table = 'Webapp_CountTrainDT';
    protected $fillable = [
        'CTID',
        'CTList',
        'CTGroupWork',
    ];
}
