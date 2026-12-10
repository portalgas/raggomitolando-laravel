<?php

namespace App\Modifiers;

use Lunar\Models\Cart;
use Lunar\Models\TaxClass;
use Lunar\DataTypes\Price;
use Lunar\Facades\ShippingManifest;
use Lunar\DataTypes\ShippingOption;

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
            ShippingManifest::addOption(
                new ShippingOption(
                    name: 'Consegna Basic',
                    description: 'Consegna Basic',
                    identifier: 'BASDEL',
                    price: new Price(500, $cart->currency, 1),
                    taxClass: TaxClass::getDefault()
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
