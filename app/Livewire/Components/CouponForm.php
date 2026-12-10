<?php

namespace App\Livewire\Components;

use Livewire\Component;
use Lunar\Facades\CartSession;
use Throwable;

class CouponForm extends Component
{
    public string $code = '';
    public ?string $errorMessage = null;

    public function mount(): void
    {
        $cart = CartSession::current();
        $this->code = (string) ($cart?->coupon_code ?? '');
    }

    public function applyCoupon(): void
    {
        $this->errorMessage = null;
        $cart = CartSession::current();

        if (! $cart) {
            $this->errorMessage = 'Carrello non trovato.';
            return;
        }

        $normalized = strtoupper(trim($this->code));

        try {
            $cart->coupon_code = $normalized !== '' ? $normalized : null;
            $cart->save();

            // Ricalcola i totali e le promozioni del carrello
            $cart->calculate();

            // Notifica eventuali altri componenti del carrello/riepilogo
            $this->dispatch('cart-updated');
        } catch (Throwable $e) {
            $this->errorMessage = 'Impossibile applicare il codice promozionale.';
        }
    }

    public function removeCoupon(): void
    {
        $this->errorMessage = null;
        $cart = CartSession::current();

        if (! $cart) {
            return;
        }

        $cart->coupon_code = null;
        $cart->save();
        $cart->calculate();
        $this->code = '';

        $this->dispatch('cart-updated');
    }

    public function render()
    {
        return view('livewire.components.coupon-form', [
            'cart' => CartSession::current()?->calculate(),
        ]);
    }
}