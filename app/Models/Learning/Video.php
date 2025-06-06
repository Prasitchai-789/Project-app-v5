<?php

namespace App\Models\Learning;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Video extends Model
{
     use HasFactory;

     protected $table = 'videos';
    protected $fillable = [
        'title',
        'description',
        'embed_id',
        'file_path',
        'thumbnail_url',
        'duration',
        'views',
    ];
}
