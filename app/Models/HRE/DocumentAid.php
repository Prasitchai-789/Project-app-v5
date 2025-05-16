<?php

namespace App\Models\HRE;

use App\Models\WIN\WebappDept;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\HRE\Employee;

class DocumentAid extends Model
{
    use HasFactory;

    protected $table = 'document_aids';

    protected $fillable = [
        'code_aid',
        'date_in',
        'date_doc',
        'title_aid',
        'list_aid',
        'agency_aid',
        'group_aid',
        'amount_aid',
        'date_out',
        'file_aid',
        'image_aid',
        'user_receive',
        'type_aid',
        'status_aid',
        'user_dept',
        'dept_aid',
        'remark',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'user_dept', 'EmpID');
    }
    public function employeeReceive()
    {
        return $this->belongsTo(Employee::class, 'user_receive', 'EmpID');
    }
    public function department()
    {
        return $this->belongsTo(WebappDept::class, 'DeptID', 'DeptID');
    }
}
