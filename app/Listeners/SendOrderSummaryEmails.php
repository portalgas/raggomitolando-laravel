<?php

namespace App\Listeners;

use App\Events\OrderCompleted;
use App\Mail\OrderSummaryMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;

class SendOrderSummaryEmails implements ShouldQueue
{
    public function handle(OrderCompleted $event): void
    {
        $order = $event->order->loadMissing([
            'lines.purchasable',
            'billingAddress',
            'shippingAddress',
            'user',
            'currency',
        ]);

        $customerEmail = $order->billingAddress?->contact_email
            ?? $order->shippingAddress?->contact_email
            ?? $order->user?->email;

        if ($customerEmail) {
            Mail::to($customerEmail)->queue(
                new OrderSummaryMail($order, isAdminCopy: false)
            );
        }

        $adminEmail = config('mail.admin_address');

        if ($adminEmail) {
            Mail::to($adminEmail)->queue(
                new OrderSummaryMail($order, isAdminCopy: true)
            );
        }
    }
}