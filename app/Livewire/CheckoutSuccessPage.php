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

        $this->saveAddressesToCustomer();
        
        CartSession::forget();
    }

    protected function saveAddressesToCustomer(): void
    {
        // Recupera il Customer associato al carrello o all'utente loggato
        $customer = $this->cart->customer ?? Auth::user()?->customers()->first();
        Log::debug('customer');
        Log::debug($customer);
        if (! $customer instanceof Customer) {
            return;
        }

        
        Log::debug('shippingAddress');
        Log::debug($shippingAddress);
        // 1. Salva l'indirizzo di spedizione
        if ($this->cart->shippingAddress) {
            $this->syncAddressToCustomer(
                customer: $customer,
                cartAddress: $this->cart->shippingAddress,
                isShipping: true,
                isBilling: $this->shippingIsBilling
            );
        }

        // 2. Salva l'indirizzo di fatturazione se diverso da quello di spedizione
        if ($this->cart->billingAddress) {
            $this->syncAddressToCustomer(
                customer: $customer,
                cartAddress: $this->cart->billingAddress,
                isShipping: false,
                isBilling: true
            );
        }
    }

    protected function syncAddressToCustomer(
        Customer $customer,
        CartAddress $cartAddress,
        bool $isShipping,
        bool $isBilling
    ): void {
        $attributes = [
            'title' => $cartAddress->title,
            'first_name' => $cartAddress->first_name,
            'last_name' => $cartAddress->last_name,
            'company_name' => $cartAddress->company_name,
            'line_one' => $cartAddress->line_one,
            'line_two' => $cartAddress->line_two,
            'line_three' => $cartAddress->line_three,
            'city' => $cartAddress->city,
            'state' => $cartAddress->state,
            'postcode' => $cartAddress->postcode,
            'country_id' => $cartAddress->country_id,
            'delivery_instructions' => $cartAddress->delivery_instructions,
            'contact_email' => $cartAddress->contact_email,
            'contact_phone' => $cartAddress->contact_phone,
        ];

        // Verifica se un indirizzo identico esiste già nella rubrica del cliente
        $existingAddress = $customer->addresses()
            ->where('line_one', $attributes['line_one'])
            ->where('postcode', $attributes['postcode'])
            ->where('city', $attributes['city'])
            ->where('country_id', $attributes['country_id'])
            ->first();

        if ($existingAddress) {
            return;
        }

        $hasShippingDefault = $customer->addresses()->where('shipping_default', true)->exists();
        $hasBillingDefault = $customer->addresses()->where('billing_default', true)->exists();

        $customer->addresses()->create(array_merge($attributes, [
            'shipping_default' => $isShipping && ! $hasShippingDefault,
            'billing_default' => $isBilling && ! $hasBillingDefault,
        ]));
    }    

    public function render(): View
    {
        return view('livewire.checkout-success-page');
    }
}
