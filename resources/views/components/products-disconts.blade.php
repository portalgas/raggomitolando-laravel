<section>
    <div class="p-8 overflow-hidden border-4 border-gray-200 rounded-lg">
        <h2 class="text-2xl font-bold sm:text-4xl color-primary">
            Articoli scontati
        </h2>
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($this->productDiscounts as $product)
                @foreach ($product->variants as $variant)
                    <x-product-variant :product="$product" :variant="$variant" />
                @endforeach
            @endforeach
        </div>
    </div>
</section>