<?php

namespace App\Livewire;

use App\Traits\FetchesUrls;
use Illuminate\View\View;
use Livewire\Component;
use Lunar\Models\Product;
use Lunar\Models\Tag;


class TagPage extends Component
{
    use FetchesUrls;

    public function mount(string $slug): void
    {
        $this->products = Product::query()
            ->when($slug, function ($query) use ($slug) {
                $query->whereHas('tags', function ($q) use ($slug) {
                    $q->where('value', $slug);
                });
            })
            ->get();

        $this->tag = Tag::where('value', strtoupper($slug))->first();
    }

    /**
     * Computed property to return the collection.
     */
    public function getCollectionProperty(): mixed
    {
        return $this->url->element;
    }

    public function render(): View
    {
        return view('livewire.tag-page');
    }
}
