{{-- Clean Focused Single-Section Forms (switched via the Carbon left rail) --}}
<div>
    {{-- 01. PERSONAL --}}
    <div x-show="openSection === 'personal'" class="space-y-4">
        <div class="flex items-center justify-between border-b border-zinc-100 pb-3">
            <h2 class="font-display text-lg font-extrabold text-[#09090B]">Data Pribadi</h2>
            <span class="text-xs font-medium text-zinc-400">Bagian Atas CV</span>
        </div>

        <div class="flex items-center gap-3 rounded-md border border-[#09090B]/10 bg-[#F7F7F5] p-3">
            <template x-if="content.personal.photoUrl">
                <img :src="content.personal.photoUrl" alt="Foto" class="h-12 w-12 rounded-md border border-zinc-200 object-cover">
            </template>
            <template x-if="!content.personal.photoUrl">
                <div class="flex h-12 w-12 items-center justify-center rounded-md bg-white font-mono-tech text-[10px] font-bold text-zinc-400 ring-1 ring-zinc-200">FOTO</div>
            </template>
            <div class="flex items-center gap-2">
                <label class="cursor-pointer rounded-md bg-[#09090B] px-3 py-1.5 font-mono-tech text-[10px] font-bold uppercase text-white transition hover:bg-[#0047FF]">
                    <span x-text="isUploadingPhoto ? '...' : 'Unggah'"></span>
                    <input type="file" accept="image/png,image/jpeg,image/webp" @change="uploadPhoto($event)" class="hidden">
                </label>
                <button type="button" x-show="content.personal.photoUrl" @click="removePhoto()" class="font-mono-tech text-[10px] font-bold uppercase text-rose-600 hover:underline">Hapus</button>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label class="mb-1 block font-mono-tech text-[10px] font-bold uppercase text-zinc-500">Nama Lengkap</label>
                <input type="text" x-model="content.personal.fullName" @input="markDirty()" placeholder="Raka Pratama"
                    class="w-full rounded-md border border-[#09090B]/15 bg-[#F7F7F5] px-3 py-2 text-xs font-semibold text-[#09090B] outline-none focus:border-[#0047FF] focus:bg-white">
            </div>
            <div class="sm:col-span-2">
                <label class="mb-1 block text-xs font-bold text-zinc-600">Posisi / Pekerjaan yang Dilamar</label>
                <input type="text" x-model="content.personal.jobTitle" @input="markDirty()" placeholder="Contoh: Staf Administrasi / Desainer / Marketing"
                    class="w-full rounded-md border border-[#09090B]/15 bg-[#F7F7F5] px-3 py-2 text-xs font-semibold text-[#09090B] outline-none focus:border-[#0047FF] focus:bg-white">
            </div>
            <div>
                <label class="mb-1 block font-mono-tech text-[10px] font-bold uppercase text-zinc-500">Email</label>
                <input type="email" x-model="content.personal.email" @input="markDirty()" placeholder="nama@email.com"
                    class="w-full rounded-md border border-[#09090B]/15 bg-[#F7F7F5] px-3 py-2 text-xs font-medium text-[#09090B] outline-none focus:border-[#0047FF] focus:bg-white">
            </div>
            <div>
                <label class="mb-1 block font-mono-tech text-[10px] font-bold uppercase text-zinc-500">Telepon</label>
                <input type="text" x-model="content.personal.phone" @input="markDirty()" placeholder="+62 812-xxxx"
                    class="w-full rounded-md border border-[#09090B]/15 bg-[#F7F7F5] px-3 py-2 text-xs font-medium text-[#09090B] outline-none focus:border-[#0047FF] focus:bg-white">
            </div>
            <div class="sm:col-span-2">
                <label class="mb-1 block font-mono-tech text-[10px] font-bold uppercase text-zinc-500">Domisili</label>
                <input type="text" x-model="content.personal.location" @input="markDirty()" placeholder="Jakarta, Indonesia"
                    class="w-full rounded-md border border-[#09090B]/15 bg-[#F7F7F5] px-3 py-2 text-xs font-medium text-[#09090B] outline-none focus:border-[#0047FF] focus:bg-white">
            </div>
            <div>
                <label class="mb-1 block text-xs font-bold text-zinc-600">Website (Opsional)</label>
                <input type="text" x-model="content.personal.website" @input="markDirty()" placeholder="contoh: nama-kamu.com"
                    class="w-full rounded-md border border-[#09090B]/15 bg-[#F7F7F5] px-3 py-2 text-xs font-medium text-[#09090B] outline-none focus:border-[#0047FF] focus:bg-white">
            </div>
            <div>
                <label class="mb-1 block text-xs font-bold text-zinc-600">LinkedIn (Opsional)</label>
                <input type="text" x-model="content.personal.linkedin" @input="markDirty()" placeholder="linkedin.com/in/nama-kamu"
                    class="w-full rounded-md border border-[#09090B]/15 bg-[#F7F7F5] px-3 py-2 text-xs font-medium text-[#09090B] outline-none focus:border-[#0047FF] focus:bg-white">
            </div>
            <div class="sm:col-span-2">
                <label class="mb-1 block text-xs font-bold text-zinc-600">Media Sosial / Link Karya (Opsional)</label>
                <input type="text" x-model="content.personal.github" @input="markDirty()" placeholder="instagram.com/nama atau link hasil karya"
                    class="w-full rounded-md border border-[#09090B]/15 bg-[#F7F7F5] px-3 py-2 text-xs font-medium text-[#09090B] outline-none focus:border-[#0047FF] focus:bg-white">
            </div>
        </div>
    </div>

    {{-- 02. SUMMARY --}}
    <div x-show="openSection === 'summary'" x-cloak class="space-y-4">
        <div class="flex items-center justify-between border-b border-zinc-100 pb-3">
            <h2 class="font-display text-lg font-extrabold text-[#09090B]">Ringkasan Diri</h2>
            <span class="text-xs text-zinc-400" x-text="(content.summary || '').length + ' karakter'"></span>
        </div>
        <textarea rows="6" x-model="content.summary" @input="markDirty()" placeholder="Tulis 2–4 kalimat tentang pengalaman, keahlian inti, dan pencapaian terbesarmu..."
            class="w-full rounded-md border border-[#09090B]/15 bg-[#F7F7F5] p-3.5 text-xs leading-relaxed text-[#09090B] outline-none focus:border-[#0047FF] focus:bg-white"></textarea>
    </div>

    {{-- 03. EXPERIENCES --}}
    <div x-show="openSection === 'experiences'" x-cloak class="space-y-4">
        <div class="flex items-center justify-between border-b border-zinc-100 pb-3">
            <h2 class="font-display text-lg font-extrabold text-[#09090B]">03 · Pengalaman</h2>
            <button type="button" @click="addExperience()" class="rounded-md bg-[#09090B] px-3 py-1.5 font-mono-tech text-[10px] font-bold uppercase text-[#C8FF00] hover:bg-[#0047FF] hover:text-white">+ Tambah</button>
        </div>

        <div class="space-y-3">
            <template x-for="(exp, idx) in content.experiences" :key="exp.id || idx">
                <div class="rounded-md border border-[#09090B]/12 bg-[#F7F7F5] p-3.5 space-y-2.5">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-extrabold text-[#09090B]" x-text="exp.role || 'Posisi #' + (idx + 1)"></span>
                        <button type="button" @click="removeExperience(idx)" class="font-mono-tech text-[10px] font-bold uppercase text-rose-600 hover:underline">Hapus</button>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <input type="text" x-model="exp.role" @input="markDirty()" placeholder="Jabatan" class="col-span-2 rounded-md border border-[#09090B]/15 bg-white px-2.5 py-2 text-xs font-semibold outline-none focus:border-[#0047FF]">
                        <input type="text" x-model="exp.company" @input="markDirty()" placeholder="Perusahaan" class="rounded-md border border-[#09090B]/15 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-[#0047FF]">
                        <input type="text" x-model="exp.location" @input="markDirty()" placeholder="Lokasi" class="rounded-md border border-[#09090B]/15 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-[#0047FF]">
                        <input type="text" x-model="exp.startDate" @input="markDirty()" placeholder="Mulai" class="rounded-md border border-[#09090B]/15 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-[#0047FF]">
                        <input type="text" x-model="exp.endDate" @input="markDirty()" :disabled="exp.isCurrent" placeholder="Selesai" class="rounded-md border border-[#09090B]/15 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-[#0047FF] disabled:bg-zinc-100">
                    </div>
                    <label class="flex items-center gap-2 text-[11px] font-semibold text-zinc-600">
                        <input type="checkbox" x-model="exp.isCurrent" @change="markDirty()" class="rounded border-zinc-300 text-[#0047FF]">
                        Masih aktif
                    </label>
                    <div class="space-y-1.5 pt-1">
                        <template x-for="(hl, hIdx) in exp.highlights" :key="hIdx">
                            <div class="flex items-start gap-1.5">
                                <textarea rows="2" x-model="exp.highlights[hIdx]" @input="markDirty()" placeholder="Poin pencapaian (sertakan angka % / skala)..."
                                    class="flex-1 rounded-md border border-[#09090B]/15 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-[#0047FF]"></textarea>
                                <button type="button" @click="removeHighlight(idx, hIdx)" class="mt-1 rounded p-1 text-zinc-400 hover:text-rose-600">&times;</button>
                            </div>
                        </template>
                        <button type="button" @click="addHighlight(idx)" class="text-xs font-bold text-[#0047FF] hover:underline">+ Tambah Poin Tugas / Prestasi</button>
                    </div>
                </div>
            </template>
        </div>
    </div>

    {{-- 04. EDUCATIONS --}}
    <div x-show="openSection === 'educations'" x-cloak class="space-y-4">
        <div class="flex items-center justify-between border-b border-zinc-100 pb-3">
            <h2 class="font-display text-lg font-extrabold text-[#09090B]">04 · Pendidikan</h2>
            <button type="button" @click="addEducation()" class="rounded-md bg-[#09090B] px-3 py-1.5 font-mono-tech text-[10px] font-bold uppercase text-[#C8FF00] hover:bg-[#0047FF] hover:text-white">+ Tambah</button>
        </div>

        <div class="space-y-3">
            <template x-for="(edu, idx) in content.educations" :key="edu.id || idx">
                <div class="rounded-md border border-[#09090B]/12 bg-[#F7F7F5] p-3.5 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-extrabold text-[#09090B]" x-text="edu.institution || 'Institusi #' + (idx + 1)"></span>
                        <button type="button" @click="removeEducation(idx)" class="font-mono-tech text-[10px] font-bold uppercase text-rose-600 hover:underline">Hapus</button>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <input type="text" x-model="edu.institution" @input="markDirty()" placeholder="Universitas / Institusi" class="col-span-2 rounded-md border border-[#09090B]/15 bg-white px-2.5 py-2 text-xs font-semibold outline-none focus:border-[#0047FF]">
                        <input type="text" x-model="edu.degree" @input="markDirty()" placeholder="Gelar" class="rounded-md border border-[#09090B]/15 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-[#0047FF]">
                        <input type="text" x-model="edu.field" @input="markDirty()" placeholder="Jurusan" class="rounded-md border border-[#09090B]/15 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-[#0047FF]">
                        <input type="text" x-model="edu.startDate" @input="markDirty()" placeholder="Masuk" class="rounded-md border border-[#09090B]/15 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-[#0047FF]">
                        <input type="text" x-model="edu.endDate" @input="markDirty()" placeholder="Lulus" class="rounded-md border border-[#09090B]/15 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-[#0047FF]">
                        <input type="text" x-model="edu.gpa" @input="markDirty()" placeholder="IPK / GPA" class="col-span-2 rounded-md border border-[#09090B]/15 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-[#0047FF]">
                        <input type="text" x-model="edu.notes" @input="markDirty()" placeholder="Catatan / Prestasi" class="col-span-2 rounded-md border border-[#09090B]/15 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-[#0047FF]">
                    </div>
                </div>
            </template>
        </div>
    </div>

    {{-- 05. SKILLS --}}
    <div x-show="openSection === 'skills'" x-cloak class="space-y-4">
        <div class="flex items-center justify-between border-b border-zinc-100 pb-3">
            <h2 class="font-display text-lg font-extrabold text-[#09090B]">05 · Keahlian</h2>
            <button type="button" @click="addSkill()" class="rounded-md bg-[#09090B] px-3 py-1.5 font-mono-tech text-[10px] font-bold uppercase text-[#C8FF00] hover:bg-[#0047FF] hover:text-white">+ Tambah</button>
        </div>

        <div class="space-y-3">
            <template x-for="(sk, idx) in content.skills" :key="sk.id || idx">
                <div class="rounded-md border border-[#09090B]/12 bg-[#F7F7F5] p-3.5 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-extrabold text-[#09090B]" x-text="sk.category || 'Kategori #' + (idx + 1)"></span>
                        <button type="button" @click="removeSkill(idx)" class="font-mono-tech text-[10px] font-bold uppercase text-rose-600 hover:underline">Hapus</button>
                    </div>
                    <input type="text" x-model="sk.category" @input="markDirty()" placeholder="Kelompok Keahlian (mis. Komputer, Komunikasi, Desain)" class="w-full rounded-md border border-[#09090B]/15 bg-white px-2.5 py-1.5 text-xs font-semibold outline-none focus:border-[#0047FF]">
                    <textarea rows="2" x-model="sk.items" @input="markDirty()" placeholder="Pisahkan dengan koma: Microsoft Excel, Komunikasi, Canva, Kerja Tim" class="w-full rounded-md border border-[#09090B]/15 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-[#0047FF]"></textarea>
                </div>
            </template>
        </div>
    </div>

    {{-- 06. PROJECTS --}}
    <div x-show="openSection === 'projects'" x-cloak class="space-y-4">
        <div class="flex items-center justify-between border-b border-zinc-100 pb-3">
            <h2 class="font-display text-lg font-extrabold text-[#09090B]">06 · Proyek</h2>
            <button type="button" @click="addProject()" class="rounded-md bg-[#09090B] px-3 py-1.5 font-mono-tech text-[10px] font-bold uppercase text-[#C8FF00] hover:bg-[#0047FF] hover:text-white">+ Tambah</button>
        </div>

        <div class="space-y-3">
            <template x-for="(proj, idx) in content.projects" :key="proj.id || idx">
                <div class="rounded-md border border-[#09090B]/12 bg-[#F7F7F5] p-3.5 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-extrabold text-[#09090B]" x-text="proj.name || 'Proyek #' + (idx + 1)"></span>
                        <button type="button" @click="removeProject(idx)" class="font-mono-tech text-[10px] font-bold uppercase text-rose-600 hover:underline">Hapus</button>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <input type="text" x-model="proj.name" @input="markDirty()" placeholder="Nama Proyek" class="col-span-2 rounded-md border border-[#09090B]/15 bg-white px-2.5 py-2 text-xs font-semibold outline-none focus:border-[#0047FF]">
                        <input type="text" x-model="proj.role" @input="markDirty()" placeholder="Peran" class="rounded-md border border-[#09090B]/15 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-[#0047FF]">
                        <input type="text" x-model="proj.date" @input="markDirty()" placeholder="Tahun" class="rounded-md border border-[#09090B]/15 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-[#0047FF]">
                        <input type="text" x-model="proj.url" @input="markDirty()" placeholder="Link proyek" class="col-span-2 rounded-md border border-[#09090B]/15 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-[#0047FF]">
                        <textarea rows="2" x-model="proj.description" @input="markDirty()" placeholder="Deskripsi..." class="col-span-2 rounded-md border border-[#09090B]/15 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-[#0047FF]"></textarea>
                    </div>
                </div>
            </template>
        </div>
    </div>

    {{-- 07. CERTIFICATIONS --}}
    <div x-show="openSection === 'certifications'" x-cloak class="space-y-4">
        <div class="flex items-center justify-between border-b border-zinc-100 pb-3">
            <h2 class="font-display text-lg font-extrabold text-[#09090B]">07 · Sertifikasi</h2>
            <button type="button" @click="addCertification()" class="rounded-md bg-[#09090B] px-3 py-1.5 font-mono-tech text-[10px] font-bold uppercase text-[#C8FF00] hover:bg-[#0047FF] hover:text-white">+ Tambah</button>
        </div>

        <div class="space-y-3">
            <template x-for="(cert, idx) in content.certifications" :key="cert.id || idx">
                <div class="rounded-md border border-[#09090B]/12 bg-[#F7F7F5] p-3.5 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-extrabold text-[#09090B]" x-text="cert.name || 'Sertifikasi #' + (idx + 1)"></span>
                        <button type="button" @click="removeCertification(idx)" class="font-mono-tech text-[10px] font-bold uppercase text-rose-600 hover:underline">Hapus</button>
                    </div>
                    <input type="text" x-model="cert.name" @input="markDirty()" placeholder="Nama Sertifikasi" class="w-full rounded-md border border-[#09090B]/15 bg-white px-2.5 py-1.5 text-xs font-semibold outline-none focus:border-[#0047FF]">
                    <div class="grid grid-cols-3 gap-2">
                        <input type="text" x-model="cert.issuer" @input="markDirty()" placeholder="Penyelenggara" class="col-span-2 rounded-md border border-[#09090B]/15 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-[#0047FF]">
                        <input type="text" x-model="cert.date" @input="markDirty()" placeholder="Tahun" class="rounded-md border border-[#09090B]/15 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-[#0047FF]">
                    </div>
                </div>
            </template>
        </div>
    </div>

    {{-- 08. LANGUAGES --}}
    <div x-show="openSection === 'languages'" x-cloak class="space-y-4">
        <div class="flex items-center justify-between border-b border-zinc-100 pb-3">
            <h2 class="font-display text-lg font-extrabold text-[#09090B]">08 · Bahasa</h2>
            <button type="button" @click="addLanguage()" class="rounded-md bg-[#09090B] px-3 py-1.5 font-mono-tech text-[10px] font-bold uppercase text-[#C8FF00] hover:bg-[#0047FF] hover:text-white">+ Tambah</button>
        </div>

        <div class="space-y-2.5">
            <template x-for="(lg, idx) in content.languages" :key="lg.id || idx">
                <div class="flex items-center gap-2">
                    <input type="text" x-model="lg.name" @input="markDirty()" placeholder="Bahasa" class="flex-1 rounded-md border border-[#09090B]/15 bg-[#F7F7F5] px-2.5 py-2 text-xs font-semibold outline-none focus:border-[#0047FF] focus:bg-white">
                    <input type="text" x-model="lg.level" @input="markDirty()" placeholder="Tingkat" class="flex-1 rounded-md border border-[#09090B]/15 bg-[#F7F7F5] px-2.5 py-2 text-xs outline-none focus:border-[#0047FF] focus:bg-white">
                    <button type="button" @click="removeLanguage(idx)" class="rounded p-1.5 text-zinc-400 hover:bg-rose-50 hover:text-rose-600">&times;</button>
                </div>
            </template>
        </div>
    </div>

    {{-- 09. CUSTOM --}}
    <div x-show="openSection === 'custom'" x-cloak class="space-y-4">
        <div class="flex items-center justify-between border-b border-zinc-100 pb-3">
            <h2 class="font-display text-lg font-extrabold text-[#09090B]">09 · Tambahan</h2>
            <button type="button" @click="addCustomSection()" class="rounded-md bg-[#09090B] px-3 py-1.5 font-mono-tech text-[10px] font-bold uppercase text-[#C8FF00] hover:bg-[#0047FF] hover:text-white">+ Tambah</button>
        </div>

        <div class="space-y-3">
            <template x-for="(cust, idx) in content.customSections" :key="cust.id || idx">
                <div class="rounded-md border border-[#09090B]/12 bg-[#F7F7F5] p-3.5 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-extrabold text-[#09090B]" x-text="cust.title || 'Item #' + (idx + 1)"></span>
                        <button type="button" @click="removeCustomSection(idx)" class="font-mono-tech text-[10px] font-bold uppercase text-rose-600 hover:underline">Hapus</button>
                    </div>
                    <input type="text" x-model="cust.title" @input="markDirty()" placeholder="Judul" class="w-full rounded-md border border-[#09090B]/15 bg-white px-2.5 py-1.5 text-xs font-semibold outline-none focus:border-[#0047FF]">
                    <div class="grid grid-cols-3 gap-2">
                        <input type="text" x-model="cust.subtitle" @input="markDirty()" placeholder="Institusi" class="col-span-2 rounded-md border border-[#09090B]/15 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-[#0047FF]">
                        <input type="text" x-model="cust.date" @input="markDirty()" placeholder="Tahun" class="rounded-md border border-[#09090B]/15 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-[#0047FF]">
                    </div>
                    <textarea rows="2" x-model="cust.description" @input="markDirty()" placeholder="Deskripsi..." class="w-full rounded-md border border-[#09090B]/15 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-[#0047FF]"></textarea>
                </div>
            </template>
        </div>
    </div>
</div>
