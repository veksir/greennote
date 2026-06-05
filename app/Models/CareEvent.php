<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CareEvent extends Model
{
    protected $fillable = [
        'plant_id',
        'action_type',
        'notes'
    ];

    public function plant()
    {
        return $this->belongsTo(Plant::class);
    }
}