<?php

namespace App\Models\Asset;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Windows extends Model
{
     use HasFactory;
    protected $table = 'Webapp_windows';
    protected $fillable =[
        'version',
        'licensed',
        'type',
        'buy',
        'status',
        'code_com',
        'remark',
    ];
    public function computer()
    {
        return $this->belongsTo(Computer::class, 'code_com', 'id');
    }
}
