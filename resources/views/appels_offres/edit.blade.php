<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <a href="{{ route('appels_offres.index') }}" class="hover:text-blue-700">Appels d'Offres</a>
            <span class="text-slate-300">/</span>
            <span class="text-slate-500 font-medium">Modifier</span>
        </div>
    </x-slot>

    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-navy-900">Modifier l'Appel d'Offre</h1>
            <p class="mt-1 text-sm text-slate-500">Mettez à jour les paramètres de l'appel d'offre <span class="font-semibold text-navy-800">{{ $appel->reference }}</span>.</p>
        </div>

        <a href="{{ route('appels_offres.index') }}" class="btn-secondary">
            ← Retour à la liste
        </a>
    </div>

    <div class="max-w-4xl">
        <div class="card-enterprise p-6 sm:p-8">
            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
                    <ul class="list-disc pl-5 space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('appels_offres.update', $appel->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label for="reference" class="label-enterprise">Référence</label>
                        <input id="reference" type="text" name="reference" value="{{ old('reference', $appel->reference) }}" required class="input-enterprise">
                    </div>

                    <div>
                        <label for="statut" class="label-enterprise">Statut</label>
                        <select id="statut" name="statut" class="input-enterprise">
                            <option value="Ouvert" {{ old('statut', $appel->statut) == 'Ouvert' ? 'selected' : '' }}>Ouvert</option>
                            <option value="En cours" {{ old('statut', $appel->statut) == 'En cours' ? 'selected' : '' }}>En cours</option>
                            <option value="Terminé" {{ old('statut', $appel->statut) == 'Terminé' ? 'selected' : '' }}>Terminé</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="titre" class="label-enterprise">Titre</label>
                    <input id="titre" type="text" name="titre" value="{{ old('titre', $appel->titre) }}" required class="input-enterprise">
                </div>

                <div>
                    <label for="description" class="label-enterprise">Description</label>
                    <textarea id="description" name="description" rows="5" required class="input-enterprise">{{ old('description', $appel->description) }}</textarea>
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label for="budget_estime" class="label-enterprise">Budget estimé (DH)</label>
                        <input id="budget_estime" type="number" step="0.01" name="budget_estime" value="{{ old('budget_estime', $appel->budget_estime) }}" required class="input-enterprise">
                    </div>

                    <div>
                        <label for="date_limite" class="label-enterprise">Date limite</label>
                        <input id="date_limite" type="date" name="date_limite" value="{{ old('date_limite', $appel->date_limite) }}" required class="input-enterprise">
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-6">
                    <a href="{{ route('appels_offres.index') }}" class="btn-secondary">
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
