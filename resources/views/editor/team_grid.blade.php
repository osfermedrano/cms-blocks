{{-- Editor de team_grid. Requiere en el formulario Livewire: $content, addItem(campo), removeItem(campo, índice). --}}
<div class="space-y-4">
    <div><label for="cb-team_grid-title" class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Título</label><input id="cb-team_grid-title" type="text" wire:model="content.title" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm"></div>
    <fieldset class="space-y-3">
        <legend class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Integrantes</legend>
        @foreach ($content['members'] ?? [] as $i => $item)
            <div wire:key="cb-team_grid-members-{{ $i }}" class="space-y-3 rounded-xl border border-zinc-100 p-4">
                <div><label for="cb-team_grid-members-{{ $i }}-name" class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Nombre</label><input id="cb-team_grid-members-{{ $i }}-name" type="text" wire:model="content.members.{{ $i }}.name" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm"></div>
                <div><label for="cb-team_grid-members-{{ $i }}-role" class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Cargo</label><input id="cb-team_grid-members-{{ $i }}-role" type="text" wire:model="content.members.{{ $i }}.role" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm"></div>
                <div><label for="cb-team_grid-members-{{ $i }}-bio" class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Reseña</label><textarea id="cb-team_grid-members-{{ $i }}-bio" wire:model="content.members.{{ $i }}.bio" rows="6" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm"></textarea><p class="mt-1 text-xs text-zinc-400">Admite HTML básico: párrafos, negritas, listas y enlaces.</p></div>
                <div><label for="cb-team_grid-members-{{ $i }}-image" class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Imagen (ruta en storage o URL)</label><input id="cb-team_grid-members-{{ $i }}-image" type="text" wire:model="content.members.{{ $i }}.image" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm"></div>
                <button type="button" wire:click="removeItem('members', {{ $i }})" class="text-xs font-bold text-zinc-500 hover:text-zinc-900">Quitar</button>
            </div>
        @endforeach
        <button type="button" wire:click="addItem('members')" wire:loading.attr="disabled" wire:target="addItem" class="text-xs font-black uppercase tracking-widest text-primary">+ Agregar</button>
    </fieldset>
</div>
