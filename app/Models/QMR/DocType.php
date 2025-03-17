<?php

namespace App\Models\QMR;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DocType extends Model
{
    use HasFactory;
    protected $table = 'Webapp_DocTypes';
    protected $fillable =[
        'DocTypeID',
        'TypeNameCode',
        'TypeNameTH',
    ];

    public function DAR()
    {
        return $this->hasMany(DAR::class, 'DocTypeID');
    }
}
