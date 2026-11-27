{{-- Editor de video_embed. Requiere en el formulario Livewire: $content, addItem(campo), removeItem(campo, índice). --}}
<div class="space-y-4">
    <div><label for="cb-video_embed-title" class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Título</label><input id="cb-video_embed-title" type="text" wire:model="content.title" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm"></div>
    <div><label for="cb-video_embed-url" class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">URL de YouTube o Vimeo</label><input id="cb-video_embed-url" type="text" inputmode="url" wire:model="content.url" placeholder="https://… o /ruta" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm"></div>
    <div><label for="cb-video_embed-caption" class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Epígrafe</label><input id="cb-video_embed-caption" type="text" wire:model="content.caption" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm"></div>
</div>
