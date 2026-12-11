<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.commissions.index') }}" class="hover:text-blue-700">Commissions</a>
            <span class="text-slate-300">/</span>
            <span class="text-slate-500 font-medium">Modifier</span>
        </div>
    </x-slot>

    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-navy-900">Modifier la Commission #{{ $commission->id }}</h1>
            <p class="mt-1 text-sm text-slate-500">Définissez la date, l'heure, le lieu et les participants.</p>
        </div>

        <a href="{{ route('admin.commissions.index') }}" class="btn-secondary">
            ← Retour
        </a>
    </div>

    <div class="max-w-5xl">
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

            <form action="{{ route('admin.commissions.update', $commission->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')
                <input type="hidden" name="appel_offre_id" value="{{ $appelOffre->id }}">

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                    <div>
                        <label for="date_commission" class="label-enterprise">Date de la commission</label>
                        <input id="date_commission" type="date" name="date_commission"
                               value="{{ old('date_commission', $commission->date_commission) }}" required class="input-enterprise">
                    </div>

                    <div>
                        <label for="heure" class="label-enterprise">Heure</label>
                        <input id="heure" type="time" name="heure"
                               value="{{ old('heure', $commission->heure) }}" step="60" required class="input-enterprise">
                    </div>

                    <div>
                        <label for="lieu" class="label-enterprise">Lieu de la commission</label>
                        <input id="lieu" type="text" name="lieu"
                               value="{{ old('lieu', $commission->lieu) }}" placeholder="Ex : Salle de réunion 01" required class="input-enterprise">
                    </div>
                </div>

                <div class="border-t border-slate-100 pt-6">
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between mb-4">
                        <div>
                            <h2 class="text-base font-bold text-navy-900">Participants de la commission</h2>
                            <p class="text-xs text-slate-500">Modifiez ou supprimez les membres existants.</p>
                        </div>

                        <button type="button" onclick="addParticipant()" class="btn-secondary py-2 px-3.5 text-xs">
                            + Ajouter un participant
                        </button>
                    </div>

                    <div id="participants" class="space-y-3">
                        @forelse($commission->participants as $index => $participant)
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4 items-center">
                                <input type="hidden" name="participants[{{ $index }}][user_id]" value="{{ $participant->user_id }}">
                                <input type="text" name="participants[{{ $index }}][prenom]" value="{{ $participant->prenom }}" placeholder="Prénom" class="input-enterprise">
                                <input type="text" name="participants[{{ $index }}][nom]" value="{{ $participant->nom }}" placeholder="Nom" class="input-enterprise">
                                <input type="text" name="participants[{{ $index }}][fonction]" value="{{ $participant->fonction }}" placeholder="Fonction" class="input-enterprise">
                                <input type="text" name="participants[{{ $index }}][matricule]" value="{{ $participant->matricule }}" placeholder="Matricule" class="input-enterprise">
                                <button type="button"
                                        onclick="deleteParticipant({{ $participant->id }})"
                                        class="btn-danger py-2.5 px-3 text-xs">
                                    Supprimer
                                </button>
                            </div>
                        @empty
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4">
                                <input name="participants[0][prenom]" placeholder="Prénom" class="input-enterprise">
                                <input name="participants[0][nom]" placeholder="Nom" class="input-enterprise">
                                <input name="participants[0][fonction]" placeholder="Fonction" class="input-enterprise">
                                <input name="participants[0][matricule]" placeholder="Matricule" class="input-enterprise">
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-6">
                    <a href="{{ route('admin.commissions.index') }}" class="btn-secondary">
                        Annuler
                    </a>
                    <button type="submit" class="btn-navy">
                        Enregistrer la commission
                    </button>
                </div>
            </form>
        </div>
    </div>

    <form id="delete-participant-form" method="POST" style="display:none;">
        @csrf
        @method('DELETE')
    </form>

    <script>
        let index = {{ max(1, $commission->participants->count()) }};

        function addParticipant() {
            const html = `
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4">
                <input type="text" name="participants[${index}][prenom]" placeholder="Prénom" class="input-enterprise">
                <input type="text" name="participants[${index}][nom]" placeholder="Nom" class="input-enterprise">
                <input type="text" name="participants[${index}][fonction]" placeholder="Fonction" class="input-enterprise">
                <input type="text" name="participants[${index}][matricule]" placeholder="Matricule" class="input-enterprise">
            </div>`;

            document.getElementById('participants').insertAdjacentHTML('beforeend', html);
            index++;
        }

        function deleteParticipant(id) {
            if (confirm('Supprimer ce participant ?')) {
                const form = document.getElementById('delete-participant-form');
                form.action = '/admin/commission-participants/' + id;
                form.submit();
            }
        }
    </script>
</x-app-layout>
