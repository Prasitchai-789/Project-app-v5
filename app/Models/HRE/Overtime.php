<?php

namespace App\Models\HRE;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Overtime extends Model
{
    use HasFactory;
    protected $table = 'overtimes';
    protected $fillable = [
        'OTDate',    // เพิ่มฟิลด์นี้
        'EmpID',
        'TimeStart',
        'TimeEnd',
        'TotalOT',
        'TypeOTID',
    ];
}
