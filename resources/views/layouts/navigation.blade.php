@php
    $user = Auth::user();
    $role = $user?->role ?? 'invite';

    $roleBadge = match ($role) {
        'admin' => 'Administrateur',
        'fournisseur' => 'Fournisseur',
        'membre_commission' => 'Membre Commission',
        default => 'Invité',
    };

    $initials = collect(explode(' ', trim($user?->name ?? 'U')))
        ->filter()
        ->take(2)
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('');
@endphp

<header class="sticky top-0 z-30 flex h-16 shrink-0 items-center justify-between border-b border-slate-200/80 bg-white/85 px-4 backdrop-blur-md sm:px-6 lg:px-8">
    <div class="flex items-center gap-3 min-w-0">
        <!-- Mobile Sidebar Trigger -->
        <button type="button"
                @click="sidebarOpen = true"
                class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white p-2 text-slate-600 shadow-sm transition hover:bg-slate-50 hover:text-navy-900 lg:hidden"
                aria-label="Ouvrir le menu">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>

        <!-- Breadcrumb -->
        <div class="flex items-center gap-2.5 truncate">
            <span class="hidden h-2 w-2 rounded-full bg-blue-600 sm:inline-block"></span>
            @isset($header)
                <div class="text-sm font-semibold text-navy-900 truncate">
                    {{ $header }}
                </div>
            @else
                <span class="text-sm font-semibold text-navy-900 truncate">
                    SIGAO — Appels d'Offres Publics
                </span>
            @endisset
        </div>
    </div>

    <!-- Center/Right Controls -->
    <div class="flex items-center gap-2.5 sm:gap-3">
        <!-- Command Palette Trigger (Ctrl+K) -->
        @auth
            <button type="button"
                    @click="$dispatch('open-command-palette')"
                    class="hidden md:flex items-center gap-3 rounded-xl border border-slate-200/90 bg-slate-50/80 px-3 py-1.5 text-xs text-slate-500 transition hover:border-blue-300 hover:bg-white hover:text-navy-900">
                <svg class="h-3.5 w-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <span>Navigation rapide...</span>
                <kbd class="rounded-md border border-slate-200 bg-white px-1.5 py-0.5 font-mono text-[10px] font-semibold text-slate-500 shadow-2xs">Ctrl K</kbd>
            </button>
        @endauth

        <div class="hidden items-center gap-2 rounded-xl border border-slate-200/80 bg-white px-3 py-1.5 text-xs font-medium text-slate-600 xl:flex">
            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
            <span class="font-mono text-[11px]">{{ now()->format('d/m/Y') }}</span>
        </div>

        @auth
            <x-dropdown align="right" width="56">
                <x-slot name="trigger">
                    <button type="button"
                            class="flex items-center gap-2.5 rounded-xl border border-slate-200/90 bg-white px-2.5 py-1.5 text-left shadow-sm transition hover:border-blue-200 hover:bg-slate-50 focus:outline-none">
                        <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-to-br from-navy-800 to-blue-700 text-xs font-bold text-white">
                            {{ $initials ?: 'U' }}
                        </div>
                        <div class="hidden sm:block">
                            <p class="text-xs font-bold text-navy-900 leading-tight">{{ $user->name }}</p>
                            <p class="text-[11px] font-medium text-slate-500 leading-tight">{{ $roleBadge }}</p>
                        </div>
                        <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                </x-slot>

                <x-slot name="content">
                    <div class="border-b border-slate-100 px-4 py-2.5">
                        <p class="text-xs font-bold text-navy-900">{{ $user->name }}</p>
                        <p class="truncate text-[11px] text-slate-500">{{ $user->email }}</p>
                    </div>

                    <x-dropdown-link :href="route('dashboard')">
                        Tableau de bord
                    </x-dropdown-link>

                    <x-dropdown-link :href="route('profile.edit')">
                        Mon Profil
                    </x-dropdown-link>

                    <div class="border-t border-slate-100">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                             class="text-rose-600 hover:bg-rose-50 hover:text-rose-700"
                                             onclick="event.preventDefault(); this.closest('form').submit();">
                                Déconnexion
                            </x-dropdown-link>
                        </form>
                    </div>
                </x-slot>
            </x-dropdown>
        @endauth
    </div>
</header>
