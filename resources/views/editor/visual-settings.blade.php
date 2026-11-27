{{-- Ajustes visuales compartidos. Requiere en el formulario Livewire: $settings. --}}
<fieldset class="space-y-4 rounded-2xl border border-zinc-100 p-5">
    <legend class="px-2 text-[10px] font-black uppercase tracking-widest text-zinc-400">Ajustes visuales</legend>
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="cb-vs-background" class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Fondo</label>
            <select id="cb-vs-background" wire:model="settings.background" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm">
                <option value="bg-white">Blanco</option>
                <option value="bg-zinc-50">Gris claro</option>
                <option value="bg-zinc-950 text-white">Oscuro</option>
                <option value="bg-primary/5 text-primary">Color de marca suave</option>
                <option value="bg-mesh">Degradé animado</option>
            </select>
        </div>
        <div>
            <label for="cb-vs-padding" class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Espaciado vertical</label>
            <select id="cb-vs-padding" wire:model="settings.padding" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm">
                <option value="py-8">Chico</option>
                <option value="py-16">Normal</option>
                <option value="py-24">Grande</option>
                <option value="py-40">Muy grande</option>
            </select>
        </div>
        <div>
            <label for="cb-vs-animation" class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Animación de entrada</label>
            <select id="cb-vs-animation" wire:model="settings.animation" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm">
                <option value="none">Ninguna</option>
                <option value="fade-in">Aparecer</option>
                <option value="slide-up">Subir</option>
                <option value="slide-down">Bajar</option>
                <option value="slide-left">Desde la derecha</option>
                <option value="slide-right">Desde la izquierda</option>
                <option value="zoom-in">Acercar</option>
            </select>
        </div>
        <div>
            <label for="cb-vs-delay" class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Retraso (ms)</label>
            <input id="cb-vs-delay" type="number" min="0" step="100" wire:model="settings.delay" class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm">
        </div>
    </div>
    <label class="flex items-center gap-2 text-sm"><input id="cb-vs-inverted" type="checkbox" wire:model="settings.is_inverted"> Texto claro (para fondos oscuros o con imagen)</label>
    <div class="grid gap-4 sm:grid-cols-3">
        @foreach (['custom_bg_color' => 'Fondo', 'custom_text_color' => 'Título', 'custom_subtitle_color' => 'Subtítulo'] as $key => $text)
            <div>
                <label for="cb-vs-{{ $key }}" class="mb-1 block text-[10px] font-black uppercase tracking-widest text-zinc-400">Color: {{ $text }}</label>
                <div class="flex items-center gap-2">
                    <input id="cb-vs-{{ $key }}" type="color" value="{{ $settings[$key] ?? '#ffffff' }}" x-on:input="$wire.set('settings.{{ $key }}', $event.target.value)" class="h-9 w-12 rounded border border-zinc-200">
                    <button type="button" wire:click="$set('settings.{{ $key }}', '')" class="text-xs text-zinc-500 hover:text-zinc-900">Quitar</button>
                </div>
            </div>
        @endforeach
    </div>
</fieldset>
