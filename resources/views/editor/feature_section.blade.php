{{-- Editor de feature_section. Requiere en el formulario Livewire: $content, addItem(campo), removeItem(campo, índice). --}}
<div class="space-y-4">
    <div><label for="cb-feature_section-title" class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Título</label><input id="cb-feature_section-title" type="text" wire:model="content.title" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm"></div>
    <fieldset class="space-y-3">
        <legend class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Características</legend>
        @foreach ($content['features'] ?? [] as $i => $item)
            <div wire:key="cb-feature_section-features-{{ $i }}" class="space-y-3 rounded-xl border border-zinc-100 p-4">
                <div><label for="cb-feature_section-features-{{ $i }}-title" class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Título</label><input id="cb-feature_section-features-{{ $i }}-title" type="text" wire:model="content.features.{{ $i }}.title" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm"></div>
                <div><label for="cb-feature_section-features-{{ $i }}-description" class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Descripción</label><textarea id="cb-feature_section-features-{{ $i }}-description" wire:model="content.features.{{ $i }}.description" rows="3" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm"></textarea></div>
                <div><label for="cb-feature_section-features-{{ $i }}-icon" class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Ícono (nombre de Heroicons, ej. academic-cap)</label><input id="cb-feature_section-features-{{ $i }}-icon" type="text" wire:model="content.features.{{ $i }}.icon" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm"></div>
                <button type="button" wire:click="removeItem('features', {{ $i }})" class="text-xs font-bold text-zinc-500 hover:text-zinc-900">Quitar</button>
            </div>
        @endforeach
        <button type="button" wire:click="addItem('features')" wire:loading.attr="disabled" wire:target="addItem" class="text-xs font-black uppercase tracking-widest text-primary">+ Agregar</button>
    </fieldset>
</div>
