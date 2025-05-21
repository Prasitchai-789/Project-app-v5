<?php

namespace App\Models\Asset;

use App\Models\WIN\EMDept;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Asset extends Model
{
     use HasFactory;
    protected $table = 'Webapp_assets';
    protected $fillable =[
        'code_asset',
        'list_asset',
        'name_asset',
        'category_asset',
        'dept_asset',
        'location_asset',
        'user_asset',
        'photo_asset',
        'status_asset',
        'buy_asset',
        'remark_asset',
    ];
    protected $dates = ['buy_asset', 'created_at', 'updated_at'];

    // กำหนดความสัมพันธ์กับ CategoryAsset
    public function category()
    {
        return $this->belongsTo(CategoryAsset::class, 'category_asset', 'id');
    }

    public function department()
    {
        return $this->belongsTo(EMDept::class, 'dept_asset', 'DeptID');
    }
}
