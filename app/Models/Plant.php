<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Plant extends Model
{
    protected $fillable = [
        'name',
        'species',
        'acquisition_date',
        'location',
        'main_photo',
        'user_id'
    ];

    public function careEvents()
    {
        return $this->hasMany(CareEvent::class);
    }

    public function photos()
    {
        return $this->hasMany(PlantPhoto::class);
    }

    public function getLastWatering()
    {
        return $this->careEvents()
            ->where('action_type', 'RIEGO')
            ->latest()
            ->first();
    }

    public function getDaysSinceWatering()
    {
        $lastWatering = $this->getLastWatering();

        if (!$lastWatering) {
            return null;
        }

        return max(
            0,
            now()->startOfDay()->diffInDays(
                $lastWatering->created_at->startOfDay(),
                false
            ) * -1
        );
    }

    public function getStatus()
    {
        $days = $this->getDaysSinceWatering();

        if ($days === null) {
            return 'SIN RIEGO';
        }

        if ($days <= 4) {
            return 'VERDE';
        }

        if ($days <= 6) {
            return 'NARANJA';
        }

        return 'ROJO';
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
