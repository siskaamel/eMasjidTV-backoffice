<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PasswordChangeRequest extends Model
{
    protected $fillable = [
        'user_id',
        'new_password',
        'token',
        'expires_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
    ];

    /**
     * Permintaan ganti password ini milik satu user.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}