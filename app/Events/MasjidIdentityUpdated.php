<?php

namespace App\Events;

use App\Models\Masjid;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MasjidIdentityUpdated implements ShouldBroadcastNow
{
    use Dispatchable, SerializesModels;

    public Masjid $masjid;

    public function __construct(Masjid $masjid)
    {
        $this->masjid = $masjid;
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('masjid.' . $this->masjid->id),
        ];
    }

    public function broadcastAs(): string
    {
        return 'MasjidIdentityUpdated';
    }

    public function broadcastWith(): array
    {
        return [
            'id' => $this->masjid->id,
            'nama' => $this->masjid->nama,
            'alamat' => $this->masjid->alamat,
            'logo' => $this->masjid->logo,
        ];
    }
}