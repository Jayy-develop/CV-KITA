<div class="space-y-5">
    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
        <h2 class="text-lg font-extrabold text-slate-900">Desain & Urutan</h2>
        <span class="text-xs font-medium text-slate-400">Tampilan CV</span>
    </div>

    {{-- Template --}}
    <div>
        <div class="mb-2 text-xs font-bold text-slate-500">Pilih Gaya CV</div>
        <div class="grid grid-cols-3 gap-2">
            @foreach ($templates as $tpl)
                <button
                    type="button"
                    @click="templateSlug = '{{ $tpl->slug }}'; markDirty()"
                    :class="templateSlug === '{{ $tpl->slug }}' ? 'border-blue-600 bg-blue-50 text-blue-700 ring-2 ring-blue-100' : 'border-slate-200 bg-slate-50/70 text-slate-700 hover:border-slate-300'"
                    class="flex flex-col items-center rounded-2xl border p-3 text-center transition"
                >
                    <span class="mb-1.5 h-3.5 w-3.5 rounded-full" style="background-color: {{ $tpl->default_accent }}"></span>
                    <span class="text-[11px] font-bold leading-tight">{{ $tpl->name }}</span>
                </button>
            @endforeach
        </div>
    </div>

    {{-- Accent Color --}}
    <div>
        <div class="mb-2 flex items-center justify-between text-xs font-bold text-slate-500">
            <span>Warna Aksen</span>
            <span class="text-[11px] font-semibold text-slate-400" x-text="theme.accentColor"></span>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            @foreach ($accentPresets as $preset)
                <button
                    type="button"
                    title="{{ $preset['name'] }}"
                    @click="theme.accentColor = '{{ $preset['hex'] }}'; markDirty()"
                    :class="theme.accentColor.toLowerCase() === '{{ strtolower($preset['hex']) }}' ? 'ring-2 ring-offset-2 ring-blue-600 scale-110' : 'hover:scale-105'"
                    class="h-7 w-7 rounded-full border border-black/10 transition"
                    style="background-color: {{ $preset['hex'] }}"
                ></button>
            @endforeach
            <label class="flex h-7 cursor-pointer items-center gap-1 rounded-full border border-slate-200 bg-slate-50 px-3 text-[11px] font-bold text-slate-700 hover:bg-slate-100">
                Lainnya
                <input type="color" x-model="theme.accentColor" @input="markDirty()" class="h-3.5 w-3.5 cursor-pointer border-0 bg-transparent p-0">
            </label>
        </div>
    </div>

    {{-- Typography --}}
    <div class="space-y-3 border-t border-slate-100 pt-4">
        <div>
            <label class="mb-1 block text-xs font-bold text-slate-500">Gaya Huruf</label>
            <select x-model="theme.fontFamily" @change="markDirty()" class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-2.5 text-xs font-bold text-slate-900 outline-none focus:border-blue-500 focus:bg-white">
                @foreach (array_keys($fontOptions) as $fontName)
                    <option value="{{ $fontName }}">{{ $fontName }}</option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-3 gap-1.5 text-xs">
            <button type="button" @click="theme.fontSize = 'small'; markDirty()" :class="theme.fontSize === 'small' ? 'bg-blue-600 text-white shadow-xs' : 'bg-slate-100 text-slate-600'" class="rounded-full py-2 font-bold transition">Kecil</button>
            <button type="button" @click="theme.fontSize = 'normal'; markDirty()" :class="theme.fontSize === 'normal' ? 'bg-blue-600 text-white shadow-xs' : 'bg-slate-100 text-slate-600'" class="rounded-full py-2 font-bold transition">Sedang</button>
            <button type="button" @click="theme.fontSize = 'large'; markDirty()" :class="theme.fontSize === 'large' ? 'bg-blue-600 text-white shadow-xs' : 'bg-slate-100 text-slate-600'" class="rounded-full py-2 font-bold transition">Besar</button>
        </div>

        <div class="grid grid-cols-2 gap-2">
            <select x-model="theme.lineHeight" @change="markDirty()" class="rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-2 text-xs font-bold text-slate-800 outline-none focus:border-blue-500">
                <option value="compact">Spasi Rapat</option>
                <option value="normal">Spasi Normal</option>
                <option value="relaxed">Spasi Lega</option>
            </select>
            <select x-model="theme.pageMargin" @change="markDirty()" class="rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-2 text-xs font-bold text-slate-800 outline-none focus:border-blue-500">
                <option value="compact">Margin Rapat</option>
                <option value="normal">Margin Normal</option>
                <option value="wide">Margin Lebar</option>
            </select>
        </div>

        <div class="grid grid-cols-2 gap-1.5 text-xs">
            <button type="button" @click="language = 'id'; markDirty()" :class="language === 'id' ? 'bg-blue-600 text-white shadow-xs' : 'bg-slate-100 text-slate-600'" class="rounded-full py-2 font-bold transition">Bahasa Indonesia</button>
            <button type="button" @click="language = 'en'; markDirty()" :class="language === 'en' ? 'bg-blue-600 text-white shadow-xs' : 'bg-slate-100 text-slate-600'" class="rounded-full py-2 font-bold transition">English</button>
        </div>
    </div>

    {{-- Section Order --}}
    <div class="border-t border-slate-100 pt-4">
        <div class="mb-2 text-xs font-bold text-slate-500">Urutan Bagian CV</div>
        <div class="space-y-1.5">
            <template x-for="(sec, idx) in sectionOrder" :key="sec.key">
                <div
                    draggable="true"
                    @dragstart="onDragStart(idx)"
                    @dragover.prevent
                    @drop="onDrop(idx)"
                    class="flex items-center justify-between gap-2 rounded-xl border border-slate-200/80 bg-slate-50/70 px-3 py-2 text-xs transition hover:border-blue-300 cursor-grab"
                >
                    <div class="flex items-center gap-2 min-w-0">
                        <span class="text-slate-400 select-none">⋮⋮</span>
                        <span class="truncate font-bold" :class="sec.visible ? 'text-slate-800' : 'text-slate-400 line-through'" x-text="sectionLabel(sec)"></span>
                    </div>
                    <div class="flex items-center gap-1 shrink-0">
                        <button type="button" @click="moveSection(idx, -1)" :disabled="idx === 0" class="rounded-full p-1 text-slate-500 hover:bg-white disabled:opacity-30">↑</button>
                        <button type="button" @click="moveSection(idx, 1)" :disabled="idx === sectionOrder.length - 1" class="rounded-full p-1 text-slate-500 hover:bg-white disabled:opacity-30">↓</button>
                        <button type="button" @click="sec.visible = !sec.visible; markDirty()"
                            :class="sec.visible ? 'bg-emerald-100 text-emerald-700' : 'bg-white text-slate-400 border border-slate-200'"
                            class="ml-1 rounded-full px-2.5 py-0.5 text-[10px] font-bold"
                            x-text="sec.visible ? 'Tampil' : 'Sembunyi'"></button>
                    </div>
                </div>
            </template>
        </div>
    </div>
</div>
