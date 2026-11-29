<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Livewire\Volt\Component;

new class extends Component {
    public string $current_password = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Update the password for the currently authenticated user.
     */
    public function updatePassword(): void
    {
        try {
            $validated = $this->validate([
                'current_password' => ['required', 'string', 'current_password'],
                'password' => ['required', 'string', Password::defaults(), 'confirmed'],
            ]);
        } catch (ValidationException $e) {
            $this->reset('current_password', 'password', 'password_confirmation');

            throw $e;
        }

        Auth::user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        $this->reset('current_password', 'password', 'password_confirmation');

        $this->dispatch('password-updated');
    }
}; ?>

<section class="w-full">
    @include('partials.settings-heading')

    <x-settings.layout heading="Contraseña" subheading="Usa una contraseña larga y difícil de adivinar para mantener tu cuenta segura">
        <form wire:submit="updatePassword" class="flex flex-col gap-6">
            <div>
                <label class="block text-sm font-semibold text-slate-700">
                    Contraseña actual
                    <input wire:model="current_password" type="password" name="current_password" required autocomplete="current-password"
                        class="mt-1.5 w-full rounded-xl border-2 border-black bg-white px-4 py-2.5 font-normal text-slate-800 transition [color-scheme:light] focus:border-sky-500 focus:outline-none focus:ring-4 focus:ring-sky-500/20" />
                </label>
                @error('current_password')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700">
                    Nueva contraseña
                    <input wire:model="password" type="password" name="password" required autocomplete="new-password"
                        class="mt-1.5 w-full rounded-xl border-2 border-black bg-white px-4 py-2.5 font-normal text-slate-800 transition [color-scheme:light] focus:border-sky-500 focus:outline-none focus:ring-4 focus:ring-sky-500/20" />
                </label>
                @error('password')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700">
                    Confirmar contraseña
                    <input wire:model="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                        class="mt-1.5 w-full rounded-xl border-2 border-black bg-white px-4 py-2.5 font-normal text-slate-800 transition [color-scheme:light] focus:border-sky-500 focus:outline-none focus:ring-4 focus:ring-sky-500/20" />
                </label>
                @error('password_confirmation')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-4">
                <button type="submit" class="rounded-xl bg-lime-300 px-6 py-2.5 font-black text-black border-2 border-black shadow-[4px_4px_0_0_#000]
                transition hover:-translate-y-0.5 hover:shadow-[6px_6px_0_0_#000]">
                    GUARDAR
                </button>

                <x-action-message class="rounded-lg border-2 border-black bg-lime-300 px-2 py-1 font-semibold text-black" on="password-updated">
                    Guardado
                </x-action-message>
            </div>
        </form>
    </x-settings.layout>
</section>
