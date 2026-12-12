<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div class="mx-auto w-full max-w-screen-xl px-4 py-8 sm:px-6 lg:px-8 lg:py-12">
  <div class="grid grid-cols-1 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm lg:grid-cols-2">
    
    <!-- Colonna sinistra: Form di Login -->
    <div class="p-6 sm:p-10">
        <h1 class="text-2xl font-bold text-gray-900">Accedi</h1>
        <p class="mt-1 text-sm text-gray-600">Inserisci le tue credenziali per entrare nel tuo account.</p>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form wire:submit="login">
            <!-- Email Address -->
            <div>
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input wire:model="form.email" id="email" class="block mt-1 w-full" type="email" name="email" required autofocus autocomplete="username" />
                <x-input-error :messages="$errors->get('form.email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div class="mt-4">
                <x-input-label for="password" :value="__('Password')" />

                <x-text-input wire:model="form.password" id="password" class="block mt-1 w-full"
                                type="password"
                                name="password"
                                required autocomplete="current-password" />

                <x-input-error :messages="$errors->get('form.password')" class="mt-2" />
            </div>

            <!-- Remember Me -->
            <div class="block mt-4">
                <label for="remember" class="inline-flex items-center">
                    <input wire:model="form.remember" id="remember" type="checkbox" class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-green-600 shadow-sm focus:ring-green-500 dark:focus:ring-green-600 dark:focus:ring-offset-gray-800" name="remember">
                    <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">Ricordami</span>
                </label>
            </div>

            <div class="flex items-center justify-end mt-4">
                @if (Route::has('password.request'))
                    <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 dark:focus:ring-offset-gray-800" href="{{ route('password.request') }}" wire:navigate>
                        Password dimenticata?
                    </a>
                @endif

                <x-primary-button class="ms-3">
                    Accedi
                </x-primary-button>
            </div>
        </form>
    </div>

    <!-- Colonna destra: Invito alla registrazione -->
    <div class="flex flex-col items-center justify-start border-t border-gray-200 bg-gray-50 p-6 text-center sm:p-10 lg:border-l lg:border-t-0">
      <h2 class="text-xl font-bold text-gray-900">Non sono registrato</h2>
      <p class="mt-2 max-w-sm text-sm text-gray-600">
        Crea un account per velocizzare gli ordini, salvare i tuoi indirizzi e controllare lo stato delle spedizioni.
      </p>

      <a
        href="{{ route('register') }}"
        class="mt-6 inline-flex items-center justify-center rounded-lg border border-[#549d51] bg-white px-5 py-2.5 text-sm font-semibold text-[#549d51] transition-colors hover:bg-[#549d51] hover:text-white"
      >
        Vai alla pagina di registrazione
      </a>
    </div>

  </div>

   <x-home-back />

</div>
