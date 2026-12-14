<?php

namespace App\Livewire\Components;

use Illuminate\View\View;
use Livewire\Component;

class MenuTop extends Component
{
    /**
     * The search term for the search input.
     *
     * @var string
     */
    public $term = null;

    /**
     * {@inheritDoc}
     */
    protected $queryString = [
        'term',
    ];

    
    public function render(): View
    {
        return view('livewire.components.menu-top');
    }
}
