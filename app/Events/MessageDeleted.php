<?php

namespace App\Events;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;

class MessageDeleted implements ShouldBroadcastNow
{
    public int $msg_id;
    public int $from_id;
    public int $friend_id;

    public function __construct(int $msg_id, int $from_id, int $friend_id)
    {
        $this->msg_id   = $msg_id;
        $this->from_id  = $from_id;
        $this->friend_id = $friend_id;
    }

    public function broadcastOn(): array
    {

        return [
            new PrivateChannel('chat.' . $this->from_id),
            new PrivateChannel('chat.' . $this->friend_id),
        ];
    }

    public function broadcastAs(): string
    {
        return 'MessageDeleted';
    }

    public function broadcastWith(): array
    {
        return [
            'msg_id'   => $this->msg_id,
            'from_id'  => $this->from_id,
            'friend_id' => $this->friend_id,
        ];
    }
}
