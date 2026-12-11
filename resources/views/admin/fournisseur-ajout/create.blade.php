<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <a href="{{ route('fournisseurs.index') }}" class="hover:text-blue-700">Fournisseurs</a>
            <span class="text-slate-300">/</span>
            <span class="text-slate-500 font-medium">Ajouter</span>
        </div>
    </x-slot>

    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-navy-900">Ajouter un Fournisseur</h1>
            <p class="mt-1 text-sm text-slate-500">Enregistrez un nouveau fournisseur dans le référentiel institutionnel.</p>
        </div>

        <a href="{{ route('fournisseurs.index') }}" class="btn-secondary">
            ← Retour
        </a>
    </div>

    <div class="max-w-4xl">
        <div class="card-enterprise p-6 sm:p-8">
            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
                    <ul class="list-disc pl-5 space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('fournisseurs.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <div class="border-b border-slate-100 pb-4">
                    <h2 class="text-base font-bold text-navy-900">Informations générales</h2>
                    <p class="text-xs text-slate-500">Coordonnées principales du fournisseur</p>
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label for="nom" class="label-enterprise">Nom du fournisseur *</label>
                        <input id="nom" type="text" name="nom" value="{{ old('nom') }}" required placeholder="Raison sociale ou nom" class="input-enterprise">
                    </div>

                    <div>
                        <label for="email" class="label-enterprise">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="contact@entreprise.ma" class="input-enterprise">
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label for="telephone" class="label-enterprise">Téléphone</label>
                        <input id="telephone" type="text" name="telephone" value="{{ old('telephone') }}" placeholder="+212 6..." class="input-enterprise">
                    </div>

                    <div>
                        <label for="adresse" class="label-enterprise">Adresse</label>
                        <input id="adresse" type="text" name="adresse" value="{{ old('adresse') }}" placeholder="Adresse complète" class="input-enterprise">
                    </div>
                </div>

                <div class="rounded-xl border border-navy-100 bg-navy-50/70 p-4 text-xs text-navy-800">
                    Vérifiez l'exactitude des coordonnées avant de valider l'enregistrement du fournisseur.
                </div>

                <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-6">
                    <a href="{{ route('fournisseurs.index') }}" class="btn-secondary">
                        Annuler
                    </a>
                    <button type="submit" class="btn-navy">
                        Ajouter le fournisseur
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
