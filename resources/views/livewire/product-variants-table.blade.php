

@php
    $productMedia = $product->getFirstMedia('images') ?? $product->getFirstMedia();
    $defaultImageUrl = $productMedia?->getUrl();
@endphp        
<div class="space-y-3">
    @if ($feedbackMessage)
        <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-2.5 text-sm text-emerald-800">
            {{ $feedbackMessage }}
        </div>
    @endif

    @if ($feedbackError)
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-2.5 text-sm text-red-800">
            {{ $feedbackError }}
        </div>
    @endif

    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white">
        <table class="min-w-full divide-y divide-gray-200 text-left text-sm">
            <thead class="bg-gray-50 text-xs font-semibold uppercase tracking-wider text-gray-600">
                <tr>
                    <th class="px-4 py-3">Immagine</th>
                    <th class="px-4 py-3">Variante / SKU</th>
                    <th class="px-4 py-3">Prezzo</th>
                    <th class="px-4 py-3">Quantità residua</th>
                    <th class="px-4 py-3 text-right">Azioni</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200">
                @forelse ($product->variants as $variant)
                    @php
                        $variantMedia = $variant->images->first() ?? $variant->getThumbnail();
                        $imageUrl = $variantMedia?->getUrl() ?? $defaultImageUrl;

                        $optionLabel = $variant->values
                            ->map(fn ($value) => $value->translate('name') ?? $value->name)
                            ->filter()
                            ->implode(' / ');

                        $stock = (int) ($variant->stock ?? 0);
                        $isAvailable = $stock > 0;

                        // Prezzo per la valuta corrente (o primo prezzo disponibile come fallback)
                        $priceModel = $variant->prices
                            ->firstWhere('currency_id', $currency?->id)
                            ?? $variant->prices->first();

                        $formattedPrice = $priceModel?->price?->formatted() ?? 'N/D';
                    @endphp

                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">
                            @if ($imageUrl)
                                <img
                                    src="{{ $imageUrl }}"
                                    alt="{{ $optionLabel ?: ($variant->sku ?? $product->translateAttribute('name')) }}"
                                    class="h-12 w-12 rounded border border-gray-200 object-cover"
                                >
                            @else
                                <div class="flex h-12 w-12 items-center justify-center rounded border border-dashed border-gray-300 bg-gray-50 text-xs text-gray-400">
                                    N/D
                                </div>
                            @endif
                        </td>

                        <td class="px-4 py-3">
                            <div class="font-medium text-gray-900">
                                {{ $optionLabel ?: ($variant->sku ?? 'Variante #' . $variant->id) }}
                            </div>
                            @if ($variant->sku)
                                <div class="text-xs text-gray-500">
                                    SKU: {{ $variant->sku }}
                                </div>
                            @endif
                        </td>

                        <td class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap">
                            {{ $formattedPrice }}
                        </td>

                        <td class="px-4 py-3 whitespace-nowrap">
                            @if ($isAvailable)
                                <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-700">
                                    {{ $stock }} pz
                                </span>
                            @else
                                <span class="inline-flex items-center rounded-full bg-red-50 px-2.5 py-0.5 text-xs font-medium text-red-700">
                                    Esaurita (0)
                                </span>
                            @endif
                        </td>

                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            @if($isAvailable)
                                <livewire:components.add-to-cart :purchasable="$variant"
                                :wire:key="$variant->id">
                            @else
                                <div clasS="p-2 mt-4 text-xs font-medium text-center text-red-700 rounded bg-red-50">
                                    Non disponibile
                                </div>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                            <div clasS="p-2 mt-4 text-xs font-medium text-center text-red-700 rounded bg-red-50">Nessuna variante trovata per questo prodotto.</div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>