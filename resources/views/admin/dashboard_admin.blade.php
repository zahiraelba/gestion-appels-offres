<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <span>Administration</span>
            <span class="text-slate-300">/</span>
            <span class="text-blue-700 font-semibold">Tableau de bord</span>
        </div>
    </x-slot>

    @php
        $statOuvert = $statutsCounts['Ouvert'] ?? 0;
        $statEnCours = $statutsCounts['En cours'] ?? 0;
        $statTermine = $statutsCounts['Terminé'] ?? 0;
        $labels = !empty($chartLabels) ? $chartLabels : ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin'];
        $values = !empty($chartData) ? $chartData : [0, 0, 0, 0, 0, 0];
    @endphp

    <div x-data="{ selectedAppel: null }">
        <!-- Executive Hero Banner -->
        <div class="relative mb-8 overflow-hidden rounded-3xl bg-gradient-to-br from-navy-950 via-navy-900 to-navy-800 p-6 sm:p-8 text-white shadow-card-hover">
            <div class="pointer-events-none absolute inset-0 bg-grid-navy opacity-70"></div>
            <div class="pointer-events-none absolute -right-20 -top-20 h-72 w-72 rounded-full bg-blue-500/20 blur-3xl"></div>
            <div class="pointer-events-none absolute right-32 -bottom-24 h-60 w-60 rounded-full bg-cyan-400/10 blur-3xl"></div>

            <div class="relative z-10 flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                <div class="max-w-2xl">
                    <div class="mb-3 inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-blue-200 ring-1 ring-white/15 backdrop-blur">
                        <span class="relative flex h-2 w-2">
                            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-400"></span>
                        </span>
                        Centre de Pilotage Exécutif
                    </div>

                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white">
                        Bonjour, {{ Auth::user()->name }}
                    </h1>
                    <p class="mt-2 text-sm text-slate-300 leading-relaxed">
                        Supervisez l'ensemble du cycle des marchés publics : publications, soumissions fournisseurs, commissions d'ouverture et suivi des attributions.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <a href="{{ route('rapports.export.excel') }}"
                       class="inline-flex items-center gap-2 rounded-xl bg-white/10 px-4 py-2.5 text-sm font-semibold text-white ring-1 ring-white/20 backdrop-blur transition hover:bg-white/20">
                        <svg class="h-4 w-4 text-emerald-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Exporter Excel
                    </a>

                    <a href="{{ route('appels_offres.create') }}"
                       class="inline-flex items-center gap-2 rounded-xl bg-white px-4 py-2.5 text-sm font-bold text-navy-950 shadow-lg transition hover:-translate-y-0.5 hover:bg-blue-50">
                        <svg class="h-4 w-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                        </svg>
                        Nouvel Appel d'Offre
                    </a>
                </div>
            </div>
        </div>

        <!-- KPI Metrics Grid -->
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4 mb-8">
            <div class="card-interactive p-6 relative overflow-hidden">
                <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-navy-800 to-blue-600"></div>
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Appels d'Offres</p>
                        <p class="mt-3 text-3xl font-extrabold text-navy-950 tabular-nums"
                           x-data x-init="window.animateCounter($el, {{ $totalAppelsOffres ?? 0 }})">{{ $totalAppelsOffres ?? 0 }}</p>
                        <span class="mt-2 inline-flex items-center gap-1 rounded-md bg-navy-50 px-2 py-0.5 text-[11px] font-semibold text-navy-800">
                            Portefeuille global
                        </span>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-navy-800 to-navy-900 text-white shadow-sm">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="card-interactive p-6 relative overflow-hidden">
                <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-blue-600 to-cyan-500"></div>
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Fournisseurs</p>
                        <p class="mt-3 text-3xl font-extrabold text-navy-950 tabular-nums"
                           x-data x-init="window.animateCounter($el, {{ $totalFournisseurs ?? 0 }})">{{ $totalFournisseurs ?? 0 }}</p>
                        <span class="mt-2 inline-flex items-center gap-1 rounded-md bg-blue-50 px-2 py-0.5 text-[11px] font-semibold text-blue-700">
                            Prestataires actifs
                        </span>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-500 to-blue-700 text-white shadow-sm">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="card-interactive p-6 relative overflow-hidden">
                <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-emerald-500 to-teal-500"></div>
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Offres Reçues</p>
                        <p class="mt-3 text-3xl font-extrabold text-navy-950 tabular-nums"
                           x-data x-init="window.animateCounter($el, {{ $totalOffres ?? 0 }})">{{ $totalOffres ?? 0 }}</p>
                        <span class="mt-2 inline-flex items-center gap-1 rounded-md bg-emerald-50 px-2 py-0.5 text-[11px] font-semibold text-emerald-700">
                            Plis déposés
                        </span>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-500 to-emerald-600 text-white shadow-sm">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="card-interactive p-6 relative overflow-hidden">
                <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-amber-500 to-orange-500"></div>
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Appels en Cours</p>
                        <p class="mt-3 text-3xl font-extrabold text-navy-950 tabular-nums"
                           x-data x-init="window.animateCounter($el, {{ $totalEnCours ?? 0 }})">{{ $totalEnCours ?? 0 }}</p>
                        <span class="mt-2 inline-flex items-center gap-1 rounded-md bg-amber-50 px-2 py-0.5 text-[11px] font-semibold text-amber-700">
                            En évaluation
                        </span>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-amber-500 to-amber-600 text-white shadow-sm">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Analytics Row -->
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 mb-8">
            <!-- Smooth Area Line Chart -->
            <div class="card-enterprise p-6 lg:col-span-7">
                <div class="mb-5 flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h2 class="text-base font-bold text-navy-950">Courbe des Publications Mensuelles</h2>
                        <p class="text-xs text-slate-500">Tendance des appels d'offres créés par période</p>
                    </div>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">
                        <span class="h-2 w-2 rounded-full bg-blue-600"></span>
                        Volume mensuel
                    </span>
                </div>
                <div class="relative h-64">
                    <canvas id="adminMonthlyChart"></canvas>
                </div>
            </div>

            <!-- Centered-Metric Doughnut Chart -->
            <div class="card-enterprise p-6 lg:col-span-5 flex flex-col justify-between">
                <div class="mb-4 flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-bold text-navy-950">Répartition par Statut</h2>
                        <p class="text-xs text-slate-500">Vue synthétique du portefeuille</p>
                    </div>
                    <a href="{{ route('admin.rapports.index') }}" class="text-xs font-semibold text-blue-600 hover:text-navy-900">
                        Rapports détaillés →
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 items-center my-auto">
                    <div class="relative h-48 flex items-center justify-center">
                        <canvas id="adminStatusChart"></canvas>
                        <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center">
                            <span class="text-2xl font-extrabold text-navy-950 tabular-nums">{{ $totalAppelsOffres ?? 0 }}</span>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Marchés</span>
                        </div>
                    </div>

                    <div class="space-y-2.5">
                        <div class="flex items-center justify-between rounded-xl border border-slate-100 bg-slate-50/80 px-3.5 py-2.5">
                            <span class="flex items-center gap-2 text-xs font-semibold text-slate-700">
                                <span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                                Ouverts
                            </span>
                            <span class="font-mono text-sm font-bold text-navy-900">{{ $statOuvert }}</span>
                        </div>

                        <div class="flex items-center justify-between rounded-xl border border-slate-100 bg-slate-50/80 px-3.5 py-2.5">
                            <span class="flex items-center gap-2 text-xs font-semibold text-slate-700">
                                <span class="h-2.5 w-2.5 rounded-full bg-amber-500"></span>
                                En cours
                            </span>
                            <span class="font-mono text-sm font-bold text-navy-900">{{ $statEnCours }}</span>
                        </div>

                        <div class="flex items-center justify-between rounded-xl border border-slate-100 bg-slate-50/80 px-3.5 py-2.5">
                            <span class="flex items-center gap-2 text-xs font-semibold text-slate-700">
                                <span class="h-2.5 w-2.5 rounded-full bg-navy-800"></span>
                                Terminés
                            </span>
                            <span class="font-mono text-sm font-bold text-navy-900">{{ $statTermine }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Grid: Interactive Table + Quick Launcher -->
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            <!-- Recent Tenders Table -->
            <div class="card-enterprise lg:col-span-8 overflow-hidden" x-data="{ search: '', status: '' }">
                <div class="border-b border-slate-100 p-5 sm:px-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="text-base font-bold text-navy-950">Derniers Appels d'Offres</h2>
                        <p class="text-xs text-slate-500">Cliquez sur « Aperçu » pour inspecter un marché sans quitter le tableau</p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <div class="relative">
                            <svg class="pointer-events-none absolute left-3 top-2.5 h-3.5 w-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            <input type="text"
                                   x-model="search"
                                   placeholder="Filtrer..."
                                   class="rounded-xl border-slate-200 bg-slate-50 py-1.5 pl-8 pr-3 text-xs text-slate-800 placeholder-slate-400 focus:border-blue-600 focus:bg-white focus:ring-2 focus:ring-blue-600/15">
                        </div>

                        <select x-model="status"
                                class="rounded-xl border-slate-200 bg-slate-50 py-1.5 px-3 text-xs font-semibold text-slate-700 focus:border-blue-600 focus:bg-white focus:ring-2 focus:ring-blue-600/15">
                            <option value="">Tous</option>
                            <option value="Ouvert">Ouvert</option>
                            <option value="En cours">En cours</option>
                            <option value="Terminé">Terminé</option>
                        </select>

                        <a href="{{ route('appels_offres.index') }}" class="btn-navy py-1.5 px-3 text-xs">
                            Tout voir
                        </a>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-slate-50/80 border-b border-slate-200/80">
                            <tr>
                                <th class="table-enterprise-th">Référence</th>
                                <th class="table-enterprise-th">Titre</th>
                                <th class="table-enterprise-th">Date Limite</th>
                                <th class="table-enterprise-th">Statut</th>
                                <th class="table-enterprise-th text-right">Aperçu</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($derniersAppels as $ao)
                                @php
                                    $aoPayload = [
                                        'id' => $ao->id,
                                        'reference' => $ao->reference,
                                        'titre' => $ao->titre,
                                        'description' => $ao->description ?? 'Aucune description détaillée.',
                                        'budget' => number_format((float) ($ao->budget_estime ?? 0), 2, ',', ' ') . ' DH',
                                        'date_limite' => $ao->date_limite ? \Carbon\Carbon::parse($ao->date_limite)->format('d/m/Y') : '—',
                                        'statut' => $ao->statut,
                                        'edit_url' => route('appels_offres.edit', $ao->id),
                                        'commission_url' => route('admin.commissions.create', $ao->id),
                                    ];
                                @endphp
                                <tr class="group transition hover:bg-blue-50/40"
                                    x-show="(search === '' || '{{ mb_strtolower(addslashes($ao->reference . ' ' . $ao->titre)) }}'.includes(search.toLowerCase())) && (status === '' || '{{ $ao->statut }}' === status)">
                                    <td class="table-enterprise-td whitespace-nowrap">
                                        <span class="rounded-lg bg-navy-50 px-2.5 py-1 font-mono text-xs font-semibold text-navy-800">
                                            {{ $ao->reference }}
                                        </span>
                                    </td>
                                    <td class="table-enterprise-td font-semibold text-navy-900">
                                        {{ $ao->titre }}
                                    </td>
                                    <td class="table-enterprise-td font-mono text-xs whitespace-nowrap text-slate-600">
                                        {{ \Carbon\Carbon::parse($ao->date_limite)->format('d/m/Y') }}
                                    </td>
                                    <td class="table-enterprise-td">
                                        <x-status-badge :status="$ao->statut" />
                                    </td>
                                    <td class="table-enterprise-td text-right">
                                        <button type="button"
                                                @click='selectedAppel = @json($aoPayload)'
                                                class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-navy-800 shadow-2xs transition hover:border-blue-300 hover:bg-blue-50 hover:text-blue-700">
                                            Aperçu
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-10 text-center text-sm text-slate-500">
                                        Aucun appel d'offre disponible.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Action Launcher & Activity -->
            <div class="space-y-6 lg:col-span-4">
                <div class="card-enterprise p-6">
                    <h2 class="text-base font-bold text-navy-950">Lanceur d'Actions</h2>
                    <p class="text-xs text-slate-500 mb-4">Accès rapide aux modules clés</p>

                    <div class="grid grid-cols-2 gap-3">
                        <a href="{{ route('appels_offres.create') }}"
                           class="group flex flex-col justify-between rounded-2xl bg-gradient-to-br from-navy-800 to-navy-900 p-4 text-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/10 text-blue-300">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                                </svg>
                            </span>
                            <span class="mt-4 text-xs font-bold leading-snug">Nouvel Appel d'Offre</span>
                        </a>

                        <a href="{{ route('fournisseurs.index') }}"
                           class="group flex flex-col justify-between rounded-2xl border border-slate-200 bg-slate-50/70 p-4 text-navy-900 transition hover:-translate-y-0.5 hover:border-blue-300 hover:bg-white hover:shadow-card">
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-100 text-blue-700">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5" />
                                </svg>
                            </span>
                            <span class="mt-4 text-xs font-bold leading-snug">Fournisseurs</span>
                        </a>

                        <a href="{{ route('invitations.index') }}"
                           class="group flex flex-col justify-between rounded-2xl border border-slate-200 bg-slate-50/70 p-4 text-navy-900 transition hover:-translate-y-0.5 hover:border-blue-300 hover:bg-white hover:shadow-card">
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </span>
                            <span class="mt-4 text-xs font-bold leading-snug">Invitations</span>
                        </a>

                        <a href="{{ route('admin.documents.index') }}"
                           class="group flex flex-col justify-between rounded-2xl border border-slate-200 bg-slate-50/70 p-4 text-navy-900 transition hover:-translate-y-0.5 hover:border-blue-300 hover:bg-white hover:shadow-card">
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </span>
                            <span class="mt-4 text-xs font-bold leading-snug">Valider Dossiers</span>
                        </a>
                    </div>
                </div>

                <div class="card-enterprise p-6">
                    <div class="flex items-center justify-between mb-3">
                        <h2 class="text-base font-bold text-navy-950">Activité & Alertes</h2>
                        <span class="rounded-full bg-blue-50 px-2.5 py-0.5 text-[11px] font-bold text-blue-700">En direct</span>
                    </div>

                    <div class="space-y-3">
                        <div class="flex items-start gap-3 rounded-xl border border-slate-100 bg-slate-50/80 p-3.5">
                            <span class="mt-1 h-2 w-2 shrink-0 rounded-full bg-blue-600"></span>
                            <div class="text-xs text-slate-600">
                                <p class="font-bold text-navy-900">Invitations & Comptes</p>
                                <p class="mt-0.5">{{ $totalInvitations ?? 0 }} compte(s) invité(s) enregistré(s) sur la plateforme.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 rounded-xl border border-slate-100 bg-slate-50/80 p-3.5">
                            <span class="mt-1 h-2 w-2 shrink-0 rounded-full bg-emerald-500"></span>
                            <div class="text-xs text-slate-600">
                                <p class="font-bold text-navy-900">Décisions des Commissions</p>
                                <p class="mt-0.5">Consultez et archivez les PV dans <a href="{{ route('resultats-commissions.index') }}" class="font-semibold text-blue-700 underline">Résultats</a>.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Slide-Over Tender Preview Drawer -->
        <div x-show="selectedAppel"
             class="fixed inset-0 z-50 flex justify-end bg-navy-950/50 backdrop-blur-xs"
             style="display: none;">
            <div @click.outside="selectedAppel = null"
                 x-transition:enter="transition ease-out duration-250"
                 x-transition:enter-start="translate-x-full"
                 x-transition:enter-end="translate-x-0"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="translate-x-0"
                 x-transition:leave-end="translate-x-full"
                 class="flex h-full w-full max-w-md flex-col bg-white shadow-2xl">
                <div class="flex items-center justify-between border-b border-slate-100 bg-navy-950 px-6 py-5 text-white">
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
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Statut actuel</p>
                        <span class="inline-flex items-center rounded-full bg-blue-50 px-3 py-1 text-xs font-bold text-blue-700" x-text="selectedAppel?.statut"></span>
                    </div>

                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Description</p>
                        <p class="text-sm leading-relaxed text-slate-600 whitespace-pre-line" x-text="selectedAppel?.description"></p>
                    </div>
                </div>

                <div class="flex items-center gap-3 border-t border-slate-100 bg-slate-50 p-5">
                    <a :href="selectedAppel?.commission_url" class="btn-secondary flex-1 text-xs">
                        Programmer commission
                    </a>
                    <a :href="selectedAppel?.edit_url" class="btn-navy flex-1 text-xs">
                        Modifier l'appel
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof window.Chart === 'undefined') return;

            const monthlyCtx = document.getElementById('adminMonthlyChart');
            if (monthlyCtx) {
                const ctx2d = monthlyCtx.getContext('2d');
                const gradient = ctx2d.createLinearGradient(0, 0, 0, 260);
                gradient.addColorStop(0, 'rgba(37, 99, 235, 0.28)');
                gradient.addColorStop(1, 'rgba(37, 99, 235, 0.0)');

                new window.Chart(monthlyCtx, {
                    type: 'line',
                    data: {
                        labels: @json($labels),
                        datasets: [{
                            label: "Appels d'offres",
                            data: @json($values),
                            borderColor: '#1D44EE',
                            backgroundColor: gradient,
                            borderWidth: 3,
                            fill: true,
                            tension: 0.4,
                            pointBackgroundColor: '#FFFFFF',
                            pointBorderColor: '#1D44EE',
                            pointBorderWidth: 2.5,
                            pointRadius: 4.5,
                            pointHoverRadius: 7
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: '#060D21',
                                padding: 12,
                                cornerRadius: 10,
                                displayColors: false
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: { precision: 0, color: '#64748B' },
                                grid: { color: '#F1F5F9', drawBorder: false }
                            },
                            x: {
                                ticks: { color: '#64748B' },
                                grid: { display: false }
                            }
                        }
                    }
                });
            }

            const statusCtx = document.getElementById('adminStatusChart');
            if (statusCtx) {
                new window.Chart(statusCtx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Ouvert', 'En cours', 'Terminé'],
                        datasets: [{
                            data: [{{ $statOuvert }}, {{ $statEnCours }}, {{ $statTermine }}],
                            backgroundColor: ['#10B981', '#F59E0B', '#132754'],
                            borderColor: '#FFFFFF',
                            borderWidth: 4,
                            hoverOffset: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '74%',
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: '#060D21',
                                padding: 10,
                                cornerRadius: 10
                            }
                        }
                    }
                });
            }
        });
    </script>
</x-app-layout>
