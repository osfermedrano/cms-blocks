{{-- Editor de newsletter_section. Requiere en el formulario Livewire: $content, addItem(campo), removeItem(campo, índice). --}}
<div class="space-y-4">
    <div><label for="cb-newsletter_section-title" class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Título</label><input id="cb-newsletter_section-title" type="text" wire:model="content.title" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm"></div>
    <div><label for="cb-newsletter_section-subtitle" class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Subtítulo</label><textarea id="cb-newsletter_section-subtitle" wire:model="content.subtitle" rows="3" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm"></textarea></div>
</div>
