<div class="mx-auto w-full max-w-screen-2xl px-4 py-6 sm:px-6 lg:px-8 lg:py-8" wire:ignore>
    <h1 class="mb-6 text-2xl font-bold text-gray-900">Accesso rapido</h1>

    {{-- Campo di ricerca solo JS (nessuna chiamata AJAX) --}}
    <div class="mb-6">
        <label for="quick-search-input" class="sr-only">Filtra per nome prodotto</label>
        <input
            id="quick-search-input"
            type="search"
            placeholder="Cerca per nome prodotto..."
            autocomplete="off"
            class="w-full max-w-md rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm text-gray-900 focus:border-[#549d51] focus:outline-none focus:ring-2 focus:ring-[#549d51]/30"
        />
        <p id="quick-search-empty" class="mt-3 hidden text-sm text-gray-500">
            Nessun prodotto o variazione trovato per questo filtro.
        </p>
    </div>

    {{-- Elenco alfabetico prodotti e varianti --}}
    <ul id="quick-access-list" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($items as $item)
            <li
                class="quick-access-item"
                data-product-name="{{ mb_strtolower($item['product_name']) }}"
            >
                <a
                    href="{{ $item['url'] }}"
                    class="group flex items-center gap-4 rounded-lg bg-white p-3 transition-transform duration-300 ease-out hover:scale-[1.02]"
                >
                    @if ($item['image'])
                        <img
                            src="{{ $item['image'] }}"
                            alt="{{ $item['label'] }}"
                            loading="lazy"
                            class="h-16 w-16 shrink-0 rounded-md object-cover"
                        />
                    @else
                        <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-md bg-gray-100 text-xs text-gray-400">
                            No img
                        </div>
                    @endif

                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-medium text-gray-900 transition-colors duration-200 group-hover:text-[#549d51]">
                            {{ $item['label'] }}
                        </p>
                        <span class="mt-0.5 inline-block text-xs text-gray-500">
                            {{ $item['type'] === 'variant' ? 'Variazione' : 'Prodotto' }}
                        </span>
                    </div>
                </a>
            </li>
        @endforeach
    </ul>
</div>

<script>
    (() => {
        const initQuickFilter = () => {
            const input = document.getElementById('quick-search-input');
            const items = Array.from(document.querySelectorAll('#quick-access-list .quick-access-item'));
            const emptyMsg = document.getElementById('quick-search-empty');

            if (!input || items.length === 0) return;

            const applyFilter = () => {
                const query = input.value.trim().toLowerCase();
                let visibleCount = 0;

                for (const el of items) {
                    const productName = el.getAttribute('data-product-name') || '';
                    const matches = query === '' || productName.includes(query);
                    el.classList.toggle('hidden', !matches);
                    if (matches) visibleCount++;
                }

                if (emptyMsg) {
                    emptyMsg.classList.toggle('hidden', visibleCount > 0);
                }
            };

            input.removeEventListener('input', applyFilter);
            input.addEventListener('input', applyFilter);
        };

        document.addEventListener('DOMContentLoaded', initQuickFilter);
        document.addEventListener('livewire:navigated', initQuickFilter);
    })();
</script>