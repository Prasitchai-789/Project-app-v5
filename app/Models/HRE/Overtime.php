<?php

namespace App\Models\HRE;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Overtime extends Model
{
    use HasFactory;
    protected $table = 'overtimes';
    protected $primaryKey = 'OTID';
    protected $fillable = [
        'OTDate',
        'EmpID',
        'TimeStart',
        'TimeEnd',
        'TotalOT',
        'TypeOTID',
        'Status',
        'Remarks',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'EmpID');
    }

    public function overtimeType()
    {
        return $this->belongsTo(OvertimeType::class, 'TypeOTID');
    }
}
