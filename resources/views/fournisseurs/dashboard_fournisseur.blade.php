<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <span>Espace Fournisseur</span>
            <span class="text-slate-300">/</span>
            <span class="text-blue-700 font-semibold">Tableau de bord</span>
        </div>
    </x-slot>

    @php
        $appelsCollection = collect($derniersAppels ?? []);
        $ouvertCount = $statutsCounts['Ouvert'] ?? $appelsCollection->where('statut', 'Ouvert')->count();
        $enCoursCount = $statutsCounts['En cours'] ?? $appelsCollection->filter(fn ($a) => in_array($a->statut, ['En cours', 'en_cours']))->count();
        $termineCount = $statutsCounts['Terminé'] ?? $appelsCollection->where('statut', 'Terminé')->count();
    @endphp

    <div x-data="{ selectedAppel: null }">
        <!-- Supplier Hero -->
        <div class="relative mb-8 overflow-hidden rounded-3xl bg-gradient-to-br from-navy-950 via-navy-900 to-blue-900 p-6 sm:p-8 text-white shadow-card-hover">
            <div class="pointer-events-none absolute inset-0 bg-grid-navy opacity-70"></div>
            <div class="pointer-events-none absolute -right-16 -top-16 h-64 w-64 rounded-full bg-cyan-400/15 blur-3xl"></div>

            <div class="relative z-10 flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                <div class="max-w-2xl">
                    <div class="mb-3 inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-blue-200 ring-1 ring-white/15">
                        <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        Portail Fournisseur Agréé
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                        Bienvenue, {{ Auth::user()->name }}
                    </h1>
                    <p class="mt-2 text-sm text-slate-300 leading-relaxed">
                        Explorez les opportunités de marchés publics, déposez vos soumissions en ligne et maintenez vos pièces administratives à jour.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <a href="{{ route('documents.index') }}"
                       class="inline-flex items-center gap-2 rounded-xl bg-white/10 px-4 py-2.5 text-sm font-semibold text-white ring-1 ring-white/20 backdrop-blur transition hover:bg-white/20">
                        <svg class="h-4 w-4 text-blue-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                        </svg>
                        Coffre Documents
                    </a>

                    <a href="{{ route('appels.index') }}"
                       class="inline-flex items-center gap-2 rounded-xl bg-white px-4 py-2.5 text-sm font-bold text-navy-950 shadow-lg transition hover:-translate-y-0.5 hover:bg-blue-50">
                        <svg class="h-4 w-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Parcourir les Appels
                    </a>
                </div>
            </div>
        </div>

        <!-- KPI Cards -->
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4 mb-8">
            <div class="card-interactive p-6 relative overflow-hidden">
                <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-navy-800 to-blue-600"></div>
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Mes Offres</p>
                        <p class="mt-3 text-3xl font-extrabold text-navy-950 tabular-nums"
                           x-data x-init="window.animateCounter($el, {{ $totalOffres ?? 0 }})">{{ $totalOffres ?? 0 }}</p>
                        <span class="mt-2 inline-flex rounded-md bg-navy-50 px-2 py-0.5 text-[11px] font-semibold text-navy-800">Soumissions</span>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-navy-800 to-navy-900 text-white">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="card-interactive p-6 relative overflow-hidden">
                <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-blue-600 to-cyan-500"></div>
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Invitations</p>
                        <p class="mt-3 text-3xl font-extrabold text-navy-950 tabular-nums"
                           x-data x-init="window.animateCounter($el, {{ $totalInvitations ?? 0 }})">{{ $totalInvitations ?? 0 }}</p>
                        <span class="mt-2 inline-flex rounded-md bg-blue-50 px-2 py-0.5 text-[11px] font-semibold text-blue-700">Consultations</span>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-500 to-blue-700 text-white">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="card-interactive p-6 relative overflow-hidden">
                <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-emerald-500 to-teal-500"></div>
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Appels Actifs</p>
                        <p class="mt-3 text-3xl font-extrabold text-navy-950 tabular-nums"
                           x-data x-init="window.animateCounter($el, {{ $totalAppelsOffres ?? 0 }})">{{ $totalAppelsOffres ?? 0 }}</p>
                        <span class="mt-2 inline-flex rounded-md bg-emerald-50 px-2 py-0.5 text-[11px] font-semibold text-emerald-700">Marchés publiés</span>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-500 to-emerald-600 text-white">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="card-interactive p-6 relative overflow-hidden">
                <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-amber-500 to-orange-500"></div>
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">En Cours</p>
                        <p class="mt-3 text-3xl font-extrabold text-navy-950 tabular-nums"
                           x-data x-init="window.animateCounter($el, {{ $totalEnCours ?? 0 }})">{{ $totalEnCours ?? 0 }}</p>
                        <span class="mt-2 inline-flex rounded-md bg-amber-50 px-2 py-0.5 text-[11px] font-semibold text-amber-700">En attribution</span>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-amber-500 to-amber-600 text-white">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Analytics + Launchpad -->
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 mb-8">
            <div class="card-enterprise p-6 lg:col-span-7">
                <div class="mb-4 flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-bold text-navy-950">Synthèse d'Activité Fournisseur</h2>
                        <p class="text-xs text-slate-500">Comparatif de vos offres, invitations et marchés disponibles</p>
                    </div>
                    <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">Temps réel</span>
                </div>
                <div class="relative h-60">
                    <canvas id="supplierOverviewChart"></canvas>
                </div>
            </div>

            <div class="card-enterprise p-6 lg:col-span-5 flex flex-col justify-between">
                <div>
                    <h2 class="text-base font-bold text-navy-950">État des Derniers Marchés</h2>
                    <p class="text-xs text-slate-500 mb-4">Répartition des appels affichés</p>
                    <div class="relative h-44 flex items-center justify-center mb-4">
                        <canvas id="supplierStatusChart"></canvas>
                        <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center">
                            <span class="text-xl font-extrabold text-navy-950 tabular-nums">{{ $appelsCollection->count() }}</span>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Récents</span>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-2 text-center pt-3 border-t border-slate-100">
                    <div class="rounded-xl bg-emerald-50/80 p-2.5">
                        <p class="text-[11px] font-semibold text-emerald-700">Ouverts</p>
                        <p class="font-mono text-base font-bold text-emerald-900">{{ $ouvertCount }}</p>
                    </div>
                    <div class="rounded-xl bg-amber-50/80 p-2.5">
                        <p class="text-[11px] font-semibold text-amber-700">En cours</p>
                        <p class="font-mono text-base font-bold text-amber-900">{{ $enCoursCount }}</p>
                    </div>
                    <div class="rounded-xl bg-slate-100 p-2.5">
                        <p class="text-[11px] font-semibold text-slate-700">Terminés</p>
                        <p class="font-mono text-base font-bold text-navy-900">{{ $termineCount }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Opportunities Table -->
        <div class="card-enterprise overflow-hidden" x-data="{ search: '', status: '' }">
            <div class="border-b border-slate-100 p-5 sm:px-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h3 class="text-base font-bold text-navy-950">Derniers Appels d'Offres</h3>
                    <p class="text-xs text-slate-500">Consultez les détails ou soumettez votre offre directement</p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <div class="relative">
                        <svg class="pointer-events-none absolute left-3 top-2.5 h-3.5 w-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input type="text"
                               x-model="search"
                               placeholder="Rechercher..."
                               class="rounded-xl border-slate-200 bg-slate-50 py-1.5 pl-8 pr-3 text-xs text-slate-800 placeholder-slate-400 focus:border-blue-600 focus:bg-white focus:ring-2 focus:ring-blue-600/15">
                    </div>

                    <div class="flex items-center rounded-xl bg-slate-100 p-1">
                        <button type="button" @click="status = ''" :class="status === '' ? 'bg-white text-navy-900 shadow-2xs' : 'text-slate-600'" class="pill-tab">Tous</button>
                        <button type="button" @click="status = 'Ouvert'" :class="status === 'Ouvert' ? 'bg-white text-emerald-700 shadow-2xs' : 'text-slate-600'" class="pill-tab">Ouvert</button>
                        <button type="button" @click="status = 'En cours'" :class="status === 'En cours' ? 'bg-white text-amber-700 shadow-2xs' : 'text-slate-600'" class="pill-tab">En cours</button>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-slate-50/80 border-b border-slate-200/80">
                        <tr>
                            <th class="table-enterprise-th">Titre</th>
                            <th class="table-enterprise-th">Statut</th>
                            <th class="table-enterprise-th">Date Limite</th>
                            <th class="table-enterprise-th text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($derniersAppels as $appel)
                            @php
                                $payload = [
                                    'reference' => $appel->reference ?? ('AO-' . $appel->id),
                                    'titre' => $appel->titre,
                                    'description' => $appel->description ?? 'Aucune description fournie.',
                                    'budget' => number_format((float) ($appel->budget_estime ?? 0), 2, ',', ' ') . ' DH',
                                    'date_limite' => $appel->date_limite ? \Carbon\Carbon::parse($appel->date_limite)->format('d/m/Y') : '—',
                                    'statut' => $appel->statut,
                                    'participate_url' => route('offres.create', $appel->id),
                                ];
                            @endphp
                            <tr class="transition hover:bg-blue-50/40"
                                x-show="(search === '' || '{{ mb_strtolower(addslashes($appel->titre . ' ' . ($appel->reference ?? ''))) }}'.includes(search.toLowerCase())) && (status === '' || '{{ $appel->statut }}' === status)">
                                <td class="table-enterprise-td font-semibold text-navy-900">
                                    {{ $appel->titre }}
                                </td>
                                <td class="table-enterprise-td">
                                    <x-status-badge :status="$appel->statut" />
                                </td>
                                <td class="table-enterprise-td font-mono text-xs text-slate-600">
                                    {{ \Carbon\Carbon::parse($appel->date_limite)->format('d/m/Y') }}
                                </td>
                                <td class="table-enterprise-td">
                                    <div class="flex items-center justify-end gap-2">
                                        <button type="button"
                                                @click='selectedAppel = @json($payload)'
                                                class="btn-secondary py-1.5 px-3 text-xs">
                                            Détails
                                        </button>
                                        <a href="{{ route('offres.create', $appel->id) }}" class="btn-primary py-1.5 px-3.5 text-xs">
                                            Participer
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center text-sm text-slate-500">
                                    Aucun appel d'offre disponible.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Supplier Tender Detail Drawer -->
        <div x-show="selectedAppel"
             class="fixed inset-0 z-50 flex justify-end bg-navy-950/50 backdrop-blur-xs"
             style="display: none;">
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
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Cahier des charges / Description</p>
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

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof window.Chart === 'undefined') return;

            const overviewCtx = document.getElementById('supplierOverviewChart');
            if (overviewCtx) {
                new window.Chart(overviewCtx, {
                    type: 'bar',
                    data: {
                        labels: ['Mes Offres', 'Invitations', 'Appels Actifs', 'En Cours'],
                        datasets: [{
                            label: 'Volume',
                            data: [
                                {{ $totalOffres ?? 0 }},
                                {{ $totalInvitations ?? 0 }},
                                {{ $totalAppelsOffres ?? 0 }},
                                {{ $totalEnCours ?? 0 }}
                            ],
                            backgroundColor: ['#132754', '#1D44EE', '#10B981', '#F59E0B'],
                            borderRadius: 10,
                            maxBarThickness: 46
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

            const statusCtx = document.getElementById('supplierStatusChart');
            if (statusCtx) {
                new window.Chart(statusCtx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Ouvert', 'En cours', 'Terminé'],
                        datasets: [{
                            data: [{{ $ouvertCount }}, {{ $enCoursCount }}, {{ $termineCount }}],
                            backgroundColor: ['#10B981', '#F59E0B', '#132754'],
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
            }
        });
    </script>
</x-app-layout>
