<div class="space-y-3">
    {{-- 1. Personal Info --}}
    <div class="overflow-hidden rounded-2xl border border-[#E6E2D8] bg-white shadow-xs">
        <button type="button" @click="openSection = openSection === 'personal' ? '' : 'personal'"
            class="flex w-full items-center justify-between px-4 py-3.5 text-left text-xs font-extrabold text-[#0B2B26] hover:bg-[#FAFAF7]">
            <span class="flex items-center gap-2.5">
                <span class="flex h-6 w-6 items-center justify-center rounded-lg font-mono text-[11px] font-extrabold"
                    :class="openSection === 'personal' ? 'bg-[#0B2B26] text-[#FCD34D]' : 'bg-[#F3EFE6] text-[#0B2B26]/70'">01</span>
                Data Pribadi & Foto
            </span>
            <span class="text-base font-bold text-[#0B2B26]/40" x-text="openSection === 'personal' ? '−' : '+'"></span>
        </button>

        <div x-show="openSection === 'personal'" class="border-t border-[#F3EFE6] p-4 space-y-3">
            <div class="flex items-center gap-3 rounded-xl border border-[#E6E2D8] bg-[#FAFAF7] p-3">
                <template x-if="content.personal.photoUrl">
                    <img :src="content.personal.photoUrl" alt="Foto" class="h-12 w-12 rounded-xl border border-[#E6E2D8] object-cover">
                </template>
                <template x-if="!content.personal.photoUrl">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-white text-xs font-bold text-[#0B2B26]/40 ring-1 ring-[#E6E2D8]">Foto</div>
                </template>
                <div class="flex-1">
                    <div class="text-xs font-bold text-[#0B2B26]">Foto Profil (Opsional)</div>
                    <div class="mt-1 flex items-center gap-2">
                        <label class="cursor-pointer rounded-lg bg-[#0B2B26] px-3 py-1 text-[11px] font-bold text-white transition hover:bg-[#0D9488]">
                            <span x-text="isUploadingPhoto ? 'Mengunggah...' : 'Unggah Foto'"></span>
                            <input type="file" accept="image/png,image/jpeg,image/webp" @change="uploadPhoto($event)" class="hidden">
                        </label>
                        <button type="button" x-show="content.personal.photoUrl" @click="removePhoto()" class="text-[11px] font-bold text-rose-600 hover:underline">Hapus</button>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label class="mb-1 block text-[11px] font-bold text-[#0B2B26]/60">Nama Lengkap</label>
                    <input type="text" x-model="content.personal.fullName" @input="markDirty()" placeholder="Raka Pratama"
                        class="w-full rounded-xl border border-[#E6E2D8] bg-[#FAFAF7] px-3 py-2 text-xs font-medium text-[#0B2B26] outline-none focus:border-[#0D9488] focus:bg-white">
                </div>
                <div class="sm:col-span-2">
                    <label class="mb-1 block text-[11px] font-bold text-[#0B2B26]/60">Posisi / Headline</label>
                    <input type="text" x-model="content.personal.jobTitle" @input="markDirty()" placeholder="Senior Full-Stack Laravel Engineer"
                        class="w-full rounded-xl border border-[#E6E2D8] bg-[#FAFAF7] px-3 py-2 text-xs font-medium text-[#0B2B26] outline-none focus:border-[#0D9488] focus:bg-white">
                </div>
                <div>
                    <label class="mb-1 block text-[11px] font-bold text-[#0B2B26]/60">Email</label>
                    <input type="email" x-model="content.personal.email" @input="markDirty()" placeholder="nama@email.com"
                        class="w-full rounded-xl border border-[#E6E2D8] bg-[#FAFAF7] px-3 py-2 text-xs font-medium text-[#0B2B26] outline-none focus:border-[#0D9488] focus:bg-white">
                </div>
                <div>
                    <label class="mb-1 block text-[11px] font-bold text-[#0B2B26]/60">Nomor Telepon</label>
                    <input type="text" x-model="content.personal.phone" @input="markDirty()" placeholder="+62 812-xxxx-xxxx"
                        class="w-full rounded-xl border border-[#E6E2D8] bg-[#FAFAF7] px-3 py-2 text-xs font-medium text-[#0B2B26] outline-none focus:border-[#0D9488] focus:bg-white">
                </div>
                <div class="sm:col-span-2">
                    <label class="mb-1 block text-[11px] font-bold text-[#0B2B26]/60">Domisili / Lokasi</label>
                    <input type="text" x-model="content.personal.location" @input="markDirty()" placeholder="Jakarta Selatan, Indonesia"
                        class="w-full rounded-xl border border-[#E6E2D8] bg-[#FAFAF7] px-3 py-2 text-xs font-medium text-[#0B2B26] outline-none focus:border-[#0D9488] focus:bg-white">
                </div>
                <div>
                    <label class="mb-1 block text-[11px] font-bold text-[#0B2B26]/60">Website / Portofolio</label>
                    <input type="text" x-model="content.personal.website" @input="markDirty()" placeholder="domainkamu.dev"
                        class="w-full rounded-xl border border-[#E6E2D8] bg-[#FAFAF7] px-3 py-2 text-xs font-medium text-[#0B2B26] outline-none focus:border-[#0D9488] focus:bg-white">
                </div>
                <div>
                    <label class="mb-1 block text-[11px] font-bold text-[#0B2B26]/60">LinkedIn</label>
                    <input type="text" x-model="content.personal.linkedin" @input="markDirty()" placeholder="linkedin.com/in/username"
                        class="w-full rounded-xl border border-[#E6E2D8] bg-[#FAFAF7] px-3 py-2 text-xs font-medium text-[#0B2B26] outline-none focus:border-[#0D9488] focus:bg-white">
                </div>
                <div class="sm:col-span-2">
                    <label class="mb-1 block text-[11px] font-bold text-[#0B2B26]/60">GitHub / Sosial Lain</label>
                    <input type="text" x-model="content.personal.github" @input="markDirty()" placeholder="github.com/username"
                        class="w-full rounded-xl border border-[#E6E2D8] bg-[#FAFAF7] px-3 py-2 text-xs font-medium text-[#0B2B26] outline-none focus:border-[#0D9488] focus:bg-white">
                </div>
            </div>
        </div>
    </div>

    {{-- 2. Summary --}}
    <div class="overflow-hidden rounded-2xl border border-[#E6E2D8] bg-white shadow-xs">
        <button type="button" @click="openSection = openSection === 'summary' ? '' : 'summary'"
            class="flex w-full items-center justify-between px-4 py-3.5 text-left text-xs font-extrabold text-[#0B2B26] hover:bg-[#FAFAF7]">
            <span class="flex items-center gap-2.5">
                <span class="flex h-6 w-6 items-center justify-center rounded-lg font-mono text-[11px] font-extrabold"
                    :class="openSection === 'summary' ? 'bg-[#0B2B26] text-[#FCD34D]' : 'bg-[#F3EFE6] text-[#0B2B26]/70'">02</span>
                Ringkasan Profil
            </span>
            <span class="text-base font-bold text-[#0B2B26]/40" x-text="openSection === 'summary' ? '−' : '+'"></span>
        </button>

        <div x-show="openSection === 'summary'" x-cloak class="border-t border-[#F3EFE6] p-4">
            <textarea rows="4" x-model="content.summary" @input="markDirty()" placeholder="Contoh: Full-Stack Engineer berpengalaman..."
                class="w-full rounded-xl border border-[#E6E2D8] bg-[#FAFAF7] p-3 text-xs leading-relaxed text-[#0B2B26] outline-none focus:border-[#0D9488] focus:bg-white"></textarea>
            <div class="mt-1.5 flex justify-between text-[10px] font-semibold text-[#0B2B26]/45">
                <span>Ideal: 150–350 karakter</span>
                <span x-text="(content.summary || '').length + ' karakter'"></span>
            </div>
        </div>
    </div>

    {{-- 3. Work Experience --}}
    <div class="overflow-hidden rounded-2xl border border-[#E6E2D8] bg-white shadow-xs">
        <button type="button" @click="openSection = openSection === 'experiences' ? '' : 'experiences'"
            class="flex w-full items-center justify-between px-4 py-3.5 text-left text-xs font-extrabold text-[#0B2B26] hover:bg-[#FAFAF7]">
            <span class="flex items-center gap-2.5">
                <span class="flex h-6 w-6 items-center justify-center rounded-lg font-mono text-[11px] font-extrabold"
                    :class="openSection === 'experiences' ? 'bg-[#0B2B26] text-[#FCD34D]' : 'bg-[#F3EFE6] text-[#0B2B26]/70'">03</span>
                Pengalaman Kerja
                <span class="rounded-md bg-[#F3EFE6] px-2 py-0.5 text-[10px] font-bold text-[#0B2B26]/70" x-text="content.experiences.length"></span>
            </span>
            <span class="text-base font-bold text-[#0B2B26]/40" x-text="openSection === 'experiences' ? '−' : '+'"></span>
        </button>

        <div x-show="openSection === 'experiences'" x-cloak class="border-t border-[#F3EFE6] p-3.5 space-y-3">
            <template x-for="(exp, idx) in content.experiences" :key="exp.id || idx">
                <div class="rounded-xl border border-[#E6E2D8] bg-[#FAFAF7] p-3.5 space-y-2.5">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-extrabold text-[#0B2B26]" x-text="exp.role || 'Pengalaman #' + (idx + 1)"></span>
                        <button type="button" @click="removeExperience(idx)" class="text-[11px] font-bold text-rose-600 hover:underline">Hapus</button>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <input type="text" x-model="exp.role" @input="markDirty()" placeholder="Jabatan / Posisi" class="col-span-2 rounded-xl border border-[#E6E2D8] bg-white px-3 py-2 text-xs outline-none focus:border-[#0D9488]">
                        <input type="text" x-model="exp.company" @input="markDirty()" placeholder="Nama Perusahaan" class="rounded-xl border border-[#E6E2D8] bg-white px-3 py-2 text-xs outline-none focus:border-[#0D9488]">
                        <input type="text" x-model="exp.location" @input="markDirty()" placeholder="Lokasi (Jakarta)" class="rounded-xl border border-[#E6E2D8] bg-white px-3 py-2 text-xs outline-none focus:border-[#0D9488]">
                        <input type="text" x-model="exp.startDate" @input="markDirty()" placeholder="Mulai (Mar 2023)" class="rounded-xl border border-[#E6E2D8] bg-white px-3 py-2 text-xs outline-none focus:border-[#0D9488]">
                        <input type="text" x-model="exp.endDate" @input="markDirty()" :disabled="exp.isCurrent" placeholder="Selesai (Feb 2025)" class="rounded-xl border border-[#E6E2D8] bg-white px-3 py-2 text-xs outline-none focus:border-[#0D9488] disabled:bg-[#F3EFE6]">
                    </div>
                    <label class="flex items-center gap-2 text-[11px] font-semibold text-[#0B2B26]/70">
                        <input type="checkbox" x-model="exp.isCurrent" @change="markDirty()" class="rounded border-[#E6E2D8] text-[#0D9488]">
                        Masih bekerja di sini sampai sekarang
                    </label>

                    <div class="space-y-1.5 pt-1">
                        <div class="text-[11px] font-bold text-[#0B2B26]/55">Poin Pencapaian</div>
                        <template x-for="(hl, hIdx) in exp.highlights" :key="hIdx">
                            <div class="flex items-start gap-1.5">
                                <textarea rows="2" x-model="exp.highlights[hIdx]" @input="markDirty()" placeholder="Jelaskan dampak terukur yang kamu buat..."
                                    class="flex-1 rounded-xl border border-[#E6E2D8] bg-white px-3 py-2 text-xs outline-none focus:border-[#0D9488]"></textarea>
                                <button type="button" @click="removeHighlight(idx, hIdx)" class="mt-1 rounded-lg p-1 text-[#0B2B26]/40 hover:bg-rose-50 hover:text-rose-600">&times;</button>
                            </div>
                        </template>
                        <button type="button" @click="addHighlight(idx)" class="text-[11px] font-extrabold text-[#0D9488] hover:underline">+ Tambah Poin Pencapaian</button>
                    </div>
                </div>
            </template>

            <button type="button" @click="addExperience()" class="w-full rounded-xl bg-[#0B2B26] py-2.5 text-xs font-bold text-white transition hover:bg-[#0D9488]">
                + Tambah Pengalaman Kerja
            </button>
        </div>
    </div>

    {{-- 4. Education --}}
    <div class="overflow-hidden rounded-2xl border border-[#E6E2D8] bg-white shadow-xs">
        <button type="button" @click="openSection = openSection === 'educations' ? '' : 'educations'"
            class="flex w-full items-center justify-between px-4 py-3.5 text-left text-xs font-extrabold text-[#0B2B26] hover:bg-[#FAFAF7]">
            <span class="flex items-center gap-2.5">
                <span class="flex h-6 w-6 items-center justify-center rounded-lg font-mono text-[11px] font-extrabold"
                    :class="openSection === 'educations' ? 'bg-[#0B2B26] text-[#FCD34D]' : 'bg-[#F3EFE6] text-[#0B2B26]/70'">04</span>
                Pendidikan
                <span class="rounded-md bg-[#F3EFE6] px-2 py-0.5 text-[10px] font-bold text-[#0B2B26]/70" x-text="content.educations.length"></span>
            </span>
            <span class="text-base font-bold text-[#0B2B26]/40" x-text="openSection === 'educations' ? '−' : '+'"></span>
        </button>

        <div x-show="openSection === 'educations'" x-cloak class="border-t border-[#F3EFE6] p-3.5 space-y-3">
            <template x-for="(edu, idx) in content.educations" :key="edu.id || idx">
                <div class="rounded-xl border border-[#E6E2D8] bg-[#FAFAF7] p-3.5 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-extrabold text-[#0B2B26]" x-text="edu.institution || 'Pendidikan #' + (idx + 1)"></span>
                        <button type="button" @click="removeEducation(idx)" class="text-[11px] font-bold text-rose-600 hover:underline">Hapus</button>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <input type="text" x-model="edu.institution" @input="markDirty()" placeholder="Universitas / Institusi" class="col-span-2 rounded-xl border border-[#E6E2D8] bg-white px-3 py-2 text-xs outline-none focus:border-[#0D9488]">
                        <input type="text" x-model="edu.degree" @input="markDirty()" placeholder="Gelar (S.Kom / S.T.)" class="rounded-xl border border-[#E6E2D8] bg-white px-3 py-2 text-xs outline-none focus:border-[#0D9488]">
                        <input type="text" x-model="edu.field" @input="markDirty()" placeholder="Jurusan" class="rounded-xl border border-[#E6E2D8] bg-white px-3 py-2 text-xs outline-none focus:border-[#0D9488]">
                        <input type="text" x-model="edu.startDate" @input="markDirty()" placeholder="Tahun Masuk" class="rounded-xl border border-[#E6E2D8] bg-white px-3 py-2 text-xs outline-none focus:border-[#0D9488]">
                        <input type="text" x-model="edu.endDate" @input="markDirty()" placeholder="Tahun Lulus" class="rounded-xl border border-[#E6E2D8] bg-white px-3 py-2 text-xs outline-none focus:border-[#0D9488]">
                        <input type="text" x-model="edu.gpa" @input="markDirty()" placeholder="IPK / GPA (opsional)" class="col-span-2 rounded-xl border border-[#E6E2D8] bg-white px-3 py-2 text-xs outline-none focus:border-[#0D9488]">
                        <input type="text" x-model="edu.notes" @input="markDirty()" placeholder="Catatan / Prestasi akademik (opsional)" class="col-span-2 rounded-xl border border-[#E6E2D8] bg-white px-3 py-2 text-xs outline-none focus:border-[#0D9488]">
                    </div>
                </div>
            </template>

            <button type="button" @click="addEducation()" class="w-full rounded-xl bg-[#0B2B26] py-2.5 text-xs font-bold text-white transition hover:bg-[#0D9488]">
                + Tambah Pendidikan
            </button>
        </div>
    </div>

    {{-- 5. Skills --}}
    <div class="overflow-hidden rounded-2xl border border-[#E6E2D8] bg-white shadow-xs">
        <button type="button" @click="openSection = openSection === 'skills' ? '' : 'skills'"
            class="flex w-full items-center justify-between px-4 py-3.5 text-left text-xs font-extrabold text-[#0B2B26] hover:bg-[#FAFAF7]">
            <span class="flex items-center gap-2.5">
                <span class="flex h-6 w-6 items-center justify-center rounded-lg font-mono text-[11px] font-extrabold"
                    :class="openSection === 'skills' ? 'bg-[#0B2B26] text-[#FCD34D]' : 'bg-[#F3EFE6] text-[#0B2B26]/70'">05</span>
                Keahlian (Skills)
                <span class="rounded-md bg-[#F3EFE6] px-2 py-0.5 text-[10px] font-bold text-[#0B2B26]/70" x-text="content.skills.length"></span>
            </span>
            <span class="text-base font-bold text-[#0B2B26]/40" x-text="openSection === 'skills' ? '−' : '+'"></span>
        </button>

        <div x-show="openSection === 'skills'" x-cloak class="border-t border-[#F3EFE6] p-3.5 space-y-3">
            <template x-for="(sk, idx) in content.skills" :key="sk.id || idx">
                <div class="rounded-xl border border-[#E6E2D8] bg-[#FAFAF7] p-3.5 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-extrabold text-[#0B2B26]" x-text="sk.category || 'Kategori #' + (idx + 1)"></span>
                        <button type="button" @click="removeSkill(idx)" class="text-[11px] font-bold text-rose-600 hover:underline">Hapus</button>
                    </div>
                    <input type="text" x-model="sk.category" @input="markDirty()" placeholder="Kategori (Backend, Frontend)"
                        class="w-full rounded-xl border border-[#E6E2D8] bg-white px-3 py-2 text-xs outline-none focus:border-[#0D9488]">
                    <textarea rows="2" x-model="sk.items" @input="markDirty()" placeholder="Pisahkan dengan koma: PHP 8, Laravel, MySQL, Docker"
                        class="w-full rounded-xl border border-[#E6E2D8] bg-white px-3 py-2 text-xs outline-none focus:border-[#0D9488]"></textarea>
                </div>
            </template>

            <button type="button" @click="addSkill()" class="w-full rounded-xl bg-[#0B2B26] py-2.5 text-xs font-bold text-white transition hover:bg-[#0D9488]">
                + Tambah Kelompok Keahlian
            </button>
        </div>
    </div>

    {{-- 6. Projects --}}
    <div class="overflow-hidden rounded-2xl border border-[#E6E2D8] bg-white shadow-xs">
        <button type="button" @click="openSection = openSection === 'projects' ? '' : 'projects'"
            class="flex w-full items-center justify-between px-4 py-3.5 text-left text-xs font-extrabold text-[#0B2B26] hover:bg-[#FAFAF7]">
            <span class="flex items-center gap-2.5">
                <span class="flex h-6 w-6 items-center justify-center rounded-lg font-mono text-[11px] font-extrabold"
                    :class="openSection === 'projects' ? 'bg-[#0B2B26] text-[#FCD34D]' : 'bg-[#F3EFE6] text-[#0B2B26]/70'">06</span>
                Proyek Pilihan
                <span class="rounded-md bg-[#F3EFE6] px-2 py-0.5 text-[10px] font-bold text-[#0B2B26]/70" x-text="content.projects.length"></span>
            </span>
            <span class="text-base font-bold text-[#0B2B26]/40" x-text="openSection === 'projects' ? '−' : '+'"></span>
        </button>

        <div x-show="openSection === 'projects'" x-cloak class="border-t border-[#F3EFE6] p-3.5 space-y-3">
            <template x-for="(proj, idx) in content.projects" :key="proj.id || idx">
                <div class="rounded-xl border border-[#E6E2D8] bg-[#FAFAF7] p-3.5 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-extrabold text-[#0B2B26]" x-text="proj.name || 'Proyek #' + (idx + 1)"></span>
                        <button type="button" @click="removeProject(idx)" class="text-[11px] font-bold text-rose-600 hover:underline">Hapus</button>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <input type="text" x-model="proj.name" @input="markDirty()" placeholder="Nama Proyek" class="col-span-2 rounded-xl border border-[#E6E2D8] bg-white px-3 py-2 text-xs outline-none focus:border-[#0D9488]">
                        <input type="text" x-model="proj.role" @input="markDirty()" placeholder="Peran" class="rounded-xl border border-[#E6E2D8] bg-white px-3 py-2 text-xs outline-none focus:border-[#0D9488]">
                        <input type="text" x-model="proj.date" @input="markDirty()" placeholder="Tahun" class="rounded-xl border border-[#E6E2D8] bg-white px-3 py-2 text-xs outline-none focus:border-[#0D9488]">
                        <input type="text" x-model="proj.url" @input="markDirty()" placeholder="Link proyek (opsional)" class="col-span-2 rounded-xl border border-[#E6E2D8] bg-white px-3 py-2 text-xs outline-none focus:border-[#0D9488]">
                        <textarea rows="2" x-model="proj.description" @input="markDirty()" placeholder="Ringkasan hasil & teknologi..." class="col-span-2 rounded-xl border border-[#E6E2D8] bg-white px-3 py-2 text-xs outline-none focus:border-[#0D9488]"></textarea>
                    </div>
                </div>
            </template>

            <button type="button" @click="addProject()" class="w-full rounded-xl bg-[#0B2B26] py-2.5 text-xs font-bold text-white transition hover:bg-[#0D9488]">
                + Tambah Proyek
            </button>
        </div>
    </div>

    {{-- 7. Certifications --}}
    <div class="overflow-hidden rounded-2xl border border-[#E6E2D8] bg-white shadow-xs">
        <button type="button" @click="openSection = openSection === 'certifications' ? '' : 'certifications'"
            class="flex w-full items-center justify-between px-4 py-3.5 text-left text-xs font-extrabold text-[#0B2B26] hover:bg-[#FAFAF7]">
            <span class="flex items-center gap-2.5">
                <span class="flex h-6 w-6 items-center justify-center rounded-lg font-mono text-[11px] font-extrabold"
                    :class="openSection === 'certifications' ? 'bg-[#0B2B26] text-[#FCD34D]' : 'bg-[#F3EFE6] text-[#0B2B26]/70'">07</span>
                Sertifikasi & Penghargaan
                <span class="rounded-md bg-[#F3EFE6] px-2 py-0.5 text-[10px] font-bold text-[#0B2B26]/70" x-text="content.certifications.length"></span>
            </span>
            <span class="text-base font-bold text-[#0B2B26]/40" x-text="openSection === 'certifications' ? '−' : '+'"></span>
        </button>

        <div x-show="openSection === 'certifications'" x-cloak class="border-t border-[#F3EFE6] p-3.5 space-y-2.5">
            <template x-for="(cert, idx) in content.certifications" :key="cert.id || idx">
                <div class="rounded-xl border border-[#E6E2D8] bg-[#FAFAF7] p-3.5 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-extrabold text-[#0B2B26]" x-text="cert.name || 'Sertifikasi #' + (idx + 1)"></span>
                        <button type="button" @click="removeCertification(idx)" class="text-[11px] font-bold text-rose-600 hover:underline">Hapus</button>
                    </div>
                    <input type="text" x-model="cert.name" @input="markDirty()" placeholder="Nama Sertifikasi / Penghargaan" class="w-full rounded-xl border border-[#E6E2D8] bg-white px-3 py-2 text-xs outline-none focus:border-[#0D9488]">
                    <div class="grid grid-cols-3 gap-2">
                        <input type="text" x-model="cert.issuer" @input="markDirty()" placeholder="Penyelenggara" class="col-span-2 rounded-xl border border-[#E6E2D8] bg-white px-3 py-2 text-xs outline-none focus:border-[#0D9488]">
                        <input type="text" x-model="cert.date" @input="markDirty()" placeholder="Tahun" class="rounded-xl border border-[#E6E2D8] bg-white px-3 py-2 text-xs outline-none focus:border-[#0D9488]">
                    </div>
                </div>
            </template>

            <button type="button" @click="addCertification()" class="w-full rounded-xl bg-[#0B2B26] py-2.5 text-xs font-bold text-white transition hover:bg-[#0D9488]">
                + Tambah Sertifikasi
            </button>
        </div>
    </div>

    {{-- 8. Languages --}}
    <div class="overflow-hidden rounded-2xl border border-[#E6E2D8] bg-white shadow-xs">
        <button type="button" @click="openSection = openSection === 'languages' ? '' : 'languages'"
            class="flex w-full items-center justify-between px-4 py-3.5 text-left text-xs font-extrabold text-[#0B2B26] hover:bg-[#FAFAF7]">
            <span class="flex items-center gap-2.5">
                <span class="flex h-6 w-6 items-center justify-center rounded-lg font-mono text-[11px] font-extrabold"
                    :class="openSection === 'languages' ? 'bg-[#0B2B26] text-[#FCD34D]' : 'bg-[#F3EFE6] text-[#0B2B26]/70'">08</span>
                Bahasa
                <span class="rounded-md bg-[#F3EFE6] px-2 py-0.5 text-[10px] font-bold text-[#0B2B26]/70" x-text="content.languages.length"></span>
            </span>
            <span class="text-base font-bold text-[#0B2B26]/40" x-text="openSection === 'languages' ? '−' : '+'"></span>
        </button>

        <div x-show="openSection === 'languages'" x-cloak class="border-t border-[#F3EFE6] p-3.5 space-y-2.5">
            <template x-for="(lg, idx) in content.languages" :key="lg.id || idx">
                <div class="flex items-center gap-2">
                    <input type="text" x-model="lg.name" @input="markDirty()" placeholder="Bahasa (Inggris)" class="flex-1 rounded-xl border border-[#E6E2D8] bg-[#FAFAF7] px-3 py-2 text-xs outline-none focus:border-[#0D9488] focus:bg-white">
                    <input type="text" x-model="lg.level" @input="markDirty()" placeholder="Tingkat (Profesional)" class="flex-1 rounded-xl border border-[#E6E2D8] bg-[#FAFAF7] px-3 py-2 text-xs outline-none focus:border-[#0D9488] focus:bg-white">
                    <button type="button" @click="removeLanguage(idx)" class="rounded-lg p-1.5 text-[#0B2B26]/40 hover:bg-rose-50 hover:text-rose-600">&times;</button>
                </div>
            </template>

            <button type="button" @click="addLanguage()" class="w-full rounded-xl bg-[#0B2B26] py-2.5 text-xs font-bold text-white transition hover:bg-[#0D9488]">
                + Tambah Bahasa
            </button>
        </div>
    </div>

    {{-- 9. Custom Sections --}}
    <div class="overflow-hidden rounded-2xl border border-[#E6E2D8] bg-white shadow-xs">
        <button type="button" @click="openSection = openSection === 'custom' ? '' : 'custom'"
            class="flex w-full items-center justify-between px-4 py-3.5 text-left text-xs font-extrabold text-[#0B2B26] hover:bg-[#FAFAF7]">
            <span class="flex items-center gap-2.5">
                <span class="flex h-6 w-6 items-center justify-center rounded-lg font-mono text-[11px] font-extrabold"
                    :class="openSection === 'custom' ? 'bg-[#0B2B26] text-[#FCD34D]' : 'bg-[#F3EFE6] text-[#0B2B26]/70'">09</span>
                Bagian Tambahan
                <span class="rounded-md bg-[#F3EFE6] px-2 py-0.5 text-[10px] font-bold text-[#0B2B26]/70" x-text="content.customSections.length"></span>
            </span>
            <span class="text-base font-bold text-[#0B2B26]/40" x-text="openSection === 'custom' ? '−' : '+'"></span>
        </button>

        <div x-show="openSection === 'custom'" x-cloak class="border-t border-[#F3EFE6] p-3.5 space-y-2.5">
            <template x-for="(cust, idx) in content.customSections" :key="cust.id || idx">
                <div class="rounded-xl border border-[#E6E2D8] bg-[#FAFAF7] p-3.5 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-extrabold text-[#0B2B26]" x-text="cust.title || 'Item #' + (idx + 1)"></span>
                        <button type="button" @click="removeCustomSection(idx)" class="text-[11px] font-bold text-rose-600 hover:underline">Hapus</button>
                    </div>
                    <input type="text" x-model="cust.title" @input="markDirty()" placeholder="Judul (Organisasi / Pembicara)" class="w-full rounded-xl border border-[#E6E2D8] bg-white px-3 py-2 text-xs outline-none focus:border-[#0D9488]">
                    <div class="grid grid-cols-3 gap-2">
                        <input type="text" x-model="cust.subtitle" @input="markDirty()" placeholder="Institusi" class="col-span-2 rounded-xl border border-[#E6E2D8] bg-white px-3 py-2 text-xs outline-none focus:border-[#0D9488]">
                        <input type="text" x-model="cust.date" @input="markDirty()" placeholder="Tahun" class="rounded-xl border border-[#E6E2D8] bg-white px-3 py-2 text-xs outline-none focus:border-[#0D9488]">
                    </div>
                    <textarea rows="2" x-model="cust.description" @input="markDirty()" placeholder="Deskripsi singkat..." class="w-full rounded-xl border border-[#E6E2D8] bg-white px-3 py-2 text-xs outline-none focus:border-[#0D9488]"></textarea>
                </div>
            </template>

            <button type="button" @click="addCustomSection()" class="w-full rounded-xl bg-[#0B2B26] py-2.5 text-xs font-bold text-white transition hover:bg-[#0D9488]">
                + Tambah Bagian Kustom
            </button>
        </div>
    </div>
</div>
