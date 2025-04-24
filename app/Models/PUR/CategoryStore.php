<?php

namespace App\Models\PUR;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CategoryStore extends Model
{
    use HasFactory;
    protected $table = 'categories_store';
    protected $fillable = ['name', 'description'];

    public function products() {
        return $this->hasMany(ProductStore::class);
    }
}


