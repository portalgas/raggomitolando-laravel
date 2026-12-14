<?php

namespace App\Livewire;

use App\Models\Page;
use Livewire\Component;
use Livewire\WithPagination;

class ModelliPage extends Component
{
    use WithPagination;

    public function render()
    {
        $pages = Page::query()
            ->where('type', 'model')
            ->latest('created_at') // oppure ->orderByDesc('created_at') o altra colonna data
            ->paginate(20);

        return view('livewire.modelli-page', [
            'pages' => $pages,
        ]);
    }
}