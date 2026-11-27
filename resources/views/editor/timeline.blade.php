{{-- Editor de timeline. Requiere en el formulario Livewire: $content, addItem(campo), removeItem(campo, índice). --}}
<div class="space-y-4">
    <div><label for="cb-timeline-title" class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Título</label><input id="cb-timeline-title" type="text" wire:model="content.title" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm"></div>
    <fieldset class="space-y-3">
        <legend class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Hitos</legend>
        @foreach ($content['items'] ?? [] as $i => $item)
            <div wire:key="cb-timeline-items-{{ $i }}" class="space-y-3 rounded-xl border border-zinc-100 p-4">
                <div><label for="cb-timeline-items-{{ $i }}-date" class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Fecha o etiqueta</label><input id="cb-timeline-items-{{ $i }}-date" type="text" wire:model="content.items.{{ $i }}.date" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm"></div>
                <div><label for="cb-timeline-items-{{ $i }}-title" class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Título</label><input id="cb-timeline-items-{{ $i }}-title" type="text" wire:model="content.items.{{ $i }}.title" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm"></div>
                <div><label for="cb-timeline-items-{{ $i }}-body" class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Texto</label><textarea id="cb-timeline-items-{{ $i }}-body" wire:model="content.items.{{ $i }}.body" rows="3" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm"></textarea></div>
                <button type="button" wire:click="removeItem('items', {{ $i }})" class="text-xs font-bold text-zinc-500 hover:text-zinc-900">Quitar</button>
            </div>
        @endforeach
        <button type="button" wire:click="addItem('items')" wire:loading.attr="disabled" wire:target="addItem" class="text-xs font-black uppercase tracking-widest text-primary">+ Agregar</button>
    </fieldset>
</div>
