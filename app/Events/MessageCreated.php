<?php

namespace App\Events;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Queue\SerializesModels;

class MessageCreated implements ShouldBroadcast
{
    use SerializesModels;

    public array $payload;
    protected int $toUserId;

    public function __construct(array $payload, int $toUserId)
    {
        $this->payload = $payload;
        $this->toUserId = $toUserId;
    }

    public function broadcastOn()
    {
        return new PrivateChannel('chat.' . $this->toUserId);
    }
    public function broadcastAs()
    {
        return 'MessageCreated';
    }
}
