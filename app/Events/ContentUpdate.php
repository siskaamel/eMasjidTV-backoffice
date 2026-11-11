<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ContentUpdate implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public int $masjidId;

    public string $action;

    public function __construct(
        int $masjidId,
        string $action = 'updated'
    ) {
        $this->masjidId = $masjidId;
        $this->action = $action;
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel(
                'masjid.' . $this->masjidId
            ),
        ];
    }

    public function broadcastAs(): string
    {
        return 'ContentUpdate';
    }

    public function broadcastWith(): array
    {
        return [
            'masjid_id' => $this->masjidId,
            'action' => $this->action,
        ];
    }
}