<div class="mx-auto max-w-7xl px-4 py-8">
    <h1 class="mb-6 text-2xl font-semibold text-gray-800">Modelli</h1>

    @if ($pages->isEmpty())
        <p class="text-sm text-gray-500">Nessuna pagina modello trovata.</p>
    @else
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($pages as $page)
                @php
                    $rawContent = (string) ($page->translate('content') ?? '');
                    $title = $page->translate('title') ?: ($page->slug ?? 'Senza titolo');

                    $imageSrc = null;
                    $imageAlt = $title;
                    $excerpt = '';

                    if ($rawContent !== '') {
                        $doc = new \DOMDocument();
                        $previousUseErrors = libxml_use_internal_errors(true);

                        // Forza UTF-8 per evitare corruzione di caratteri accentati
                        $loaded = $doc->loadHTML(
                            '<?xml encoding="utf-8" ?>' . $rawContent,
                            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
                        );

                        if ($loaded) {
                            $xpath = new \DOMXPath($doc);
                            $firstImg = $xpath->query('//img[@src]')->item(0);

                            if ($firstImg instanceof \DOMElement) {
                                $src = trim($firstImg->getAttribute('src'));
                                if ($src !== '') {
                                    $imageSrc = $src;
                                    $alt = trim($firstImg->getAttribute('alt'));
                                    if ($alt !== '') {
                                        $imageAlt = $alt;
                                    }
                                }
                            }
                        }

                        libxml_clear_errors();
                        libxml_use_internal_errors($previousUseErrors);

                        // Rimuove tag HTML, decodifica entità e normalizza gli spazi
                        $plainText = html_entity_decode(strip_tags($rawContent), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                        $plainText = preg_replace('/\s+/u', ' ', trim($plainText));
                        $excerpt = \Illuminate\Support\Str::limit($plainText, 256, '...');
                    }

                    // Adatta la rotta se il tuo URL di dettaglio ha un prefisso diverso (es. /modelli/{slug} o /{slug})
                    $pageUrl = \Illuminate\Support\Facades\Route::has('pages.show')
                        ? route('pages.show', ['slug' => $page->slug])
                        : url('/' . ltrim((string) $page->slug, '/'));
                @endphp

                <article class="flex flex-col overflow-hidden rounded-lg border border-gray-200 bg-white shadow-2xs transition hover:shadow-md">
                    <a href="{{ $pageUrl }}" class="block aspect-4/3 w-full overflow-hidden bg-gray-100">
                        @if ($imageSrc)
                            <img
                                src="{{ $imageSrc }}"
                                alt="{{ $imageAlt }}"
                                loading="lazy"
                                class="h-full w-full object-cover transition-transform duration-300 hover:scale-105"
                            />
                        @else
                            <div class="flex h-full w-full items-center justify-center text-xs text-gray-400">
                                Nessuna immagine
                            </div>
                        @endif
                    </a>

                    <div class="flex flex-1 flex-col p-4">
                        <h2 class="text-base font-semibold text-gray-900">
                            <a href="{{ $pageUrl }}" class="hover:text-[#549d51] transition-colors">
                                {{ $title }}
                            </a>
                        </h2>

                        @if ($excerpt !== '')
                            <p class="mt-2 flex-1 text-sm leading-relaxed text-gray-600">
                                {{ $excerpt }}
                            </p>
                        @endif

                        @if (!empty($page->created_at))
                            <p class="mt-3 text-xs text-gray-400">
                                {{ \Illuminate\Support\Carbon::parse($page->created_at)->format('d/m/Y') }}
                            </p>
                        @endif

                        <div class="mt-4 pt-3 border-t border-gray-100">
                            <a
                                href="{{ $pageUrl }}"
                                class="inline-flex items-center text-sm font-medium text-[#549d51] hover:underline"
                            >
                                Vai al modello &rarr;
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $pages->links() }}
        </div>
    @endif
</div>