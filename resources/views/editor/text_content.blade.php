{{-- Editor de text_content. Requiere en el formulario Livewire: $content, addItem(campo), removeItem(campo, índice). --}}
<div class="space-y-4">
    <div><label for="cb-text_content-title" class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Título</label><input id="cb-text_content-title" type="text" wire:model="content.title" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm"></div>
    <div><label for="cb-text_content-body" class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Contenido</label><textarea id="cb-text_content-body" wire:model="content.body" rows="6" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm"></textarea><p class="mt-1 text-xs text-zinc-400">Admite HTML básico: párrafos, negritas, listas y enlaces.</p></div>
</div>
