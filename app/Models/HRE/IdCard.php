<?php

namespace App\Models\HRE;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class IdCard extends Model
{
    use HasFactory;
    protected $fillable = [
        'citizen_id', 'prefix', 'first_name', 'last_name', 'dob', 'gender',
        'house_no', 'village', 'alley', 'street', 'subdistrict', 'district', 'province',
        'issue_date', 'expiry_date', 'religion', 'age', 'phone', 'photo', 'latitude', 'longitude'
    ];
}
