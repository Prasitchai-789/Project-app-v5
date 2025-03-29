<?php

namespace App\Models\HRE;

use App\Models\WIN\EMDept;
use App\Models\HRE\Material;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Report extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
    ];    public function employee()
    {
        return $this->belongsTo(Employee::class, 'user_id', 'EmpID');
    }

    // ในโมเดล Employee
    public function department()
    {
        return $this->belongsTo(EMDept::class, 'DeptID', 'DeptID');
    }

    public function stock()
    {
        return $this->belongsTo(Material::class, 'stock_name', 'id');
    }
    
}
