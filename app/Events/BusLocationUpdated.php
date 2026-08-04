<?php

namespace App\Events;

use App\Models\BusLocation;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class BusLocationUpdated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */
    public function __construct(public BusLocation $busLocation) {}

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new Channel("bus.{$this->busLocation->trip_id}"),
        ];
    }

    public function broadcastAs(): string
    {
        return 'location.updated';
    }


    public function broadcastWith(): array
    {
        return [
          'trip_id' => $this->busLocation->trip_id,
          'lat' => (float) $this->busLocation->lat,
          'lng' => (float) $this->busLocation->lng,
          'recorded_at' => now()->toIso8601String(),
        ];
    }
}
