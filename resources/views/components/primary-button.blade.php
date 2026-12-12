<button {{ $attributes->merge(['type' => 'submit', 'class' => 'mt-6 inline-flex items-center justify-center rounded-lg border border-[#549d51] bg-white px-5 py-2.5 text-sm font-semibold text-[#549d51] transition-colors hover:bg-[#549d51] hover:text-white']) }}>
    {{ $slot }}
</button>

