<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <span>Administration</span>
            <span class="text-slate-300">/</span>
            <span class="text-blue-700 font-semibold">Commissions</span>
        </div>
    </x-slot>

    @php
        $totalComm = $commissions->count();
        $progComm = $commissions->where('statut', 'Programmée')->count();
        $termComm = $commissions->where('statut', 'Terminée')->count();
    @endphp

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-navy-950 tracking-tight">Commissions d'Ouverture</h1>
            <p class="mt-1 text-sm text-slate-500">Planification et suivi des séances d'évaluation des plis.</p>
        </div>

        <a href="{{ route('appels_offres.index') }}" class="btn-primary">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            Programmer depuis un Appel
        </a>
    </div>

    <div class="card-enterprise overflow-hidden" x-data="{ search: '', status: '' }">
        <div class="border-b border-slate-100 bg-white p-5 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex flex-wrap items-center gap-1 rounded-xl bg-slate-100 p-1">
                <button type="button" @click="status = ''" :class="status === '' ? 'bg-white text-navy-950 shadow-2xs' : 'text-slate-600'" class="pill-tab">
                    Toutes <span class="rounded-md bg-slate-200/70 px-1.5 text-[10px]">{{ $totalComm }}</span>
                </button>
                <button type="button" @click="status = 'Programmée'" :class="status === 'Programmée' ? 'bg-white text-blue-700 shadow-2xs' : 'text-slate-600'" class="pill-tab">
                    Programmées <span class="rounded-md bg-blue-100 px-1.5 text-[10px] text-blue-800">{{ $progComm }}</span>
                </button>
                <button type="button" @click="status = 'Terminée'" :class="status === 'Terminée' ? 'bg-white text-emerald-700 shadow-2xs' : 'text-slate-600'" class="pill-tab">
                    Terminées <span class="rounded-md bg-emerald-100 px-1.5 text-[10px] text-emerald-800">{{ $termComm }}</span>
                </button>
            </div>

            <div class="relative w-full lg:w-80">
                <svg class="pointer-events-none absolute left-3.5 top-3 h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <input type="text" x-model="search" placeholder="Rechercher appel d'offre ou lieu..." class="input-enterprise pl-10">
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50/80 border-b border-slate-200/80">
                    <tr>
                        <th class="table-enterprise-th">ID</th>
                        <th class="table-enterprise-th">Appel d'offre</th>
                        <th class="table-enterprise-th">Date</th>
                        <th class="table-enterprise-th">Heure</th>
                        <th class="table-enterprise-th">Lieu</th>
                        <th class="table-enterprise-th">Statut</th>
                        <th class="table-enterprise-th text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($commissions as $commission)
                        @php $appelLabel = $commission->appelOffre->titre ?? $commission->appelOffre->objet ?? '---'; @endphp
                        <tr class="transition hover:bg-blue-50/40"
                            x-show="(search === '' || '{{ mb_strtolower(addslashes($appelLabel . ' ' . $commission->lieu)) }}'.includes(search.toLowerCase())) && (status === '' || '{{ $commission->statut }}' === status)">
                            <td class="table-enterprise-td font-mono text-xs font-semibold text-slate-500">#{{ $commission->id }}</td>
                            <td class="table-enterprise-td font-semibold text-navy-950">{{ $appelLabel }}</td>
                            <td class="table-enterprise-td font-mono text-xs whitespace-nowrap">{{ \Carbon\Carbon::parse($commission->date_commission)->format('d/m/Y') }}</td>
                            <td class="table-enterprise-td font-mono text-xs whitespace-nowrap">{{ substr($commission->heure, 0, 5) }}</td>
                            <td class="table-enterprise-td">{{ $commission->lieu }}</td>
                            <td class="table-enterprise-td"><x-status-badge :status="$commission->statut" /></td>
                            <td class="table-enterprise-td">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.commissions.edit', $commission->id) }}"
                                       class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-navy-800 transition hover:bg-slate-50">
                                        Modifier
                                    </a>
                                    <form action="{{ route('admin.commissions.destroy', $commission->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button"
                                                onclick="window.confirmActionForm(this.closest('form'), 'Supprimer cette commission ?', 'La commission #{{ $commission->id }} et ses participants seront supprimés.')"
                                                class="inline-flex items-center rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700 transition hover:bg-rose-100">
                                            Supprimer
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-sm text-slate-500">Aucune commission programmée.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
