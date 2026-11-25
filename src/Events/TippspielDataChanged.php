<?php

declare(strict_types=1);

namespace Hwkdo\IntranetAppTippspiel\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;

class TippspielDataChanged implements ShouldBroadcastNow
{
    use Dispatchable;
    use InteractsWithSockets;

    /**
     * @return array<int, PrivateChannel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('tippspiel-channel'),
        ];
    }

    public function broadcastAs(): string
    {
        return 'tippspiel.changed';
    }
}
