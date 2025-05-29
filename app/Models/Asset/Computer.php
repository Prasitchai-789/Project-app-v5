<?php

namespace App\Models\Asset;

use App\Models\HRE\Employee;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Computer extends Model
{
    use HasFactory;
    protected $table = 'Webapp_computers';
    protected $fillable = [
        'code_com',
        'cpu',
        'socket',
        'ram',
        'storage',
        'cd_rom',
        'graphic',
        'mainboard',
        'model',
        'service_tag',
        'monitor',
        'os',
        'office',
        'status',
        'user',
        'remark',
        'photo',
        'asset_id',
    ];
    public function windowsID()
    {
        return $this->belongsTo(Windows::class, 'os', 'id');
    }
    public function officeID()
    {
        return $this->belongsTo(Office::class, 'office', 'id');
    }


    public function userID()
    {
        return $this->belongsTo(Employee::class, 'user', 'EmpID');
    }

    public function asset()
    {
        return $this->belongsTo(AssetInformation::class, 'code_com', 'asset_name');
    }
}
