<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use Livewire\Volt\Component;

new class extends Component {
    public string $name = '';
    public string $email = '';

    /**
     * Mount the component.
     */
    public function mount(): void
    {
        $this->name = Auth::user()->name;
        $this->email = Auth::user()->email;
    }

    /**
     * Update the profile information for the currently authenticated user.
     */
    public function updateProfileInformation(): void
    {
        $user = Auth::user();

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($user->id)
            ],
        ]);

        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        $this->dispatch('profile-updated', name: $user->name);
    }

    /**
     * Send an email verification notification to the current user.
     */
    public function resendVerificationNotification(): void
    {
        $user = Auth::user();

        if ($user->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('resumen', absolute: false));

            return;
        }

        $user->sendEmailVerificationNotification();

        Session::flash('status', 'verification-link-sent');
    }
}; ?>

<section class="w-full">
    @include('partials.settings-heading')

    <x-settings.layout heading="Perfil" subheading="Actualiza tu nombre y tu email">
        <form wire:submit="updateProfileInformation" class="flex w-full flex-col gap-6">
            <div>
                <label class="block text-sm font-semibold text-slate-700">
                    Nombre
                    <input wire:model="name" type="text" name="name" required autofocus autocomplete="name"
                        class="mt-1.5 w-full rounded-xl border-2 border-black bg-white px-4 py-2.5 font-normal text-slate-800 transition [color-scheme:light] focus:border-sky-500 focus:outline-none focus:ring-4 focus:ring-sky-500/20" />
                </label>
                @error('name')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700">
                    Email
                    <input wire:model="email" type="email" name="email" required autocomplete="email"
                        class="mt-1.5 w-full rounded-xl border-2 border-black bg-white px-4 py-2.5 font-normal text-slate-800 transition [color-scheme:light] focus:border-sky-500 focus:outline-none focus:ring-4 focus:ring-sky-500/20" />
                </label>
                @error('email')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            @if (auth()->user() instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! auth()->user()->hasVerifiedEmail())
                <div class="rounded-xl border-2 border-black bg-yellow-300 p-3 text-sm text-black">
                    <p>
                        Tu email no está verificado.
                        <button wire:click.prevent="resendVerificationNotification" class="font-semibold underline">
                            Pulsa aquí para reenviar el email de verificación.
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-semibold">Te hemos enviado un nuevo enlace de verificación.</p>
                    @endif
                </div>
            @endif

            <div class="flex items-center gap-4">
                <button type="submit" class="rounded-xl bg-lime-300 px-6 py-2.5 font-black text-black border-2 border-black shadow-[4px_4px_0_0_#000]
                transition hover:-translate-y-0.5 hover:shadow-[6px_6px_0_0_#000]">
                    GUARDAR
                </button>

                <x-action-message class="rounded-lg border-2 border-black bg-lime-300 px-2 py-1 font-semibold text-black" on="profile-updated">
                    Guardado
                </x-action-message>
            </div>
        </form>

        <livewire:settings.delete-user-form />
    </x-settings.layout>
</section>
