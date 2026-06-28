<?php

namespace App\Events;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;

class GroupMessageDeleted implements ShouldBroadcastNow
{
    public function __construct(
        public int $groupId,
        public int $msgId,
        public int $fromId
    ) {}

    public function broadcastOn(): array
    {
        return [new PrivateChannel('group.' . $this->groupId)];
    }

    public function broadcastAs(): string
    {
        return 'GroupMessageDeleted';
    }

    public function broadcastWith(): array
    {
        return [
            'group_id' => $this->groupId,
            'msg_id'   => $this->msgId,
            'from_id'  => $this->fromId,
        ];
    }
}
