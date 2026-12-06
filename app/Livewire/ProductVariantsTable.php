<?php

namespace App\Livewire;

use Livewire\Component;
use Lunar\Facades\CartSession;
use Lunar\Models\Currency;
use Lunar\Models\Product;
use Lunar\Models\ProductVariant;

class ProductVariantsTable extends Component
{
    public int $productId;
    public ?string $feedbackMessage = null;
    public ?string $feedbackError = null;

    public function addToCart(int $variantId, int $quantity = 1): void
    {
        $this->feedbackMessage = null;
        $this->feedbackError = null;

        $variant = ProductVariant::with('product')->find($variantId);

        if (! $variant) {
            $this->feedbackError = 'Variante non trovata.';
            return;
        }

        $quantity = max(1, $quantity);
        $stock = (int) ($variant->stock ?? 0);

        // Controllo disponibilità base (adatta in base alla configurazione stock/purchasable di Lunar)
        if ($stock <= 0 || $quantity > $stock) {
            $this->feedbackError = 'Quantità non disponibile per la variante selezionata.';
            return;
        }

        $cart = CartSession::current(create: true);

        // Verifica anche la quantità già presente nel carrello per la stessa variante
        $existingLine = $cart->lines->first(
            fn ($line) => $line->purchasable_type === $variant->getMorphClass()
                && (int) $line->purchasable_id === (int) $variant->id
        );

        $alreadyInCart = $existingLine ? (int) $existingLine->quantity : 0;

        if (($alreadyInCart + $quantity) > $stock) {
            $this->feedbackError = "Disponibili solo {$stock} pz (già {$alreadyInCart} nel carrello).";
            return;
        }

        $cart->add($variant, $quantity);
        $cart->calculate();

        $this->feedbackMessage = 'Variante aggiunta al carrello.';
        $this->dispatch('cart-updated');
    }

    public function render()
    {
        $product = Product::with([
            'media',
            'variants.images',
            'variants.values.option',
            'variants.prices.currency',
        ])->findOrFail($this->productId);

        $currency = CartSession::current()?->currency ?? Currency::getDefault();

        return view('livewire.product-variants-table', [
            'product' => $product,
            'currency' => $currency,
        ]);
    }
}