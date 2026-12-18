<?php

namespace App\Livewire\Components;

use Livewire\Component;
use App\Models\Page;

class CardsModels extends Component
{
    public function mount(): void
    {
        $this->models = Page::query()
            ->where('type', 'model')
            ->inRandomOrder()
            ->limit(4)
            ->get();
    }

    public function render()
    {
        return view('livewire.components.cards-models', [
            'models' => $this->models
        ]);
    }
}