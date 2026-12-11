<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <span>Administration</span>
            <span class="text-slate-300">/</span>
            <span class="text-blue-700 font-semibold">Documents Fournisseurs</span>
        </div>
    </x-slot>

    @php
        $totalDocs = $documents->count();
        $acceptesDocs = $documents->where('statut', 'Accepté')->count();
        $attenteDocs = $documents->where('statut', 'En attente')->count();
        $refusesDocs = $documents->where('statut', 'Refusé')->count();
    @endphp

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-navy-950 tracking-tight">Contrôle des Documents</h1>
            <p class="mt-1 text-sm text-slate-500">Examinez, vérifiez et validez les pièces administratives soumises.</p>
        </div>
    </div>

    <div class="card-enterprise overflow-hidden" x-data="{ search: '', status: '' }">
        <div class="border-b border-slate-100 bg-white p-5 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex flex-wrap items-center gap-1 rounded-xl bg-slate-100 p-1">
                <button type="button" @click="status = ''" :class="status === '' ? 'bg-white text-navy-950 shadow-2xs' : 'text-slate-600'" class="pill-tab">
                    Tous <span class="rounded-md bg-slate-200/70 px-1.5 text-[10px]">{{ $totalDocs }}</span>
                </button>
                <button type="button" @click="status = 'En attente'" :class="status === 'En attente' ? 'bg-white text-amber-700 shadow-2xs' : 'text-slate-600'" class="pill-tab">
                    En attente <span class="rounded-md bg-amber-100 px-1.5 text-[10px] text-amber-800">{{ $attenteDocs }}</span>
                </button>
                <button type="button" @click="status = 'Accepté'" :class="status === 'Accepté' ? 'bg-white text-emerald-700 shadow-2xs' : 'text-slate-600'" class="pill-tab">
                    Acceptés <span class="rounded-md bg-emerald-100 px-1.5 text-[10px] text-emerald-800">{{ $acceptesDocs }}</span>
                </button>
                <button type="button" @click="status = 'Refusé'" :class="status === 'Refusé' ? 'bg-white text-rose-700 shadow-2xs' : 'text-slate-600'" class="pill-tab">
                    Refusés <span class="rounded-md bg-rose-100 px-1.5 text-[10px] text-rose-800">{{ $refusesDocs }}</span>
                </button>
            </div>

            <div class="relative w-full lg:w-80">
                <svg class="pointer-events-none absolute left-3.5 top-3 h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <input type="text" x-model="search" placeholder="Rechercher fournisseur, type ou fichier..." class="input-enterprise pl-10">
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50/80 border-b border-slate-200/80">
                    <tr>
                        <th class="table-enterprise-th">Fournisseur</th>
                        <th class="table-enterprise-th">Document</th>
                        <th class="table-enterprise-th">Fichier</th>
                        <th class="table-enterprise-th text-center">Statut</th>
                        <th class="table-enterprise-th text-center">Aperçu</th>
                        <th class="table-enterprise-th text-right">Validation</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($documents as $doc)
                        <tr class="transition hover:bg-blue-50/40"
                            x-show="(search === '' || '{{ mb_strtolower(addslashes(($doc->fournisseur->nom ?? '') . ' ' . $doc->type_document . ' ' . $doc->nom_fichier)) }}'.includes(search.toLowerCase())) && (status === '' || '{{ $doc->statut }}' === status)">
                            <td class="table-enterprise-td font-bold text-navy-950">{{ $doc->fournisseur->nom ?? '---' }}</td>
                            <td class="table-enterprise-td">
                                <span class="rounded-lg bg-navy-50 px-2.5 py-1 font-mono text-xs font-semibold text-navy-800">{{ $doc->type_document }}</span>
                            </td>
                            <td class="table-enterprise-td text-slate-600 max-w-xs truncate">{{ $doc->nom_fichier }}</td>
                            <td class="table-enterprise-td text-center"><x-status-badge :status="$doc->statut" /></td>
                            <td class="table-enterprise-td text-center">
                                <a href="{{ Storage::url($doc->chemin_fichier) }}" target="_blank"
                                   class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-navy-800 transition hover:border-blue-300 hover:text-blue-700">
                                    Voir
                                </a>
                            </td>
                            <td class="table-enterprise-td">
                                <div class="flex items-center justify-end gap-2">
                                    <form action="{{ route('admin.documents.accepter', $doc->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="inline-flex items-center rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-emerald-700">
                                            Accepter
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.documents.refuser', $doc->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="inline-flex items-center rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700 transition hover:bg-rose-100">
                                            Refuser
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-sm text-slate-500">Aucun document disponible.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
