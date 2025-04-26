<?php

namespace App\Models\Dashboard;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StockRecord extends Model
{
    use HasFactory;

    protected $table = 'stock_records';

    protected $fillable = [
        'record_date',
        'cpo_tank_1',
        'cpo_tank_2',
        'cpo_tank_3',
        'cpo_tank_4',
        'pkn',
        'efb',
        'shell',
        'nut',
        'silo_1',
        'silo_2',
        'cpo_total',
    ];
}
