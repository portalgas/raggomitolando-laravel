<?php

namespace App\Modifiers;

use Lunar\Models\Cart;

class ShippingModifier
{
    public function handle(Cart $cart, \Closure $next)
    {
        /**
         * Custom shipping option.
         * --------------------------------------------
         * If you do not wish to use the shipping add-on you can add
         * your own shipping options that will appear at checkout
         */

        if(config('lunar.shipping-tables.enabled') == false){
            \Lunar\Facades\ShippingManifest::addOption(
                new \Lunar\DataTypes\ShippingOption(
                    name: 'Consegna Basic',
                    description: 'Consegna Basic',
                    identifier: 'BASDEL',
                    price: new \Lunar\DataTypes\Price(500, $cart->currency, 1),
                    taxClass: \Lunar\Models\TaxClass::getDefault()
                )
            );
        }

        $taxClass = TaxClass::first();

        // Esempio: spedizione standard a 5,90 € (590 centesimi), gratis sopra i 50 € (5000 centesimi)
        $isFree = $cart->subTotal?->value >= 5000;
        $amount = $isFree ? 0 : 590;

        ShippingManifest::addOption(
            new ShippingOption(
                name: 'Corriere Espresso 24/48h',
                description: $isFree ? 'Spedizione gratuita inclusa' : 'Consegna rapida con corriere',
                identifier: 'EXPRESS_24_48',
                price: new Price($amount, $cart->currency, 1),
                taxClass: $taxClass,
                collect: false
            )
        );
                
        return $next($cart);
    }
}
