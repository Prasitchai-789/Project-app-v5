<?php

namespace App\Models\HRE;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WebappTypeDayOff extends Model
{
    use HasFactory;
    protected $table = 'Webapp_TypeDayOff';
    protected $primaryKey = 'TypeDayOffID';
    protected $fillable = [
        'TypeDayOffName'
    ];
}
