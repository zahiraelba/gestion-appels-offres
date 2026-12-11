<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <span>Espace Fournisseur</span>
            <span class="text-slate-300">/</span>
            <span class="text-blue-700 font-semibold">Appels d'Offres</span>
        </div>
    </x-slot>

    @php
        $totalApp = $appels->count();
        $ouvertApp = $appels->where('statut', 'Ouvert')->count();
        $enCoursApp = $appels->where('statut', 'En cours')->count();
        $termineApp = $appels->where('statut', 'Terminé')->count();
    @endphp

    <div x-data="{ search: '', status: '', selectedAppel: null }">
        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-extrabold text-navy-950 tracking-tight">Appels d'Offres Disponibles</h1>
                <p class="mt-1 text-sm text-slate-500">Consultez les marchés publics publiés et déposez votre proposition.</p>
            </div>

            <a href="{{ route('mes.offres') }}" class="btn-secondary">Voir mes offres →</a>
        </div>

        <div class="card-enterprise overflow-hidden">
            <div class="border-b border-slate-100 bg-white p-5 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div class="flex flex-wrap items-center gap-1 rounded-xl bg-slate-100 p-1">
                    <button type="button" @click="status = ''" :class="status === '' ? 'bg-white text-navy-950 shadow-2xs' : 'text-slate-600'" class="pill-tab">Tous ({{ $totalApp }})</button>
                    <button type="button" @click="status = 'Ouvert'" :class="status === 'Ouvert' ? 'bg-white text-emerald-700 shadow-2xs' : 'text-slate-600'" class="pill-tab">Ouverts ({{ $ouvertApp }})</button>
                    <button type="button" @click="status = 'En cours'" :class="status === 'En cours' ? 'bg-white text-amber-700 shadow-2xs' : 'text-slate-600'" class="pill-tab">En cours ({{ $enCoursApp }})</button>
                    <button type="button" @click="status = 'Terminé'" :class="status === 'Terminé' ? 'bg-white text-rose-700 shadow-2xs' : 'text-slate-600'" class="pill-tab">Terminés ({{ $termineApp }})</button>
                </div>

                <div class="relative w-full lg:w-80">
                    <svg class="pointer-events-none absolute left-3.5 top-3 h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text" x-model="search" placeholder="Rechercher référence ou titre..." class="input-enterprise pl-10">
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-slate-50/80 border-b border-slate-200/80">
                        <tr>
                            <th class="table-enterprise-th">Référence</th>
                            <th class="table-enterprise-th">Titre</th>
                            <th class="table-enterprise-th">Statut</th>
                            <th class="table-enterprise-th">Date Limite</th>
                            <th class="table-enterprise-th text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($appels as $appel)
                            @php
                                $payload = [
                                    'reference' => $appel->reference ?? ('AO-' . $appel->id),
                                    'titre' => $appel->titre,
                                    'description' => $appel->description ?? 'Aucune description fournie.',
                                    'budget' => number_format((float) ($appel->budget_estime ?? 0), 2, ',', ' ') . ' DH',
                                    'date_limite' => $appel->date_limite ? \Carbon\Carbon::parse($appel->date_limite)->format('d/m/Y') : '—',
                                    'participate_url' => route('offres.create', $appel->id),
                                ];
                            @endphp
                            <tr class="transition hover:bg-blue-50/40"
                                x-show="(search === '' || '{{ mb_strtolower(addslashes(($appel->reference ?? '') . ' ' . $appel->titre)) }}'.includes(search.toLowerCase())) && (status === '' || '{{ $appel->statut }}' === status)">
                                <td class="table-enterprise-td whitespace-nowrap">
                                    <span class="rounded-lg bg-navy-50 px-2.5 py-1 font-mono text-xs font-semibold text-navy-800">{{ $appel->reference ?? '—' }}</span>
                                </td>
                                <td class="table-enterprise-td font-semibold text-navy-950">{{ $appel->titre }}</td>
                                <td class="table-enterprise-td"><x-status-badge :status="$appel->statut" /></td>
                                <td class="table-enterprise-td font-mono text-xs whitespace-nowrap text-slate-600">{{ $appel->date_limite ? \Carbon\Carbon::parse($appel->date_limite)->format('d/m/Y') : '—' }}</td>
                                <td class="table-enterprise-td">
                                    <div class="flex items-center justify-end gap-2">
                                        <button type="button" @click='selectedAppel = @json($payload)' class="btn-secondary py-1.5 px-3 text-xs">Détails</button>
                                        <a href="{{ route('offres.create', $appel->id) }}" class="btn-primary py-1.5 px-3.5 text-xs">Participer</a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-sm text-slate-500">Aucun appel d'offre disponible.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Drawer -->
        <div x-show="selectedAppel" class="fixed inset-0 z-50 flex justify-end bg-navy-950/50 backdrop-blur-xs" style="display: none;">
            <div @click.outside="selectedAppel = null"
                 x-transition:enter="transition ease-out duration-250"
                 x-transition:enter-start="translate-x-full"
                 x-transition:enter-end="translate-x-0"
                 class="flex h-full w-full max-w-md flex-col bg-white shadow-2xl">
                <div class="flex items-center justify-between bg-navy-950 px-6 py-5 text-white">
                    <div>
                        <span class="font-mono text-xs font-semibold text-blue-300" x-text="selectedAppel?.reference"></span>
                        <h3 class="mt-0.5 text-lg font-bold" x-text="selectedAppel?.titre"></h3>
                    </div>
                    <button type="button" @click="selectedAppel = null" class="rounded-lg p-1.5 text-slate-300 hover:bg-white/10 hover:text-white">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div class="flex-1 space-y-5 overflow-y-auto p-6">
                    <div class="grid grid-cols-2 gap-3">
                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-3.5">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Budget Estimé</p>
                            <p class="mt-1 font-mono text-sm font-bold text-navy-900" x-text="selectedAppel?.budget"></p>
                        </div>
                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-3.5">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Date Limite</p>
                            <p class="mt-1 font-mono text-sm font-bold text-navy-900" x-text="selectedAppel?.date_limite"></p>
                        </div>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Description</p>
                        <p class="text-sm leading-relaxed text-slate-600 whitespace-pre-line" x-text="selectedAppel?.description"></p>
                    </div>
                </div>
                <div class="flex items-center gap-3 border-t border-slate-100 bg-slate-50 p-5">
                    <button type="button" @click="selectedAppel = null" class="btn-secondary flex-1 text-xs">Fermer</button>
                    <a :href="selectedAppel?.participate_url" class="btn-primary flex-1 text-xs">Déposer une offre →</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
