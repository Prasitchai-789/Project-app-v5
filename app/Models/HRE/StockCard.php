<?php

namespace App\Models\HRE;

use App\Models\WIN\EMDept;
use App\Models\HRE\Employee;
use App\Models\HRE\Material;
use App\Models\WIN\WebappDept;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StockCard extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $fillable = [
        'stock_code',
        'stock_name',
        'stock_volume',
        'stock_balance',
        'stock_unit',
        'user_id',
        'department_id',
        'status',
        'detail',
        'updated_at',
        'created_at',
    ];
    public function employee()
    {
        return $this->belongsTo(Employee::class, 'user_id', 'EmpID');
    }

    // ในโมเดล Employee
    public function department()
    {

        return $this->belongsTo(WebappDept::class, 'department_id', 'DeptID');
    }

    public function stock()
    {
        return $this->belongsTo(Material::class, 'stock_name', 'id');
    }


}
