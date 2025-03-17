<?php

namespace App\Models\QMR;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DAR extends Model
{
    use HasFactory;
    protected $table = 'Webapp_DAR';
    protected $fillable = [
        'id',
        'DARNumber',
        'ISO',
        'DocType',
        'DocName',
        'DocCode',
        'Copy',
        'Revise',
        'DateOfEnactment',
        'Department',
        'DARItem',
        'Details',
        'File',
        'Status',
        'Remark',
    ];
    public function docType()
    {
        return $this->belongsTo(DocType::class, 'DocType', 'DocTypeID');
    }
}
