<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SIGAO Pro — Gestion des Appels d\'Offres Publics') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800|jetbrains-mono:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

@php
    $authUser = Auth::user();
    $authRole = $authUser?->role ?? 'invite';

    $paletteItems = match ($authRole) {
        'admin' => [
            ['label' => 'Tableau de bord Admin', 'group' => 'Navigation', 'url' => route('dashboard')],
            ['label' => 'Liste des Appels d\'Offres', 'group' => 'Marchés', 'url' => route('appels_offres.index')],
            ['label' => 'Nouvel Appel d\'Offre', 'group' => 'Action rapide', 'url' => route('appels_offres.create')],
            ['label' => 'Annuaire Fournisseurs', 'group' => 'Marchés', 'url' => route('fournisseurs.index')],
            ['label' => 'Ajouter un Fournisseur', 'group' => 'Action rapide', 'url' => route('fournisseurs.create')],
            ['label' => 'Envoyer une Invitation', 'group' => 'Marchés', 'url' => route('invitations.index')],
            ['label' => 'Commissions d\'Ouverture', 'group' => 'Commissions', 'url' => route('admin.commissions.index')],
            ['label' => 'Résultats des Commissions', 'group' => 'Commissions', 'url' => route('resultats-commissions.index')],
            ['label' => 'Documents Fournisseurs', 'group' => 'Contrôle', 'url' => route('admin.documents.index')],
            ['label' => 'Rapports & Statistiques', 'group' => 'Audit', 'url' => route('admin.rapports.index')],
            ['label' => 'Exporter Rapport Excel', 'group' => 'Action rapide', 'url' => route('rapports.export.excel')],
            ['label' => 'Mon Profil', 'group' => 'Compte', 'url' => route('profile.edit')],
        ],
        'fournisseur' => [
            ['label' => 'Tableau de bord Fournisseur', 'group' => 'Navigation', 'url' => route('fournisseur.dashboard')],
            ['label' => 'Consulter les Appels d\'Offres', 'group' => 'Marchés', 'url' => route('appels.index')],
            ['label' => 'Mes Offres Soumises', 'group' => 'Soumissions', 'url' => route('mes.offres')],
            ['label' => 'Mes Invitations', 'group' => 'Consultations', 'url' => route('mes.invitations')],
            ['label' => 'Coffre Documents Administratifs', 'group' => 'Conformité', 'url' => route('documents.index')],
            ['label' => 'Mon Profil', 'group' => 'Compte', 'url' => route('profile.edit')],
        ],
        'membre_commission' => [
            ['label' => 'Mes Commissions', 'group' => 'Navigation', 'url' => route('commissions.mes')],
            ['label' => 'Mon Profil', 'group' => 'Compte', 'url' => route('profile.edit')],
        ],
        default => [
            ['label' => 'Tableau de bord', 'group' => 'Navigation', 'url' => route('dashboard')],
            ['label' => 'Appels d\'Offres', 'group' => 'Marchés', 'url' => route('appels.index')],
            ['label' => 'Mon Profil', 'group' => 'Compte', 'url' => route('profile.edit')],
        ],
    };
@endphp

<body class="font-sans bg-[#F6F8FC] text-slate-800 antialiased">
    <div x-data="{
            sidebarOpen: false,
            sidebarCollapsed: localStorage.getItem('sigao_sidebar_collapsed') === 'true',
            toggleCollapse() {
                this.sidebarCollapsed = !this.sidebarCollapsed;
                localStorage.setItem('sigao_sidebar_collapsed', this.sidebarCollapsed);
            }
         }"
         class="min-h-screen flex bg-[#F6F8FC]">

        @auth
            @include('layouts.sidebar')
        @endauth

        <div class="flex flex-1 flex-col min-w-0 transition-all duration-300"
             @auth :class="sidebarCollapsed ? 'lg:pl-20' : 'lg:pl-72'" @endauth>
            @include('layouts.navigation')

            <main class="flex-1 p-4 sm:p-6 lg:p-8 bg-grid-slate">
                <div class="mx-auto max-w-7xl animate-fade-up">
                    @if(session('success'))
                        <div x-data="{ show: true }" x-show="show" x-transition
                             class="mb-6 flex items-center justify-between gap-3 rounded-2xl border border-emerald-200 bg-white px-4 py-3.5 text-sm font-medium text-emerald-800 shadow-card no-print">
                            <div class="flex items-center gap-3">
                                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                </span>
                                <span>{{ session('success') }}</span>
                            </div>
                            <button type="button" @click="show = false" class="rounded-lg p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-700">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div x-data="{ show: true }" x-show="show" x-transition
                             class="mb-6 flex items-center justify-between gap-3 rounded-2xl border border-rose-200 bg-white px-4 py-3.5 text-sm font-medium text-rose-800 shadow-card no-print">
                            <div class="flex items-center gap-3">
                                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-rose-100 text-rose-600">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </span>
                                <span>{{ session('error') }}</span>
                            </div>
                            <button type="button" @click="show = false" class="rounded-lg p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-700">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    @endif

                    {{ $slot }}
                </div>
            </main>
        </div>
    </div>

    <!-- Global Command Palette (Ctrl+K / Cmd+K) -->
    @auth
        <div x-data="{
                open: false,
                query: '',
                selectedIndex: 0,
                items: @js($paletteItems),
                get filtered() {
                    if (!this.query.trim()) return this.items;
                    const q = this.query.toLowerCase();
                    return this.items.filter(i => i.label.toLowerCase().includes(q) || i.group.toLowerCase().includes(q));
                },
                openPalette() {
                    this.open = true;
                    this.query = '';
                    this.selectedIndex = 0;
                    this.$nextTick(() => this.$refs.cmdInput?.focus());
                },
                goToSelected() {
                    const list = this.filtered;
                    if (list[this.selectedIndex]) {
                        window.location.href = list[this.selectedIndex].url;
                    }
                }
             }"
             @keydown.window.ctrl.k.prevent="openPalette()"
             @keydown.window.meta.k.prevent="openPalette()"
             @open-command-palette.window="openPalette()"
             @keydown.escape.window="open = false"
             x-show="open"
             class="fixed inset-0 z-[60] flex items-start justify-center pt-20 px-4 bg-navy-950/55 backdrop-blur-sm no-print"
             style="display: none;">

            <div @click.outside="open = false"
                 x-transition:enter="transition ease-out duration-150"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 class="w-full max-w-xl overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl">
                <div class="flex items-center gap-3 border-b border-slate-100 px-4 py-3.5">
                    <svg class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input x-ref="cmdInput"
                           x-model="query"
                           @input="selectedIndex = 0"
                           @keydown.arrow-down.prevent="selectedIndex = Math.min(selectedIndex + 1, filtered.length - 1)"
                           @keydown.arrow-up.prevent="selectedIndex = Math.max(selectedIndex - 1, 0)"
                           @keydown.enter.prevent="goToSelected()"
                           type="text"
                           placeholder="Aller à une page ou lancer une action..."
                           class="w-full border-0 bg-transparent text-sm text-navy-900 placeholder-slate-400 focus:ring-0">
                    <kbd class="rounded-md bg-slate-100 px-2 py-0.5 font-mono text-[10px] font-semibold text-slate-500">ESC</kbd>
                </div>

                <div class="max-h-80 overflow-y-auto p-2">
                    <template x-for="(item, idx) in filtered" :key="item.url + idx">
                        <a :href="item.url"
                           @mouseenter="selectedIndex = idx"
                           :class="selectedIndex === idx ? 'bg-blue-50 text-navy-900' : 'text-slate-700 hover:bg-slate-50'"
                           class="flex items-center justify-between rounded-xl px-3.5 py-2.5 text-sm transition">
                            <span class="font-semibold" x-text="item.label"></span>
                            <span class="rounded-md bg-white px-2 py-0.5 text-[11px] font-semibold text-slate-500 ring-1 ring-slate-200" x-text="item.group"></span>
                        </a>
                    </template>
                    <div x-show="filtered.length === 0" class="py-8 text-center text-sm text-slate-400">
                        Aucun résultat trouvé.
                    </div>
                </div>
            </div>
        </div>
    @endauth

    <!-- Global SaaS Confirmation Modal -->
    <div x-data="{
            open: false,
            title: 'Confirmer la suppression',
            message: 'Cette action est irréversible.',
            targetForm: null,
            confirm() {
                if (this.targetForm) {
                    this.targetForm.submit();
                }
                this.open = false;
            }
         }"
         @open-confirm-modal.window="
            targetForm = $event.detail.formEl;
            title = $event.detail.title || 'Confirmer la suppression';
            message = $event.detail.message || 'Cette action est irréversible.';
            open = true;
         "
         @keydown.escape.window="open = false"
         x-show="open"
         class="fixed inset-0 z-[70] flex items-center justify-center p-4 bg-navy-950/60 backdrop-blur-sm no-print"
         style="display: none;">
        <div @click.outside="open = false"
             x-transition:enter="transition ease-out duration-150"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-2xl">
            <div class="flex items-start gap-4">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-rose-50 text-rose-600 ring-1 ring-rose-200">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-base font-bold text-navy-900" x-text="title"></h3>
                    <p class="mt-1 text-sm text-slate-500" x-text="message"></p>
                </div>
            </div>

            <div class="mt-6 flex items-center justify-end gap-2.5">
                <button type="button" @click="open = false" class="btn-secondary py-2 px-4 text-xs">
                    Annuler
                </button>
                <button type="button" @click="confirm()" class="btn-danger py-2 px-4 text-xs">
                    Confirmer la suppression
                </button>
            </div>
        </div>
    </div>
</body>
</html>
