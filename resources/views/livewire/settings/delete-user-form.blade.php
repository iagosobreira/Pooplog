<?php

use App\Livewire\Actions\Logout;
use Illuminate\Support\Facades\Auth;
use Livewire\Volt\Component;

new class extends Component {
    public string $password = '';

    /**
     * Delete the currently authenticated user.
     */
    public function deleteUser(Logout $logout): void
    {
        $this->validate([
            'password' => ['required', 'string', 'current_password'],
        ]);

        tap(Auth::user(), $logout(...))->delete();

        $this->redirect('/', navigate: true);
    }
}; ?>

<section x-data="{ abierto: {{ $errors->isNotEmpty() ? 'true' : 'false' }} }"
    class="mt-10 rounded-xl border-2 border-black bg-red-100 p-5">
    {{-- El popup empieza abierto si hay errores, para que se vea el mensaje de contraseña incorrecta --}}
    <h3 class="text-lg font-black text-black">Eliminar cuenta</h3>
    <p class="mt-1 text-sm text-slate-600">Borra tu cuenta y todas tus deposiciones.</p>

    <button type="button" x-on:click="abierto = true"
        class="mt-4 rounded-xl bg-red-400 px-6 py-2.5 font-black text-black border-2 border-black shadow-[4px_4px_0_0_#000]
        transition hover:-translate-y-0.5 hover:shadow-[6px_6px_0_0_#000]">
        ELIMINAR CUENTA
    </button>

    <!-- Popup de confirmación -->
    <div x-show="abierto" style="display: none" x-on:keydown.escape.window="abierto = false" x-on:click.self="abierto = false"
        class="fixed inset-0 z-40 flex items-center justify-center bg-black/40 p-4">
        <form wire:submit="deleteUser" role="dialog" aria-modal="true" aria-labelledby="titulo-eliminar"
            class="flex w-full max-w-lg flex-col gap-6 rounded-lg border-2 border-black bg-pink-200 p-6 shadow-[6px_6px_0_0_#000]">
            <div>
                <h2 id="titulo-eliminar" class="text-xl font-black text-black">¿Seguro que quieres eliminar tu cuenta?</h2>
                <p class="mt-2 text-sm text-slate-700">
                    Se borrarán para siempre tu cuenta y todos tus datos. Escribe tu contraseña para confirmarlo.
                </p>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700">
                    Contraseña
                    <input wire:model="password" type="password" name="password" autocomplete="current-password"
                        class="mt-1.5 w-full rounded-xl border-2 border-black bg-white px-4 py-2.5 font-normal text-slate-800 transition [color-scheme:light] focus:border-sky-500 focus:outline-none focus:ring-4 focus:ring-sky-500/20" />
                </label>
                @error('password')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end gap-3">
                <button type="button" x-on:click="abierto = false"
                    class="rounded-xl bg-white px-5 py-2.5 font-black text-black border-2 border-black transition hover:-translate-y-0.5">
                    Cancelar
                </button>
                <button type="submit"
                    class="rounded-xl bg-red-400 px-5 py-2.5 font-black text-black border-2 border-black shadow-[4px_4px_0_0_#000]
                    transition hover:-translate-y-0.5 hover:shadow-[6px_6px_0_0_#000]">
                    Eliminar cuenta
                </button>
            </div>
        </form>
    </div>
</section>
