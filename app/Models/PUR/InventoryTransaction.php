<?php

namespace App\Models\PUR;

use Illuminate\Foundation\Auth\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class InventoryTransaction extends Model
{
    use HasFactory;
    // protected $table = '';
    protected $fillable = [
        'type', 'product_id', 'quantity', 'before_quantity',
        'after_quantity', 'reference', 'notes', 'user_id'
    ];

    public function product() {
        return $this->belongsTo(ProductStore::class);
    }

    public function user() {
        return $this->belongsTo(User::class);
    }
}
