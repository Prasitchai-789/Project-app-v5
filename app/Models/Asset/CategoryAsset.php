<?php

namespace App\Models\Asset;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CategoryAsset extends Model
{
    use HasFactory;
    protected $table = 'Webapp_category_assets';
    protected $fillable =[
        'name',
    ];

    public function assets()
    {
        return $this->hasMany(Asset::class, 'category_asset');
    }
}
