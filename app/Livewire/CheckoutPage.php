<?php

namespace App\Livewire;

use Illuminate\Support\Collection;
use Illuminate\View\View;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\RedirectResponse;
use Livewire\Component;
use Lunar\Facades\CartSession;
use Lunar\Facades\Payments;
use Lunar\Facades\ShippingManifest;
use Lunar\Models\Cart;
use Lunar\Models\CartAddress;
use Lunar\Models\Country;
use Illuminate\Support\Facades\Auth;

class CheckoutPage extends Component
{
    public $loginEmail = '';
    public $loginPassword = '';

    /**
     * The Cart instance.
     */
    public ?Cart $cart;

    /**
     * The shipping address instance.
     */
    public ?CartAddress $shipping = null;

    /**
     * The billing address instance.
     */
    public ?CartAddress $billing = null;

    /**
     * The current checkout step.
     */
    public int $currentStep = 1;

    /**
     * Whether the shipping address is the billing address too.
     */
    public bool $shippingIsBilling = true;

    /**
     * The chosen shipping option.
     */
    public $chosenShipping = null;

    /**
     * The checkout steps.
     */
    public array $steps = [
        'shipping_address' => 1,
        'shipping_option' => 2,
        'billing_address' => 3,
        'payment' => 4,
    ];

    /**
     * The payment type we want to use.
     */
    public string $paymentType = 'cash-in-hand';

    /**
     * {@inheritDoc}
     */
    protected $listeners = [
        'cartUpdated' => 'refreshCart',
        'selectedShippingOption' => 'refreshCart',
    ];

    public $payment_intent = null;

    public $payment_intent_client_secret = null;

    protected $queryString = [
        'payment_intent',
        'payment_intent_client_secret',
        'paypal_order_id'
    ];

    /**
     * {@inheritDoc}
     */
    public function rules(): array
    {
        return array_merge(
            $this->getAddressValidation('shipping'),
            $this->getAddressValidation('billing'),
            [
                'shippingIsBilling' => 'boolean',
                'chosenShipping' => 'required',
            ]
        );
    }

    public function mount()
    {
        if (! $this->cart = CartSession::current()) {
            $this->redirect('/');
            return;
        }
  
        /*
         * per pagamento con Stripe / PayPal
         */
        if ($this->payment_intent) 
            return $this->processPayment();

        $this->billing = $this->cart->billingAddress ?: new CartAddress;
     
        // Se l'utente è autenticato e il carrello NON ha ancora un indirizzo di spedizione
        if (Auth::check() && !$this->cart->shippingAddress) {
                
            // Recupera il primo indirizzo salvato del cliente (o quello di default)
            $customer = Auth::user()->customers()->first();
            $defaultAddress = $customer?->addresses()->where('shipping_default', true)->first() 
                        ?? $customer?->addresses()->first();
                       
            if ($defaultAddress) {
                // Crea/associa l'indirizzo di spedizione al carrello usando i dati dell'utente
                $this->cart->shippingAddress()->create([
                    'country_id' => $defaultAddress->country_id,
                    'title' => $defaultAddress->title,
                    'first_name' => $defaultAddress->first_name,
                    'last_name' => $defaultAddress->last_name,
                    'company_name' => $defaultAddress->company_name,
                    'line_one' => $defaultAddress->line_one,
                    'line_two' => $defaultAddress->line_two,
                    'line_three' => $defaultAddress->line_three,
                    'city' => $defaultAddress->city,
                    'state' => $defaultAddress->state,
                    'postcode' => $defaultAddress->postcode,
                    'delivery_instructions' => $defaultAddress->delivery_instructions,
                    'contact_email' => !empty($defaultAddress->contact_email) ? $defaultAddress->contact_email: Auth::user()->email,
                    'contact_phone' => $defaultAddress->contact_phone,
                ]);
                
                // Ricarica il carrello per aggiornare la relazione
                $this->cart->refresh();
            }
            else {
                $this->shipping = new CartAddress;
                $this->shipping->contact_email = Auth::user()->email;
    
            }
        }
        else {
            $this->shipping = $this->cart->shippingAddress ?: new CartAddress;
        }

        $this->determineCheckoutStep();
    }

    public function hydrate(): void
    {
        $this->cart = CartSession::current();
    }

    /**
     * Trigger an event to refresh addresses.
     */
    public function triggerAddressRefresh(): void
    {
        $this->dispatch('refreshAddress');
    }

    /**
     * Determines what checkout step we should be at.
     */
    public function determineCheckoutStep(): void
    {
        $shippingAddress = $this->cart->shippingAddress;
        $billingAddress = $this->cart->billingAddress;

        if ($shippingAddress) {
            if ($shippingAddress->id) {
                $this->currentStep = $this->steps['shipping_address'] + 1;
            }

            if ($this->shippingOption) {
                $this->chosenShipping = $this->shippingOption->getIdentifier();
                $this->currentStep = $this->steps['shipping_option'] + 1;
            } else {
                $this->currentStep = $this->steps['shipping_option'];
                $this->chosenShipping = $this->shippingOptions->first()?->getIdentifier();

                return;
            }
        }

        if ($billingAddress) {
            $this->currentStep = $this->steps['billing_address'] + 1;
        }
    }

    /**
     * Refresh the cart instance.
     */
    public function refreshCart(): void
    {
        $this->cart = CartSession::current();
    }

    /**
     * Return the shipping option.
     */
    public function getShippingOptionProperty()
    {
        $shippingAddress = $this->cart->shippingAddress;

        if (! $shippingAddress) {
            return;
        }
      
        if ($option = $shippingAddress->shipping_option) {
            return ShippingManifest::getOptions($this->cart)->first(function ($opt) use ($option) {
                return $opt->getIdentifier() == $option;
            });
        }

        return null;
    }

    /**
     * Save the address for a given type.
     */
    public function saveAddress(string $type): void
    {
        $validatedData = $this->validate(
            $this->getAddressValidation($type)
        );

        $address = $this->{$type};
       
        if ($type == 'billing') {
            $this->cart->setBillingAddress($address);
            $this->billing = $this->cart->billingAddress;
        }

        if ($type == 'shipping') {
            $this->cart->setShippingAddress($address);
            $this->shipping = $this->cart->shippingAddress;

            if ($this->shippingIsBilling) {
                if ($billing = $this->cart->billingAddress) {
                    $billing->fill($validatedData['shipping']);
                    $this->cart->setBillingAddress($billing);
                } else {
                    $address = $address->only(
                        $address->getFillable()
                    );
                    $this->cart->setBillingAddress($address);
                }

                $this->billing = $this->cart->billingAddress;
            }
        }

        $this->determineCheckoutStep();
    }

    /**
     * Save the selected shipping option.
     */
    public function saveShippingOption(): void
    {
        $option = $this->shippingOptions->first(fn ($option) => $option->getIdentifier() == $this->chosenShipping);

        CartSession::setShippingOption($option);

        $this->refreshCart();

        $this->determineCheckoutStep();
    }

    public function checkout()
    {
        $this->processPayment();

        $this->saveAddressesToCustomer();

        return true;
    }

    protected function processPayment()
    {
        $driver = Payments::driver($this->paymentType)->cart($this->cart);

        if ($this->paymentType === 'paypal' && $this->paypal_order_id) {
            $driver = $driver->withData([
                'paypal_order_id' => $this->paypal_order_id,
            ]);
        } elseif ($this->paymentType !== 'cash-in-hand') {
            $driver = $driver->withData([
                'payment_intent_client_secret' => $this->payment_intent_client_secret,
                'payment_intent' => $this->payment_intent,
            ]);
        }

        $payment = $driver->authorize();

        if (!$payment->success) {
            logger()->warning('Checkout payment failed', [
                'driver' => $this->paymentType,
                'message' => $payment->message ?? 'Errore sconosciuto',
                'cart_id' => $this->cart->id,
            ]);

            $this->addError('payment', $payment->message ?? __('Pagamento non riuscito. Riprova.'));
            return null;
        }

        $this->cart->update([
            'order_id' => $payment->orderId
        ]);
                
        return redirect()->route('checkout-success.view', [
            'order' => $payment->orderId
        ]); 
    }

    protected function saveAddressesToCustomer(): void
    {
        // Recupera il Customer associato al carrello o all'utente loggato
        $customer = $this->cart->customer ?? Auth::user()?->customers()->first();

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
        $customer,
        $cartAddress,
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

    /**
     * Return the available countries.
     */
    public function getCountriesProperty(): Collection
    {
        // return Country::whereIn('iso3', ['GBR', 'USA'])->get();
        return Country::get();
    }

    /**
     * Return available shipping options.
     */
    public function getShippingOptionsProperty(): Collection
    {
        return ShippingManifest::getOptions(
            $this->cart
        );
    }

    /**
     * Return the address validation rules for a given type.
     */
    protected function getAddressValidation(string $type): array
    {
        return [
            "{$type}.first_name" => 'required',
            "{$type}.last_name" => 'required',
            "{$type}.line_one" => 'required',
            "{$type}.country_id" => 'required',
            "{$type}.city" => 'required',
            "{$type}.postcode" => 'required',
            "{$type}.company_name" => 'nullable',
            "{$type}.line_two" => 'nullable',
            "{$type}.line_three" => 'nullable',
            "{$type}.state" => 'nullable',
            "{$type}.delivery_instructions" => 'nullable',
            "{$type}.contact_email" => 'required|email',
            "{$type}.contact_phone" => 'nullable',
        ];
    }

    public function loginAtCheckout()
    {
        $this->validate([
            'loginEmail' => 'required|email',
            'loginPassword' => 'required',
        ]);
    
        // Tentativo di autenticazione
        if (Auth::attempt(['email' => $this->loginEmail, 'password' => $this->loginPassword])) {
            
            // Recupera il carrello corrente di sessione e associalo all'utente/customer
            $this->cart = CartSession::current();
            if ($this->cart) {
                $this->cart->update([
                    'user_id' => Auth::id(),
                    // Se Lunar gestisce il customer collegato all'utente:
                    'customer_id' => Auth::user()->customer?->id ?? null,
                ]);
            }
    
            // Ricarica la pagina per aggiornare lo stato e pre-compilare gli indirizzi
            return redirect()->request; 
        }
    
        $this->addError('loginEmail', 'Le credenziali non corrette.');
    }    

    public function render(): View
    {
        return view('livewire.checkout-page')
            ->layout('layouts.checkout');
    }
}
