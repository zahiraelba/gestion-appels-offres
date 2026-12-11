<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <span>Administration</span>
            <span class="text-slate-300">/</span>
            <span class="text-blue-700 font-semibold">Invitations</span>
        </div>
    </x-slot>

    @php
        $totalInv = $invitations->count();
        $attenteInv = $invitations->filter(fn ($i) => ($i->statut ?? 'En attente') === 'En attente')->count();
        $accepteeInv = $invitations->where('statut', 'Acceptée')->count();
        $refuseeInv = $invitations->where('statut', 'Refusée')->count();
    @endphp

    <div class="mb-6">
        <h1 class="text-2xl font-extrabold text-navy-950 tracking-tight">Gestion des Invitations</h1>
        <p class="mt-1 text-sm text-slate-500">Adressez des invitations formelles aux fournisseurs et suivez leurs confirmations.</p>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <!-- Composer -->
        <div class="lg:col-span-5">
            <div class="card-enterprise p-6">
                <div class="mb-5 flex items-center gap-3 border-b border-slate-100 pb-4">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-700">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-navy-950">Nouvelle Invitation</h2>
                        <p class="text-xs text-slate-500">Destinée à un fournisseur inscrit</p>
                    </div>
                </div>

                @if ($errors->any())
                    <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 p-3.5 text-xs text-rose-800">
                        <ul class="list-disc pl-4 space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('invitations.store') }}" method="POST" class="space-y-5">
                    @csrf

                    <div>
                        <label for="fournisseur_id" class="label-enterprise">Fournisseur</label>
                        <select id="fournisseur_id" name="fournisseur_id" class="input-enterprise" required>
                            <option value="">Sélectionner un fournisseur</option>
                            @foreach($fournisseurs as $fournisseur)
                                <option value="{{ $fournisseur->id }}" {{ old('fournisseur_id') == $fournisseur->id ? 'selected' : '' }}>
                                    {{ $fournisseur->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="objet" class="label-enterprise">Objet de l'invitation</label>
                        <input id="objet" type="text" name="objet" value="{{ old('objet') }}"
                               placeholder="Ex : Consultation pour matériel informatique" required class="input-enterprise">
                    </div>

                    <div>
                        <label for="message" class="label-enterprise">Message</label>
                        <textarea id="message" name="message" rows="5"
                                  placeholder="Précisez les modalités et délais de réponse..." required class="input-enterprise">{{ old('message') }}</textarea>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <a href="{{ route('dashboard') }}" class="btn-secondary">Annuler</a>
                        <button type="submit" class="btn-primary">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                            </svg>
                            Envoyer l'invitation
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- History Table -->
        <div class="lg:col-span-7">
            <div class="card-enterprise overflow-hidden" x-data="{ search: '', status: '' }">
                <div class="border-b border-slate-100 p-5 space-y-3">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h2 class="text-base font-bold text-navy-950">Historique des Invitations</h2>
                            <p class="text-xs text-slate-500">{{ $totalInv }} invitation(s) envoyée(s)</p>
                        </div>

                        <input type="text" x-model="search" placeholder="Rechercher..."
                               class="rounded-xl border-slate-200 bg-slate-50 px-3 py-1.5 text-xs text-slate-800 placeholder-slate-400 focus:border-blue-600 focus:bg-white focus:ring-2 focus:ring-blue-600/15">
                    </div>

                    <div class="flex flex-wrap items-center gap-1 rounded-xl bg-slate-100 p-1 w-fit">
                        <button type="button" @click="status = ''" :class="status === '' ? 'bg-white text-navy-950 shadow-2xs' : 'text-slate-600'" class="pill-tab">Toutes ({{ $totalInv }})</button>
                        <button type="button" @click="status = 'En attente'" :class="status === 'En attente' ? 'bg-white text-amber-700 shadow-2xs' : 'text-slate-600'" class="pill-tab">En attente ({{ $attenteInv }})</button>
                        <button type="button" @click="status = 'Acceptée'" :class="status === 'Acceptée' ? 'bg-white text-emerald-700 shadow-2xs' : 'text-slate-600'" class="pill-tab">Acceptées ({{ $accepteeInv }})</button>
                        <button type="button" @click="status = 'Refusée'" :class="status === 'Refusée' ? 'bg-white text-rose-700 shadow-2xs' : 'text-slate-600'" class="pill-tab">Refusées ({{ $refuseeInv }})</button>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-slate-50/80 border-b border-slate-200/80">
                            <tr>
                                <th class="table-enterprise-th">ID</th>
                                <th class="table-enterprise-th">Objet</th>
                                <th class="table-enterprise-th">Date</th>
                                <th class="table-enterprise-th">Statut</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($invitations as $invitation)
                                @php $invStatus = $invitation->statut ?? 'En attente'; @endphp
                                <tr class="transition hover:bg-blue-50/40"
                                    x-show="(search === '' || '{{ mb_strtolower(addslashes(($invitation->objet ?? '') . ' ' . ($invitation->message ?? ''))) }}'.includes(search.toLowerCase())) && (status === '' || '{{ $invStatus }}' === status)">
                                    <td class="table-enterprise-td font-mono text-xs font-semibold text-slate-500">#{{ $invitation->id }}</td>
                                    <td class="table-enterprise-td">
                                        <p class="font-bold text-navy-950">{{ $invitation->objet }}</p>
                                        @if($invitation->message)
                                            <p class="text-xs text-slate-500 line-clamp-1 mt-0.5">{{ $invitation->message }}</p>
                                        @endif
                                    </td>
                                    <td class="table-enterprise-td font-mono text-xs whitespace-nowrap text-slate-600">{{ $invitation->created_at?->format('d/m/Y') ?? '—' }}</td>
                                    <td class="table-enterprise-td"><x-status-badge :status="$invStatus" /></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-10 text-center text-sm text-slate-500">Aucune invitation envoyée pour le moment.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
