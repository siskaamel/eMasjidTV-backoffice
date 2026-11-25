<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AppRelease extends Model
{
    use HasFactory;

    protected $fillable = [
        'version_name',
        'version_code',
        'platform',
        'apk_path',
        'apk_size',
        'apk_sha256',
        'changelog',
        'is_active',
        'created_by',
    ];

    protected $casts = [
        'version_code' => 'integer',
        'apk_size' => 'integer',
        'is_active' => 'boolean',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
