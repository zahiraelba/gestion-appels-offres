<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <a href="{{ route('resultats-commissions.index') }}" class="hover:text-blue-700">Résultats Commissions</a>
            <span class="text-slate-300">/</span>
            <span class="text-slate-500 font-medium">Modifier</span>
        </div>
    </x-slot>

    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-navy-900">Modifier un Résultat de Commission</h1>
            <p class="mt-1 text-sm text-slate-500">Mettez à jour la décision de la commission concernant le fournisseur.</p>
        </div>

        <a href="{{ route('resultats-commissions.index') }}" class="btn-secondary">
            ← Retour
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

            <form method="POST" action="{{ route('resultats-commissions.update', $resultatCommission->id) }}" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div>
                        <label for="commission" class="label-enterprise">Commission</label>
                        <select id="commission" name="commission_id" required class="input-enterprise">
                            <option value="">Choisir une commission</option>
                            @foreach($commissions as $commission)
                                <option value="{{ $commission->id }}" {{ $resultatCommission->commission_id == $commission->id ? 'selected' : '' }}>
                                    Commission #{{ $commission->id }} - {{ $commission->appelOffre->titre ?? '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="fournisseur" class="label-enterprise">Fournisseur</label>
                        <select id="fournisseur" name="fournisseur_id" required class="input-enterprise">
                            @if($resultatCommission->fournisseur)
                                <option value="{{ $resultatCommission->fournisseur->id }}" selected>
                                    {{ $resultatCommission->fournisseur->nom }}
                                </option>
                            @else
                                <option value="">Choisir un fournisseur</option>
                            @endif
                        </select>
                    </div>
                </div>

                <div>
                    <label for="statut" class="label-enterprise">Décision</label>
                    <select id="statut" name="statut" required class="input-enterprise">
                        <option value="">Choisir un statut</option>
                        <option value="Retenu" {{ $resultatCommission->statut == 'Retenu' ? 'selected' : '' }}>Retenu</option>
                        <option value="Non retenu" {{ $resultatCommission->statut == 'Non retenu' ? 'selected' : '' }}>Non retenu</option>
                        <option value="Écarté" {{ $resultatCommission->statut == 'Écarté' ? 'selected' : '' }}>Écarté</option>
                    </select>
                </div>

                <div>
                    <label for="observation" class="label-enterprise">Observation</label>
                    <textarea id="observation" name="observation" rows="5" placeholder="Ajouter une observation..."
                              class="input-enterprise">{{ $resultatCommission->observation }}</textarea>
                </div>

                <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-6">
                    <a href="{{ route('resultats-commissions.index') }}" class="btn-secondary">
                        Annuler
                    </a>
                    <button type="submit" class="btn-navy">
                        Enregistrer les modifications
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('commission').addEventListener('change', function () {
            const id = this.value;
            const fournisseur = document.getElementById('fournisseur');

            if (!id) {
                fournisseur.innerHTML = '<option value="">Choisir une commission</option>';
                return;
            }

            fournisseur.innerHTML = '<option value="">Chargement...</option>';

            fetch('/resultats-commissions/' + id + '/fournisseurs')
                .then(response => response.json())
                .then(data => {
                    fournisseur.innerHTML = '<option value="">Choisir un fournisseur</option>';
                    data.forEach(item => {
                        fournisseur.innerHTML += `<option value="${item.id}">${item.nom}</option>`;
                    });
                });
        });
    </script>
</x-app-layout>
