<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Masjid extends Model
{
    protected $fillable = [
        'nama',
        'alamat',
        'kecamatan_id',
        'logo',
        'foto',
        'timezone',
        'is_active',
        'latitude',
        'longitude',
        'emasjid_domain',
        'type_jadwal_sholat',
        'prayer_mode_text',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function contents()
    {
        return $this->hasMany(Content::class);
    }

    public function devices()
    {
        return $this->hasMany(Device::class);
    }

    public function prayerSchedules(): HasMany
    {
        return $this->hasMany(PrayerSchedule::class);
    }

    public function kecamatan()
    {
        return $this->belongsTo(Wilayah::class, 'kecamatan_id', 'kode');
    }

    public function runningTexts(): HasMany
    {
        return $this->hasMany(RunningText::class);
    }

        public function prayerSettings()
    {
        return $this->hasMany(PrayerSetting::class);
    }   
}