<div class="space-y-4">
    {{-- Template Switcher Card --}}
    <div class="rounded-2xl bg-white p-4 shadow-xs ring-1 ring-black/5">
        <h3 class="mb-3 text-xs font-extrabold uppercase tracking-wider text-neutral-400">Pilih Template</h3>
        <div class="grid grid-cols-3 gap-2.5">
            @foreach ($templates as $tpl)
                <button
                    type="button"
                    @click="templateSlug = '{{ $tpl->slug }}'; markDirty()"
                    :class="templateSlug === '{{ $tpl->slug }}' ? 'border-[#EA4C2A] bg-[#FFF2EB]/60 ring-2 ring-[#EA4C2A]/20' : 'border-neutral-200 bg-white hover:border-neutral-300'"
                    class="flex flex-col items-center rounded-2xl border p-3 text-center transition"
                >
                    <span class="mb-2 h-3.5 w-3.5 rounded-full" style="background-color: {{ $tpl->default_accent }}"></span>
                    <span class="text-[11px] font-extrabold text-[#141414] leading-tight">{{ $tpl->name }}</span>
                    <span class="mt-0.5 text-[10px] font-medium text-neutral-400">{{ $tpl->category }}</span>
                </button>
            @endforeach
        </div>
    </div>

    {{-- Accent Color Card --}}
    <div class="rounded-2xl bg-white p-4 shadow-xs ring-1 ring-black/5">
        <div class="mb-3 flex items-center justify-between">
            <h3 class="text-xs font-extrabold uppercase tracking-wider text-neutral-400">Warna Aksen</h3>
            <span class="rounded-full bg-neutral-100 px-2.5 py-0.5 font-mono text-[11px] font-bold text-neutral-600" x-text="theme.accentColor"></span>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            @foreach ($accentPresets as $preset)
                <button
                    type="button"
                    title="{{ $preset['name'] }}"
                    @click="theme.accentColor = '{{ $preset['hex'] }}'; markDirty()"
                    :class="theme.accentColor.toLowerCase() === '{{ strtolower($preset['hex']) }}' ? 'ring-2 ring-offset-2 ring-[#141414] scale-110' : 'hover:scale-105'"
                    class="h-7 w-7 rounded-full border border-black/10 transition"
                    style="background-color: {{ $preset['hex'] }}"
                ></button>
            @endforeach
            <button type="button" title="Coral CV Kita" @click="theme.accentColor = '#ea4c2a'; markDirty()"
                :class="theme.accentColor.toLowerCase() === '#ea4c2a' ? 'ring-2 ring-offset-2 ring-[#141414] scale-110' : 'hover:scale-105'"
                class="h-7 w-7 rounded-full border border-black/10 bg-[#ea4c2a] transition"></button>
            <label class="flex h-7 cursor-pointer items-center gap-1 rounded-full bg-neutral-100 px-3 text-[10px] font-extrabold text-neutral-700 hover:bg-neutral-200">
                Custom
                <input type="color" x-model="theme.accentColor" @input="markDirty()" class="h-4 w-4 cursor-pointer border-0 bg-transparent p-0">
            </label>
        </div>
    </div>

    {{-- Typography & Spacing Card --}}
    <div class="rounded-2xl bg-white p-4 shadow-xs ring-1 ring-black/5 space-y-4">
        <h3 class="text-xs font-extrabold uppercase tracking-wider text-neutral-400">Tipografi & Tata Letak</h3>

        <div>
            <label class="mb-1.5 block text-[11px] font-bold text-neutral-500">Jenis Font</label>
            <select x-model="theme.fontFamily" @change="markDirty()" class="w-full rounded-xl border border-neutral-200 bg-neutral-50 px-3 py-2.5 text-xs font-bold text-[#141414] outline-none focus:border-[#EA4C2A] focus:bg-white">
                @foreach (array_keys($fontOptions) as $fontName)
                    <option value="{{ $fontName }}">{{ $fontName }}</option>
                @endforeach
            </select>
        </div>

        {{-- Visual Font Size Scale (CVMaker style A - A) --}}
        <div>
            <label class="mb-1.5 block text-[11px] font-bold text-neutral-500">Ukuran Teks</label>
            <div class="grid grid-cols-3 gap-2">
                <button type="button" @click="theme.fontSize = 'small'; markDirty()"
                    :class="theme.fontSize === 'small' ? 'bg-[#141414] text-white' : 'bg-neutral-100 text-neutral-600 hover:bg-neutral-200'"
                    class="rounded-full py-2 text-[11px] font-extrabold transition">A · Padat</button>
                <button type="button" @click="theme.fontSize = 'normal'; markDirty()"
                    :class="theme.fontSize === 'normal' ? 'bg-[#141414] text-white' : 'bg-neutral-100 text-neutral-600 hover:bg-neutral-200'"
                    class="rounded-full py-2 text-xs font-extrabold transition">A · Standar</button>
                <button type="button" @click="theme.fontSize = 'large'; markDirty()"
                    :class="theme.fontSize === 'large' ? 'bg-[#141414] text-white' : 'bg-neutral-100 text-neutral-600 hover:bg-neutral-200'"
                    class="rounded-full py-2 text-sm font-extrabold transition">A · Lega</button>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="mb-1.5 block text-[11px] font-bold text-neutral-500">Spasi Baris</label>
                <select x-model="theme.lineHeight" @change="markDirty()" class="w-full rounded-xl border border-neutral-200 bg-neutral-50 px-3 py-2 text-xs font-bold text-[#141414] outline-none focus:border-[#EA4C2A] focus:bg-white">
                    <option value="compact">Rapat</option>
                    <option value="normal">Normal</option>
                    <option value="relaxed">Lega</option>
                </select>
            </div>

            <div>
                <label class="mb-1.5 block text-[11px] font-bold text-neutral-500">Margin Kertas</label>
                <select x-model="theme.pageMargin" @change="markDirty()" class="w-full rounded-xl border border-neutral-200 bg-neutral-50 px-3 py-2 text-xs font-bold text-[#141414] outline-none focus:border-[#EA4C2A] focus:bg-white">
                    <option value="compact">Rapat (12mm)</option>
                    <option value="normal">Normal (16mm)</option>
                    <option value="wide">Lebar (20mm)</option>
                </select>
            </div>

            <div class="col-span-2">
                <label class="mb-1.5 block text-[11px] font-bold text-neutral-500">Bahasa Label CV</label>
                <div class="grid grid-cols-2 gap-2">
                    <button type="button" @click="language = 'id'; markDirty()"
                        :class="language === 'id' ? 'bg-[#141414] text-white' : 'bg-neutral-100 text-neutral-600'"
                        class="rounded-full py-2 text-xs font-bold transition">Bahasa Indonesia</button>
                    <button type="button" @click="language = 'en'; markDirty()"
                        :class="language === 'en' ? 'bg-[#141414] text-white' : 'bg-neutral-100 text-neutral-600'"
                        class="rounded-full py-2 text-xs font-bold transition">English</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Section Order & Visibility Card --}}
    <div class="rounded-2xl bg-white p-4 shadow-xs ring-1 ring-black/5">
        <div class="mb-3 flex items-center justify-between">
            <h3 class="text-xs font-extrabold uppercase tracking-wider text-neutral-400">Urutan & Visibilitas Bagian</h3>
            <span class="text-[10px] font-semibold text-neutral-400">Seret / klik panah</span>
        </div>

        <div class="space-y-1.5">
            <template x-for="(sec, idx) in sectionOrder" :key="sec.key">
                <div
                    draggable="true"
                    @dragstart="onDragStart(idx)"
                    @dragover.prevent
                    @drop="onDrop(idx)"
                    class="flex items-center justify-between gap-2 rounded-xl bg-[#F5F6F8] px-3 py-2 text-xs transition hover:bg-neutral-200/70 cursor-grab active:cursor-grabbing"
                >
                    <div class="flex items-center gap-2.5 min-w-0">
                        <span class="text-neutral-400 select-none">⋮⋮</span>
                        <span class="truncate font-bold" :class="sec.visible ? 'text-[#141414]' : 'text-neutral-400 line-through'" x-text="sectionLabel(sec)"></span>
                    </div>

                    <div class="flex items-center gap-1 shrink-0">
                        <button type="button" @click="moveSection(idx, -1)" :disabled="idx === 0" class="rounded-full p-1 text-neutral-500 hover:bg-white disabled:opacity-30" title="Naik">↑</button>
                        <button type="button" @click="moveSection(idx, 1)" :disabled="idx === sectionOrder.length - 1" class="rounded-full p-1 text-neutral-500 hover:bg-white disabled:opacity-30" title="Turun">↓</button>
                        <button type="button" @click="sec.visible = !sec.visible; markDirty()"
                            :class="sec.visible ? 'bg-[#DDF4E4] text-emerald-800' : 'bg-white text-neutral-400'"
                            class="ml-1 rounded-full px-2.5 py-0.5 text-[10px] font-extrabold transition"
                            x-text="sec.visible ? 'Tampil' : 'Sembunyi'">
                        </button>
                    </div>
                </div>
            </template>
        </div>
    </div>
</div>
