<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});


Broadcast::channel(
    'masjid.{masjidId}',
    function ($principal, $masjidId) {
        return (int) $principal->masjid_id === (int) $masjidId;
    },
    [
        'guards' => ['web', 'device'],
    ]
);