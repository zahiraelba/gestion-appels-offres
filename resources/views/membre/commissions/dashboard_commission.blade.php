<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <span>Membre de Commission</span>
            <span class="text-slate-300">/</span>
            <span class="text-blue-700 font-semibold">Mes Commissions</span>
        </div>
    </x-slot>

    @php
        $totalCommissions = $commissions->count();
        $programmeesCount = $commissions->where('statut', 'Programmée')->count();
        $termineesCount = $commissions->where('statut', 'Terminée')->count();
        $prochaineCommission = $commissions->where('statut', 'Programmée')->sortBy('date_commission')->first();
    @endphp

    <!-- Executive Agenda Hero -->
    <div class="relative mb-8 overflow-hidden rounded-3xl bg-gradient-to-br from-navy-950 via-navy-900 to-navy-800 p-6 sm:p-8 text-white shadow-card-hover">
        <div class="pointer-events-none absolute inset-0 bg-grid-navy opacity-70"></div>
        <div class="pointer-events-none absolute -right-20 -top-20 h-64 w-64 rounded-full bg-blue-500/20 blur-3xl"></div>

        <div class="relative z-10 flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
            <div class="max-w-2xl">
                <div class="mb-3 inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-blue-200 ring-1 ring-white/15">
                    <span class="h-2 w-2 rounded-full bg-blue-400 animate-pulse"></span>
                    Agenda Officiel des Commissions
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                    Mes Commissions d'Ouverture & d'Évaluation
                </h1>
                <p class="mt-2 text-sm text-slate-300 leading-relaxed">
                    Consultez vos convocations, les horaires de séance, les salles attribuées et l'avancement de chaque dossier.
                </p>
            </div>

            @if($prochaineCommission)
                <div class="rounded-2xl bg-white/10 p-4 ring-1 ring-white/20 backdrop-blur-md min-w-[260px]">
                    <div class="flex items-center justify-between gap-2 mb-1.5">
                        <span class="text-[10px] font-bold uppercase tracking-widest text-blue-200">Prochaine Séance</span>
                        <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    </div>
                    <p class="text-sm font-bold text-white line-clamp-1">
                        {{ $prochaineCommission->appelOffre->titre ?? 'Commission programmée' }}
                    </p>
                    <p class="mt-1 font-mono text-xs text-blue-100">
                        {{ \Carbon\Carbon::parse($prochaineCommission->date_commission)->format('d/m/Y') }} · {{ substr($prochaineCommission->heure, 0, 5) }}
                    </p>
                    <p class="mt-0.5 text-xs text-slate-300">{{ $prochaineCommission->lieu }}</p>
                </div>
            @endif
        </div>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-1 gap-5 md:grid-cols-3 mb-8">
        <div class="card-interactive p-6 relative overflow-hidden">
            <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-navy-800 to-blue-600"></div>
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Affectations</p>
                    <p class="mt-3 text-3xl font-extrabold text-navy-950 tabular-nums"
                       x-data x-init="window.animateCounter($el, {{ $totalCommissions }})">{{ $totalCommissions }}</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-navy-50 text-navy-800">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="card-interactive p-6 relative overflow-hidden">
            <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-blue-600 to-cyan-500"></div>
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Programmées</p>
                    <p class="mt-3 text-3xl font-extrabold text-blue-700 tabular-nums"
                       x-data x-init="window.animateCounter($el, {{ $programmeesCount }})">{{ $programmeesCount }}</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-50 text-blue-700">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="card-interactive p-6 relative overflow-hidden">
            <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-emerald-500 to-teal-500"></div>
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Terminées</p>
                    <p class="mt-3 text-3xl font-extrabold text-emerald-700 tabular-nums"
                       x-data x-init="window.animateCounter($el, {{ $termineesCount }})">{{ $termineesCount }}</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-700">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart + Agenda View Switcher -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <div class="card-enterprise p-6 lg:col-span-4 flex flex-col justify-between">
            <div>
                <h2 class="text-base font-bold text-navy-950">Répartition des Séances</h2>
                <p class="text-xs text-slate-500 mb-4">Avancement de vos commissions</p>
                <div class="relative h-52 flex items-center justify-center">
                    <canvas id="commissionStatusChart"></canvas>
                    <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center">
                        <span class="text-2xl font-extrabold text-navy-950 tabular-nums">{{ $totalCommissions }}</span>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Séances</span>
                    </div>
                </div>
            </div>

            <div class="mt-4 space-y-2 border-t border-slate-100 pt-4">
                <div class="flex items-center justify-between text-xs">
                    <span class="flex items-center gap-2 font-semibold text-slate-600">
                        <span class="h-2.5 w-2.5 rounded-full bg-blue-600"></span>
                        Programmées
                    </span>
                    <span class="font-mono font-bold text-navy-900">{{ $programmeesCount }}</span>
                </div>
                <div class="flex items-center justify-between text-xs">
                    <span class="flex items-center gap-2 font-semibold text-slate-600">
                        <span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                        Terminées
                    </span>
                    <span class="font-mono font-bold text-navy-900">{{ $termineesCount }}</span>
                </div>
            </div>
        </div>

        <div class="card-enterprise lg:col-span-8 overflow-hidden" x-data="{ search: '', status: '', viewMode: 'table' }">
            <div class="border-b border-slate-100 p-5 sm:px-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-base font-bold text-navy-950">Liste des Commissions</h2>
                    <p class="text-xs text-slate-500">Basculez entre vue tableau et vue cartes</p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <input type="text"
                           x-model="search"
                           placeholder="Rechercher..."
                           class="rounded-xl border-slate-200 bg-slate-50 px-3 py-1.5 text-xs text-slate-800 placeholder-slate-400 focus:border-blue-600 focus:bg-white focus:ring-2 focus:ring-blue-600/15">

                    <div class="flex items-center rounded-xl bg-slate-100 p-1">
                        <button type="button" @click="status = ''" :class="status === '' ? 'bg-white text-navy-900 shadow-2xs' : 'text-slate-600'" class="pill-tab">Toutes</button>
                        <button type="button" @click="status = 'Programmée'" :class="status === 'Programmée' ? 'bg-white text-blue-700 shadow-2xs' : 'text-slate-600'" class="pill-tab">Programmées</button>
                        <button type="button" @click="status = 'Terminée'" :class="status === 'Terminée' ? 'bg-white text-emerald-700 shadow-2xs' : 'text-slate-600'" class="pill-tab">Terminées</button>
                    </div>

                    <div class="flex items-center rounded-xl border border-slate-200 bg-white p-0.5">
                        <button type="button" @click="viewMode = 'table'" :class="viewMode === 'table' ? 'bg-navy-900 text-white' : 'text-slate-500'" class="rounded-lg px-2.5 py-1 text-xs font-semibold transition">Tableau</button>
                        <button type="button" @click="viewMode = 'cards'" :class="viewMode === 'cards' ? 'bg-navy-900 text-white' : 'text-slate-500'" class="rounded-lg px-2.5 py-1 text-xs font-semibold transition">Cartes</button>
                    </div>
                </div>
            </div>

            @if($commissions->isEmpty())
                <div class="p-12 text-center">
                    <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-navy-50 text-navy-700">
                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-navy-900">Aucune commission affectée</h3>
                    <p class="mt-1 text-sm text-slate-500">Vous n'êtes actuellement affecté à aucune commission.</p>
                </div>
            @else
                <div x-show="viewMode === 'table'" class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-slate-50/80 border-b border-slate-200/80">
                            <tr>
                                <th class="table-enterprise-th">Appel d'offre</th>
                                <th class="table-enterprise-th">Date</th>
                                <th class="table-enterprise-th">Heure</th>
                                <th class="table-enterprise-th">Lieu</th>
                                <th class="table-enterprise-th text-center">Statut</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($commissions as $commission)
                                <tr class="transition hover:bg-blue-50/40"
                                    x-show="(search === '' || '{{ mb_strtolower(addslashes(($commission->appelOffre->titre ?? '') . ' ' . $commission->lieu)) }}'.includes(search.toLowerCase())) && (status === '' || '{{ $commission->statut }}' === status)">
                                    <td class="table-enterprise-td font-semibold text-navy-900">
                                        {{ $commission->appelOffre->titre ?? '—' }}
                                    </td>
                                    <td class="table-enterprise-td font-mono text-xs whitespace-nowrap">
                                        {{ \Carbon\Carbon::parse($commission->date_commission)->format('d/m/Y') }}
                                    </td>
                                    <td class="table-enterprise-td font-mono text-xs whitespace-nowrap">
                                        {{ substr($commission->heure, 0, 5) }}
                                    </td>
                                    <td class="table-enterprise-td">
                                        {{ $commission->lieu }}
                                    </td>
                                    <td class="table-enterprise-td text-center">
                                        <x-status-badge :status="$commission->statut" />
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div x-show="viewMode === 'cards'" class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-5" style="display: none;">
                    @foreach($commissions as $commission)
                        <div class="rounded-2xl border border-slate-200 bg-slate-50/60 p-4 transition hover:border-blue-300 hover:bg-white hover:shadow-card"
                             x-show="(search === '' || '{{ mb_strtolower(addslashes(($commission->appelOffre->titre ?? '') . ' ' . $commission->lieu)) }}'.includes(search.toLowerCase())) && (status === '' || '{{ $commission->statut }}' === status)">
                            <div class="flex items-start justify-between gap-2">
                                <h3 class="text-sm font-bold text-navy-900 leading-snug">{{ $commission->appelOffre->titre ?? '—' }}</h3>
                                <x-status-badge :status="$commission->statut" />
                            </div>
                            <div class="mt-4 space-y-1.5 text-xs text-slate-600">
                                <p class="font-mono">Date : <strong class="text-navy-900">{{ \Carbon\Carbon::parse($commission->date_commission)->format('d/m/Y') }}</strong> à <strong>{{ substr($commission->heure, 0, 5) }}</strong></p>
                                <p>Lieu : <strong class="text-navy-900">{{ $commission->lieu }}</strong></p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof window.Chart === 'undefined') return;
            const ctx = document.getElementById('commissionStatusChart');
            if (!ctx) return;

            new window.Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['Programmées', 'Terminées'],
                    datasets: [{
                        data: [{{ $programmeesCount }}, {{ $termineesCount }}],
                        backgroundColor: ['#1D44EE', '#10B981'],
                        borderColor: '#FFFFFF',
                        borderWidth: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '74%',
                    plugins: { legend: { display: false } }
                }
            });
        });
    </script>
</x-app-layout>
