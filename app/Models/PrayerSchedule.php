<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PrayerSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'masjid_id',
        'date',
        'imsak',
        'subuh',
        'syuruq',
        'dhuhur',
        'ashar',
        'maghrib',
        'isya',
        'source',
    ];
    protected $casts=[
        'date'=>'date',
    ];

    public function masjid(): BelongsTo
    {
        return $this->belongsTo(Masjid::class);
    }
}
