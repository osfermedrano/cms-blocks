{{-- Editor de accordion_faq. Requiere en el formulario Livewire: $content, addItem(campo), removeItem(campo, índice). --}}
<div class="space-y-4">
    <div><label for="cb-accordion_faq-title" class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Título</label><input id="cb-accordion_faq-title" type="text" wire:model="content.title" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm"></div>
    <fieldset class="space-y-3">
        <legend class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Preguntas</legend>
        @foreach ($content['items'] ?? [] as $i => $item)
            <div wire:key="cb-accordion_faq-items-{{ $i }}" class="space-y-3 rounded-xl border border-zinc-100 p-4">
                <div><label for="cb-accordion_faq-items-{{ $i }}-question" class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Pregunta</label><input id="cb-accordion_faq-items-{{ $i }}-question" type="text" wire:model="content.items.{{ $i }}.question" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm"></div>
                <div><label for="cb-accordion_faq-items-{{ $i }}-answer" class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Respuesta</label><textarea id="cb-accordion_faq-items-{{ $i }}-answer" wire:model="content.items.{{ $i }}.answer" rows="6" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm"></textarea><p class="mt-1 text-xs text-zinc-400">Admite HTML básico: párrafos, negritas, listas y enlaces.</p></div>
                <button type="button" wire:click="removeItem('items', {{ $i }})" class="text-xs font-bold text-zinc-500 hover:text-zinc-900">Quitar</button>
            </div>
        @endforeach
        <button type="button" wire:click="addItem('items')" wire:loading.attr="disabled" wire:target="addItem" class="text-xs font-black uppercase tracking-widest text-primary">+ Agregar</button>
    </fieldset>
</div>
