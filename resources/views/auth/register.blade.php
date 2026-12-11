<x-guest-layout>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-navy-900">Créer un Compte</h2>
        <p class="mt-1 text-sm text-slate-500">Inscrivez-vous pour accéder à la plateforme des appels d'offres.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" value="Nom complet / Raison sociale" />
            <x-text-input id="name" class="mt-1" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div>
            <x-input-label for="email" value="Adresse email" />
            <x-text-input id="email" class="mt-1" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" value="Mot de passe" />
            <x-text-input id="password" class="mt-1"
                          type="password"
                          name="password"
                          required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div>
            <x-input-label for="password_confirmation" value="Confirmer le mot de passe" />
            <x-text-input id="password_confirmation" class="mt-1"
                          type="password"
                          name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <x-primary-button class="w-full py-3 mt-2">
            S'inscrire
        </x-primary-button>

        <p class="text-center text-xs text-slate-500 pt-2 border-t border-slate-100">
            Déjà inscrit ?
            <a href="{{ route('login') }}" class="font-semibold text-blue-700 hover:text-navy-900">
                Se connecter
            </a>
        </p>
    </form>
</x-guest-layout>
