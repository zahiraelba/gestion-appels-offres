<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <span>Administration</span>
            <span class="text-slate-300">/</span>
            <span class="text-blue-700 font-semibold">Rapports & Analyses</span>
        </div>
    </x-slot>

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-navy-950 tracking-tight">Rapports & Statistiques</h1>
            <p class="mt-1 text-sm text-slate-500">Analyse consolidée de l'activité des marchés publics et exports officiels.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 no-print">
            <button type="button" onclick="window.print()" class="btn-secondary">
                <svg class="h-4 w-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                </svg>
                PDF
            </button>
            <a href="{{ route('rapports.export.excel') }}" class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-b from-emerald-500 to-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:-translate-y-0.5 hover:from-emerald-600 hover:to-emerald-700">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Exporter Excel
            </a>
            <button type="button" onclick="window.print()" class="btn-primary">
                Imprimer
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4 mb-8">
        <div class="card-interactive p-6 border-t-4 border-t-navy-800">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Appels d'offres</p>
            <p class="mt-2 text-3xl font-extrabold text-navy-950 tabular-nums" x-data x-init="window.animateCounter($el, {{ $totalAppels }})">{{ $totalAppels }}</p>
        </div>
        <div class="card-interactive p-6 border-t-4 border-t-emerald-500">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Offres reçues</p>
            <p class="mt-2 text-3xl font-extrabold text-emerald-700 tabular-nums" x-data x-init="window.animateCounter($el, {{ $totalOffres }})">{{ $totalOffres }}</p>
        </div>
        <div class="card-interactive p-6 border-t-4 border-t-blue-600">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Invitations</p>
            <p class="mt-2 text-3xl font-extrabold text-blue-700 tabular-nums" x-data x-init="window.animateCounter($el, {{ $totalInvitations }})">{{ $totalInvitations }}</p>
        </div>
        <div class="card-interactive p-6 border-t-4 border-t-amber-500">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Fournisseurs</p>
            <p class="mt-2 text-3xl font-extrabold text-amber-700 tabular-nums" x-data x-init="window.animateCounter($el, {{ $totalFournisseurs }})">{{ $totalFournisseurs }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 mb-8">
        <div class="card-enterprise p-6 lg:col-span-7">
            <div class="mb-4">
                <h2 class="text-base font-bold text-navy-950">Indicateurs Comparatifs</h2>
                <p class="text-xs text-slate-500">Vue volumétrique globale par entité</p>
            </div>
            <div class="relative h-64">
                <canvas id="barChart"></canvas>
            </div>
        </div>

        <div class="card-enterprise p-6 lg:col-span-5">
            <div class="mb-4">
                <h2 class="text-base font-bold text-navy-950">Répartition des Statuts</h2>
                <p class="text-xs text-slate-500">Ouverts, en cours et terminés</p>
            </div>
            <div class="relative h-64 flex items-center justify-center">
                <canvas id="pieChart"></canvas>
                <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center pb-8">
                    <span class="text-2xl font-extrabold text-navy-950 tabular-nums">{{ $ouverts + $encours + $termines }}</span>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Total</span>
                </div>
            </div>
        </div>
    </div>

    <div class="card-enterprise overflow-hidden" x-data="{ search: '', status: '' }">
        <div class="border-b border-slate-100 p-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-base font-bold text-navy-950">Résultat du Rapport</h2>
                <p class="text-xs text-slate-500">Derniers appels d'offres consolidés</p>
            </div>

            <div class="flex flex-wrap items-center gap-2 no-print">
                <input type="text" x-model="search" placeholder="Rechercher..."
                       class="rounded-xl border-slate-200 bg-slate-50 px-3 py-1.5 text-xs text-slate-800 placeholder-slate-400 focus:border-blue-600 focus:bg-white focus:ring-2 focus:ring-blue-600/15">
                <select x-model="status"
                        class="rounded-xl border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-semibold text-slate-700 focus:border-blue-600 focus:bg-white focus:ring-2 focus:ring-blue-600/15">
                    <option value="">Tous statuts</option>
                    <option value="Ouvert">Ouvert</option>
                    <option value="En cours">En cours</option>
                    <option value="Terminé">Terminé</option>
                </select>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50/80 border-b border-slate-200/80">
                    <tr>
                        <th class="table-enterprise-th">Référence</th>
                        <th class="table-enterprise-th">Titre</th>
                        <th class="table-enterprise-th">Budget</th>
                        <th class="table-enterprise-th">Statut</th>
                        <th class="table-enterprise-th">Date Limite</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($derniers as $appel)
                        <tr class="transition hover:bg-blue-50/40"
                            x-show="(search === '' || '{{ mb_strtolower(addslashes($appel->reference . ' ' . $appel->titre)) }}'.includes(search.toLowerCase())) && (status === '' || '{{ $appel->statut }}' === status)">
                            <td class="table-enterprise-td font-mono text-xs font-semibold text-navy-900">{{ $appel->reference }}</td>
                            <td class="table-enterprise-td font-semibold text-navy-950">{{ $appel->titre }}</td>
                            <td class="table-enterprise-td font-mono text-xs font-bold text-slate-800 whitespace-nowrap">{{ number_format((float) $appel->budget_estime, 2, ',', ' ') }} DH</td>
                            <td class="table-enterprise-td"><x-status-badge :status="$appel->statut" /></td>
                            <td class="table-enterprise-td font-mono text-xs text-slate-600 whitespace-nowrap">{{ $appel->date_limite ? \Carbon\Carbon::parse($appel->date_limite)->format('d/m/Y') : '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-sm text-slate-500">Aucune donnée disponible.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof window.Chart === 'undefined') return;

            const barCtx = document.getElementById('barChart');
            if (barCtx) {
                new window.Chart(barCtx, {
                    type: 'bar',
                    data: {
                        labels: ["Appels d'offres", 'Offres reçues', 'Invitations', 'Fournisseurs'],
                        datasets: [{
                            label: 'Total',
                            data: [{{ $totalAppels }}, {{ $totalOffres }}, {{ $totalInvitations }}, {{ $totalFournisseurs }}],
                            backgroundColor: ['#132754', '#10B981', '#1D44EE', '#F59E0B'],
                            borderRadius: 10,
                            maxBarThickness: 50
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            y: { beginAtZero: true, ticks: { precision: 0, color: '#64748B' }, grid: { color: '#F1F5F9', drawBorder: false } },
                            x: { ticks: { color: '#475569' }, grid: { display: false } }
                        }
                    }
                });
            }

            const pieCtx = document.getElementById('pieChart');
            if (pieCtx) {
                new window.Chart(pieCtx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Ouvert', 'En cours', 'Terminé'],
                        datasets: [{
                            data: [{{ $ouverts }}, {{ $encours }}, {{ $termines }}],
                            backgroundColor: ['#10B981', '#F59E0B', '#132754'],
                            borderColor: '#FFFFFF',
                            borderWidth: 4,
                            hoverOffset: 8
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '72%',
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: { color: '#334155', padding: 14, usePointStyle: true }
                            }
                        }
                    }
                });
            }
        });
    </script>
</x-app-layout>
