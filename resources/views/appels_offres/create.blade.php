<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <a href="{{ route('appels_offres.index') }}" class="hover:text-blue-700">Appels d'Offres</a>
            <span class="text-slate-300">/</span>
            <span class="text-slate-500 font-medium">Nouvel appel</span>
        </div>
    </x-slot>

    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-navy-900">Ajouter un Appel d'Offre</h1>
            <p class="mt-1 text-sm text-slate-500">Renseignez les informations officielles du marché à publier.</p>
        </div>

        <a href="{{ route('appels_offres.index') }}" class="btn-secondary">
            ← Retour à la liste
        </a>
    </div>

    <div class="max-w-4xl">
        <div class="card-enterprise p-6 sm:p-8">
            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
                    <p class="font-semibold mb-1">Veuillez corriger les erreurs suivantes :</p>
                    <ul class="list-disc pl-5 space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('appels_offres.store') }}" method="POST" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label for="reference" class="label-enterprise">Référence</label>
                        <input id="reference" type="text" name="reference" value="{{ old('reference') }}"
                               placeholder="Ex : AO-2026-001" required class="input-enterprise">
                    </div>

                    <div>
                        <label for="statut" class="label-enterprise">Statut</label>
                        <select id="statut" name="statut" class="input-enterprise">
                            <option value="Ouvert" {{ old('statut') == 'Ouvert' ? 'selected' : '' }}>Ouvert</option>
                            <option value="En cours" {{ old('statut') == 'En cours' ? 'selected' : '' }}>En cours</option>
                            <option value="Terminé" {{ old('statut') == 'Terminé' ? 'selected' : '' }}>Terminé</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="titre" class="label-enterprise">Titre de l'appel d'offre</label>
                    <input id="titre" type="text" name="titre" value="{{ old('titre') }}"
                           placeholder="Ex : Acquisition d'équipements informatiques" required class="input-enterprise">
                </div>

                <div>
                    <label for="description" class="label-enterprise">Description & Cahier des charges résumé</label>
                    <textarea id="description" name="description" rows="5" required
                              placeholder="Décrivez l'objet du marché et les exigences principales..."
                              class="input-enterprise">{{ old('description') }}</textarea>
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label for="budget_estime" class="label-enterprise">Budget Estimé (DH)</label>
                        <input id="budget_estime" type="number" name="budget_estime" step="0.01"
                               value="{{ old('budget_estime') }}" placeholder="Ex : 250000.00" required class="input-enterprise">
                    </div>

                    <div>
                        <label for="date_limite" class="label-enterprise">Date Limite de Remise des Offres</label>
                        <input id="date_limite" type="date" name="date_limite"
                               value="{{ old('date_limite') }}" required class="input-enterprise">
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-6">
                    <a href="{{ route('appels_offres.index') }}" class="btn-secondary">
                        Annuler
                    </a>
                    <button type="submit" class="btn-navy">
                        Enregistrer l'appel d'offre
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
