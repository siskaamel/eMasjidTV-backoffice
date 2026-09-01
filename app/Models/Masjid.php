<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Masjid extends Model
{
    protected $fillable = [
        'nama',
        'alamat',
        'logo',
        'foto',
        'timezone',
        'is_active',
        'latitude',
        'longitude',
    ];

    /**
     * Satu masjid memiliki banyak user/admin.
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }

    /**
     * Satu masjid memiliki banyak content.
     */
    public function contents()
    {
        return $this->hasMany(Content::class);
    }

    /**
     * Satu masjid dapat memiliki banyak device/TV.
     */
    public function devices()
    {
        return $this->hasMany(Device::class);
    }

    public function prayerSchedules(): HasMany
    {
        return $this->hasMany(PrayerSchedule::class);
    }
}