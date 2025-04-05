<?php

namespace App\Models\HRE;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LeaveRequest extends Model
{
    use HasFactory;
    protected $table = 'Webapp_DocLeave';
    protected $primaryKey = 'DocLeaveID';
    public $incrementing = true;
    public $timestamps = false;
    protected $fillable = [
        'TypeDayOffID',
        'EmpID',
        'DateStart',
        'DateEnd',
        'TypeDayOffID',
        'DocText',
        'DocStatus',
        'TotalLeave',
        'DocStatus',
        'DocSaveDate',
        'HRE',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'EmpID');
    }
    public function type()
    {
        return $this->belongsTo(WebappTypeDayOff::class, 'TypeDayOffID');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'HRE');
    }
}
