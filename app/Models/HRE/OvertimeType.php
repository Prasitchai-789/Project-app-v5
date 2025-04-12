<?php

namespace App\Models\HRE;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OvertimeType extends Model
{
    use HasFactory;
    protected $table = 'Webapp_TypeOT';
    protected $primaryKey = 'TypeOTID'; 
    protected $fillable = [
        'TypeOTName'
    ];
}
