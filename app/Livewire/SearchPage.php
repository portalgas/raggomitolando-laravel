<?php

namespace App\Livewire;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;
use Livewire\Component;
use Livewire\WithPagination;
use Lunar\Models\Product;

use Lunar\Search\Facades\Search;

class SearchPage extends Component
{
    use WithPagination;

    /**
     * {@inheritDoc}
     */
    protected $queryString = [
        'term',
    ];

    /**
     * The search term.
     */
    public ?string $term = null;

    /**
     * Return the search results.
     */
    public function getResultsProperty(): LengthAwarePaginator
    {  
        $term = trim((string) ($this->term ?? ''));
        $likeTerm = '%' . addcslashes($term, '%_\\') . '%';
        
        $products = Product::query()
            ->when($term !== '', function ($q) use ($likeTerm) {
                $q->where(function ($sub) use ($likeTerm) {
                    $sub->where('attribute_data', 'like', $likeTerm)
                        ->orWhereHas('variants', function ($vq) use ($likeTerm) {
                            $vq->where('sku', 'like', $likeTerm);
                        });
                });
            })
            ->paginate(24);
        return $products;           
       
        //  return Product::search($this->term)->paginate(50);
    }

    public function render(): View
    {
        return view('livewire.search-page');
    }
}
