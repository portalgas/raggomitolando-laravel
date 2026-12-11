<!-- definito in config/livewire.php 'layout' => 'layouts.storefront' -->

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

    <head>
        <meta charset="utf-8">
        <meta
            name="viewport"
            content="width=device-width, initial-scale=1"
        >
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="description" content="{{ filled($metaDescription ?? null) ? $metaDescription : env('META_DESCRIPTION') }}">
        <title>{{ filled($metaTitle ?? null) ? $metaTitle : env('META_TITLE') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <link
            href="{{ asset('css/app.css') }}"
            rel="stylesheet"
        >

        <link
            rel="icon"
            href="{{ asset('favicon.svg') }}"
        >
        @livewireStyles


        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <!-- link href="https://fonts.googleapis.com/css2?family=Shadows+Into+Light+Two&display=swap" rel="stylesheet" -->   
        <!-- @import url('https://fonts.googleapis.com/css2?family=Shadows+Into+Light+Two&display=swap'); --> 
    </head>

    <body class="antialiased text-gray-900">

        @livewire('components.menu-top')
        @livewire('components.navigation')
    
        <main class="mx-auto w-full max-w-screen-2xl">
            {{ $slot }}
        </main>

        <x-footer />

        @livewireScripts

        <script src="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.js"></script> <!-- fractis -->

        <div
            x-data="{
                show: false,
                message: '',
                timeout: null,
                trigger(detail) {
                    const payload = Array.isArray(detail) ? detail[0] : detail;
                    this.message = payload?.message || 'Prodotto aggiunto al carrello';
                    this.show = true;
                    clearTimeout(this.timeout);
                    this.timeout = setTimeout(() => { this.show = false; }, 3500);
                }
            }"
            x-on:notify.window="trigger($event.detail)"
            x-show="show"
            x-transition
            style="display: none;"
            class="fixed bottom-5 right-5 z-50 flex items-center gap-3 rounded-lg bg-emerald-600 px-4 py-3 text-sm font-medium text-white shadow-lg"
        >
            <span x-text="message"></span>
            <button type="button" @click="show = false" class="text-white/80 hover:text-white">&times;</button>
        </div>

    </body>

</html>
