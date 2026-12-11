<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <span>Administration</span>
            <span class="text-slate-300">/</span>
            <span class="text-blue-700 font-semibold">Fournisseurs</span>
        </div>
    </x-slot>

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-navy-950 tracking-tight">Annuaire des Fournisseurs</h1>
            <p class="mt-1 text-sm text-slate-500">Gérez les prestataires agréés et leurs coordonnées administratives.</p>
        </div>

        <a href="{{ route('fournisseurs.create') }}" class="btn-primary">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            Ajouter un Fournisseur
        </a>
    </div>

    <div class="card-enterprise overflow-hidden" x-data="{ search: '' }">
        <div class="border-b border-slate-100 bg-white p-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="relative flex-1 max-w-md">
                <svg class="pointer-events-none absolute left-3.5 top-3 h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <input type="text"
                       x-model="search"
                       placeholder="Rechercher par nom, email, téléphone ou adresse..."
                       class="input-enterprise pl-10">
            </div>

            <span class="inline-flex items-center rounded-xl bg-navy-50 px-3 py-2 text-xs font-bold text-navy-800">
                {{ $fournisseurs->count() }} fournisseur(s)
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50/80 border-b border-slate-200/80">
                    <tr>
                        <th class="table-enterprise-th">ID</th>
                        <th class="table-enterprise-th">Fournisseur</th>
                        <th class="table-enterprise-th">Email</th>
                        <th class="table-enterprise-th">Téléphone</th>
                        <th class="table-enterprise-th">Adresse</th>
                        <th class="table-enterprise-th text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($fournisseurs as $fournisseur)
                        @php
                            $fInitials = collect(explode(' ', trim($fournisseur->nom ?? 'F')))
                                ->filter()->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('');
                        @endphp
                        <tr class="transition hover:bg-blue-50/40"
                            x-show="search === '' || '{{ mb_strtolower(addslashes($fournisseur->nom . ' ' . $fournisseur->email . ' ' . $fournisseur->telephone . ' ' . $fournisseur->adresse)) }}'.includes(search.toLowerCase())">
                            <td class="table-enterprise-td font-mono text-xs font-semibold text-slate-500">
                                #{{ $fournisseur->id }}
                            </td>
                            <td class="table-enterprise-td">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-navy-900 text-xs font-bold text-white">
                                        {{ $fInitials ?: 'F' }}
                                    </div>
                                    <span class="font-bold text-navy-950">{{ $fournisseur->nom }}</span>
                                </div>
                            </td>
                            <td class="table-enterprise-td text-slate-600">
                                {{ $fournisseur->email ?: '—' }}
                            </td>
                            <td class="table-enterprise-td font-mono text-xs text-slate-600">
                                {{ $fournisseur->telephone ?: '—' }}
                            </td>
                            <td class="table-enterprise-td text-slate-600 max-w-xs truncate">
                                {{ $fournisseur->adresse ?: '—' }}
                            </td>
                            <td class="table-enterprise-td">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('fournisseurs.edit', $fournisseur->id) }}"
                                       class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-navy-800 transition hover:bg-slate-50">
                                        Modifier
                                    </a>

                                    <form action="{{ route('fournisseurs.destroy', $fournisseur->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button"
                                                onclick="window.confirmActionForm(this.closest('form'), 'Supprimer ce fournisseur ?', 'Voulez-vous vraiment supprimer {{ addslashes($fournisseur->nom) }} ?')"
                                                class="inline-flex items-center rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700 transition hover:bg-rose-100">
                                            Supprimer
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-sm text-slate-500">
                                Aucun fournisseur disponible.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
