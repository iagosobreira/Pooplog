<?php

use Illuminate\Support\Facades\Password;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth')] class extends Component {
    public string $email = '';

    /**
     * Send a password reset link to the provided email address.
     */
    public function sendPasswordResetLink(): void
    {
        $this->validate([
            'email' => ['required', 'string', 'email'],
        ]);

        Password::sendResetLink($this->only('email'));

        session()->flash('status', 'Si la cuenta existe, te enviaremos un enlace para restablecer la contraseña.');
    }
}; ?>

<div class="flex flex-col gap-6 bg-yellow-300 p-10 rounded-xl border-2 border-black shadow-[4px_4px_0_0_#000]">
    <div class="flex mx-auto w-fit justify-center p-2 bg-pink-300 border-2 border-black rounded-lg shadow-[4px_4px_0_0_#000] rotate-[-6deg]">
        <img class="w-40" src="{{ asset('img/logo.png') }}" alt="Logo de Registro Deposiciones">
    </div>

    <div class="flex flex-col gap-1 text-center text-black">
        <h1 class="text-2xl font-black">¿OLVIDASTE TU CONTRASEÑA?</h1>
        <p class="text-sm">Introduce tu email y te enviaremos un enlace para restablecerla.</p>
    </div>

    <!-- Session Status -->
    @if (session('status'))
        <div class="bg-lime-300 p-2 rounded-lg border-2 border-black text-center font-medium text-sm text-black">
            {{ session('status') }}
        </div>
    @endif

    <form wire:submit="sendPasswordResetLink" class="flex flex-col gap-4 text-black">
        <!-- Email Address -->
        <div class="flex flex-col gap-2">
            <label for="email" class="text-black bg-lime-300 w-fit p-2 rounded-lg font-black">
                EMAIL
            </label>
            <input
                wire:model="email"
                id="email"
                type="email"
                name="email"
                required
                autofocus
                autocomplete="email"
                placeholder="email@example.com"
                class="bg-white text-black p-2 rounded-lg border border-black
                scheme-light autofill:shadow-[inset_0_0_0_1000px_white] autofill:[-webkit-text-fill-color:black]"
            />
            @error('email')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="w-full bg-violet-400 text-black p-2 rounded-lg border-2 border-black font-black shadow-[4px_4px_0_0_#000]
        transition hover:-translate-y-0.5 hover:shadow-[6px_6px_0_0_#000]">
            Enviar enlace
        </button>
    </form>

    <div class="text-center text-sm text-zinc-600">
        ¿Ya te acuerdas?
        <a href="{{ route('login') }}" wire:navigate class="inline-block bg-pink-300 p-2 rounded-lg
        text-black border-2 border-black shadow-[4px_4px_0_0_#000]
        transition hover:-translate-y-0.5 hover:shadow-[6px_6px_0_0_#000]">Inicia sesión</a>
    </div>
</div>
