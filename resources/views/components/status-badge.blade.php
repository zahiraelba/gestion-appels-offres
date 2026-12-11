@props(['status' => ''])

@php
    $normalized = mb_strtolower(trim((string) $status));

    $style = match (true) {
        in_array($normalized, ['ouvert', 'accepté', 'acceptée', 'retenu', 'terminée', 'envoyée', 'déposé']) => [
            'bg' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
            'dot' => 'bg-emerald-500',
            'pulse' => $normalized === 'ouvert',
        ],
        in_array($normalized, ['en cours', 'en_cours', 'en attente']) => [
            'bg' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
            'dot' => 'bg-amber-500',
            'pulse' => true,
        ],
        in_array($normalized, ['programmée']) => [
            'bg' => 'bg-blue-50 text-blue-700 ring-blue-600/20',
            'dot' => 'bg-blue-600',
            'pulse' => true,
        ],
        in_array($normalized, ['terminé', 'refusé', 'refusée', 'écarté', 'manquant']) => [
            'bg' => 'bg-rose-50 text-rose-700 ring-rose-600/20',
            'dot' => 'bg-rose-500',
            'pulse' => false,
        ],
        in_array($normalized, ['non retenu']) => [
            'bg' => 'bg-slate-100 text-slate-700 ring-slate-500/20',
            'dot' => 'bg-slate-500',
            'pulse' => false,
        ],
        default => [
            'bg' => 'bg-slate-100 text-slate-700 ring-slate-500/20',
            'dot' => 'bg-slate-400',
            'pulse' => false,
        ],
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset whitespace-nowrap {$style['bg']}"]) }}>
    <span class="relative flex h-2 w-2">
        @if($style['pulse'])
            <span class="absolute inline-flex h-full w-full animate-ping rounded-full opacity-60 {{ $style['dot'] }}"></span>
        @endif
        <span class="relative inline-flex h-2 w-2 rounded-full {{ $style['dot'] }}"></span>
    </span>
    {{ $status ?: '—' }}
</span>
