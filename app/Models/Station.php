<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Station extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'capacity',
        'security_level',
        'officer_in_charge',
        'phone_contact',
        'location',
        'notes',
    ];

    public function detainees(): HasMany
    {
        return $this->hasMany(Detainee::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function incomingTransfers(): HasMany
    {
        return $this->hasMany(Transfer::class, 'to_station_id');
    }

    public function outgoingTransfers(): HasMany
    {
        return $this->hasMany(Transfer::class, 'from_station_id');
    }

    public function getOccupancyRateAttribute(): float
    {
        if ($this->capacity <= 0) {
            return 0.0;
        }

        $activeCount = $this->detainees()->whereIn('custody_status', ['Remand', 'Convicted'])->count();
        return round(($activeCount / $this->capacity) * 100, 1);
    }
}
