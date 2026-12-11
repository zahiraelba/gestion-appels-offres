<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <span>Portail Invité</span>
            <span class="text-slate-300">/</span>
            <span class="text-blue-700 font-semibold">Tableau de bord</span>
        </div>
    </x-slot>

    <div class="relative mb-8 overflow-hidden rounded-3xl bg-gradient-to-br from-navy-950 via-navy-900 to-navy-800 p-6 sm:p-8 text-white shadow-card-hover">
        <div class="pointer-events-none absolute inset-0 bg-grid-navy opacity-70"></div>
        <div class="relative z-10">
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Bienvenue, {{ Auth::user()->name }}</h1>
            <p class="mt-2 text-sm text-slate-300 max-w-2xl">Consultez les appels d'offres publics actuellement publiés sur la plateforme.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-5 sm:grid-cols-3 mb-8">
        <div class="card-interactive p-6 border-t-4 border-t-navy-800">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Appels Publiés</p>
            <p class="mt-2 text-3xl font-extrabold text-navy-950 tabular-nums">{{ $totalAppelsOffres ?? 0 }}</p>
        </div>
        <div class="card-interactive p-6 border-t-4 border-t-emerald-500">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Ouverts</p>
            <p class="mt-2 text-3xl font-extrabold text-emerald-700 tabular-nums">{{ $statutsCounts['Ouvert'] ?? 0 }}</p>
        </div>
        <div class="card-interactive p-6 border-t-4 border-t-amber-500">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">En Cours</p>
            <p class="mt-2 text-3xl font-extrabold text-amber-700 tabular-nums">{{ $totalEnCours ?? 0 }}</p>
        </div>
    </div>

    <div class="card-enterprise overflow-hidden">
        <div class="border-b border-slate-100 p-5 sm:px-6 flex items-center justify-between">
            <h2 class="text-base font-bold text-navy-950">Derniers Appels d'Offres</h2>
            <a href="{{ route('appels.index') }}" class="btn-navy py-1.5 px-3 text-xs">Consulter</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50/80 border-b border-slate-200/80">
                    <tr>
                        <th class="table-enterprise-th">Référence</th>
                        <th class="table-enterprise-th">Titre</th>
                        <th class="table-enterprise-th">Date Limite</th>
                        <th class="table-enterprise-th">Statut</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($derniersAppels ?? [] as $appel)
                        <tr class="hover:bg-blue-50/40">
                            <td class="table-enterprise-td font-mono text-xs font-semibold text-navy-900">{{ $appel->reference }}</td>
                            <td class="table-enterprise-td font-semibold">{{ $appel->titre }}</td>
                            <td class="table-enterprise-td font-mono text-xs">{{ \Carbon\Carbon::parse($appel->date_limite)->format('d/m/Y') }}</td>
                            <td class="table-enterprise-td"><x-status-badge :status="$appel->statut" /></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-10 text-center text-sm text-slate-500">Aucun appel d'offre disponible.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
