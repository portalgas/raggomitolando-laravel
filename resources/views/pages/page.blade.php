@component('layouts.storefront', [
    'title' => $page->meta_title ?: $page->translate('title'),
    'metaDescription' => $page->meta_description,
])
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
    </div>
@endcomponent