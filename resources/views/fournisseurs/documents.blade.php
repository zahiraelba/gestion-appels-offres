<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <span>Espace Fournisseur</span>
            <span class="text-slate-300">/</span>
            <span class="text-blue-700 font-semibold">Coffre Documents</span>
        </div>
    </x-slot>

    @php
        $documents = [
            ['code' => 'RC', 'nom' => 'Registre de Commerce', 'desc' => 'Extrait officiel du registre de commerce'],
            ['code' => 'ICE', 'nom' => 'ICE', 'desc' => 'Identifiant Commun de l\'Entreprise'],
            ['code' => 'IF', 'nom' => 'Identifiant Fiscal', 'desc' => 'Attestation d\'identification fiscale'],
            ['code' => 'CNSS', 'nom' => 'Attestation CNSS', 'desc' => 'Attestation de régularité CNSS'],
            ['code' => 'ATTESTATION_FISCALE', 'nom' => 'Attestation Fiscale', 'desc' => 'Attestation de situation fiscale régulière'],
            ['code' => 'RIB', 'nom' => 'RIB Bancaire', 'desc' => 'Relevé d\'Identité Bancaire cacheté'],
        ];
        $progress = $requis > 0 ? min(100, (int) round(($déposés / $requis) * 100)) : 0;
        $circumference = 2 * 3.14159 * 26;
        $dashOffset = $circumference - ($progress / 100) * $circumference;
    @endphp

    <!-- Vault Banner with Circular Completion Gauge -->
    <div class="mb-8 rounded-3xl bg-gradient-to-br from-navy-950 via-navy-900 to-navy-800 p-6 sm:p-8 text-white shadow-card-hover relative overflow-hidden">
        <div class="pointer-events-none absolute inset-0 bg-grid-navy opacity-70"></div>
        <div class="relative z-10 flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
            <div>
                <div class="mb-2 inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-blue-200 ring-1 ring-white/15">
                    Coffre Numérique Sécurisé
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Dossier Administratif Réglementaire</h1>
                <p class="mt-1.5 text-sm text-slate-300 max-w-xl">
                    Déposez vos 6 pièces justificatives (PDF, Word, Excel ou Image, max 10 Mo) pour valider votre éligibilité aux marchés publics.
                </p>
            </div>

            <div class="flex items-center gap-4 rounded-2xl bg-white/10 px-5 py-3.5 ring-1 ring-white/15 backdrop-blur-md">
                <div class="relative h-16 w-16 shrink-0">
                    <svg class="h-16 w-16 -rotate-90" viewBox="0 0 64 64">
                        <circle cx="32" cy="32" r="26" stroke="rgba(255,255,255,0.15)" stroke-width="6" fill="none" />
                        <circle cx="32" cy="32" r="26" stroke="#34D399" stroke-width="6" fill="none"
                                stroke-linecap="round"
                                stroke-dasharray="{{ $circumference }}"
                                stroke-dashoffset="{{ $dashOffset }}" />
                    </svg>
                    <span class="absolute inset-0 flex items-center justify-center font-mono text-xs font-extrabold text-white">
                        {{ $progress }}%
                    </span>
                </div>
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-blue-200">Complétude</p>
                    <p class="text-lg font-extrabold text-white">{{ $déposés }} / {{ $requis }} pièces</p>
                    <p class="text-xs text-slate-300">{{ max(0, $manquants) }} manquante(s)</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Row -->
    <div class="grid grid-cols-1 gap-5 md:grid-cols-3 mb-8">
        <div class="card-interactive p-5 border-t-4 border-t-navy-800">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Documents Requis</p>
            <p class="mt-2 text-3xl font-extrabold text-navy-950 tabular-nums">{{ $requis }}</p>
        </div>
        <div class="card-interactive p-5 border-t-4 border-t-emerald-500">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Déposés</p>
            <p class="mt-2 text-3xl font-extrabold text-emerald-700 tabular-nums">{{ $déposés }}</p>
        </div>
        <div class="card-interactive p-5 border-t-4 border-t-rose-500">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Manquants</p>
            <p class="mt-2 text-3xl font-extrabold text-rose-700 tabular-nums">{{ max(0, $manquants) }}</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
            <ul class="list-disc pl-5 space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Interactive Document Vault Cards -->
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
        @foreach($documents as $doc)
            @php $uploaded = $documentsDb[$doc['code']] ?? null; @endphp

            <div class="card-interactive p-6 flex flex-col justify-between" x-data="{ fileName: '' }">
                <div>
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <span class="inline-block rounded-md bg-navy-50 px-2 py-0.5 font-mono text-[11px] font-bold text-navy-800 mb-2">
                                {{ $doc['code'] }}
                            </span>
                            <h2 class="text-base font-bold text-navy-950">{{ $doc['nom'] }}</h2>
                            <p class="mt-0.5 text-xs text-slate-500">{{ $doc['desc'] }}</p>
                        </div>

                        @if($uploaded)
                            <x-status-badge :status="$uploaded->statut ?? 'Déposé'" />
                        @else
                            <x-status-badge status="Manquant" />
                        @endif
                    </div>

                    @if($uploaded)
                        <div class="mt-4 flex items-center gap-2 rounded-xl border border-emerald-200/80 bg-emerald-50/50 px-3 py-2 text-xs text-emerald-900">
                            <svg class="h-4 w-4 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span class="truncate font-semibold">{{ $uploaded->nom_fichier }}</span>
                        </div>
                    @endif
                </div>

                <div class="mt-5 pt-4 border-t border-slate-100">
                    <form method="POST" action="{{ route('documents.store') }}" enctype="multipart/form-data" class="space-y-3">
                        @csrf
                        <input type="hidden" name="type_document" value="{{ $doc['code'] }}">

                        <label class="flex flex-col items-center justify-center rounded-xl border-2 border-dashed border-slate-200 bg-slate-50/70 px-4 py-4 text-center cursor-pointer transition hover:border-blue-400 hover:bg-blue-50/40">
                            <svg class="h-6 w-6 text-blue-600 mb-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                            </svg>
                            <span class="text-xs font-semibold text-navy-900" x-text="fileName ? fileName : 'Choisir un fichier à téléverser'"></span>
                            <span class="mt-0.5 text-[11px] text-slate-400">PDF, DOCX, XLSX, PNG, JPG</span>
                            <input type="file"
                                   name="document"
                                   required
                                   class="hidden"
                                   @change="fileName = $event.target.files[0] ? $event.target.files[0].name : ''">
                        </label>

                        <button type="submit" class="btn-primary w-full py-2 text-xs">
                            {{ $uploaded ? 'Mettre à jour le document' : 'Téléverser le document' }}
                        </button>
                    </form>

                    <div class="grid grid-cols-2 gap-2 mt-3">
                        @if($uploaded && $uploaded->chemin_fichier)
                            <a href="{{ Storage::url($uploaded->chemin_fichier) }}" target="_blank" class="btn-secondary py-1.5 text-xs">Voir</a>
                            <a href="{{ Storage::url($uploaded->chemin_fichier) }}" download="{{ $uploaded->nom_fichier }}" class="btn-secondary py-1.5 text-xs">Télécharger</a>
                        @else
                            <button disabled class="btn-secondary py-1.5 text-xs opacity-45 cursor-not-allowed">Voir</button>
                            <button disabled class="btn-secondary py-1.5 text-xs opacity-45 cursor-not-allowed">Télécharger</button>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</x-app-layout>
