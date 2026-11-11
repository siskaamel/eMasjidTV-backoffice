<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrayerSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'masjid_id',
        'prayer_name',
        'adzan_duration',
        'iqomah_duration',
        'prayer_mode_duration',
    ];

    protected $casts = [
        'masjid_id' => 'integer',
        'adzan_duration' => 'integer',
        'iqomah_duration' => 'integer',
        'prayer_mode_duration' => 'integer',
    ];

    public function masjid()
    {
        return $this->belongsTo(Masjid::class);
    }
}