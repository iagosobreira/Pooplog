<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth')] class extends Component {
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Handle an incoming registration request.
     */
    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        event(new Registered(($user = User::create($validated))));

        Auth::login($user);

        $this->redirect(route('resumen', absolute: false), navigate: true);
    }
}; ?>

<div class="flex flex-col gap-6 text-black bg-yellow-300 p-10 rounded-xl border-2 border-black shadow-[4px_4px_0_0_#000]">
    <div class="flex flex-col gap-5 items-center">
        <h2 class="font-virgil text-black text-2xl bg-pink-300 w-fit p-2 rounded-lg font-black">CREAR CUENTA</h2>
        <p class="text-black font-virgil text-center">Ingresa tus datos a continuación para crear tu cuenta</p>
    </div>
    <!-- Session Status -->
    @if (session('status'))
        <div class="text-center">
            {{ session('status') }}
        </div>
    @endif

    <form wire:submit="register" class="flex flex-col gap-6">
        <!-- Name -->
        <div class="grid gap-2">
            <label class="font-virgil text-black bg-lime-300 w-fit p-2 rounded-lg font-black" for="name">NOMBRE</label>
            <input 
            class="bg-white text-black p-2 rounded-lg border border-black"
            wire:model="name" id="name" type="text" name="name" required autofocus autocomplete="name" placeholder="Full name" />
            @error('name')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <!-- Email Address -->
        <div class="grid gap-2">
            <label class="font-virgil text-black bg-lime-300 w-fit p-2 rounded-lg font-black" for="email">DIRECCIÓN DE CORREO</label>
            <input 
            class="bg-white text-black p-2 rounded-lg border border-black"
            wire:model="email" id="email" type="email" name="email" required autocomplete="email" placeholder="email@example.com" />
            @error('email')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div class="grid gap-2">
            <label class="font-virgil text-black bg-lime-300 w-fit p-2 rounded-lg font-black" for="password">CONTRASEÑA</label>
            <input
                class="bg-white text-black p-2 rounded-lg border border-black"
                wire:model="password"
                id="password"
                type="password"
                name="password"
                required
                autocomplete="new-password"
                placeholder="Password"
            />
            @error('password')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div class="grid gap-2">
            <label class="font-virgil text-black bg-lime-300 w-fit p-2 rounded-lg font-black" for="password_confirmation">CONFIRMAR CONTRASEÑAº</label>
            <input
                class="bg-white text-black p-2 rounded-lg border border-black"
                wire:model="password_confirmation"
                id="password_confirmation"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
                placeholder="Confirm password"
            />
        </div>

        <div class="flex items-center justify-end">
            <button type="submit" class="w-full bg-violet-400 text-black p-2 rounded-lg border-2 border-black font-black shadow-[4px_4px_0_0_#000]
            transition hover:-translate-y-0.5 hover:shadow-[6px_6px_0_0_#000]">
                CREAR CUENTA
            </button>
        </div>
    </form>

    <div class="space-x-1 text-center text-zinc-600 text-sm">
        Ya tienes cuenta?
        <button href="{{ route('login') }}" wire:navigate class=" bg-pink-300 p-2 rounded-lg
        text-black border-2 border-black shadow-[4px_4px_0_0_#000]
        transition hover:-translate-y-0.5 hover:shadow-[6px_6px_0_0_#000]">Iniciar sesión</button>
    </div>
</div>
