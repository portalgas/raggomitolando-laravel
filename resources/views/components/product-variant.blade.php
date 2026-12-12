@php
    $productUrl = $product->defaultUrl?->slug
        ? url('/products/' . $product->defaultUrl->slug)
        : '#';

    $salePrice = $variant?->prices->first(function ($price) {
        $current = $price->price?->value ?? 0;
        $compare = $price->compare_price?->value ?? 0;

        return $compare > 0 && $compare > $current;
    });

    $currentPriceFormatted = $salePrice?->price?->formatted();
    $originalPriceFormatted = $salePrice?->compare_price?->formatted();

    $currentValue = $salePrice?->price?->value ?? 0;
    $compareValue = $salePrice?->compare_price?->value ?? 0;

    $discountPercent = ($compareValue > 0 && $compareValue > $currentValue)
        ? (int) round((($compareValue - $currentValue) / $compareValue) * 100)
        : null;

    $imageUrl = $variant?->images->first()?->getUrl()
        ?? $product->media->first()?->getUrl()
        ?? null;


    $productMedia = $product->getFirstMedia('images') ?? $product->getFirstMedia();
    $defaultImageUrl = $productMedia?->getUrl();
        
@endphp

@if ($variant && $salePrice)
    @php
        $variantMedia = $variant->images->first() ?? $variant->getThumbnail();
        $imageUrl = $variantMedia?->getUrl() ?? $defaultImageUrl;
    @endphp    
    <article class="flex flex-col overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm transition hover:shadow-md">
        <a href="{{ $productUrl }}" class="relative block aspect-square w-full overflow-hidden bg-gray-100">
            @if ($imageUrl)
                <img
                    src="{{ $imageUrl }}"
                    alt="{{ $product->translateAttribute('name') }}"
                    class="h-full w-full object-cover transition-transform duration-300 hover:scale-105"
                />
            @endif

            @if ($discountPercent)
                <span class="absolute left-3 top-3 rounded-full bg-[#549d51] px-2.5 py-0.5 text-xs font-semibold text-white shadow-sm">
                    -{{ $discountPercent }}%
                </span>
            @endif
        </a>

        <div class="flex flex-1 flex-col justify-between p-4">
            <div>
                <a href="{{ $productUrl }}" class="line-clamp-2 text-sm font-semibold text-gray-900 hover:text-[#549d51]">
                    {{ $product->translateAttribute('name') }}
                </a>

                @if ($variant->sku)
                    <p class="mt-1 truncate text-xs text-gray-500">
                        {{ $variant->sku }}
                    </p>
                @endif
            </div>

            <div class="mt-4 flex items-baseline gap-2 border-t border-gray-100 pt-3">
                <span class="text-base font-bold text-[#549d51]">
                    {{ $currentPriceFormatted }}
                </span>

                <span class="text-xs text-gray-400 line-through">
                    {{ $originalPriceFormatted }}
                </span>
            </div>
        </div>
    </article>
@endif