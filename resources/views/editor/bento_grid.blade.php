{{-- Editor de bento_grid. Requiere en el formulario Livewire: $content, addItem(campo), removeItem(campo, índice). --}}
<div class="space-y-4">
    <div><label for="cb-bento_grid-title" class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Título</label><input id="cb-bento_grid-title" type="text" wire:model="content.title" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm"></div>
    <div><label for="cb-bento_grid-subtitle" class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Subtítulo</label><input id="cb-bento_grid-subtitle" type="text" wire:model="content.subtitle" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm"></div>
    <fieldset class="space-y-3">
        <legend class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Tarjetas</legend>
        @foreach ($content['items'] ?? [] as $i => $item)
            <div wire:key="cb-bento_grid-items-{{ $i }}" class="space-y-3 rounded-xl border border-zinc-100 p-4">
                <div><label for="cb-bento_grid-items-{{ $i }}-title" class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Título</label><input id="cb-bento_grid-items-{{ $i }}-title" type="text" wire:model="content.items.{{ $i }}.title" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm"></div>
                <div><label for="cb-bento_grid-items-{{ $i }}-description" class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Descripción</label><textarea id="cb-bento_grid-items-{{ $i }}-description" wire:model="content.items.{{ $i }}.description" rows="3" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm"></textarea></div>
                <div><label for="cb-bento_grid-items-{{ $i }}-size" class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Tamaño</label><select id="cb-bento_grid-items-{{ $i }}-size" wire:model="content.items.{{ $i }}.size" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm"><option value="small">Chica</option><option value="large">Grande</option></select></div>
                <div><label for="cb-bento_grid-items-{{ $i }}-icon" class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Ícono (nombre de Heroicons, ej. academic-cap)</label><input id="cb-bento_grid-items-{{ $i }}-icon" type="text" wire:model="content.items.{{ $i }}.icon" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm"></div>
                <button type="button" wire:click="removeItem('items', {{ $i }})" class="text-xs font-bold text-zinc-500 hover:text-zinc-900">Quitar</button>
            </div>
        @endforeach
        <button type="button" wire:click="addItem('items')" wire:loading.attr="disabled" wire:target="addItem" class="text-xs font-black uppercase tracking-widest text-primary">+ Agregar</button>
    </fieldset>
</div>
