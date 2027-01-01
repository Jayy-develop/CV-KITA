<div class="space-y-3">
    {{-- Template Switcher --}}
    <div class="rounded-md border border-[#09090B]/12 bg-white p-4">
        <h3 class="mb-3 font-mono-tech text-[10px] font-bold uppercase tracking-widest text-zinc-400">01 // LAYOUT SYSTEM</h3>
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

    {{-- Accent Color --}}
    <div class="rounded-md border border-[#09090B]/12 bg-white p-4">
        <div class="mb-3 flex items-center justify-between">
            <h3 class="font-mono-tech text-[10px] font-bold uppercase tracking-widest text-zinc-400">02 // INK ACCENT</h3>
            <span class="rounded-xs bg-[#F7F7F5] px-2 py-0.5 font-mono-tech text-[10px] font-bold text-[#09090B]" x-text="theme.accentColor"></span>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <button type="button" title="Carbon Black" @click="theme.accentColor = '#09090b'; markDirty()"
                :class="theme.accentColor.toLowerCase() === '#09090b' ? 'ring-2 ring-offset-2 ring-[#0047FF] scale-110' : ''"
                class="h-6 w-6 rounded-xs border border-black/15 bg-[#09090b] transition"></button>
            <button type="button" title="Klein Cobalt" @click="theme.accentColor = '#0047ff'; markDirty()"
                :class="theme.accentColor.toLowerCase() === '#0047ff' ? 'ring-2 ring-offset-2 ring-[#0047FF] scale-110' : ''"
                class="h-6 w-6 rounded-xs border border-black/15 bg-[#0047ff] transition"></button>
            @foreach ($accentPresets as $preset)
                <button
                    type="button"
                    title="{{ $preset['name'] }}"
                    @click="theme.accentColor = '{{ $preset['hex'] }}'; markDirty()"
                    :class="theme.accentColor.toLowerCase() === '{{ strtolower($preset['hex']) }}' ? 'ring-2 ring-offset-2 ring-[#0047FF] scale-110' : ''"
                    class="h-6 w-6 rounded-xs border border-black/15 transition"
                    style="background-color: {{ $preset['hex'] }}"
                ></button>
            @endforeach
            <label class="flex h-6 cursor-pointer items-center gap-1 rounded-xs border border-[#09090B]/15 bg-[#F7F7F5] px-2 font-mono-tech text-[10px] font-bold uppercase text-[#09090B] hover:border-[#09090B]">
                HEX
                <input type="color" x-model="theme.accentColor" @input="markDirty()" class="h-3.5 w-3.5 cursor-pointer border-0 bg-transparent p-0">
            </label>
        </div>
    </div>

    {{-- Typography & Spacing --}}
    <div class="rounded-md border border-[#09090B]/12 bg-white p-4 space-y-3.5">
        <h3 class="font-mono-tech text-[10px] font-bold uppercase tracking-widest text-zinc-400">03 // TYPOGRAPHY & A4</h3>

        <div>
            <label class="mb-1 block font-mono-tech text-[10px] font-bold uppercase text-zinc-500">Font Family</label>
            <select x-model="theme.fontFamily" @change="markDirty()" class="w-full rounded-md border border-[#09090B]/15 bg-[#F7F7F5] px-3 py-2 text-xs font-bold text-[#09090B] outline-none focus:border-[#0047FF] focus:bg-white">
                @foreach (array_keys($fontOptions) as $fontName)
                    <option value="{{ $fontName }}">{{ $fontName }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="mb-1 block font-mono-tech text-[10px] font-bold uppercase text-zinc-500">Scale</label>
            <div class="grid grid-cols-3 gap-1.5 font-mono-tech">
                <button type="button" @click="theme.fontSize = 'small'; markDirty()"
                    :class="theme.fontSize === 'small' ? 'bg-[#09090B] text-[#C8FF00]' : 'bg-[#F7F7F5] text-zinc-600'"
                    class="rounded-sm py-2 text-[10px] font-bold uppercase transition">A · COMPACT</button>
                <button type="button" @click="theme.fontSize = 'normal'; markDirty()"
                    :class="theme.fontSize === 'normal' ? 'bg-[#09090B] text-[#C8FF00]' : 'bg-[#F7F7F5] text-zinc-600'"
                    class="rounded-sm py-2 text-[10px] font-bold uppercase transition">A · NORMAL</button>
                <button type="button" @click="theme.fontSize = 'large'; markDirty()"
                    :class="theme.fontSize === 'large' ? 'bg-[#09090B] text-[#C8FF00]' : 'bg-[#F7F7F5] text-zinc-600'"
                    class="rounded-sm py-2 text-[10px] font-bold uppercase transition">A · LARGE</button>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-2.5">
            <div>
                <label class="mb-1 block font-mono-tech text-[10px] font-bold uppercase text-zinc-500">Line Height</label>
                <select x-model="theme.lineHeight" @change="markDirty()" class="w-full rounded-md border border-[#09090B]/15 bg-[#F7F7F5] px-2.5 py-2 text-xs font-bold text-[#09090B] outline-none focus:border-[#0047FF] focus:bg-white">
                    <option value="compact">Rapat</option>
                    <option value="normal">Normal</option>
                    <option value="relaxed">Lega</option>
                </select>
            </div>

            <div>
                <label class="mb-1 block font-mono-tech text-[10px] font-bold uppercase text-zinc-500">Margin A4</label>
                <select x-model="theme.pageMargin" @change="markDirty()" class="w-full rounded-md border border-[#09090B]/15 bg-[#F7F7F5] px-2.5 py-2 text-xs font-bold text-[#09090B] outline-none focus:border-[#0047FF] focus:bg-white">
                    <option value="compact">12mm</option>
                    <option value="normal">16mm</option>
                    <option value="wide">20mm</option>
                </select>
            </div>

            <div class="col-span-2">
                <label class="mb-1 block font-mono-tech text-[10px] font-bold uppercase text-zinc-500">Bahasa Label CV</label>
                <div class="grid grid-cols-2 gap-1.5 font-mono-tech">
                    <button type="button" @click="language = 'id'; markDirty()"
                        :class="language === 'id' ? 'bg-[#09090B] text-[#C8FF00]' : 'bg-[#F7F7F5] text-zinc-600'"
                        class="rounded-sm py-2 text-[11px] font-bold uppercase transition">INDONESIA</button>
                    <button type="button" @click="language = 'en'; markDirty()"
                        :class="language === 'en' ? 'bg-[#09090B] text-[#C8FF00]' : 'bg-[#F7F7F5] text-zinc-600'"
                        class="rounded-sm py-2 text-[11px] font-bold uppercase transition">ENGLISH</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Section Order --}}
    <div class="rounded-md border border-[#09090B]/12 bg-white p-4">
        <div class="mb-3 flex items-center justify-between">
            <h3 class="font-mono-tech text-[10px] font-bold uppercase tracking-widest text-zinc-400">04 // SECTION ORDER</h3>
            <span class="font-mono-tech text-[9.5px] uppercase text-zinc-400">DRAG / ARROWS</span>
        </div>

        <div class="space-y-1.5">
            <template x-for="(sec, idx) in sectionOrder" :key="sec.key">
                <div
                    draggable="true"
                    @dragstart="onDragStart(idx)"
                    @dragover.prevent
                    @drop="onDrop(idx)"
                    class="flex items-center justify-between gap-2 rounded-sm border border-[#09090B]/12 bg-[#F7F7F5] px-2.5 py-2 text-xs transition hover:border-[#0047FF] cursor-grab active:cursor-grabbing"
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
                            class="ml-1 rounded-xs px-2 py-0.5 font-mono-tech text-[9.5px] font-bold uppercase transition"
                            x-text="sec.visible ? 'ON' : 'OFF'">
                        </button>
                    </div>
                </div>
            </template>
        </div>
    </div>
</div>
