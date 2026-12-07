@component('layouts.storefront', [
    'title' => $page->meta_title ?: $page->translate('title'),
    'metaDescription' => $page->meta_description,
])
    <div class="max-w-4xl mx-auto py-12 px-4">
        @include('pages.static.'.$page->slug, ['page' => $page])
    </div>
@endcomponent