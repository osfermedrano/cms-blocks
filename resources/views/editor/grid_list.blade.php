{{-- Editor de grid_list. Requiere en el formulario Livewire: $content, addItem(campo), removeItem(campo, índice). --}}
<div class="space-y-4">
    <div><label for="cb-grid_list-title" class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Título</label><input id="cb-grid_list-title" type="text" wire:model="content.title" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm"></div>
    <fieldset class="space-y-3">
        <legend class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Ítems</legend>
        @foreach ($content['items'] ?? [] as $i => $item)
            <div wire:key="cb-grid_list-items-{{ $i }}" class="space-y-3 rounded-xl border border-zinc-100 p-4">
                <div><label for="cb-grid_list-items-{{ $i }}-title" class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Título</label><input id="cb-grid_list-items-{{ $i }}-title" type="text" wire:model="content.items.{{ $i }}.title" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm"></div>
                <div><label for="cb-grid_list-items-{{ $i }}-description" class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Descripción</label><textarea id="cb-grid_list-items-{{ $i }}-description" wire:model="content.items.{{ $i }}.description" rows="3" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm"></textarea></div>
                <div><label for="cb-grid_list-items-{{ $i }}-icon" class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Ícono (nombre de Heroicons, ej. academic-cap)</label><input id="cb-grid_list-items-{{ $i }}-icon" type="text" wire:model="content.items.{{ $i }}.icon" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm"></div>
                <div><label for="cb-grid_list-items-{{ $i }}-modal_content" class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Detalle (se abre al hacer clic)</label><textarea id="cb-grid_list-items-{{ $i }}-modal_content" wire:model="content.items.{{ $i }}.modal_content" rows="6" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm"></textarea><p class="mt-1 text-xs text-zinc-400">Admite HTML básico: párrafos, negritas, listas y enlaces.</p></div>
                <button type="button" wire:click="removeItem('items', {{ $i }})" class="text-xs font-bold text-zinc-500 hover:text-zinc-900">Quitar</button>
            </div>
        @endforeach
        <button type="button" wire:click="addItem('items')" wire:loading.attr="disabled" wire:target="addItem" class="text-xs font-black uppercase tracking-widest text-primary">+ Agregar</button>
    </fieldset>
</div>
