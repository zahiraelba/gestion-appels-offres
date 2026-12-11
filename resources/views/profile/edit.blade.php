<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <span>Compte</span>
            <span class="text-slate-300">/</span>
            <span class="text-slate-500 font-medium">Mon Profil</span>
        </div>
    </x-slot>

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-navy-900">Paramètres du Compte</h1>
        <p class="mt-1 text-sm text-slate-500">Gérez vos informations personnelles et la sécurité de votre accès.</p>
    </div>

    <div class="max-w-4xl space-y-6">
        <div class="card-enterprise p-6 sm:p-8">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="card-enterprise p-6 sm:p-8">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="card-enterprise p-6 sm:p-8 border-rose-200/80">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
