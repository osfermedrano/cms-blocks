{{-- Editor de stats_grid. Requiere en el formulario Livewire: $content, addItem(campo), removeItem(campo, índice). --}}
<div class="space-y-4">
    <div><label for="cb-stats_grid-title" class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Título</label><input id="cb-stats_grid-title" type="text" wire:model="content.title" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm"></div>
    <fieldset class="space-y-3">
        <legend class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Cifras</legend>
        @foreach ($content['stats'] ?? [] as $i => $item)
            <div wire:key="cb-stats_grid-stats-{{ $i }}" class="space-y-3 rounded-xl border border-zinc-100 p-4">
                <div><label for="cb-stats_grid-stats-{{ $i }}-value" class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Valor</label><input id="cb-stats_grid-stats-{{ $i }}-value" type="text" wire:model="content.stats.{{ $i }}.value" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm"></div>
                <div><label for="cb-stats_grid-stats-{{ $i }}-label" class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Etiqueta</label><input id="cb-stats_grid-stats-{{ $i }}-label" type="text" wire:model="content.stats.{{ $i }}.label" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm"></div>
                <div><label for="cb-stats_grid-stats-{{ $i }}-icon" class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Ícono (nombre de Heroicons, ej. academic-cap)</label><input id="cb-stats_grid-stats-{{ $i }}-icon" type="text" wire:model="content.stats.{{ $i }}.icon" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm"></div>
                <button type="button" wire:click="removeItem('stats', {{ $i }})" class="text-xs font-bold text-zinc-500 hover:text-zinc-900">Quitar</button>
            </div>
        @endforeach
        <button type="button" wire:click="addItem('stats')" wire:loading.attr="disabled" wire:target="addItem" class="text-xs font-black uppercase tracking-widest text-primary">+ Agregar</button>
    </fieldset>
</div>
