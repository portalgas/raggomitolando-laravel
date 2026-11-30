@php
    $statePath = $getStatePath();
    $uid = str_replace(['.', '-'], '_', $statePath);
@endphp

<x-dynamic-component
    :component="$getFieldWrapperView()"
    :field="$field"
>
    @vite(['resources/js/grapesjs-editor.js'])

    <div
        wire:ignore
        x-data="{
            tab: 'blocks',
            init() {
                const start = () => {
                    if (typeof window.initGrapesJsBodyField !== 'function') {
                        setTimeout(start, 50);
                        return;
                    }

                    const record = $wire.record ?? {};
                    window.initGrapesJsBodyField({
                        containerId: 'gjs-canvas-{{ $uid }}',
                        initialHtml: $wire.get('{{ $statePath }}') || '',
                        initialCss: record.gjs_css || '',
                        initialProject: record.gjs_data || null,
                        onChange: ({ html, css, project }) => {
                            $wire.set('{{ $statePath }}', html, false);

                            if ('gjs_css' in ($wire.data ?? {})) {
                                $wire.set('data.gjs_css', css, false);
                            }
                            if ('gjs_data' in ($wire.data ?? {})) {
                                $wire.set('data.gjs_data', project, false);
                            }
                        },
                    });
                };

                start();
            },
        }"
        class="rounded-lg border border-gray-300 dark:border-gray-700 overflow-hidden bg-white"
    >
        <div class="grid grid-cols-1 lg:grid-cols-12">
            <div class="lg:col-span-9 min-w-0">
                <div id="gjs-canvas-{{ $uid }}"></div>
            </div>

            <aside class="lg:col-span-3 border-t lg:border-t-0 lg:border-l border-gray-200 dark:border-gray-700 p-2 bg-gray-50 dark:bg-gray-900">
                <div class="flex gap-1 mb-2 text-xs font-medium">
                    <button type="button" @click="tab = 'blocks'" :class="tab === 'blocks' ? 'bg-primary-600 text-white' : 'bg-gray-200 dark:bg-gray-800'" class="px-2 py-1 rounded">Blocchi</button>
                    <button type="button" @click="tab = 'styles'" :class="tab === 'styles' ? 'bg-primary-600 text-white' : 'bg-gray-200 dark:bg-gray-800'" class="px-2 py-1 rounded">Stili</button>
                    <button type="button" @click="tab = 'layers'" :class="tab === 'layers' ? 'bg-primary-600 text-white' : 'bg-gray-200 dark:bg-gray-800'" class="px-2 py-1 rounded">Layer</button>
                    <button type="button" @click="tab = 'traits'" :class="tab === 'traits' ? 'bg-primary-600 text-white' : 'bg-gray-200 dark:bg-gray-800'" class="px-2 py-1 rounded">Opzioni</button>
                </div>

                <div x-show="tab === 'blocks'" id="gjs-blocks"></div>
                <div x-show="tab === 'styles'" id="gjs-styles"></div>
                <div x-show="tab === 'layers'" id="gjs-layers"></div>
                <div x-show="tab === 'traits'" id="gjs-traits"></div>
            </aside>
        </div>
    </div>


</x-dynamic-component>