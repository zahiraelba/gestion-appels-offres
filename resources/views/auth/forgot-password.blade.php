<x-guest-layout>
    <div class="mb-5">
        <h2 class="text-xl font-bold text-navy-900">Mot de passe oublié</h2>
        <p class="mt-1 text-sm text-slate-500">
            Indiquez votre adresse email pour recevoir un lien de réinitialisation.
        </p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="email" value="Adresse email" />
            <x-text-input id="email" class="mt-1" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <x-primary-button class="w-full py-2.5">
            Envoyer le lien de réinitialisation
        </x-primary-button>

        <p class="text-center text-xs text-slate-500 pt-2">
            <a href="{{ route('login') }}" class="font-semibold text-blue-700 hover:text-navy-900">
                ← Retour à la connexion
            </a>
        </p>
    </form>
</x-guest-layout>
