{{-- Editor de downloads. Requiere en el formulario Livewire: $content, addItem(campo), removeItem(campo, índice). --}}
<div class="space-y-4">
    <div><label for="cb-downloads-title" class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Título</label><input id="cb-downloads-title" type="text" wire:model="content.title" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm"></div>
    <fieldset class="space-y-3">
        <legend class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Archivos</legend>
        @foreach ($content['items'] ?? [] as $i => $item)
            <div wire:key="cb-downloads-items-{{ $i }}" class="space-y-3 rounded-xl border border-zinc-100 p-4">
                <div><label for="cb-downloads-items-{{ $i }}-title" class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Nombre del documento</label><input id="cb-downloads-items-{{ $i }}-title" type="text" wire:model="content.items.{{ $i }}.title" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm"></div>
                <div><label for="cb-downloads-items-{{ $i }}-description" class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Descripción (opcional)</label><input id="cb-downloads-items-{{ $i }}-description" type="text" wire:model="content.items.{{ $i }}.description" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm"></div>
                <div><label for="cb-downloads-items-{{ $i }}-url" class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Enlace al archivo</label><input id="cb-downloads-items-{{ $i }}-url" type="text" inputmode="url" wire:model="content.items.{{ $i }}.url" placeholder="https://… o /ruta" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm"></div>
                <button type="button" wire:click="removeItem('items', {{ $i }})" class="text-xs font-bold text-zinc-500 hover:text-zinc-900">Quitar</button>
            </div>
        @endforeach
        <button type="button" wire:click="addItem('items')" wire:loading.attr="disabled" wire:target="addItem" class="text-xs font-black uppercase tracking-widest text-primary">+ Agregar</button>
    </fieldset>
</div>
