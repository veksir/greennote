<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlantPhoto extends Model
{
    protected $fillable = [
        'plant_id',
        'photo_path'
    ];

    public function plant()
    {
        return $this->belongsTo(Plant::class);
    }
}