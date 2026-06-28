<?php

namespace App\Events;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;

class CallSignal implements ShouldBroadcastNow
{
    public $from, $to, $type, $data;

    public function __construct($from, $to, $type, $data)
    {
        $this->from = $from;
        $this->to = $to;
        $this->type = $type;
        $this->data = $data;
    }

    public function broadcastOn()
    {
        return new PrivateChannel('call.' . $this->to);
    }

    public function broadcastAs()
    {
        return 'CallSignal';
    }
}
