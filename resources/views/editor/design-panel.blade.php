<div class="space-y-5">
    <div class="flex items-center justify-between border-b border-zinc-100 pb-3">
        <h2 class="font-display text-lg font-extrabold text-[#09090B]">Desain & Urutan</h2>
        <span class="font-mono-tech text-[10px] uppercase text-zinc-400">STYLE</span>
    </div>

    {{-- Template --}}
    <div>
        <div class="mb-2 font-mono-tech text-[10px] font-bold uppercase tracking-widest text-zinc-400">TEMPLATE</div>
        <div class="grid grid-cols-3 gap-2">
            @foreach ($templates as $tpl)
                <button
                    type="button"
                    @click="templateSlug = '{{ $tpl->slug }}'; markDirty()"
                    :class="templateSlug === '{{ $tpl->slug }}' ? 'border-[#0047FF] bg-[#0047FF]/5 text-[#0047FF]' : 'border-[#09090B]/12 bg-[#F7F7F5] text-[#09090B] hover:border-[#09090B]/40'"
                    class="flex flex-col items-center rounded-md border p-2.5 text-center transition"
                >
                    <span class="mb-1.5 h-3 w-3 rounded-xs" style="background-color: {{ $tpl->default_accent }}"></span>
                    <span class="text-[11px] font-bold leading-tight">{{ $tpl->name }}</span>
                </button>
            @endforeach
        </div>
    </div>

    {{-- Ink Accent --}}
    <div>
        <div class="mb-2 flex items-center justify-between font-mono-tech text-[10px] font-bold uppercase tracking-widest text-zinc-400">
            <span>INK ACCENT</span>
            <span class="text-[#09090B]" x-text="theme.accentColor"></span>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <button type="button" @click="theme.accentColor = '#09090b'; markDirty()"
                :class="theme.accentColor.toLowerCase() === '#09090b' ? 'ring-2 ring-offset-2 ring-[#0047FF] scale-110' : ''"
                class="h-6 w-6 rounded-xs border border-black/15 bg-[#09090b] transition"></button>
            <button type="button" @click="theme.accentColor = '#0047ff'; markDirty()"
                :class="theme.accentColor.toLowerCase() === '#0047ff' ? 'ring-2 ring-offset-2 ring-[#0047FF] scale-110' : ''"
                class="h-6 w-6 rounded-xs border border-black/15 bg-[#0047ff] transition"></button>
            @foreach ($accentPresets as $preset)
                <button
                    type="button"
                    @click="theme.accentColor = '{{ $preset['hex'] }}'; markDirty()"
                    :class="theme.accentColor.toLowerCase() === '{{ strtolower($preset['hex']) }}' ? 'ring-2 ring-offset-2 ring-[#0047FF] scale-110' : ''"
                    class="h-6 w-6 rounded-xs border border-black/15 transition"
                    style="background-color: {{ $preset['hex'] }}"
                ></button>
            @endforeach
            <label class="flex h-6 cursor-pointer items-center gap-1 rounded-xs border border-[#09090B]/15 bg-[#F7F7F5] px-2 font-mono-tech text-[10px] font-bold uppercase text-[#09090B]">
                HEX
                <input type="color" x-model="theme.accentColor" @input="markDirty()" class="h-3.5 w-3.5 cursor-pointer border-0 bg-transparent p-0">
            </label>
        </div>
    </div>

    {{-- Typography --}}
    <div class="space-y-3 border-t border-zinc-100 pt-4">
        <div>
            <label class="mb-1 block font-mono-tech text-[10px] font-bold uppercase text-zinc-400">FONT</label>
            <select x-model="theme.fontFamily" @change="markDirty()" class="w-full rounded-md border border-[#09090B]/15 bg-[#F7F7F5] px-3 py-2 text-xs font-bold text-[#09090B] outline-none focus:border-[#0047FF] focus:bg-white">
                @foreach (array_keys($fontOptions) as $fontName)
                    <option value="{{ $fontName }}">{{ $fontName }}</option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-3 gap-1.5 font-mono-tech">
            <button type="button" @click="theme.fontSize = 'small'; markDirty()" :class="theme.fontSize === 'small' ? 'bg-[#09090B] text-[#C8FF00]' : 'bg-[#F7F7F5] text-zinc-600'" class="rounded-sm py-2 text-[10px] font-bold">A · S</button>
            <button type="button" @click="theme.fontSize = 'normal'; markDirty()" :class="theme.fontSize === 'normal' ? 'bg-[#09090B] text-[#C8FF00]' : 'bg-[#F7F7F5] text-zinc-600'" class="rounded-sm py-2 text-[10px] font-bold">A · M</button>
            <button type="button" @click="theme.fontSize = 'large'; markDirty()" :class="theme.fontSize === 'large' ? 'bg-[#09090B] text-[#C8FF00]' : 'bg-[#F7F7F5] text-zinc-600'" class="rounded-sm py-2 text-[10px] font-bold">A · L</button>
        </div>

        <div class="grid grid-cols-2 gap-2">
            <select x-model="theme.lineHeight" @change="markDirty()" class="rounded-md border border-[#09090B]/15 bg-[#F7F7F5] px-2.5 py-2 text-xs font-bold outline-none focus:border-[#0047FF]">
                <option value="compact">Spasi Rapat</option>
                <option value="normal">Spasi Normal</option>
                <option value="relaxed">Spasi Lega</option>
            </select>
            <select x-model="theme.pageMargin" @change="markDirty()" class="rounded-md border border-[#09090B]/15 bg-[#F7F7F5] px-2.5 py-2 text-xs font-bold outline-none focus:border-[#0047FF]">
                <option value="compact">Margin 12mm</option>
                <option value="normal">Margin 16mm</option>
                <option value="wide">Margin 20mm</option>
            </select>
        </div>

        <div class="grid grid-cols-2 gap-1.5 font-mono-tech">
            <button type="button" @click="language = 'id'; markDirty()" :class="language === 'id' ? 'bg-[#09090B] text-[#C8FF00]' : 'bg-[#F7F7F5] text-zinc-600'" class="rounded-sm py-2 text-[10px] font-bold">INDONESIA</button>
            <button type="button" @click="language = 'en'; markDirty()" :class="language === 'en' ? 'bg-[#09090B] text-[#C8FF00]' : 'bg-[#F7F7F5] text-zinc-600'" class="rounded-sm py-2 text-[10px] font-bold">ENGLISH</button>
        </div>
    </div>

    {{-- Section Order --}}
    <div class="border-t border-zinc-100 pt-4">
        <div class="mb-2 font-mono-tech text-[10px] font-bold uppercase tracking-widest text-zinc-400">URUTAN BAGIAN</div>
        <div class="space-y-1.5">
            <template x-for="(sec, idx) in sectionOrder" :key="sec.key">
                <div
                    draggable="true"
                    @dragstart="onDragStart(idx)"
                    @dragover.prevent
                    @drop="onDrop(idx)"
                    class="flex items-center justify-between gap-2 rounded-sm border border-[#09090B]/12 bg-[#F7F7F5] px-2.5 py-1.5 text-xs hover:border-[#0047FF] cursor-grab"
                >
                    <div class="flex items-center gap-2 min-w-0">
                        <span class="text-zinc-400 select-none">⋮⋮</span>
                        <span class="truncate font-bold" :class="sec.visible ? 'text-[#09090B]' : 'text-zinc-400 line-through'" x-text="sectionLabel(sec)"></span>
                    </div>
                    <div class="flex items-center gap-1 shrink-0">
                        <button type="button" @click="moveSection(idx, -1)" :disabled="idx === 0" class="rounded p-1 text-zinc-500 hover:bg-white disabled:opacity-30">↑</button>
                        <button type="button" @click="moveSection(idx, 1)" :disabled="idx === sectionOrder.length - 1" class="rounded p-1 text-zinc-500 hover:bg-white disabled:opacity-30">↓</button>
                        <button type="button" @click="sec.visible = !sec.visible; markDirty()"
                            :class="sec.visible ? 'bg-[#09090B] text-[#C8FF00]' : 'bg-white text-zinc-400 border border-zinc-200'"
                            class="ml-1 rounded-xs px-2 py-0.5 font-mono-tech text-[9px] font-bold uppercase"
                            x-text="sec.visible ? 'ON' : 'OFF'"></button>
                    </div>
                </div>
            </template>
        </div>
    </div>
</div>
