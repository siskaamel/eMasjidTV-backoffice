<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Masjid;
use App\Models\User;

class Content extends Model
{

    protected $fillable = [
        'masjid_id',
        'title',
        'type',
        'content_text',
        'file_path',
        'thumbnail',
        'duration',
        'order_number',
        'is_active',
        'schedule_start',
        'schedule_end',
        'created_by'
    ];


    public function masjid()
    {
        return $this->belongsTo(Masjid::class);
    }


    public function creator()
    {
        return $this->belongsTo(User::class,'created_by');
    }

}