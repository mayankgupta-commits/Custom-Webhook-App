<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;

class OrderCreated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets;

    public $order;

    public $storeId;

    public function __construct(String $storeId, $orderData)
    {
        $this->order = $orderData;
    }

    public function broadcastOn()
    {
        return new Channel('orders_' . $this->storeId);
    }

    public function broadcastWith()
    {
        return [
            'order' => $this->order
        ];
    }

    public function broadcastAs()
    {
        return 'OrderCreated';
    }
}
