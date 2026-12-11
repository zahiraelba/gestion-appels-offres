<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <span>Espace Fournisseur</span>
            <span class="text-slate-300">/</span>
            <span class="text-blue-700 font-semibold">Mes Invitations</span>
        </div>
    </x-slot>

    @php
        $totalInv = $invitations->count();
        $attenteInv = $invitations->filter(fn ($i) => ($i->statut ?? 'En attente') === 'En attente')->count();
        $accepteeInv = $invitations->where('statut', 'Acceptée')->count();
        $refuseeInv = $invitations->where('statut', 'Refusée')->count();
    @endphp

    <div class="mb-6">
        <h1 class="text-2xl font-extrabold text-navy-950 tracking-tight">Mes Invitations</h1>
        <p class="mt-1 text-sm text-slate-500">Consultez les invitations reçues et confirmez votre participation aux consultations.</p>
    </div>

    <div class="card-enterprise overflow-hidden" x-data="{ search: '', status: '' }">
        <div class="border-b border-slate-100 bg-white p-5 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex flex-wrap items-center gap-1 rounded-xl bg-slate-100 p-1">
                <button type="button" @click="status = ''" :class="status === '' ? 'bg-white text-navy-950 shadow-2xs' : 'text-slate-600'" class="pill-tab">Toutes ({{ $totalInv }})</button>
                <button type="button" @click="status = 'En attente'" :class="status === 'En attente' ? 'bg-white text-amber-700 shadow-2xs' : 'text-slate-600'" class="pill-tab">En attente ({{ $attenteInv }})</button>
                <button type="button" @click="status = 'Acceptée'" :class="status === 'Acceptée' ? 'bg-white text-emerald-700 shadow-2xs' : 'text-slate-600'" class="pill-tab">Acceptées ({{ $accepteeInv }})</button>
                <button type="button" @click="status = 'Refusée'" :class="status === 'Refusée' ? 'bg-white text-rose-700 shadow-2xs' : 'text-slate-600'" class="pill-tab">Refusées ({{ $refuseeInv }})</button>
            </div>

            <div class="relative w-full lg:w-80">
                <svg class="pointer-events-none absolute left-3.5 top-3 h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <input type="text" x-model="search" placeholder="Rechercher objet ou message..." class="input-enterprise pl-10">
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50/80 border-b border-slate-200/80">
                    <tr>
                        <th class="table-enterprise-th">ID</th>
                        <th class="table-enterprise-th">Objet</th>
                        <th class="table-enterprise-th">Date</th>
                        <th class="table-enterprise-th">Statut</th>
                        <th class="table-enterprise-th text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($invitations as $invitation)
                        @php $invStatus = $invitation->statut ?? 'En attente'; @endphp
                        <tr class="transition hover:bg-blue-50/40"
                            x-show="(search === '' || '{{ mb_strtolower(addslashes(($invitation->objet ?? '') . ' ' . ($invitation->message ?? ''))) }}'.includes(search.toLowerCase())) && (status === '' || '{{ $invStatus }}' === status)">
                            <td class="table-enterprise-td font-mono text-xs font-semibold text-slate-500">#{{ $invitation->id }}</td>
                            <td class="table-enterprise-td">
                                <p class="font-bold text-navy-950">{{ $invitation->objet ?? 'Invitation fournisseur' }}</p>
                                @if($invitation->message)
                                    <p class="text-xs text-slate-500 mt-0.5 line-clamp-1">{{ $invitation->message }}</p>
                                @endif
                            </td>
                            <td class="table-enterprise-td font-mono text-xs whitespace-nowrap text-slate-600">{{ $invitation->created_at->format('d/m/Y') }}</td>
                            <td class="table-enterprise-td"><x-status-badge :status="$invStatus" /></td>
                            <td class="table-enterprise-td">
                                <div class="flex items-center justify-end gap-2">
                                    <form action="{{ route('invitations.accepter', $invitation->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="inline-flex items-center rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-emerald-700">
                                            Accepter
                                        </button>
                                    </form>
                                    <form action="{{ route('invitations.refuser', $invitation->id) }}" method="POST">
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
                            <td colspan="5" class="px-6 py-12 text-center text-sm text-slate-500">Aucune invitation disponible.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
