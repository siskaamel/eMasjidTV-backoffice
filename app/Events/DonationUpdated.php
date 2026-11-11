<?php

namespace App\Events;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class DonationUpdated implements ShouldBroadcastNow
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public int $masjidId,
        public array $transactions,
    ) {
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('masjid.' . $this->masjidId),
        ];
    }

    public function broadcastAs(): string
    {
        return 'DonationUpdated';
    }

    public function broadcastWith(): array
    {
        return [
            'masjid_id' => $this->masjidId,
            'transactions' => $this->transactions,
        ];
    }
}