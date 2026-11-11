<?php

use Illuminate\Auth\Events\Lockout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth')] class extends Component {
    #[Validate('required|string|email')]
    public string $email = '';

    #[Validate('required|string')]
    public string $password = '';

    public bool $remember = false;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->ensureIsNotRateLimited();

        if (! Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        RateLimiter::clear($this->throttleKey());
        Session::regenerate();

        $this->redirectIntended(default: route('resumen', absolute: false), navigate: true);
    }

    /**
     * Ensure the authentication request is not rate limited.
     */
    protected function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout(request()));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => __('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the authentication rate limiting throttle key.
     */
    protected function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->email).'|'.request()->ip());
    }
}; ?>

<div class="flex flex-col gap-6 bg-yellow-300 p-10 rounded-xl border-2 border-black shadow-[4px_4px_0_0_#000]">
    <!-- Session Status -->
    @if (session('status'))
        <div class="text-center font-medium text-sm text-green-600">
            {{ session('status') }}
        </div>
    @endif
    
    <div class="flex mx-auto w-fit justify-center p-2 bg-pink-300 border-2 border-black rounded-lg shadow-[4px_4px_0_0_#000] rotate-[-6deg]">
        <img class="w-40" src="{{ asset('img/cacaInicio.png') }}" alt="Logo">
    </div>
    <form wire:submit="login" class="flex flex-col gap-2 text-black">
        <!-- Email Address -->
        <div class="flex flex-col gap-2">
            <label for="email" class="font-virgil text-black bg-lime-300 w-fit p-2 rounded-lg font-black">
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

        <!-- Password -->
        <div class="flex flex-col gap-2">
            <label for="password" class="font-virgil text-black bg-lime-300 w-fit p-2 rounded-lg font-black">
                CONTRASEÑA
            </label>
            <input
                wire:model="password"
                id="password"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="Password"
                class="bg-white text-black p-2 rounded-lg border border-black
                scheme-light autofill:shadow-[inset_0_0_0_1000px_white] autofill:[-webkit-text-fill-color:black]"
            />
            @error('password')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror
            
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" wire:navigate class=" right-0 top-0 text-sm underline">
                    Olvidaste tú contraseña?
                </a>
            @endif
        </div>

        <!-- Remember Me -->
        <label for="remember" class="flex items-center gap-2">
            <input wire:model="remember" id="remember" type="checkbox" name="remember" class="size-4" />
            <span>{{ __('Recuerdame') }}</span>
        </label>

        <div class="flex items-center justify-end">
            <button type="submit" class="w-full bg-violet-400 text-black p-2 rounded-lg border-2 border-black font-black shadow-[4px_4px_0_0_#000]
            transition hover:-translate-y-0.5 hover:shadow-[6px_6px_0_0_#000]">
                {{ __('Iniciar sesión') }}
            </button>
        </div>
    </form>

    <div class=" text-center text-sm text-zinc-600">
        No tienes cuenta?
        <button href="{{ route('register') }}" wire:navigate class=" bg-pink-300 p-2 rounded-lg
        text-black border-2 border-black shadow-[4px_4px_0_0_#000]
        transition hover:-translate-y-0.5 hover:shadow-[6px_6px_0_0_#000]">Regístrate</button>
    </div>
</div>
