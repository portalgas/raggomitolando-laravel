<?php

namespace App\Livewire\Paypal;

use Livewire\Component;
use Lunar\Facades\CartSession;
use Lunar\Facades\Payments;
use Lunar\Models\Cart;

class Payment extends Component
{
    public ?Cart $cart = null;
    public ?string $returnUrl = null;

    public function mount(?Cart $cart = null, ?string $returnUrl = null): void
    {
        $this->cart = $cart ?? CartSession::current();
        $this->returnUrl = $returnUrl;
    }

    public function captureOrder(string $orderId): void
    {
        $cart = $this->cart ?? CartSession::current();

        if (! $cart) {
            $this->addError('paypal', 'Carrello non trovato.');
            return;
        }

        $response = Payments::driver('paypal')
            ->cart($cart)
            ->withData([
                'paypal_order_id' => $orderId,
                'status' => 'payment-received',
            ])
            ->authorize();

        if (! $response->success) {
            $this->addError('paypal', $response->message ?? 'Pagamento PayPal non riuscito.');
            return;
        }

        $this->redirect($this->returnUrl ?? route('checkout.view'), navigate: true);
    }

    public function render()
    {
        return view('livewire.paypal.payment', [
            'cart' => $this->cart ?? CartSession::current(),
        ]);
    }
}