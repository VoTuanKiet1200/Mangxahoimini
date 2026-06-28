<?php

namespace App\Events;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;

class GroupMessageCreated implements ShouldBroadcastNow
{
    public function __construct(
        public int $groupId,
        public array $payload
    ) {}

    public function broadcastOn(): array
    {
        return [new PrivateChannel('group.' . $this->groupId)];
    }

    public function broadcastAs(): string
    {
        return 'GroupMessageCreated';
    }

    public function broadcastWith(): array
    {
        return $this->payload;
    }
}
