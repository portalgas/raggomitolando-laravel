<?php

namespace App\Livewire;

use Illuminate\Support\Collection;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Lunar\Models\Product;

#[Layout('layouts.storefront')]
class AccessoRapidoPage extends Component
{
    public Collection $items;

    public function mount(): void
    {
        $products = Product::query()
            ->with([
                    'defaultUrl',
                    'thumbnail',
                    'media',
                    'variants.values.option',
                    'variants.images',
            ])
            ->get();

        $entries = collect();

        foreach ($products as $product) {
            $slug = $product->defaultUrl?->slug;
            if (! $slug) {
                continue;
            }

            $productName = $product->translateAttribute('name') ?: ('Prodotto #' . $product->id);
            $productUrl = route('product.view', $slug);
            $productImage = $product->thumbnail?->getUrl()
                ?: $product->media->first()?->getUrl();

            // Voce per il prodotto
            $entries->push([
                'type' => 'product',
                'product_name' => $productName,
                'label' => $productName,
                'image' => $productImage,
                'url' => $productUrl,
            ]);

            // Voci per ciascuna variazione del prodotto
            foreach ($product->variants as $variant) {
                $optionLabel = $variant->values
                    ->map(fn ($value) => $value->translate('name'))
                    ->filter()
                    ->implode(' / ');

                $variantLabel = $optionLabel !== ''
                    ? "{$productName} - {$optionLabel}"
                    : ($variant->sku ? "{$productName} ({$variant->sku})" : $productName);

                $variantImage = null;
                if($variant->media) {
                    $variantImage = $variant->media->first()?->getUrl()
                    ?: $variant->images->first()?->getUrl()
                    ?: $productImage;
                }

                $entries->push([
                    'type' => 'variant',
                    'product_name' => $productName,
                    'label' => $variantLabel,
                    'image' => $variantImage,
                    'url' => $productUrl . '?variant=' . $variant->id,
                ]);
            }
        }

        $this->items = $entries
            ->sortBy(fn (array $item) => mb_strtolower($item['label']), SORT_NATURAL)
            ->values();
    }

    public function render()
    {
        return view('livewire.accesso-rapido-page')->layoutData([
            'title' => 'Accesso rapido - ' . config('app.name'),
            'metaDescription' => 'Elenco alfabetico di prodotti e varianti con accesso rapido.',
        ]);
    }
}