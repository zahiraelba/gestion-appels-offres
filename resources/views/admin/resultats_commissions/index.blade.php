<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <span>Administration</span>
            <span class="text-slate-300">/</span>
            <span class="text-blue-700 font-semibold">Résultats des Commissions</span>
        </div>
    </x-slot>

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-navy-950 tracking-tight">Résultats des Commissions</h1>
            <p class="mt-1 text-sm text-slate-500">Consultez et archivez les décisions d'attribution des commissions.</p>
        </div>

        <a href="{{ route('resultats-commissions.create') }}" class="btn-primary">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            Enregistrer un résultat
        </a>
    </div>

    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4 mb-6">
        <div class="card-interactive p-5 border-t-4 border-t-navy-800">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Décisions</p>
            <p class="mt-2 text-3xl font-extrabold text-navy-950 tabular-nums" x-data x-init="window.animateCounter($el, {{ $totalResultats }})">{{ $totalResultats }}</p>
        </div>
        <div class="card-interactive p-5 border-t-4 border-t-emerald-500">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Retenus</p>
            <p class="mt-2 text-3xl font-extrabold text-emerald-700 tabular-nums" x-data x-init="window.animateCounter($el, {{ $retenus }})">{{ $retenus }}</p>
        </div>
        <div class="card-interactive p-5 border-t-4 border-t-amber-500">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Non retenus</p>
            <p class="mt-2 text-3xl font-extrabold text-amber-700 tabular-nums" x-data x-init="window.animateCounter($el, {{ $nonRetenus }})">{{ $nonRetenus }}</p>
        </div>
        <div class="card-interactive p-5 border-t-4 border-t-rose-500">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Écartés</p>
            <p class="mt-2 text-3xl font-extrabold text-rose-700 tabular-nums" x-data x-init="window.animateCounter($el, {{ $ecartes }})">{{ $ecartes }}</p>
        </div>
    </div>

    <div class="card-enterprise overflow-hidden" x-data="{ search: '', status: '' }">
        <div class="border-b border-slate-100 bg-white p-5 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex flex-wrap items-center gap-1 rounded-xl bg-slate-100 p-1">
                <button type="button" @click="status = ''" :class="status === '' ? 'bg-white text-navy-950 shadow-2xs' : 'text-slate-600'" class="pill-tab">Tous</button>
                <button type="button" @click="status = 'Retenu'" :class="status === 'Retenu' ? 'bg-white text-emerald-700 shadow-2xs' : 'text-slate-600'" class="pill-tab">Retenus</button>
                <button type="button" @click="status = 'Non retenu'" :class="status === 'Non retenu' ? 'bg-white text-slate-800 shadow-2xs' : 'text-slate-600'" class="pill-tab">Non retenus</button>
                <button type="button" @click="status = 'Écarté'" :class="status === 'Écarté' ? 'bg-white text-rose-700 shadow-2xs' : 'text-slate-600'" class="pill-tab">Écartés</button>
            </div>

            <div class="relative w-full lg:w-80">
                <svg class="pointer-events-none absolute left-3.5 top-3 h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <input type="text" x-model="search" placeholder="Rechercher appel, fournisseur ou motif..." class="input-enterprise pl-10">
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50/80 border-b border-slate-200/80">
                    <tr>
                        <th class="table-enterprise-th">Appel d'offre</th>
                        <th class="table-enterprise-th">Fournisseur</th>
                        <th class="table-enterprise-th">Décision</th>
                        <th class="table-enterprise-th">Observation</th>
                        <th class="table-enterprise-th">Date</th>
                        <th class="table-enterprise-th text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($resultats as $resultat)
                        <tr class="transition hover:bg-blue-50/40"
                            x-show="(search === '' || '{{ mb_strtolower(addslashes(($resultat->commission->appelOffre->titre ?? '') . ' ' . ($resultat->fournisseur->nom ?? '') . ' ' . ($resultat->observation ?? ''))) }}'.includes(search.toLowerCase())) && (status === '' || '{{ $resultat->statut }}' === status)">
                            <td class="table-enterprise-td font-semibold text-navy-950">{{ $resultat->commission->appelOffre->titre ?? '—' }}</td>
                            <td class="table-enterprise-td font-medium text-slate-800">{{ $resultat->fournisseur->nom ?? '—' }}</td>
                            <td class="table-enterprise-td"><x-status-badge :status="$resultat->statut" /></td>
                            <td class="table-enterprise-td text-slate-600 max-w-xs truncate">{{ $resultat->observation ?? '—' }}</td>
                            <td class="table-enterprise-td font-mono text-xs whitespace-nowrap text-slate-600">{{ $resultat->created_at->format('d/m/Y') }}</td>
                            <td class="table-enterprise-td">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('resultats-commissions.edit', $resultat->id) }}"
                                       class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-navy-800 transition hover:bg-slate-50">
                                        Modifier
                                    </a>
                                    <form action="{{ route('resultats-commissions.destroy', $resultat->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button"
                                                onclick="window.confirmActionForm(this.closest('form'), 'Supprimer ce résultat ?', 'Cette décision sera définitivement supprimée.')"
                                                class="inline-flex items-center rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700 transition hover:bg-rose-100">
                                            Supprimer
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-sm text-slate-500">Aucun résultat enregistré.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
