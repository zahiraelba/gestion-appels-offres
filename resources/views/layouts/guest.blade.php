<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SIGAO — Portail des Appels d\'Offres Publics') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans bg-slate-50 text-slate-900 antialiased">
    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-12">

        <!-- Institutional Navy Left Panel -->
        <div class="hidden lg:flex lg:col-span-5 xl:col-span-5 flex-col justify-between bg-gradient-to-br from-navy-950 via-navy-900 to-navy-800 p-10 text-white relative overflow-hidden">
            <div class="absolute -right-24 -top-24 h-80 w-80 rounded-full bg-blue-500/10 blur-3xl"></div>
            <div class="absolute -left-16 bottom-12 h-72 w-72 rounded-full bg-blue-400/10 blur-3xl"></div>

            <div class="relative z-10">
                <a href="/" class="inline-flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-white/10 ring-1 ring-white/20">
                        <x-application-logo class="h-7 w-7 text-white" />
                    </div>
                    <div>
                        <span class="block text-base font-bold tracking-wide text-white">SIGAO Public</span>
                        <span class="block text-xs text-navy-200">Portail Institutionnel</span>
                    </div>
                </a>
            </div>

            <div class="relative z-10 space-y-6 my-auto py-12">
                <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3.5 py-1 text-xs font-semibold text-blue-200 ring-1 ring-white/15">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                    Plateforme Sécurisée des Marchés Publics
                </span>

                <h1 class="text-3xl xl:text-4xl font-extrabold leading-tight tracking-tight text-white">
                    Gestion des Appels d'Offres Publics
                </h1>

                <p class="text-sm leading-relaxed text-navy-200 max-w-md">
                    Centralisez la publication des marchés, le suivi des soumissions fournisseurs, la programmation des commissions et l'attribution transparente des résultats.
                </p>

                <div class="grid grid-cols-1 gap-3 pt-4 max-w-md">
                    <div class="flex items-start gap-3 rounded-xl bg-white/5 p-3.5 ring-1 ring-white/10">
                        <svg class="h-5 w-5 shrink-0 text-blue-300 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                        <div>
                            <p class="text-xs font-semibold text-white">Conformité & Traçabilité</p>
                            <p class="text-xs text-navy-200">Vérification des dossiers administratifs et PV de commissions.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3 rounded-xl bg-white/5 p-3.5 ring-1 ring-white/10">
                        <svg class="h-5 w-5 shrink-0 text-blue-300 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <div>
                            <p class="text-xs font-semibold text-white">Portails Dédiés</p>
                            <p class="text-xs text-navy-200">Espaces distincts pour Administrateurs, Fournisseurs et Commissions.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="relative z-10 text-xs text-navy-300">
                © {{ date('Y') }} — Système de Gestion des Appels d'Offres Publics
            </div>
        </div>

        <!-- Right Form Area -->
        <div class="lg:col-span-7 xl:col-span-7 flex flex-col justify-center items-center px-6 py-10 sm:px-12 bg-slate-50">
            <div class="w-full max-w-md">
                <div class="mb-8 flex items-center justify-center gap-3 lg:hidden">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-navy-900 text-white">
                        <x-application-logo class="h-7 w-7 text-white" />
                    </div>
                    <div>
                        <span class="block text-base font-bold text-navy-900">SIGAO Public</span>
                        <span class="block text-xs text-slate-500">Appels d'Offres Publics</span>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-card">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </div>
</body>
</html>
