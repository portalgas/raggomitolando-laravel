<?php

namespace App\Livewire;

use Illuminate\View\View;
use Livewire\Component;
use Lunar\Models\Collection;
use Lunar\Models\Url;
use Lunar\Models\Product;

class Home extends Component
{
    /**
     * Return the sale collection.
     */
    public function getSaleCollectionProperty(): Collection | null
    {
        return Url::whereElementType((new Collection)->getMorphClass())->whereSlug('offerte')->first()?->element ?? null;
    }

    /**
     * Return all images in sale collection.
     */
    public function getSaleCollectionImagesProperty()
    {
        if (! $this->getSaleCollectionProperty()) {
            return null;
        }

        $collectionProducts = $this->getSaleCollectionProperty()
            ->products()->inRandomOrder()->limit(4)->get();

        $saleImages = $collectionProducts->map(function ($product) {
            return $product->thumbnail;
        });

        return $saleImages->chunk(2);
    }

    /**
     * Return the discuount products
     */
    public function getProductDiscountsProperty(): \Illuminate\Database\Eloquent\Collection | null
    {
        $discountedPriceConstraint = function ($query) {
            $query->whereNotNull('compare_price')
                ->whereColumn('compare_price', '>', 'price');
        };
        
        $products = Product::query()
            ->whereHas('variants.prices', $discountedPriceConstraint)
            ->with([
                'variants' => function ($query) use ($discountedPriceConstraint) {
                    $query->whereHas('prices', $discountedPriceConstraint)
                        ->with([
                            'prices' => $discountedPriceConstraint,
                            'images',
                        ]);
                },
                'defaultUrl',
            ])
            ->get();
                
        return $products;
    }

    /**
     * Return a random collection.
     */
    public function getRandomCollectionProperty(): ?Collection
    {
        $collections = Url::whereElementType((new Collection)->getMorphClass());

        if ($this->getSaleCollectionProperty()) {
            $collections = $collections->where('element_id', '!=', $this->getSaleCollectionProperty()?->id);
        }

        return $collections->inRandomOrder()->first()?->element;
    }

    public function render(): View
    {
        return view('livewire.home');
    }
}
