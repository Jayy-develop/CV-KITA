<div class="space-y-2">
    {{-- 1. Personal Info --}}
    <div class="overflow-hidden rounded-md border border-[#09090B]/12 bg-white">
        <button type="button" @click="openSection = openSection === 'personal' ? '' : 'personal'"
            class="flex w-full items-center justify-between px-3.5 py-3 text-left text-xs font-bold text-[#09090B] hover:bg-[#F7F7F5]">
            <span class="flex items-center gap-2.5">
                <span class="rounded-xs px-1.5 py-0.5 font-mono-tech text-[10px] font-bold"
                    :class="openSection === 'personal' ? 'bg-[#09090B] text-[#C8FF00]' : 'bg-[#F7F7F5] text-zinc-500'">01</span>
                Data Pribadi & Foto
            </span>
            <span class="font-mono-tech text-sm font-bold text-zinc-400" x-text="openSection === 'personal' ? '−' : '+'"></span>
        </button>

        <div x-show="openSection === 'personal'" class="border-t border-[#09090B]/10 p-3.5 space-y-3">
            <div class="flex items-center gap-3 rounded-md border border-[#09090B]/10 bg-[#F7F7F5] p-2.5">
                <template x-if="content.personal.photoUrl">
                    <img :src="content.personal.photoUrl" alt="Foto" class="h-11 w-11 rounded-md border border-[#09090B]/15 object-cover">
                </template>
                <template x-if="!content.personal.photoUrl">
                    <div class="flex h-11 w-11 items-center justify-center rounded-md bg-white font-mono-tech text-[10px] font-bold text-zinc-400 ring-1 ring-zinc-200">IMG</div>
                </template>
                <div class="flex-1">
                    <div class="text-xs font-bold text-[#09090B]">Foto Profil (Opsional)</div>
                    <div class="mt-1 flex items-center gap-2">
                        <label class="cursor-pointer rounded-sm bg-[#09090B] px-2.5 py-1 font-mono-tech text-[10px] font-bold uppercase text-white transition hover:bg-[#0047FF]">
                            <span x-text="isUploadingPhoto ? 'UPLOADING...' : 'UNGGAH'"></span>
                            <input type="file" accept="image/png,image/jpeg,image/webp" @change="uploadPhoto($event)" class="hidden">
                        </label>
                        <button type="button" x-show="content.personal.photoUrl" @click="removePhoto()" class="font-mono-tech text-[10px] font-bold uppercase text-rose-600 hover:underline">Hapus</button>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label class="mb-1 block font-mono-tech text-[10px] font-bold uppercase text-zinc-500">Nama Lengkap</label>
                    <input type="text" x-model="content.personal.fullName" @input="markDirty()" placeholder="Raka Pratama"
                        class="w-full rounded-md border border-[#09090B]/15 bg-[#F7F7F5] px-3 py-2 text-xs font-medium text-[#09090B] outline-none focus:border-[#0047FF] focus:bg-white">
                </div>
                <div class="sm:col-span-2">
                    <label class="mb-1 block font-mono-tech text-[10px] font-bold uppercase text-zinc-500">Posisi / Headline</label>
                    <input type="text" x-model="content.personal.jobTitle" @input="markDirty()" placeholder="Senior Full-Stack Laravel Engineer"
                        class="w-full rounded-md border border-[#09090B]/15 bg-[#F7F7F5] px-3 py-2 text-xs font-medium text-[#09090B] outline-none focus:border-[#0047FF] focus:bg-white">
                </div>
                <div>
                    <label class="mb-1 block font-mono-tech text-[10px] font-bold uppercase text-zinc-500">Email</label>
                    <input type="email" x-model="content.personal.email" @input="markDirty()" placeholder="nama@email.com"
                        class="w-full rounded-md border border-[#09090B]/15 bg-[#F7F7F5] px-3 py-2 text-xs font-medium text-[#09090B] outline-none focus:border-[#0047FF] focus:bg-white">
                </div>
                <div>
                    <label class="mb-1 block font-mono-tech text-[10px] font-bold uppercase text-zinc-500">Telepon</label>
                    <input type="text" x-model="content.personal.phone" @input="markDirty()" placeholder="+62 812-xxxx-xxxx"
                        class="w-full rounded-md border border-[#09090B]/15 bg-[#F7F7F5] px-3 py-2 text-xs font-medium text-[#09090B] outline-none focus:border-[#0047FF] focus:bg-white">
                </div>
                <div class="sm:col-span-2">
                    <label class="mb-1 block font-mono-tech text-[10px] font-bold uppercase text-zinc-500">Domisili</label>
                    <input type="text" x-model="content.personal.location" @input="markDirty()" placeholder="Jakarta Selatan, Indonesia"
                        class="w-full rounded-md border border-[#09090B]/15 bg-[#F7F7F5] px-3 py-2 text-xs font-medium text-[#09090B] outline-none focus:border-[#0047FF] focus:bg-white">
                </div>
                <div>
                    <label class="mb-1 block font-mono-tech text-[10px] font-bold uppercase text-zinc-500">Website</label>
                    <input type="text" x-model="content.personal.website" @input="markDirty()" placeholder="domainkamu.dev"
                        class="w-full rounded-md border border-[#09090B]/15 bg-[#F7F7F5] px-3 py-2 text-xs font-medium text-[#09090B] outline-none focus:border-[#0047FF] focus:bg-white">
                </div>
                <div>
                    <label class="mb-1 block font-mono-tech text-[10px] font-bold uppercase text-zinc-500">LinkedIn</label>
                    <input type="text" x-model="content.personal.linkedin" @input="markDirty()" placeholder="linkedin.com/in/username"
                        class="w-full rounded-md border border-[#09090B]/15 bg-[#F7F7F5] px-3 py-2 text-xs font-medium text-[#09090B] outline-none focus:border-[#0047FF] focus:bg-white">
                </div>
                <div class="sm:col-span-2">
                    <label class="mb-1 block font-mono-tech text-[10px] font-bold uppercase text-zinc-500">GitHub / Portofolio</label>
                    <input type="text" x-model="content.personal.github" @input="markDirty()" placeholder="github.com/username"
                        class="w-full rounded-md border border-[#09090B]/15 bg-[#F7F7F5] px-3 py-2 text-xs font-medium text-[#09090B] outline-none focus:border-[#0047FF] focus:bg-white">
                </div>
            </div>
        </div>
    </div>

    {{-- 2. Summary --}}
    <div class="overflow-hidden rounded-md border border-[#09090B]/12 bg-white">
        <button type="button" @click="openSection = openSection === 'summary' ? '' : 'summary'"
            class="flex w-full items-center justify-between px-3.5 py-3 text-left text-xs font-bold text-[#09090B] hover:bg-[#F7F7F5]">
            <span class="flex items-center gap-2.5">
                <span class="rounded-xs px-1.5 py-0.5 font-mono-tech text-[10px] font-bold"
                    :class="openSection === 'summary' ? 'bg-[#09090B] text-[#C8FF00]' : 'bg-[#F7F7F5] text-zinc-500'">02</span>
                Ringkasan Profil
            </span>
            <span class="font-mono-tech text-sm font-bold text-zinc-400" x-text="openSection === 'summary' ? '−' : '+'"></span>
        </button>

        <div x-show="openSection === 'summary'" x-cloak class="border-t border-[#09090B]/10 p-3.5">
            <textarea rows="4" x-model="content.summary" @input="markDirty()" placeholder="Ringkas keahlian utama & pencapaian..."
                class="w-full rounded-md border border-[#09090B]/15 bg-[#F7F7F5] p-3 text-xs leading-relaxed text-[#09090B] outline-none focus:border-[#0047FF] focus:bg-white"></textarea>
            <div class="mt-1.5 flex justify-between font-mono-tech text-[10px] text-zinc-400">
                <span>TARGET: 150–350 CHARS</span>
                <span x-text="(content.summary || '').length + ' CHARS'"></span>
            </div>
        </div>
    </div>

    {{-- 3. Experiences --}}
    <div class="overflow-hidden rounded-md border border-[#09090B]/12 bg-white">
        <button type="button" @click="openSection = openSection === 'experiences' ? '' : 'experiences'"
            class="flex w-full items-center justify-between px-3.5 py-3 text-left text-xs font-bold text-[#09090B] hover:bg-[#F7F7F5]">
            <span class="flex items-center gap-2.5">
                <span class="rounded-xs px-1.5 py-0.5 font-mono-tech text-[10px] font-bold"
                    :class="openSection === 'experiences' ? 'bg-[#09090B] text-[#C8FF00]' : 'bg-[#F7F7F5] text-zinc-500'">03</span>
                Pengalaman Kerja
                <span class="rounded-xs bg-[#F7F7F5] px-1.5 py-0.5 font-mono-tech text-[10px] text-zinc-500" x-text="content.experiences.length"></span>
            </span>
            <span class="font-mono-tech text-sm font-bold text-zinc-400" x-text="openSection === 'experiences' ? '−' : '+'"></span>
        </button>

        <div x-show="openSection === 'experiences'" x-cloak class="border-t border-[#09090B]/10 p-3.5 space-y-3">
            <template x-for="(exp, idx) in content.experiences" :key="exp.id || idx">
                <div class="rounded-md border border-[#09090B]/12 bg-[#F7F7F5] p-3 space-y-2.5">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-[#09090B]" x-text="exp.role || 'Pengalaman #' + (idx + 1)"></span>
                        <button type="button" @click="removeExperience(idx)" class="font-mono-tech text-[10px] font-bold uppercase text-rose-600 hover:underline">Hapus</button>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <input type="text" x-model="exp.role" @input="markDirty()" placeholder="Jabatan / Posisi" class="col-span-2 rounded-md border border-[#09090B]/15 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-[#0047FF]">
                        <input type="text" x-model="exp.company" @input="markDirty()" placeholder="Perusahaan" class="rounded-md border border-[#09090B]/15 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-[#0047FF]">
                        <input type="text" x-model="exp.location" @input="markDirty()" placeholder="Lokasi" class="rounded-md border border-[#09090B]/15 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-[#0047FF]">
                        <input type="text" x-model="exp.startDate" @input="markDirty()" placeholder="Mulai" class="rounded-md border border-[#09090B]/15 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-[#0047FF]">
                        <input type="text" x-model="exp.endDate" @input="markDirty()" :disabled="exp.isCurrent" placeholder="Selesai" class="rounded-md border border-[#09090B]/15 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-[#0047FF] disabled:bg-zinc-100">
                    </div>
                    <label class="flex items-center gap-2 text-[11px] font-semibold text-zinc-600">
                        <input type="checkbox" x-model="exp.isCurrent" @change="markDirty()" class="rounded border-zinc-300 text-[#0047FF]">
                        Masih bekerja di sini
                    </label>

                    <div class="space-y-1.5 pt-1">
                        <div class="font-mono-tech text-[10px] font-bold uppercase text-zinc-500">Poin Pencapaian</div>
                        <template x-for="(hl, hIdx) in exp.highlights" :key="hIdx">
                            <div class="flex items-start gap-1.5">
                                <textarea rows="2" x-model="exp.highlights[hIdx]" @input="markDirty()" placeholder="Dampak terukur..."
                                    class="flex-1 rounded-md border border-[#09090B]/15 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-[#0047FF]"></textarea>
                                <button type="button" @click="removeHighlight(idx, hIdx)" class="mt-1 rounded p-1 text-zinc-400 hover:bg-rose-50 hover:text-rose-600">&times;</button>
                            </div>
                        </template>
                        <button type="button" @click="addHighlight(idx)" class="font-mono-tech text-[10px] font-bold uppercase text-[#0047FF] hover:underline">+ Tambah Bullet</button>
                    </div>
                </div>
            </template>

            <button type="button" @click="addExperience()" class="w-full rounded-md bg-[#09090B] py-2 font-mono-tech text-[11px] font-bold uppercase text-white transition hover:bg-[#0047FF]">
                + Tambah Pengalaman
            </button>
        </div>
    </div>

    {{-- 4. Education --}}
    <div class="overflow-hidden rounded-md border border-[#09090B]/12 bg-white">
        <button type="button" @click="openSection = openSection === 'educations' ? '' : 'educations'"
            class="flex w-full items-center justify-between px-3.5 py-3 text-left text-xs font-bold text-[#09090B] hover:bg-[#F7F7F5]">
            <span class="flex items-center gap-2.5">
                <span class="rounded-xs px-1.5 py-0.5 font-mono-tech text-[10px] font-bold"
                    :class="openSection === 'educations' ? 'bg-[#09090B] text-[#C8FF00]' : 'bg-[#F7F7F5] text-zinc-500'">04</span>
                Pendidikan
                <span class="rounded-xs bg-[#F7F7F5] px-1.5 py-0.5 font-mono-tech text-[10px] text-zinc-500" x-text="content.educations.length"></span>
            </span>
            <span class="font-mono-tech text-sm font-bold text-zinc-400" x-text="openSection === 'educations' ? '−' : '+'"></span>
        </button>

        <div x-show="openSection === 'educations'" x-cloak class="border-t border-[#09090B]/10 p-3.5 space-y-3">
            <template x-for="(edu, idx) in content.educations" :key="edu.id || idx">
                <div class="rounded-md border border-[#09090B]/12 bg-[#F7F7F5] p-3 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-[#09090B]" x-text="edu.institution || 'Pendidikan #' + (idx + 1)"></span>
                        <button type="button" @click="removeEducation(idx)" class="font-mono-tech text-[10px] font-bold uppercase text-rose-600 hover:underline">Hapus</button>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <input type="text" x-model="edu.institution" @input="markDirty()" placeholder="Institusi / Universitas" class="col-span-2 rounded-md border border-[#09090B]/15 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-[#0047FF]">
                        <input type="text" x-model="edu.degree" @input="markDirty()" placeholder="Gelar" class="rounded-md border border-[#09090B]/15 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-[#0047FF]">
                        <input type="text" x-model="edu.field" @input="markDirty()" placeholder="Jurusan" class="rounded-md border border-[#09090B]/15 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-[#0047FF]">
                        <input type="text" x-model="edu.startDate" @input="markDirty()" placeholder="Masuk" class="rounded-md border border-[#09090B]/15 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-[#0047FF]">
                        <input type="text" x-model="edu.endDate" @input="markDirty()" placeholder="Lulus" class="rounded-md border border-[#09090B]/15 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-[#0047FF]">
                        <input type="text" x-model="edu.gpa" @input="markDirty()" placeholder="IPK / GPA" class="col-span-2 rounded-md border border-[#09090B]/15 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-[#0047FF]">
                        <input type="text" x-model="edu.notes" @input="markDirty()" placeholder="Catatan / Prestasi" class="col-span-2 rounded-md border border-[#09090B]/15 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-[#0047FF]">
                    </div>
                </div>
            </template>

            <button type="button" @click="addEducation()" class="w-full rounded-md bg-[#09090B] py-2 font-mono-tech text-[11px] font-bold uppercase text-white transition hover:bg-[#0047FF]">
                + Tambah Pendidikan
            </button>
        </div>
    </div>

    {{-- 5. Skills --}}
    <div class="overflow-hidden rounded-md border border-[#09090B]/12 bg-white">
        <button type="button" @click="openSection = openSection === 'skills' ? '' : 'skills'"
            class="flex w-full items-center justify-between px-3.5 py-3 text-left text-xs font-bold text-[#09090B] hover:bg-[#F7F7F5]">
            <span class="flex items-center gap-2.5">
                <span class="rounded-xs px-1.5 py-0.5 font-mono-tech text-[10px] font-bold"
                    :class="openSection === 'skills' ? 'bg-[#09090B] text-[#C8FF00]' : 'bg-[#F7F7F5] text-zinc-500'">05</span>
                Keahlian (Skills)
                <span class="rounded-xs bg-[#F7F7F5] px-1.5 py-0.5 font-mono-tech text-[10px] text-zinc-500" x-text="content.skills.length"></span>
            </span>
            <span class="font-mono-tech text-sm font-bold text-zinc-400" x-text="openSection === 'skills' ? '−' : '+'"></span>
        </button>

        <div x-show="openSection === 'skills'" x-cloak class="border-t border-[#09090B]/10 p-3.5 space-y-3">
            <template x-for="(sk, idx) in content.skills" :key="sk.id || idx">
                <div class="rounded-md border border-[#09090B]/12 bg-[#F7F7F5] p-3 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-[#09090B]" x-text="sk.category || 'Kategori #' + (idx + 1)"></span>
                        <button type="button" @click="removeSkill(idx)" class="font-mono-tech text-[10px] font-bold uppercase text-rose-600 hover:underline">Hapus</button>
                    </div>
                    <input type="text" x-model="sk.category" @input="markDirty()" placeholder="Kategori" class="w-full rounded-md border border-[#09090B]/15 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-[#0047FF]">
                    <textarea rows="2" x-model="sk.items" @input="markDirty()" placeholder="Pisahkan dengan koma..." class="w-full rounded-md border border-[#09090B]/15 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-[#0047FF]"></textarea>
                </div>
            </template>

            <button type="button" @click="addSkill()" class="w-full rounded-md bg-[#09090B] py-2 font-mono-tech text-[11px] font-bold uppercase text-white transition hover:bg-[#0047FF]">
                + Tambah Keahlian
            </button>
        </div>
    </div>

    {{-- 6. Projects --}}
    <div class="overflow-hidden rounded-md border border-[#09090B]/12 bg-white">
        <button type="button" @click="openSection = openSection === 'projects' ? '' : 'projects'"
            class="flex w-full items-center justify-between px-3.5 py-3 text-left text-xs font-bold text-[#09090B] hover:bg-[#F7F7F5]">
            <span class="flex items-center gap-2.5">
                <span class="rounded-xs px-1.5 py-0.5 font-mono-tech text-[10px] font-bold"
                    :class="openSection === 'projects' ? 'bg-[#09090B] text-[#C8FF00]' : 'bg-[#F7F7F5] text-zinc-500'">06</span>
                Proyek Pilihan
                <span class="rounded-xs bg-[#F7F7F5] px-1.5 py-0.5 font-mono-tech text-[10px] text-zinc-500" x-text="content.projects.length"></span>
            </span>
            <span class="font-mono-tech text-sm font-bold text-zinc-400" x-text="openSection === 'projects' ? '−' : '+'"></span>
        </button>

        <div x-show="openSection === 'projects'" x-cloak class="border-t border-[#09090B]/10 p-3.5 space-y-3">
            <template x-for="(proj, idx) in content.projects" :key="proj.id || idx">
                <div class="rounded-md border border-[#09090B]/12 bg-[#F7F7F5] p-3 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-[#09090B]" x-text="proj.name || 'Proyek #' + (idx + 1)"></span>
                        <button type="button" @click="removeProject(idx)" class="font-mono-tech text-[10px] font-bold uppercase text-rose-600 hover:underline">Hapus</button>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <input type="text" x-model="proj.name" @input="markDirty()" placeholder="Nama Proyek" class="col-span-2 rounded-md border border-[#09090B]/15 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-[#0047FF]">
                        <input type="text" x-model="proj.role" @input="markDirty()" placeholder="Peran" class="rounded-md border border-[#09090B]/15 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-[#0047FF]">
                        <input type="text" x-model="proj.date" @input="markDirty()" placeholder="Tahun" class="rounded-md border border-[#09090B]/15 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-[#0047FF]">
                        <input type="text" x-model="proj.url" @input="markDirty()" placeholder="URL Proyek" class="col-span-2 rounded-md border border-[#09090B]/15 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-[#0047FF]">
                        <textarea rows="2" x-model="proj.description" @input="markDirty()" placeholder="Deskripsi..." class="col-span-2 rounded-md border border-[#09090B]/15 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-[#0047FF]"></textarea>
                    </div>
                </div>
            </template>

            <button type="button" @click="addProject()" class="w-full rounded-md bg-[#09090B] py-2 font-mono-tech text-[11px] font-bold uppercase text-white transition hover:bg-[#0047FF]">
                + Tambah Proyek
            </button>
        </div>
    </div>

    {{-- 7. Certifications --}}
    <div class="overflow-hidden rounded-md border border-[#09090B]/12 bg-white">
        <button type="button" @click="openSection = openSection === 'certifications' ? '' : 'certifications'"
            class="flex w-full items-center justify-between px-3.5 py-3 text-left text-xs font-bold text-[#09090B] hover:bg-[#F7F7F5]">
            <span class="flex items-center gap-2.5">
                <span class="rounded-xs px-1.5 py-0.5 font-mono-tech text-[10px] font-bold"
                    :class="openSection === 'certifications' ? 'bg-[#09090B] text-[#C8FF00]' : 'bg-[#F7F7F5] text-zinc-500'">07</span>
                Sertifikasi & Penghargaan
                <span class="rounded-xs bg-[#F7F7F5] px-1.5 py-0.5 font-mono-tech text-[10px] text-zinc-500" x-text="content.certifications.length"></span>
            </span>
            <span class="font-mono-tech text-sm font-bold text-zinc-400" x-text="openSection === 'certifications' ? '−' : '+'"></span>
        </button>

        <div x-show="openSection === 'certifications'" x-cloak class="border-t border-[#09090B]/10 p-3.5 space-y-2.5">
            <template x-for="(cert, idx) in content.certifications" :key="cert.id || idx">
                <div class="rounded-md border border-[#09090B]/12 bg-[#F7F7F5] p-3 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-[#09090B]" x-text="cert.name || 'Sertifikasi #' + (idx + 1)"></span>
                        <button type="button" @click="removeCertification(idx)" class="font-mono-tech text-[10px] font-bold uppercase text-rose-600 hover:underline">Hapus</button>
                    </div>
                    <input type="text" x-model="cert.name" @input="markDirty()" placeholder="Nama Sertifikasi" class="w-full rounded-md border border-[#09090B]/15 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-[#0047FF]">
                    <div class="grid grid-cols-3 gap-2">
                        <input type="text" x-model="cert.issuer" @input="markDirty()" placeholder="Penyelenggara" class="col-span-2 rounded-md border border-[#09090B]/15 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-[#0047FF]">
                        <input type="text" x-model="cert.date" @input="markDirty()" placeholder="Tahun" class="rounded-md border border-[#09090B]/15 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-[#0047FF]">
                    </div>
                </div>
            </template>

            <button type="button" @click="addCertification()" class="w-full rounded-md bg-[#09090B] py-2 font-mono-tech text-[11px] font-bold uppercase text-white transition hover:bg-[#0047FF]">
                + Tambah Sertifikasi
            </button>
        </div>
    </div>

    {{-- 8. Languages --}}
    <div class="overflow-hidden rounded-md border border-[#09090B]/12 bg-white">
        <button type="button" @click="openSection = openSection === 'languages' ? '' : 'languages'"
            class="flex w-full items-center justify-between px-3.5 py-3 text-left text-xs font-bold text-[#09090B] hover:bg-[#F7F7F5]">
            <span class="flex items-center gap-2.5">
                <span class="rounded-xs px-1.5 py-0.5 font-mono-tech text-[10px] font-bold"
                    :class="openSection === 'languages' ? 'bg-[#09090B] text-[#C8FF00]' : 'bg-[#F7F7F5] text-zinc-500'">08</span>
                Bahasa
                <span class="rounded-xs bg-[#F7F7F5] px-1.5 py-0.5 font-mono-tech text-[10px] text-zinc-500" x-text="content.languages.length"></span>
            </span>
            <span class="font-mono-tech text-sm font-bold text-zinc-400" x-text="openSection === 'languages' ? '−' : '+'"></span>
        </button>

        <div x-show="openSection === 'languages'" x-cloak class="border-t border-[#09090B]/10 p-3.5 space-y-2.5">
            <template x-for="(lg, idx) in content.languages" :key="lg.id || idx">
                <div class="flex items-center gap-2">
                    <input type="text" x-model="lg.name" @input="markDirty()" placeholder="Bahasa" class="flex-1 rounded-md border border-[#09090B]/15 bg-[#F7F7F5] px-2.5 py-1.5 text-xs outline-none focus:border-[#0047FF] focus:bg-white">
                    <input type="text" x-model="lg.level" @input="markDirty()" placeholder="Tingkat" class="flex-1 rounded-md border border-[#09090B]/15 bg-[#F7F7F5] px-2.5 py-1.5 text-xs outline-none focus:border-[#0047FF] focus:bg-white">
                    <button type="button" @click="removeLanguage(idx)" class="rounded p-1 text-zinc-400 hover:bg-rose-50 hover:text-rose-600">&times;</button>
                </div>
            </template>

            <button type="button" @click="addLanguage()" class="w-full rounded-md bg-[#09090B] py-2 font-mono-tech text-[11px] font-bold uppercase text-white transition hover:bg-[#0047FF]">
                + Tambah Bahasa
            </button>
        </div>
    </div>

    {{-- 9. Custom Sections --}}
    <div class="overflow-hidden rounded-md border border-[#09090B]/12 bg-white">
        <button type="button" @click="openSection = openSection === 'custom' ? '' : 'custom'"
            class="flex w-full items-center justify-between px-3.5 py-3 text-left text-xs font-bold text-[#09090B] hover:bg-[#F7F7F5]">
            <span class="flex items-center gap-2.5">
                <span class="rounded-xs px-1.5 py-0.5 font-mono-tech text-[10px] font-bold"
                    :class="openSection === 'custom' ? 'bg-[#09090B] text-[#C8FF00]' : 'bg-[#F7F7F5] text-zinc-500'">09</span>
                Bagian Tambahan
                <span class="rounded-xs bg-[#F7F7F5] px-1.5 py-0.5 font-mono-tech text-[10px] text-zinc-500" x-text="content.customSections.length"></span>
            </span>
            <span class="font-mono-tech text-sm font-bold text-zinc-400" x-text="openSection === 'custom' ? '−' : '+'"></span>
        </button>

        <div x-show="openSection === 'custom'" x-cloak class="border-t border-[#09090B]/10 p-3.5 space-y-2.5">
            <template x-for="(cust, idx) in content.customSections" :key="cust.id || idx">
                <div class="rounded-md border border-[#09090B]/12 bg-[#F7F7F5] p-3 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-[#09090B]" x-text="cust.title || 'Item #' + (idx + 1)"></span>
                        <button type="button" @click="removeCustomSection(idx)" class="font-mono-tech text-[10px] font-bold uppercase text-rose-600 hover:underline">Hapus</button>
                    </div>
                    <input type="text" x-model="cust.title" @input="markDirty()" placeholder="Judul" class="w-full rounded-md border border-[#09090B]/15 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-[#0047FF]">
                    <div class="grid grid-cols-3 gap-2">
                        <input type="text" x-model="cust.subtitle" @input="markDirty()" placeholder="Institusi" class="col-span-2 rounded-md border border-[#09090B]/15 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-[#0047FF]">
                        <input type="text" x-model="cust.date" @input="markDirty()" placeholder="Tahun" class="rounded-md border border-[#09090B]/15 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-[#0047FF]">
                    </div>
                    <textarea rows="2" x-model="cust.description" @input="markDirty()" placeholder="Deskripsi..." class="w-full rounded-md border border-[#09090B]/15 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-[#0047FF]"></textarea>
                </div>
            </template>

            <button type="button" @click="addCustomSection()" class="w-full rounded-md bg-[#09090B] py-2 font-mono-tech text-[11px] font-bold uppercase text-white transition hover:bg-[#0047FF]">
                + Tambah Bagian Kustom
            </button>
        </div>
    </div>
</div>
