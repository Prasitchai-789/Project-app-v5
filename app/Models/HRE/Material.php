<?php

namespace App\Models\HRE;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Material extends Model
{
    use HasFactory;

    protected $table = 'materials';
    protected $fillable = [
        // 'material_code',
        'material_name',
        'material_type',
        'material_balance',
        'material_unit',
        'material_min',
    ];

    public function productType()
    {
        return $this->belongsTo(ProductType::class, 'material_type', 'id');
    }
}
