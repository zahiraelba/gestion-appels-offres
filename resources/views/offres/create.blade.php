<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <a href="{{ route('appels.index') }}" class="hover:text-blue-700">Appels d'Offres</a>
            <span class="text-slate-300">/</span>
            <span class="text-slate-500 font-medium">Soumissionner</span>
        </div>
    </x-slot>

    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-navy-900">Participer à un Appel d'Offre</h1>
            <p class="mt-1 text-sm text-slate-500">Soumettez votre proposition pour l'appel : <span class="font-semibold text-navy-800">{{ $appel->titre }}</span></p>
        </div>

        <a href="{{ route('fournisseur.dashboard') }}" class="btn-secondary">
            ← Retour
        </a>
    </div>

    <div class="max-w-4xl space-y-6">
        <!-- Context Summary -->
        <div class="rounded-2xl border border-navy-100 bg-navy-50/70 p-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-navy-600">Marché sélectionné</p>
                <p class="text-base font-bold text-navy-900 mt-0.5">{{ $appel->reference }} — {{ $appel->titre }}</p>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-xs font-medium text-slate-600">
                    Date limite : <strong class="text-navy-900">{{ $appel->date_limite ? \Carbon\Carbon::parse($appel->date_limite)->format('d/m/Y') : '—' }}</strong>
                </span>
                <x-status-badge :status="$appel->statut" />
            </div>
        </div>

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

            <form action="{{ route('offres.store') }}" method="POST" class="space-y-6">
                @csrf
                <input type="hidden" name="appel_offre_id" value="{{ $appel->id }}">

                <div>
                    <label for="titre" class="label-enterprise">Titre de l'offre</label>
                    <input id="titre" type="text" name="titre" value="{{ old('titre') }}"
                           placeholder="Ex : Proposition technique et financière..." required class="input-enterprise">
                </div>

                <div>
                    <label for="description" class="label-enterprise">Description détaillée</label>
                    <textarea id="description" name="description" rows="6" required
                              placeholder="Décrivez votre offre, délais de livraison, garanties..."
                              class="input-enterprise">{{ old('description') }}</textarea>
                </div>

                <div>
                    <label for="montant" class="label-enterprise">Montant proposé (DH)</label>
                    <input id="montant" type="number" step="0.01" name="montant" value="{{ old('montant') }}"
                           placeholder="Ex : 185000.00" required class="input-enterprise">
                </div>

                <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-6">
                    <a href="{{ route('fournisseur.dashboard') }}" class="btn-secondary">
                        Annuler
                    </a>
                    <button type="submit" class="btn-navy">
                        Envoyer l'offre
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
