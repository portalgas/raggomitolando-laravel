<?php

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Lunar\Models\Order;

class OrderCompleted
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public Order $order,
    ) {}
}