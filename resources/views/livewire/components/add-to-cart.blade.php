<div>
    <div class="flex gap-4">
        <div>
            <label for="quantity"
                   class="sr-only">
                Quantità
            </label>

            <div class="flex items-stretch gap-3">

                <div class="inline-flex h-12 items-stretch border border-gray-100 rounded-lg overflow-hidden shrink-0">
                    <button
                        type="button"
                        wire:click="decrementQuantity"
                        @disabled($quantity <= 1)
                        aria-label="Riduci quantità"
                        class="px-3.5 inline-flex items-center justify-center text-sm font-medium text-gray-700 transition hover:bg-gray-100 disabled:opacity-40 disabled:pointer-events-none"
                    >
                        &minus;
                    </button>

                    <input
                        class="[&[type='number']]:border-0 [&[type='number']]:shadow-none w-14 px-1 text-sm font-medium text-center text-gray-900 bg-transparent focus:outline-none focus:ring-0 no-spinner"
                        type="number"
                        id="quantity"
                        min="1"
                        wire:model.live="quantity"
                    />

                    <button
                        type="button"
                        wire:click="incrementQuantity"
                        aria-label="Aumenta quantità"
                        class="px-3.5 inline-flex items-center justify-center text-sm font-medium text-gray-700 transition hover:bg-gray-100"
                    >
                        +
                    </button>
                </div>            
            </div>
    
        </div>

        <button
            type="submit"
            class="inline-flex h-12 items-center justify-center gap-2 w-full px-6 py-4 text-sm font-medium text-center text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 disabled:opacity-50"
            wire:click.prevent="addToCart"
            wire:loading.attr="disabled"
        >
            <svg
                xmlns="http://www.w3.org/2000/svg"
                fill="none"
                viewBox="0 0 24 24"
                stroke-width="1.8"
                stroke="currentColor"
                class="w-4 h-4 shrink-0"
                aria-hidden="true"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z"
                />
            </svg>
            <span>Aggiungi al carrello</span>
        </button>

    </div>

    @if ($errors->has('quantity'))
        <div class="p-2 mt-4 text-xs font-medium text-center text-red-700 rounded bg-red-50"
             role="alert">
            @foreach ($errors->get('quantity') as $error)
                {{ $error }}
            @endforeach
        </div>
    @endif
</div>
