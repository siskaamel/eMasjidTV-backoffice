<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Device extends Model
{
    use HasFactory;

    protected $fillable = [
        'masjid_id',
        'nama',
        'device_code',
        'is_active',
        'last_seen_at',
        'realtime_token_hash',
        'theme_color',
        'theme_layout',
        'modules',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'last_seen_at' => 'datetime',
        'modules' => 'array',
    ];

    /**
     * Device berada di satu masjid.
     */
    public function masjid()
    {
        return $this->belongsTo(Masjid::class);
    }

    /**
     * Device memiliki banyak konten.
     */
    public function contents()
    {
        return $this->hasMany(Content::class, 'masjid_id'); 
    }

    /**
     * Menentukan apakah device sedang online.
     *
     * Device dianggap online apabila:
     * - device aktif
     * - pernah mengirim heartbeat
     * - heartbeat terakhir maksimal 5 menit lalu
     */
    public function isOnline(): bool
    {
        return $this->is_active
            && $this->last_seen_at !== null
            && $this->last_seen_at->gte(
                now()->subMinutes(5)
            );
    }
}