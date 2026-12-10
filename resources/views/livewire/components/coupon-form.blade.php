<div class="space-y-3">
    <form wire:submit.prevent="applyCoupon" class="flex gap-2">
        <input
            type="text"
            wire:model.defer="code"
            placeholder="Inserisci codice promo"
            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm uppercase"
        />
        <button
            type="submit"
            class="rounded-lg bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-800"
        >
            Applica
        </button>
    </form>

    @if ($errorMessage)
        <p class="text-sm text-red-600">{{ $errorMessage }}</p>
    @endif

    @if ($cart?->coupon_code)
        <div class="flex items-center justify-between rounded-lg bg-gray-50 px-3 py-2 text-sm">
            <span>
                Codice attivo: <strong class="uppercase">{{ $cart->coupon_code }}</strong>
            </span>
            <button
                type="button"
                wire:click="removeCoupon"
                class="text-red-600 underline hover:text-red-800"
            >
                Rimuovi
            </button>
        </div>
    @endif
</div>