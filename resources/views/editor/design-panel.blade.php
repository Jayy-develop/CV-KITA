<div class="space-y-5">
    {{-- Template Switcher --}}
    <div>
        <h3 class="mb-2 text-xs font-extrabold uppercase tracking-wider text-slate-500">Template CV</h3>
        <div class="grid grid-cols-3 gap-2">
            @foreach ($templates as $tpl)
                <button
                    type="button"
                    @click="templateSlug = '{{ $tpl->slug }}'; markDirty()"
                    :class="templateSlug === '{{ $tpl->slug }}' ? 'border-indigo-600 bg-indigo-50/60 ring-2 ring-indigo-100' : 'border-slate-200 bg-white hover:border-slate-300'"
                    class="flex flex-col items-center rounded-xl border p-2.5 text-center transition"
                >
                    <span class="h-3 w-3 rounded-full mb-1.5" style="background-color: {{ $tpl->default_accent }}"></span>
                    <span class="text-[11px] font-bold text-slate-900 leading-tight">{{ $tpl->name }}</span>
                    <span class="mt-0.5 text-[10px] text-slate-500">{{ $tpl->category }}</span>
                </button>
            @endforeach
        </div>
    </div>

    {{-- Accent Color --}}
    <div>
        <div class="mb-2 flex items-center justify-between">
            <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-500">Warna Aksen</h3>
            <span class="font-mono text-[11px] font-semibold text-slate-500" x-text="theme.accentColor"></span>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            @foreach ($accentPresets as $preset)
                <button
                    type="button"
                    title="{{ $preset['name'] }}"
                    @click="theme.accentColor = '{{ $preset['hex'] }}'; markDirty()"
                    :class="theme.accentColor.toLowerCase() === '{{ strtolower($preset['hex']) }}' ? 'ring-2 ring-offset-2 ring-slate-900 scale-110' : ''"
                    class="h-7 w-7 rounded-full border border-black/10 transition"
                    style="background-color: {{ $preset['hex'] }}"
                ></button>
            @endforeach
            <label class="flex h-7 cursor-pointer items-center gap-1 rounded-full border border-slate-300 bg-white px-2.5 text-[10px] font-bold text-slate-600 hover:bg-slate-50">
                Custom
                <input type="color" x-model="theme.accentColor" @input="markDirty()" class="h-4 w-4 cursor-pointer border-0 bg-transparent p-0">
            </label>
        </div>
    </div>

    {{-- Typography & Layout --}}
    <div class="grid grid-cols-2 gap-3">
        <div class="col-span-2">
            <label class="mb-1 block text-xs font-extrabold uppercase tracking-wider text-slate-500">Jenis Font</label>
            <select x-model="theme.fontFamily" @change="markDirty()" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-800 outline-none focus:border-indigo-500">
                @foreach (array_keys($fontOptions) as $fontName)
                    <option value="{{ $fontName }}">{{ $fontName }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="mb-1 block text-xs font-extrabold uppercase tracking-wider text-slate-500">Ukuran Teks</label>
            <select x-model="theme.fontSize" @change="markDirty()" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-800 outline-none focus:border-indigo-500">
                <option value="small">Kecil (Padat)</option>
                <option value="normal">Normal (Standar)</option>
                <option value="large">Besar (Lega)</option>
            </select>
        </div>

        <div>
            <label class="mb-1 block text-xs font-extrabold uppercase tracking-wider text-slate-500">Spasi Baris</label>
            <select x-model="theme.lineHeight" @change="markDirty()" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-800 outline-none focus:border-indigo-500">
                <option value="compact">Rapat</option>
                <option value="normal">Normal</option>
                <option value="relaxed">Lega</option>
            </select>
        </div>

        <div>
            <label class="mb-1 block text-xs font-extrabold uppercase tracking-wider text-slate-500">Margin Kertas</label>
            <select x-model="theme.pageMargin" @change="markDirty()" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-800 outline-none focus:border-indigo-500">
                <option value="compact">Rapat (12mm)</option>
                <option value="normal">Normal (16mm)</option>
                <option value="wide">Lebar (20mm)</option>
            </select>
        </div>

        <div>
            <label class="mb-1 block text-xs font-extrabold uppercase tracking-wider text-slate-500">Bahasa Label CV</label>
            <select x-model="language" @change="markDirty()" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-800 outline-none focus:border-indigo-500">
                <option value="id">Bahasa Indonesia</option>
                <option value="en">English</option>
            </select>
        </div>
    </div>

    {{-- Section Order & Visibility --}}
    <div>
        <div class="mb-2 flex items-center justify-between">
            <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-500">Urutan & Visibilitas Bagian</h3>
            <span class="text-[10px] text-slate-400">Seret atau pakai panah</span>
        </div>

        <div class="space-y-1.5">
            <template x-for="(sec, idx) in sectionOrder" :key="sec.key">
                <div
                    draggable="true"
                    @dragstart="onDragStart(idx)"
                    @dragover.prevent
                    @drop="onDrop(idx)"
                    class="flex items-center justify-between gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs transition hover:border-indigo-300 cursor-grab active:cursor-grabbing"
                >
                    <div class="flex items-center gap-2.5 min-w-0">
                        <span class="text-slate-400 select-none">⋮⋮</span>
                        <span class="truncate font-semibold" :class="sec.visible ? 'text-slate-800' : 'text-slate-400 line-through'" x-text="sectionLabel(sec)"></span>
                    </div>

                    <div class="flex items-center gap-1 shrink-0">
                        <button type="button" @click="moveSection(idx, -1)" :disabled="idx === 0" class="rounded p-1 text-slate-500 hover:bg-slate-100 disabled:opacity-30" title="Naik">↑</button>
                        <button type="button" @click="moveSection(idx, 1)" :disabled="idx === sectionOrder.length - 1" class="rounded p-1 text-slate-500 hover:bg-slate-100 disabled:opacity-30" title="Turun">↓</button>
                        <button type="button" @click="sec.visible = !sec.visible; markDirty()"
                            :class="sec.visible ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-400 border-slate-200'"
                            class="ml-1 rounded-lg border px-2 py-0.5 text-[10px] font-bold transition"
                            x-text="sec.visible ? 'Tampil' : 'Sembunyi'">
                        </button>
                    </div>
                </div>
            </template>
        </div>
    </div>
</div>
