<div class="space-y-6 border-t border-gray-200 pt-6">
    @if ($product->tags->isNotEmpty())
        <div>
            <h3 class="mb-3 flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-gray-500">
                <span class="inline-block h-3.5 w-1 rounded-full bg-gray-400"></span>
                Tags
            </h3>

            <div class="flex flex-wrap gap-2">
                @foreach ($product->tags as $tag)
                <a
                    href="{{ route('tag.view', $tag->value) }}"
                    class="inline-flex items-center rounded-full border border-gray-200 bg-gray-50 px-3 py-1 text-xs font-medium text-gray-600 transition-colors hover:border-[#f68e13] hover:bg-white hover:text-gray-900"
                >
                    <span class="mr-0.5 text-[#f68e13]">#</span>{{ $tag->value }}
                </a>
                @endforeach
            </div>
        </div>
    @endif
</div>