<?php

namespace App\Livewire\Components;

use Illuminate\View\View;
use Livewire\Component;
use Lunar\Base\Purchasable;
use Lunar\Facades\CartSession;

class AddToCart extends Component
{
    /**
     * The purchasable model we want to add to the cart.
     */
    public ?Purchasable $purchasable = null;

    /**
     * The quantity to add to cart.
     */
    public int $quantity = 1;

    public function rules(): array
    {
        return [
            'quantity' => 'required|numeric|min:1|max:10000',
        ];
    }

    public function addToCart(): void
    {
        $this->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        if ($this->purchasable->stock < $this->quantity) {
            $this->addError('quantity', 'La quantità supera la disponibilità in magazzino.');

            return;
        }

        CartSession::manager()->add($this->purchasable, $this->quantity);

        // Aggiorna eventuali altri componenti (es. badge carrello)
        $this->dispatch('add-to-cart'); 

        // Lancia l'evento per il toast
        $this->dispatch('notify', [
            'message' => 'Prodotto aggiunto al carrello!',
            'type' => 'success',
        ]);        
    }

    public function incrementQuantity(): void
    {
        $this->quantity++;
    }
    
    public function decrementQuantity(): void
    {
        if ($this->quantity > 1) {
            $this->quantity--;
        }
    }
    
    public function updatedQuantity(mixed $value): void
    {
        $intVal = (int) $value;
        $this->quantity = $intVal < 1 ? 1 : $intVal;
    }    

    public function render(): View
    {
        return view('livewire.components.add-to-cart');
    }
}
