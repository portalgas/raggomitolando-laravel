<style>
  .collection-badge {
    background-color: rgba(246, 142, 19, 0.12);
    color: #c26a08;
    transition: background-color 0.2s ease, color 0.2s ease;
  }
  .collection-badge:hover {
    background-color: #f68e13;
    color: #ffffff;
  }
</style>

<div class="space-y-6 border-t border-gray-200 pt-6">
    @if ($product->collections->isNotEmpty())
        <div>
            <h3 class="mb-3 flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-gray-500">
                <span class="inline-block h-3.5 w-1 rounded-full bg-[#f68e13]"></span>
                Collezioni
            </h3>

            <div class="flex flex-wrap gap-2">
                @foreach ($product->collections as $collection)
                    @php
                        $collectionUrl = $collection->defaultUrl?->slug;
                    @endphp

                    @if ($collectionUrl)
                        <a
                            href="{{ route('collection.view', $collectionUrl) }}"
                            class="collection-badge inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-semibold"
                        >
                            <svg class="h-3.5 w-3.5 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                            </svg>
                            {{ $collection->translateAttribute('name') }}
                        </a>
                    @else
                        <span class="inline-flex items-center gap-1.5 rounded-lg bg-[#f68e13]/10 px-3 py-1.5 text-xs font-semibold text-[#d97706]">
                            <svg class="h-3.5 w-3.5 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                            </svg>
                            {{ $collection->translateAttribute('name') }}
                        </span>
                    @endif
                @endforeach
            </div>
        </div>
    @endif
</div>