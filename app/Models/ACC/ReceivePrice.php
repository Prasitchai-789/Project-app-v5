<?php

namespace App\Models\ACC;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ReceivePrice extends Model
{
    use HasFactory;
    protected $connection = 'sqlsrv';
    protected $table = 'receive_prices';
    protected $fillable =[
        'previous_balance',
        'receive_amount',
        'payment_amount',
        'current_balance',
        'receiver_name',
        'transaction_date', 
        'description',
        'user_id',

    ];
}
