<?php

namespace App\Models\PUR;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StockStore extends Model
{
    use HasFactory;
    protected $table = 'stocks_store';
    protected $fillable = [
        'product_id', 'transaction_type', 'quantity',
        'reference_id', 'reference_type', 'notes', 'user_id'
    ];

    const TYPE_RECEIVE = 'receive';
    const TYPE_ISSUE = 'issue';
    const TYPE_ADJUST = 'adjust';

    public function product() {
        return $this->belongsTo(ProductStore::class);
    }

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function reference() {
        return $this->morphTo();
    }
}
