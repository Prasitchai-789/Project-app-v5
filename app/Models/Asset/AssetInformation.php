<?php

namespace App\Models\Asset;

use Illuminate\Database\Eloquent\Model;

class AssetInformation extends Model
{
    protected $table = 'asset_information'; // ถ้าตารางชื่ออื่น เปลี่ยนได้

    protected $fillable = [
        'asset_id',
        'asset_name',
        'asset_type',
        'owner',
        'location',
        'asset_model',
        'serial_number',
        'acquisition_date',
        'status',
        'estimated_value',
        'cia_rating',
        'additional_details',
        'record_responsible',
        'image_path',
        'remarks',
    ];

    protected $casts = [
        'acquisition_date' => 'date',
        'estimated_value' => 'decimal:2',
        'cia_rating' => 'array',
    ];
}
