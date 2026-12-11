<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <a href="{{ route('mes.offres') }}" class="hover:text-blue-700">Mes Offres</a>
            <span class="text-slate-300">/</span>
            <span class="text-slate-500 font-medium">Modifier</span>
        </div>
    </x-slot>

    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-navy-900">Modifier une Offre</h1>
            <p class="mt-1 text-sm text-slate-500">Mettez à jour les détails ou le montant de votre proposition.</p>
        </div>

        <a href="{{ route('mes.offres') }}" class="btn-secondary">
            ← Retour
        </a>
    </div>

    <div class="max-w-4xl">
        <div class="card-enterprise p-6 sm:p-8">
            <form action="{{ route('offres.update', $offre->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <input type="hidden" name="appel_offre_id" value="{{ $offre->appel_offre_id }}">

                <div>
                    <label for="titre" class="label-enterprise">Titre de l'offre</label>
                    <input id="titre" type="text" name="titre" value="{{ old('titre', $offre->titre) }}" required class="input-enterprise">
                </div>

                <div>
                    <label for="description" class="label-enterprise">Description</label>
                    <textarea id="description" name="description" rows="6" required class="input-enterprise">{{ old('description', $offre->description) }}</textarea>
                </div>

                <div>
                    <label for="montant" class="label-enterprise">Montant (DH)</label>
                    <input id="montant" type="number" step="0.01" name="montant" value="{{ old('montant', $offre->montant) }}" required class="input-enterprise">
                </div>

                <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-6">
                    <a href="{{ route('mes.offres') }}" class="btn-secondary">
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
