<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <a href="{{ route('fournisseurs.index') }}" class="hover:text-blue-700">Fournisseurs</a>
            <span class="text-slate-300">/</span>
            <span class="text-slate-500 font-medium">Modifier</span>
        </div>
    </x-slot>

    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-navy-900">Modifier un Fournisseur</h1>
            <p class="mt-1 text-sm text-slate-500">Mise à jour de la fiche de <span class="font-semibold text-navy-800">{{ $fournisseur->nom }}</span>.</p>
        </div>

        <a href="{{ route('fournisseurs.index') }}" class="btn-secondary">
            ← Retour
        </a>
    </div>

    <div class="max-w-4xl">
        <div class="card-enterprise p-6 sm:p-8">
            <form action="{{ route('fournisseurs.update', $fournisseur->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label for="nom" class="label-enterprise">Nom du fournisseur *</label>
                        <input id="nom" type="text" name="nom" value="{{ old('nom', $fournisseur->nom) }}" required class="input-enterprise">
                    </div>

                    <div>
                        <label for="email" class="label-enterprise">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email', $fournisseur->email) }}" class="input-enterprise">
                    </div>
                </div>

                <div>
                    <label for="telephone" class="label-enterprise">Téléphone</label>
                    <input id="telephone" type="text" name="telephone" value="{{ old('telephone', $fournisseur->telephone) }}" class="input-enterprise">
                </div>

                <div>
                    <label for="adresse" class="label-enterprise">Adresse</label>
                    <textarea id="adresse" name="adresse" rows="4" class="input-enterprise">{{ old('adresse', $fournisseur->adresse) }}</textarea>
                </div>

                <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-6">
                    <a href="{{ route('fournisseurs.index') }}" class="btn-secondary">
                        Annuler
                    </a>
                    <button type="submit" class="btn-navy">
                        Enregistrer les modifications
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
