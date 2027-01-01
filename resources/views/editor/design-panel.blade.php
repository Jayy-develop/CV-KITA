<div class="space-y-4">
    {{-- Template Switcher --}}
    <div class="rounded-2xl border border-[#E6E2D8] bg-white p-4 shadow-xs">
        <h3 class="mb-3 text-xs font-extrabold uppercase tracking-wider text-[#0B2B26]/50">Pilih Template</h3>
        <div class="grid grid-cols-3 gap-2.5">
            @foreach ($templates as $tpl)
                <button
                    type="button"
                    @click="templateSlug = '{{ $tpl->slug }}'; markDirty()"
                    :class="templateSlug === '{{ $tpl->slug }}' ? 'border-[#0D9488] bg-[#E6F4F1] ring-2 ring-[#0D9488]/20' : 'border-[#E6E2D8] bg-[#FAFAF7] hover:border-[#0B2B26]/30'"
                    class="flex flex-col items-center rounded-xl border p-3 text-center transition"
                >
                    <span class="mb-2 h-3.5 w-3.5 rounded-md" style="background-color: {{ $tpl->default_accent }}"></span>
                    <span class="text-[11px] font-extrabold text-[#0B2B26] leading-tight">{{ $tpl->name }}</span>
                    <span class="mt-0.5 text-[10px] font-medium text-[#0B2B26]/55">{{ $tpl->category }}</span>
                </button>
            @endforeach
        </div>
    </div>

    {{-- Accent Color --}}
    <div class="rounded-2xl border border-[#E6E2D8] bg-white p-4 shadow-xs">
        <div class="mb-3 flex items-center justify-between">
            <h3 class="text-xs font-extrabold uppercase tracking-wider text-[#0B2B26]/50">Warna Aksen</h3>
            <span class="rounded-md bg-[#F3EFE6] px-2.5 py-0.5 font-mono text-[11px] font-bold text-[#0B2B26]" x-text="theme.accentColor"></span>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <button type="button" title="Deep Forest" @click="theme.accentColor = '#0b2b26'; markDirty()"
                :class="theme.accentColor.toLowerCase() === '#0b2b26' ? 'ring-2 ring-offset-2 ring-[#0B2B26] scale-110' : 'hover:scale-105'"
                class="h-7 w-7 rounded-lg border border-black/10 bg-[#0b2b26] transition"></button>
            <button type="button" title="Jade Teal" @click="theme.accentColor = '#0d9488'; markDirty()"
                :class="theme.accentColor.toLowerCase() === '#0d9488' ? 'ring-2 ring-offset-2 ring-[#0B2B26] scale-110' : 'hover:scale-105'"
                class="h-7 w-7 rounded-lg border border-black/10 bg-[#0d9488] transition"></button>
            @foreach ($accentPresets as $preset)
                <button
                    type="button"
                    title="{{ $preset['name'] }}"
                    @click="theme.accentColor = '{{ $preset['hex'] }}'; markDirty()"
                    :class="theme.accentColor.toLowerCase() === '{{ strtolower($preset['hex']) }}' ? 'ring-2 ring-offset-2 ring-[#0B2B26] scale-110' : 'hover:scale-105'"
                    class="h-7 w-7 rounded-lg border border-black/10 transition"
                    style="background-color: {{ $preset['hex'] }}"
                ></button>
            @endforeach
            <label class="flex h-7 cursor-pointer items-center gap-1 rounded-lg border border-[#E6E2D8] bg-[#FAFAF7] px-2.5 text-[10px] font-extrabold text-[#0B2B26] hover:bg-[#F3EFE6]">
                Custom
                <input type="color" x-model="theme.accentColor" @input="markDirty()" class="h-4 w-4 cursor-pointer border-0 bg-transparent p-0">
            </label>
        </div>
    </div>

    {{-- Typography & Spacing --}}
    <div class="rounded-2xl border border-[#E6E2D8] bg-white p-4 shadow-xs space-y-4">
        <h3 class="text-xs font-extrabold uppercase tracking-wider text-[#0B2B26]/50">Tipografi & Kertas A4</h3>

        <div>
            <label class="mb-1.5 block text-[11px] font-bold text-[#0B2B26]/65">Jenis Font</label>
            <select x-model="theme.fontFamily" @change="markDirty()" class="w-full rounded-xl border border-[#E6E2D8] bg-[#FAFAF7] px-3 py-2.5 text-xs font-bold text-[#0B2B26] outline-none focus:border-[#0D9488] focus:bg-white">
                @foreach (array_keys($fontOptions) as $fontName)
                    <option value="{{ $fontName }}">{{ $fontName }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="mb-1.5 block text-[11px] font-bold text-[#0B2B26]/65">Ukuran Teks</label>
            <div class="grid grid-cols-3 gap-2">
                <button type="button" @click="theme.fontSize = 'small'; markDirty()"
                    :class="theme.fontSize === 'small' ? 'bg-[#0B2B26] text-white' : 'bg-[#F3EFE6] text-[#0B2B26]/70 hover:bg-[#E6E2D8]'"
                    class="rounded-xl py-2 text-[11px] font-extrabold transition">A · Padat</button>
                <button type="button" @click="theme.fontSize = 'normal'; markDirty()"
                    :class="theme.fontSize === 'normal' ? 'bg-[#0B2B26] text-white' : 'bg-[#F3EFE6] text-[#0B2B26]/70 hover:bg-[#E6E2D8]'"
                    class="rounded-xl py-2 text-xs font-extrabold transition">A · Standar</button>
                <button type="button" @click="theme.fontSize = 'large'; markDirty()"
                    :class="theme.fontSize === 'large' ? 'bg-[#0B2B26] text-white' : 'bg-[#F3EFE6] text-[#0B2B26]/70 hover:bg-[#E6E2D8]'"
                    class="rounded-xl py-2 text-sm font-extrabold transition">A · Lega</button>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="mb-1.5 block text-[11px] font-bold text-[#0B2B26]/65">Spasi Baris</label>
                <select x-model="theme.lineHeight" @change="markDirty()" class="w-full rounded-xl border border-[#E6E2D8] bg-[#FAFAF7] px-3 py-2 text-xs font-bold text-[#0B2B26] outline-none focus:border-[#0D9488] focus:bg-white">
                    <option value="compact">Rapat</option>
                    <option value="normal">Normal</option>
                    <option value="relaxed">Lega</option>
                </select>
            </div>

            <div>
                <label class="mb-1.5 block text-[11px] font-bold text-[#0B2B26]/65">Margin Kertas</label>
                <select x-model="theme.pageMargin" @change="markDirty()" class="w-full rounded-xl border border-[#E6E2D8] bg-[#FAFAF7] px-3 py-2 text-xs font-bold text-[#0B2B26] outline-none focus:border-[#0D9488] focus:bg-white">
                    <option value="compact">Rapat (12mm)</option>
                    <option value="normal">Normal (16mm)</option>
                    <option value="wide">Lebar (20mm)</option>
                </select>
            </div>

            <div class="col-span-2">
                <label class="mb-1.5 block text-[11px] font-bold text-[#0B2B26]/65">Bahasa Label CV</label>
                <div class="grid grid-cols-2 gap-2">
                    <button type="button" @click="language = 'id'; markDirty()"
                        :class="language === 'id' ? 'bg-[#0B2B26] text-white' : 'bg-[#F3EFE6] text-[#0B2B26]/70'"
                        class="rounded-xl py-2 text-xs font-bold transition">Bahasa Indonesia</button>
                    <button type="button" @click="language = 'en'; markDirty()"
                        :class="language === 'en' ? 'bg-[#0B2B26] text-white' : 'bg-[#F3EFE6] text-[#0B2B26]/70'"
                        class="rounded-xl py-2 text-xs font-bold transition">English</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Section Order & Visibility --}}
    <div class="rounded-2xl border border-[#E6E2D8] bg-white p-4 shadow-xs">
        <div class="mb-3 flex items-center justify-between">
            <h3 class="text-xs font-extrabold uppercase tracking-wider text-[#0B2B26]/50">Urutan & Visibilitas Bagian</h3>
            <span class="text-[10px] font-semibold text-[#0B2B26]/45">Seret / klik panah</span>
        </div>

        <div class="space-y-1.5">
            <template x-for="(sec, idx) in sectionOrder" :key="sec.key">
                <div
                    draggable="true"
                    @dragstart="onDragStart(idx)"
                    @dragover.prevent
                    @drop="onDrop(idx)"
                    class="flex items-center justify-between gap-2 rounded-xl border border-[#E6E2D8] bg-[#FAFAF7] px-3 py-2 text-xs transition hover:border-[#0D9488] cursor-grab active:cursor-grabbing"
                >
                    <div class="flex items-center gap-2.5 min-w-0">
                        <span class="text-[#0B2B26]/40 select-none">⋮⋮</span>
                        <span class="truncate font-bold" :class="sec.visible ? 'text-[#0B2B26]' : 'text-[#0B2B26]/35 line-through'" x-text="sectionLabel(sec)"></span>
                    </div>

                    <div class="flex items-center gap-1 shrink-0">
                        <button type="button" @click="moveSection(idx, -1)" :disabled="idx === 0" class="rounded-lg p-1 text-[#0B2B26]/60 hover:bg-white disabled:opacity-30" title="Naik">↑</button>
                        <button type="button" @click="moveSection(idx, 1)" :disabled="idx === sectionOrder.length - 1" class="rounded-lg p-1 text-[#0B2B26]/60 hover:bg-white disabled:opacity-30" title="Turun">↓</button>
                        <button type="button" @click="sec.visible = !sec.visible; markDirty()"
                            :class="sec.visible ? 'bg-[#E6F4F1] text-[#0F766E]' : 'bg-white text-[#0B2B26]/40 border border-[#E6E2D8]'"
                            class="ml-1 rounded-lg px-2.5 py-0.5 text-[10px] font-extrabold transition"
                            x-text="sec.visible ? 'Tampil' : 'Sembunyi'">
                        </button>
                    </div>
                </div>
            </template>
        </div>
    </div>
</div>
