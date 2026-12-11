<x-guest-layout>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-navy-900">Connexion au Portail</h2>
        <p class="mt-1 text-sm text-slate-500">Accédez à votre espace de gestion des marchés publics.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" value="Adresse email" />
            <x-text-input id="email" class="mt-1" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="nom@institution.ma" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <div class="flex items-center justify-between">
                <x-input-label for="password" value="Mot de passe" />
                @if (Route::has('password.request'))
                    <a class="text-xs font-semibold text-blue-700 hover:text-navy-900" href="{{ route('password.request') }}">
                        Mot de passe oublié ?
                    </a>
                @endif
            </div>

            <x-text-input id="password" class="mt-1"
                          type="password"
                          name="password"
                          required autocomplete="current-password"
                          placeholder="••••••••" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-navy-800 shadow-sm focus:ring-navy-600" name="remember">
                <span class="ms-2 text-sm text-slate-600">Se souvenir de moi</span>
            </label>
        </div>

        <x-primary-button class="w-full py-3">
            Se connecter
        </x-primary-button>

        @if (Route::has('register'))
            <p class="text-center text-xs text-slate-500 pt-2 border-t border-slate-100">
                Pas encore de compte ?
                <a href="{{ route('register') }}" class="font-semibold text-blue-700 hover:text-navy-900">
                    Créer un compte
                </a>
            </p>
        @endif
    </form>
</x-guest-layout>
