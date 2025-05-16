<?php

namespace App\Models\HRE;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Attendance extends Model
{
   use HasFactory;

    protected $fillable = [
        'user_id', 'device_id', 'scan_type', 'scan_time', 'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
