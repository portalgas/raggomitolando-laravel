<?php

namespace App\Livewire;

use Illuminate\View\View;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Lunar\Facades\CartSession;
use Lunar\Models\Cart;
use Lunar\Models\Order;
use Illuminate\Support\Facades\Auth;

class CheckoutSuccessPage extends Component
{
    public ?Cart $cart;

    public Order $order;

    public function mount(?Order $order = null): void
    {
        $this->order = $order ?? Order::latest('id')->first();
       
        $this->cart = Cart::with(['customer',
                                    'shippingAddress.country',
                                    'billingAddress.country',
                                    'lines.purchasable',
                                    'completedOrder'])
                    ->where('order_id', $this->order->id)
                    ->first();
        
        if (!$this->cart || !$this->cart->completedOrder) {
            $this->redirect('/');
            return;
        }
        
        CartSession::forget();
    }

    public function render(): View
    {
        return view('livewire.checkout-success-page');
    }
}
