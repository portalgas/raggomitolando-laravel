<div class="mb-12 flex flex-col items-center text-center">
    <h2 class="font-serif text-3xl font-normal tracking-wide text-[#549d51] sm:text-4xl">
        Modelli
    </h2>
    <div class="grid grid-cols-4 sm:grid-cols-4 md:grid-cols-4 lg:grid-cols-4 gap-4 max-w-7xl mx-auto px-4 justify-center">
        @foreach ($models as $model)
            @php
                $preview = \App\Helpers\HtmlExtractor::imageAndContent($model->translate('content') ?? '', 250);
            @endphp

            <article class="max-w-sm overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                @if ($preview['image'])
                    <a
                        href="{{ $model->slug }}">
                        <img
                        src="{{ $preview['image'] }}"
                        alt="{{ $title ?? 'Anteprima articolo' }}"
                        class="h-48 w-full object-cover"
                        loading="lazy"
                    /></a>
                @endif

                <div class="p-5 flex flex-col gap-4">
                    <p class="text-sm leading-relaxed text-gray-700">
                        {{ $preview['content'] }}
                    </p>
                    <a
                        href="{{ $model->slug }}"
                        class="inline-flex items-center text-sm font-semibold text-gray-900 hover:underline"
                    >
                        Leggi tutto
                    </a>
                </div>
            </article>
        @endforeach
    </div>
</div>