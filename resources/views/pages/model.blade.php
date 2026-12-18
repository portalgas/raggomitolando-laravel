@use('Lunar\Models\Product')

@component('layouts.storefront', [
    'title' => $page->meta_title ?: $page->translate('title'),
    'metaDescription' => $page->meta_description,
])

@php
    $product_ids = is_array($page->json_content ?? null)
        ? $page->json_content
        : (json_decode((string) ($page->json_content ?? ''), true) ?: []);

        $products = empty($product_ids)
            ? collect()
            : Product::query()
                ->whereIntegerInRaw('id', $product_ids)
                ->get()
                ->keyBy('id');
@endphp

    <div class="max-w-4xl mx-auto py-12 px-4">
        <h1 class="text-3xl font-bold mb-6">
            {{ $page->translate('title') }}
        </h1>

        <div class="page-body">
            {!! $page->body !!}
        </div>

        <div class="prose max-w-none">
            {!! $page->translate('content') !!}
        </div>

        @if (!empty($product_ids))
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($product_ids as $product_id)
                    @php
                        $product = $products->get((int) $product_id);
                    @endphp

                    @if ($product)
                        <x-product-card :product="$product" />
                    @endif
                @endforeach
            </div>
        @endif

    </div>
@endcomponent