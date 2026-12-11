@php
    $user = Auth::user();
    $role = $user?->role ?? 'invite';

    $roleLabel = match ($role) {
        'admin' => 'Administration',
        'fournisseur' => 'Espace Fournisseur',
        'membre_commission' => 'Membre Commission',
        default => 'Espace Invité',
    };

    $initials = collect(explode(' ', trim($user?->name ?? 'U')))
        ->filter()
        ->take(2)
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('');
@endphp

<!-- Mobile Backdrop -->
<div x-show="sidebarOpen"
     x-transition:enter="transition-opacity ease-linear duration-200"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition-opacity ease-linear duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     @click="sidebarOpen = false"
     class="fixed inset-0 z-40 bg-navy-950/70 backdrop-blur-sm lg:hidden"
     style="display: none;"></div>

<!-- Sidebar -->
<aside :class="[
           sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0',
           sidebarCollapsed ? 'lg:w-20' : 'lg:w-72'
       ]"
       class="fixed inset-y-0 left-0 z-50 flex w-72 flex-col bg-gradient-to-b from-navy-950 via-navy-900 to-navy-950 text-slate-200 border-r border-white/10 shadow-2xl transition-all duration-300 ease-out">

    <!-- Subtle Ambient Glow -->
    <div class="pointer-events-none absolute -top-24 -left-24 h-56 w-56 rounded-full bg-blue-600/15 blur-3xl"></div>

    <!-- Brand Header -->
    <div class="relative flex h-16 shrink-0 items-center justify-between border-b border-white/10 px-4">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 overflow-hidden">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-blue-500 to-blue-700 text-white shadow-glow ring-1 ring-white/20">
                <x-application-logo class="h-6 w-6 text-white" />
            </div>
            <div x-show="!sidebarCollapsed" x-transition.opacity class="min-w-0">
                <div class="flex items-center gap-1.5">
                    <span class="text-sm font-extrabold tracking-tight text-white">SIGAO</span>
                    <span class="rounded-md bg-blue-500/20 px-1.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-blue-300 ring-1 ring-blue-400/20">PRO</span>
                </div>
                <span class="block truncate text-[11px] font-medium text-slate-400">Marchés & Appels d'Offres</span>
            </div>
        </a>

        <!-- Desktop Collapse Toggle -->
        <button type="button"
                @click="toggleCollapse()"
                class="hidden lg:inline-flex h-7 w-7 items-center justify-center rounded-lg border border-white/10 bg-white/5 text-slate-400 transition hover:bg-white/10 hover:text-white"
                :title="sidebarCollapsed ? 'Déplier le menu' : 'Réduire le menu'">
            <svg class="h-4 w-4 transition-transform duration-300" :class="sidebarCollapsed ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11 19l-7-7 7-7m8 14l-7-7 7-7" />
            </svg>
        </button>

        <!-- Mobile Close -->
        <button type="button"
                @click="sidebarOpen = false"
                class="rounded-lg p-1.5 text-slate-400 hover:bg-white/10 hover:text-white lg:hidden">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <!-- Role Status Card -->
    <div x-show="!sidebarCollapsed" x-transition.opacity class="px-4 pt-4 pb-1">
        <div class="flex items-center justify-between rounded-xl bg-white/[0.04] px-3.5 py-2.5 ring-1 ring-white/10">
            <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Espace</span>
            <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-500/15 px-2.5 py-0.5 text-[11px] font-semibold text-blue-200 ring-1 ring-blue-400/20">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                {{ $roleLabel }}
            </span>
        </div>
    </div>

    <!-- Navigation Links -->
    <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4">
        <p x-show="!sidebarCollapsed" class="px-3 pb-1.5 text-[10px] font-bold uppercase tracking-widest text-slate-500">
            Navigation
        </p>

        @if($role === 'admin')
            <a href="{{ route('dashboard') }}" title="Tableau de bord"
               class="group relative flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-all duration-150 {{ request()->routeIs('dashboard') ? 'bg-gradient-to-r from-blue-600 to-blue-700 text-white shadow-glow ring-1 ring-white/15' : 'text-slate-300 hover:bg-white/[0.07] hover:text-white' }}">
                <svg class="h-5 w-5 shrink-0 {{ request()->routeIs('dashboard') ? 'text-white' : 'text-slate-400 group-hover:text-blue-300' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z" />
                </svg>
                <span x-show="!sidebarCollapsed" class="truncate">Tableau de bord</span>
            </a>

            <a href="{{ route('appels_offres.index') }}" title="Appels d'Offres"
               class="group relative flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-all duration-150 {{ request()->routeIs('appels_offres.*') ? 'bg-gradient-to-r from-blue-600 to-blue-700 text-white shadow-glow ring-1 ring-white/15' : 'text-slate-300 hover:bg-white/[0.07] hover:text-white' }}">
                <svg class="h-5 w-5 shrink-0 {{ request()->routeIs('appels_offres.*') ? 'text-white' : 'text-slate-400 group-hover:text-blue-300' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span x-show="!sidebarCollapsed" class="truncate">Appels d'Offres</span>
            </a>

            <a href="{{ route('fournisseurs.index') }}" title="Fournisseurs"
               class="group relative flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-all duration-150 {{ request()->routeIs('fournisseurs.*') ? 'bg-gradient-to-r from-blue-600 to-blue-700 text-white shadow-glow ring-1 ring-white/15' : 'text-slate-300 hover:bg-white/[0.07] hover:text-white' }}">
                <svg class="h-5 w-5 shrink-0 {{ request()->routeIs('fournisseurs.*') ? 'text-white' : 'text-slate-400 group-hover:text-blue-300' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
                <span x-show="!sidebarCollapsed" class="truncate">Fournisseurs</span>
            </a>

            <a href="{{ route('invitations.index') }}" title="Invitations"
               class="group relative flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-all duration-150 {{ request()->routeIs('invitations.*') ? 'bg-gradient-to-r from-blue-600 to-blue-700 text-white shadow-glow ring-1 ring-white/15' : 'text-slate-300 hover:bg-white/[0.07] hover:text-white' }}">
                <svg class="h-5 w-5 shrink-0 {{ request()->routeIs('invitations.*') ? 'text-white' : 'text-slate-400 group-hover:text-blue-300' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
                <span x-show="!sidebarCollapsed" class="truncate">Invitations</span>
            </a>

            <p x-show="!sidebarCollapsed" class="px-3 pt-5 pb-1.5 text-[10px] font-bold uppercase tracking-widest text-slate-500">
                Commissions & Audit
            </p>

            <a href="{{ route('admin.commissions.index') }}" title="Commissions"
               class="group relative flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-all duration-150 {{ request()->routeIs('admin.commissions.*') ? 'bg-gradient-to-r from-blue-600 to-blue-700 text-white shadow-glow ring-1 ring-white/15' : 'text-slate-300 hover:bg-white/[0.07] hover:text-white' }}">
                <svg class="h-5 w-5 shrink-0 {{ request()->routeIs('admin.commissions.*') ? 'text-white' : 'text-slate-400 group-hover:text-blue-300' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <span x-show="!sidebarCollapsed" class="truncate">Commissions</span>
            </a>

            <a href="{{ route('resultats-commissions.index') }}" title="Résultats Commissions"
               class="group relative flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-all duration-150 {{ request()->routeIs('resultats-commissions.*') ? 'bg-gradient-to-r from-blue-600 to-blue-700 text-white shadow-glow ring-1 ring-white/15' : 'text-slate-300 hover:bg-white/[0.07] hover:text-white' }}">
                <svg class="h-5 w-5 shrink-0 {{ request()->routeIs('resultats-commissions.*') ? 'text-white' : 'text-slate-400 group-hover:text-blue-300' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                </svg>
                <span x-show="!sidebarCollapsed" class="truncate">Résultats Commissions</span>
            </a>

            <a href="{{ route('admin.documents.index') }}" title="Documents Fournisseurs"
               class="group relative flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-all duration-150 {{ request()->routeIs('admin.documents.*') ? 'bg-gradient-to-r from-blue-600 to-blue-700 text-white shadow-glow ring-1 ring-white/15' : 'text-slate-300 hover:bg-white/[0.07] hover:text-white' }}">
                <svg class="h-5 w-5 shrink-0 {{ request()->routeIs('admin.documents.*') ? 'text-white' : 'text-slate-400 group-hover:text-blue-300' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 19a2 2 0 01-2-2V7a2 2 0 012-2h4l2 2h4a2 2 0 012 2v1M5 19h14a2 2 0 002-2v-5a2 2 0 00-2-2H9a2 2 0 00-2 2v5a2 2 0 01-2 2z" />
                </svg>
                <span x-show="!sidebarCollapsed" class="truncate">Documents Fournisseurs</span>
            </a>

            <a href="{{ route('admin.rapports.index') }}" title="Rapports & Statistiques"
               class="group relative flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-all duration-150 {{ request()->routeIs('admin.rapports.*') ? 'bg-gradient-to-r from-blue-600 to-blue-700 text-white shadow-glow ring-1 ring-white/15' : 'text-slate-300 hover:bg-white/[0.07] hover:text-white' }}">
                <svg class="h-5 w-5 shrink-0 {{ request()->routeIs('admin.rapports.*') ? 'text-white' : 'text-slate-400 group-hover:text-blue-300' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
                <span x-show="!sidebarCollapsed" class="truncate">Rapports & Analyses</span>
            </a>

        @elseif($role === 'fournisseur')
            <a href="{{ route('fournisseur.dashboard') }}" title="Tableau de bord"
               class="group relative flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-all duration-150 {{ request()->routeIs('dashboard', 'fournisseur.dashboard') ? 'bg-gradient-to-r from-blue-600 to-blue-700 text-white shadow-glow ring-1 ring-white/15' : 'text-slate-300 hover:bg-white/[0.07] hover:text-white' }}">
                <svg class="h-5 w-5 shrink-0 {{ request()->routeIs('dashboard', 'fournisseur.dashboard') ? 'text-white' : 'text-slate-400 group-hover:text-blue-300' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z" />
                </svg>
                <span x-show="!sidebarCollapsed" class="truncate">Tableau de bord</span>
            </a>

            <a href="{{ route('appels.index') }}" title="Appels d'Offres"
               class="group relative flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-all duration-150 {{ request()->routeIs('appels.index', 'offres.create') ? 'bg-gradient-to-r from-blue-600 to-blue-700 text-white shadow-glow ring-1 ring-white/15' : 'text-slate-300 hover:bg-white/[0.07] hover:text-white' }}">
                <svg class="h-5 w-5 shrink-0 {{ request()->routeIs('appels.index', 'offres.create') ? 'text-white' : 'text-slate-400 group-hover:text-blue-300' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span x-show="!sidebarCollapsed" class="truncate">Appels d'Offres</span>
            </a>

            <a href="{{ route('mes.offres') }}" title="Mes Offres"
               class="group relative flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-all duration-150 {{ request()->routeIs('mes.offres', 'offres.edit') ? 'bg-gradient-to-r from-blue-600 to-blue-700 text-white shadow-glow ring-1 ring-white/15' : 'text-slate-300 hover:bg-white/[0.07] hover:text-white' }}">
                <svg class="h-5 w-5 shrink-0 {{ request()->routeIs('mes.offres', 'offres.edit') ? 'text-white' : 'text-slate-400 group-hover:text-blue-300' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span x-show="!sidebarCollapsed" class="truncate">Mes Offres</span>
            </a>

            <a href="{{ route('mes.invitations') }}" title="Mes Invitations"
               class="group relative flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-all duration-150 {{ request()->routeIs('mes.invitations') ? 'bg-gradient-to-r from-blue-600 to-blue-700 text-white shadow-glow ring-1 ring-white/15' : 'text-slate-300 hover:bg-white/[0.07] hover:text-white' }}">
                <svg class="h-5 w-5 shrink-0 {{ request()->routeIs('mes.invitations') ? 'text-white' : 'text-slate-400 group-hover:text-blue-300' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
                <span x-show="!sidebarCollapsed" class="truncate">Mes Invitations</span>
            </a>

            <a href="{{ route('documents.index') }}" title="Mes Documents"
               class="group relative flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-all duration-150 {{ request()->routeIs('documents.*') ? 'bg-gradient-to-r from-blue-600 to-blue-700 text-white shadow-glow ring-1 ring-white/15' : 'text-slate-300 hover:bg-white/[0.07] hover:text-white' }}">
                <svg class="h-5 w-5 shrink-0 {{ request()->routeIs('documents.*') ? 'text-white' : 'text-slate-400 group-hover:text-blue-300' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                </svg>
                <span x-show="!sidebarCollapsed" class="truncate">Coffre Documents</span>
            </a>

        @elseif($role === 'membre_commission')
            <a href="{{ route('commissions.mes') }}" title="Mes Commissions"
               class="group relative flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-all duration-150 {{ request()->routeIs('commissions.mes', 'dashboard') ? 'bg-gradient-to-r from-blue-600 to-blue-700 text-white shadow-glow ring-1 ring-white/15' : 'text-slate-300 hover:bg-white/[0.07] hover:text-white' }}">
                <svg class="h-5 w-5 shrink-0 {{ request()->routeIs('commissions.mes', 'dashboard') ? 'text-white' : 'text-slate-400 group-hover:text-blue-300' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <span x-show="!sidebarCollapsed" class="truncate">Mes Commissions</span>
            </a>

        @else
            <a href="{{ route('dashboard') }}" title="Tableau de bord"
               class="group relative flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-all duration-150 {{ request()->routeIs('dashboard') ? 'bg-gradient-to-r from-blue-600 to-blue-700 text-white shadow-glow ring-1 ring-white/15' : 'text-slate-300 hover:bg-white/[0.07] hover:text-white' }}">
                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z" />
                </svg>
                <span x-show="!sidebarCollapsed" class="truncate">Tableau de bord</span>
            </a>

            <a href="{{ route('appels.index') }}" title="Appels d'Offres"
               class="group relative flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-all duration-150 {{ request()->routeIs('appels.index') ? 'bg-gradient-to-r from-blue-600 to-blue-700 text-white shadow-glow ring-1 ring-white/15' : 'text-slate-300 hover:bg-white/[0.07] hover:text-white' }}">
                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span x-show="!sidebarCollapsed" class="truncate">Appels d'Offres</span>
            </a>
        @endif

        <p x-show="!sidebarCollapsed" class="px-3 pt-5 pb-1.5 text-[10px] font-bold uppercase tracking-widest text-slate-500">
            Paramètres
        </p>

        <a href="{{ route('profile.edit') }}" title="Mon Profil"
           class="group relative flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-all duration-150 {{ request()->routeIs('profile.edit') ? 'bg-gradient-to-r from-blue-600 to-blue-700 text-white shadow-glow ring-1 ring-white/15' : 'text-slate-300 hover:bg-white/[0.07] hover:text-white' }}">
            <svg class="h-5 w-5 shrink-0 {{ request()->routeIs('profile.edit') ? 'text-white' : 'text-slate-400 group-hover:text-blue-300' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
            <span x-show="!sidebarCollapsed" class="truncate">Mon Profil</span>
        </a>
    </nav>

    <!-- User Profile Dock -->
    @auth
        <div class="border-t border-white/10 p-3">
            <div class="flex items-center gap-3 rounded-xl bg-white/[0.04] p-2.5 ring-1 ring-white/10">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-blue-500 to-blue-700 text-xs font-bold text-white shadow">
                    {{ $initials ?: 'U' }}
                </div>
                <div x-show="!sidebarCollapsed" class="min-w-0 flex-1">
                    <p class="truncate text-xs font-bold text-white">{{ $user->name }}</p>
                    <p class="truncate text-[11px] text-slate-400">{{ $user->email }}</p>
                </div>
                <form x-show="!sidebarCollapsed" method="POST" action="{{ route('logout') }}" title="Déconnexion">
                    @csrf
                    <button type="submit"
                            class="rounded-lg p-1.5 text-slate-400 transition hover:bg-rose-500/20 hover:text-rose-300"
                            aria-label="Déconnexion">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    @endauth
</aside>
