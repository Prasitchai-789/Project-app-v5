<?php

namespace App\Models\PUR;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UnitStore extends Model
{
    use HasFactory;
    protected $table = 'units_store';
    protected $fillable = ['name', 'symbol'];

    public function products() {
        return $this->hasMany(ProductStore::class);
    }
}
