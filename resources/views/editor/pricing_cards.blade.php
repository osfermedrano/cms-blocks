{{-- Editor de pricing_cards. Requiere en el formulario Livewire: $content, addItem(campo), removeItem(campo, índice). --}}
<div class="space-y-4">
    <div><label for="cb-pricing_cards-title" class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Título</label><input id="cb-pricing_cards-title" type="text" wire:model="content.title" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm"></div>
    <fieldset class="space-y-3">
        <legend class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Tarjetas</legend>
        @foreach ($content['items'] ?? [] as $i => $item)
            <div wire:key="cb-pricing_cards-items-{{ $i }}" class="space-y-3 rounded-xl border border-zinc-100 p-4">
                <div><label for="cb-pricing_cards-items-{{ $i }}-name" class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Nombre</label><input id="cb-pricing_cards-items-{{ $i }}-name" type="text" wire:model="content.items.{{ $i }}.name" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm"></div>
                <div><label for="cb-pricing_cards-items-{{ $i }}-price" class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Precio</label><input id="cb-pricing_cards-items-{{ $i }}-price" type="text" wire:model="content.items.{{ $i }}.price" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm"></div>
                <div><label for="cb-pricing_cards-items-{{ $i }}-features" class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Incluye (separado por comas)</label><textarea id="cb-pricing_cards-items-{{ $i }}-features" wire:model="content.items.{{ $i }}.features" rows="3" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm"></textarea></div>
                <label class="flex items-center gap-2 text-sm"><input id="cb-pricing_cards-items-{{ $i }}-is_recommended" type="checkbox" wire:model="content.items.{{ $i }}.is_recommended"> Destacada</label>
                <button type="button" wire:click="removeItem('items', {{ $i }})" class="text-xs font-bold text-zinc-500 hover:text-zinc-900">Quitar</button>
            </div>
        @endforeach
        <button type="button" wire:click="addItem('items')" wire:loading.attr="disabled" wire:target="addItem" class="text-xs font-black uppercase tracking-widest text-primary">+ Agregar</button>
    </fieldset>
</div>
