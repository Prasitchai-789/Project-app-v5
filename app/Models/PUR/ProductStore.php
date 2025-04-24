<?php

namespace App\Models\PUR;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProductStore extends Model
{

    use HasFactory;
    protected $table = 'products_store';
    protected $fillable = [
        'code', 'name', 'category_id', 'unit_id',
        'cost', 'price', 'min_stock', 'description', 'image'
    ];

    public function category() {
        return $this->belongsTo(CategoryStore::class);
    }

    public function unit() {
        return $this->belongsTo(UnitStore::class);
    }

    public function stocks() {
        return $this->hasMany(StockStore::class);
    }

    public function getCurrentStockAttribute() {
        return $this->stocks()->sum('quantity');
    }
}
