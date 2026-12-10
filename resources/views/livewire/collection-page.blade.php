<section>
    <div class="max-w-screen-xl px-4 py-12 mx-auto sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold">
            {{ $this->collection->translateAttribute('name') }}
        </h1>
        <h3>
        {{ $this->collection->translateAttribute('description') }}
        </h3>

        <div class="grid grid-cols-1 gap-8 mt-8 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($this->collection->products as $product)
                <x-product-card :product="$product" />
            @empty
            @endforelse
        </div>

        @php
            $collection = $this->url->element;
        @endphp

        @if ($collection->children->isNotEmpty())
            <div class="mb-8">
                <h3 class="mb-3 flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-gray-500">
                    <span class="inline-block h-3.5 w-1 rounded-full" style="background-color: #f68e13;"></span>
                    Sottocollezioni
                </h3>

                <div class="flex flex-wrap gap-2">
                    @foreach ($collection->children as $child)
                        @php
                            $childSlug = $child->defaultUrl?->slug;
                        @endphp

                        @if ($childSlug)
                            <a
                                href="{{ route('collection.view', $childSlug) }}"
                                class="inline-flex items-center gap-1.5 rounded-lg border border-gray-200 bg-white px-3.5 py-2 text-sm font-medium text-gray-800 shadow-2xs transition-colors hover:border-[#f68e13] hover:text-[#f68e13]"
                            >
                                @if ($child->thumbnail)
                                    <img
                                        src="{{ $child->thumbnail->getUrl('small') }}"
                                        alt="{{ $child->translateAttribute('name') }}"
                                        class="h-5 w-5 rounded-full object-cover"
                                    >
                                @endif
                                <span>{{ $child->translateAttribute('name') }}</span>
                            </a>
                        @else
                            <span class="inline-flex items-center gap-1.5 rounded-lg border border-gray-200 bg-gray-50 px-3.5 py-2 text-sm font-medium text-gray-700">
                                {{ $child->translateAttribute('name') }}
                            </span>
                        @endif
                    @endforeach
                </div>
            </div>
        @endif

    </div>
</section>
