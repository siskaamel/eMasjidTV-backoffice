<?php

namespace App\Events;

use App\Models\Device;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class DeviceThemeUpdated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Device $device;

    public function __construct(Device $device)
    {
        $this->device = $device;
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel(
                'masjid.' . $this->device->masjid_id
            ),
        ];
    }

    public function broadcastAs(): string
    {
        return 'DeviceThemeUpdated';
    }

    public function broadcastWith(): array
    {
        return [
            'device_id' => $this->device->id,
            'device_code' => $this->device->device_code,
            'theme_color' => $this->device->theme_color,
            'theme_layout' => $this->device->theme_layout,
            'modules' => $this->device->modules ?? [],
        ];
    }
}