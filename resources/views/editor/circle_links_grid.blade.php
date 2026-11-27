{{-- Editor de circle_links_grid. Requiere en el formulario Livewire: $content, addItem(campo), removeItem(campo, índice). --}}
<div class="space-y-4">
    <div><label for="cb-circle_links_grid-title" class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Título</label><input id="cb-circle_links_grid-title" type="text" wire:model="content.title" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm"></div>
    <fieldset class="space-y-3">
        <legend class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Accesos</legend>
        @foreach ($content['items'] ?? [] as $i => $item)
            <div wire:key="cb-circle_links_grid-items-{{ $i }}" class="space-y-3 rounded-xl border border-zinc-100 p-4">
                <div><label for="cb-circle_links_grid-items-{{ $i }}-title" class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Título</label><input id="cb-circle_links_grid-items-{{ $i }}-title" type="text" wire:model="content.items.{{ $i }}.title" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm"></div>
                <div><label for="cb-circle_links_grid-items-{{ $i }}-link" class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Enlace</label><input id="cb-circle_links_grid-items-{{ $i }}-link" type="text" inputmode="url" wire:model="content.items.{{ $i }}.link" placeholder="https://… o /ruta" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm"></div>
                <div><label for="cb-circle_links_grid-items-{{ $i }}-icon" class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Ícono (nombre de Heroicons, ej. academic-cap)</label><input id="cb-circle_links_grid-items-{{ $i }}-icon" type="text" wire:model="content.items.{{ $i }}.icon" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm"></div>
                <div><label for="cb-circle_links_grid-items-{{ $i }}-image" class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Imagen (ruta en storage o URL)</label><input id="cb-circle_links_grid-items-{{ $i }}-image" type="text" wire:model="content.items.{{ $i }}.image" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm"></div>
                <button type="button" wire:click="removeItem('items', {{ $i }})" class="text-xs font-bold text-zinc-500 hover:text-zinc-900">Quitar</button>
            </div>
        @endforeach
        <button type="button" wire:click="addItem('items')" wire:loading.attr="disabled" wire:target="addItem" class="text-xs font-black uppercase tracking-widest text-primary">+ Agregar</button>
    </fieldset>
</div>
