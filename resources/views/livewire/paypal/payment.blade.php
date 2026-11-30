@php
    $clientId = config('services.paypal.client_id');
    $currency = $cart?->currency?->code ?? 'EUR';
    $cartId = $cart?->id;
@endphp

<div
    wire:ignore
    x-data="{
        errorMessage: null,
        isProcessing: false,
        rendered: false,
        clientId: @js($clientId),
        currency: @js($currency),
        cartId: @js($cartId),

        async initPaypal() {
            if (this.rendered) return;

            if (!this.clientId) {
                this.errorMessage = 'Configurazione PayPal mancante (PAYPAL_CLIENT_ID).';
                return;
            }

            await this.loadPaypalSdk();

            if (!window.paypal || !this.$refs.buttonsContainer) {
                this.errorMessage = 'Impossibile inizializzare il pulsante PayPal.';
                return;
            }

            this.rendered = true;
            this.$refs.buttonsContainer.innerHTML = '';

            window.paypal.Buttons({
                createOrder: async () => {
                    this.errorMessage = null;

                    const meta = document.querySelector('meta[name=csrf-token]');
                    const csrfToken = meta ? meta.getAttribute('content') : '';

                    const response = await fetch('/api/paypal/order', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken || '',
                        },
                        body: JSON.stringify({
                            cart_id: this.cartId,
                        }),
                    });

                    const data = await response.json().catch(function () { return {}; });

                    if (!response.ok) {
                        const msg = data.message || 'Errore durante la creazione ordine PayPal.';
                        this.errorMessage = msg;
                        throw new Error(msg);
                    }

                    const orderId = data.id || data.orderID || (data.data && data.data.id);
                    if (!orderId) {
                        const msg = 'ID ordine PayPal non ricevuto dal server.';
                        this.errorMessage = msg;
                        throw new Error(msg);
                    }

                    return orderId;
                },

                onApprove: async (data) => {
                    this.errorMessage = null;
                    this.isProcessing = true;

                    try {
                        await $wire.call('captureOrder', data.orderID);
                    } catch (e) {
                        this.errorMessage = 'Errore durante la conferma del pagamento PayPal.';
                    } finally {
                        this.isProcessing = false;
                    }
                },

                onCancel: () => {
                    this.isProcessing = false;
                    this.errorMessage = 'Pagamento PayPal annullato.';
                },

                onError: (err) => {
                    console.error('PayPal SDK Error:', err);
                    this.isProcessing = false;
                    if (!this.errorMessage) {
                        this.errorMessage = 'Errore durante il pagamento con PayPal.';
                    }
                },
            }).render(this.$refs.buttonsContainer);
        },

        loadPaypalSdk() {
            return new Promise((resolve, reject) => {
                if (window.paypal) {
                    resolve();
                    return;
                }

                const existingScript = document.querySelector('script[data-paypal-sdk=true]');
                if (existingScript) {
                    existingScript.addEventListener('load', function () { resolve(); }, { once: true });
                    existingScript.addEventListener('error', function () { reject(new Error('Errore SDK PayPal')); }, { once: true });
                    return;
                }

                const script = document.createElement('script');
                script.src = 'https://www.paypal.com/sdk/js?client-id=' + encodeURIComponent(this.clientId) + '&currency=' + encodeURIComponent(this.currency);
                script.setAttribute('data-paypal-sdk', 'true');
                script.async = true;
                script.onload = function () { resolve(); };
                script.onerror = function () { reject(new Error('Errore SDK PayPal')); };
                document.head.appendChild(script);
            });
        },
    }"
    x-init="initPaypal()"
    class="space-y-4"
>
    <div class="p-4 text-sm text-center text-blue-700 rounded-lg bg-blue-50">
        Completa il pagamento tramite PayPal.
    </div>

    <div
        x-show="errorMessage"
        x-cloak
        class="p-3 text-sm text-red-700 bg-red-50 border border-red-200 rounded-lg"
        x-text="errorMessage"
    ></div>

    <div
        x-show="isProcessing"
        x-cloak
        class="flex items-center justify-center gap-2 p-3 text-sm text-gray-700 bg-gray-50 border border-gray-200 rounded-lg"
    >
        <span>Verifica del pagamento PayPal in corso...</span>
    </div>

    <div x-ref="buttonsContainer" class="min-h-[45px]"></div>
</div>