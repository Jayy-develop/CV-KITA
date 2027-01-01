<div class="space-y-3">
    {{-- 1. Personal Info --}}
    <div class="overflow-hidden rounded-2xl bg-white shadow-xs ring-1 ring-black/5">
        <button type="button" @click="openSection = openSection === 'personal' ? '' : 'personal'"
            class="flex w-full items-center justify-between px-4 py-3.5 text-left text-xs font-extrabold text-[#141414] hover:bg-neutral-50">
            <span class="flex items-center gap-2.5">
                <span class="flex h-6 w-6 items-center justify-center rounded-full text-[11px] font-extrabold"
                    :class="openSection === 'personal' ? 'bg-[#EA4C2A] text-white' : 'bg-neutral-100 text-neutral-600'">1</span>
                Data Pribadi & Foto
            </span>
            <span class="text-base font-bold text-neutral-400" x-text="openSection === 'personal' ? '−' : '+'"></span>
        </button>

        <div x-show="openSection === 'personal'" class="border-t border-neutral-100 p-4 space-y-3">
            {{-- Photo upload --}}
            <div class="flex items-center gap-3 rounded-2xl bg-[#F5F6F8] p-3">
                <template x-if="content.personal.photoUrl">
                    <img :src="content.personal.photoUrl" alt="Foto" class="h-12 w-12 rounded-full border border-neutral-200 object-cover">
                </template>
                <template x-if="!content.personal.photoUrl">
                    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-white text-xs font-bold text-neutral-400 ring-1 ring-neutral-200">Foto</div>
                </template>
                <div class="flex-1">
                    <div class="text-xs font-bold text-[#141414]">Foto Profil (Opsional)</div>
                    <div class="mt-1 flex items-center gap-2">
                        <label class="cursor-pointer rounded-full bg-[#141414] px-3 py-1 text-[11px] font-bold text-white transition hover:bg-[#EA4C2A]">
                            <span x-text="isUploadingPhoto ? 'Mengunggah...' : 'Unggah Foto'"></span>
                            <input type="file" accept="image/png,image/jpeg,image/webp" @change="uploadPhoto($event)" class="hidden">
                        </label>
                        <button type="button" x-show="content.personal.photoUrl" @click="removePhoto()" class="text-[11px] font-bold text-rose-600 hover:underline">Hapus</button>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label class="mb-1 block text-[11px] font-bold text-neutral-500">Nama Lengkap</label>
                    <input type="text" x-model="content.personal.fullName" @input="markDirty()" placeholder="Raka Pratama"
                        class="w-full rounded-xl border border-neutral-200 bg-neutral-50/70 px-3 py-2 text-xs font-medium text-[#141414] outline-none focus:border-[#EA4C2A] focus:bg-white">
                </div>
                <div class="sm:col-span-2">
                    <label class="mb-1 block text-[11px] font-bold text-neutral-500">Posisi / Headline</label>
                    <input type="text" x-model="content.personal.jobTitle" @input="markDirty()" placeholder="Senior Full-Stack Laravel Engineer"
                        class="w-full rounded-xl border border-neutral-200 bg-neutral-50/70 px-3 py-2 text-xs font-medium text-[#141414] outline-none focus:border-[#EA4C2A] focus:bg-white">
                </div>
                <div>
                    <label class="mb-1 block text-[11px] font-bold text-neutral-500">Email</label>
                    <input type="email" x-model="content.personal.email" @input="markDirty()" placeholder="nama@email.com"
                        class="w-full rounded-xl border border-neutral-200 bg-neutral-50/70 px-3 py-2 text-xs font-medium text-[#141414] outline-none focus:border-[#EA4C2A] focus:bg-white">
                </div>
                <div>
                    <label class="mb-1 block text-[11px] font-bold text-neutral-500">Nomor Telepon</label>
                    <input type="text" x-model="content.personal.phone" @input="markDirty()" placeholder="+62 812-xxxx-xxxx"
                        class="w-full rounded-xl border border-neutral-200 bg-neutral-50/70 px-3 py-2 text-xs font-medium text-[#141414] outline-none focus:border-[#EA4C2A] focus:bg-white">
                </div>
                <div class="sm:col-span-2">
                    <label class="mb-1 block text-[11px] font-bold text-neutral-500">Domisili / Lokasi</label>
                    <input type="text" x-model="content.personal.location" @input="markDirty()" placeholder="Jakarta Selatan, Indonesia"
                        class="w-full rounded-xl border border-neutral-200 bg-neutral-50/70 px-3 py-2 text-xs font-medium text-[#141414] outline-none focus:border-[#EA4C2A] focus:bg-white">
                </div>
                <div>
                    <label class="mb-1 block text-[11px] font-bold text-neutral-500">Website / Portofolio</label>
                    <input type="text" x-model="content.personal.website" @input="markDirty()" placeholder="domainkamu.dev"
                        class="w-full rounded-xl border border-neutral-200 bg-neutral-50/70 px-3 py-2 text-xs font-medium text-[#141414] outline-none focus:border-[#EA4C2A] focus:bg-white">
                </div>
                <div>
                    <label class="mb-1 block text-[11px] font-bold text-neutral-500">LinkedIn</label>
                    <input type="text" x-model="content.personal.linkedin" @input="markDirty()" placeholder="linkedin.com/in/username"
                        class="w-full rounded-xl border border-neutral-200 bg-neutral-50/70 px-3 py-2 text-xs font-medium text-[#141414] outline-none focus:border-[#EA4C2A] focus:bg-white">
                </div>
                <div class="sm:col-span-2">
                    <label class="mb-1 block text-[11px] font-bold text-neutral-500">GitHub / Sosial Lain</label>
                    <input type="text" x-model="content.personal.github" @input="markDirty()" placeholder="github.com/username"
                        class="w-full rounded-xl border border-neutral-200 bg-neutral-50/70 px-3 py-2 text-xs font-medium text-[#141414] outline-none focus:border-[#EA4C2A] focus:bg-white">
                </div>
            </div>
        </div>
    </div>

    {{-- 2. Summary --}}
    <div class="overflow-hidden rounded-2xl bg-white shadow-xs ring-1 ring-black/5">
        <button type="button" @click="openSection = openSection === 'summary' ? '' : 'summary'"
            class="flex w-full items-center justify-between px-4 py-3.5 text-left text-xs font-extrabold text-[#141414] hover:bg-neutral-50">
            <span class="flex items-center gap-2.5">
                <span class="flex h-6 w-6 items-center justify-center rounded-full text-[11px] font-extrabold"
                    :class="openSection === 'summary' ? 'bg-[#EA4C2A] text-white' : 'bg-neutral-100 text-neutral-600'">2</span>
                Ringkasan Profil
            </span>
            <span class="text-base font-bold text-neutral-400" x-text="openSection === 'summary' ? '−' : '+'"></span>
        </button>

        <div x-show="openSection === 'summary'" x-cloak class="border-t border-neutral-100 p-4">
            <textarea rows="4" x-model="content.summary" @input="markDirty()" placeholder="Contoh: Full-Stack Engineer berpengalaman..."
                class="w-full rounded-xl border border-neutral-200 bg-neutral-50/70 p-3 text-xs leading-relaxed text-[#141414] outline-none focus:border-[#EA4C2A] focus:bg-white"></textarea>
            <div class="mt-1.5 flex justify-between text-[10px] font-semibold text-neutral-400">
                <span>Ideal: 150–350 karakter</span>
                <span x-text="(content.summary || '').length + ' karakter'"></span>
            </div>
        </div>
    </div>

    {{-- 3. Work Experience --}}
    <div class="overflow-hidden rounded-2xl bg-white shadow-xs ring-1 ring-black/5">
        <button type="button" @click="openSection = openSection === 'experiences' ? '' : 'experiences'"
            class="flex w-full items-center justify-between px-4 py-3.5 text-left text-xs font-extrabold text-[#141414] hover:bg-neutral-50">
            <span class="flex items-center gap-2.5">
                <span class="flex h-6 w-6 items-center justify-center rounded-full text-[11px] font-extrabold"
                    :class="openSection === 'experiences' ? 'bg-[#EA4C2A] text-white' : 'bg-neutral-100 text-neutral-600'">3</span>
                Pengalaman Kerja
                <span class="rounded-full bg-neutral-100 px-2 py-0.5 text-[10px] font-bold text-neutral-600" x-text="content.experiences.length"></span>
            </span>
            <span class="text-base font-bold text-neutral-400" x-text="openSection === 'experiences' ? '−' : '+'"></span>
        </button>

        <div x-show="openSection === 'experiences'" x-cloak class="border-t border-neutral-100 p-3.5 space-y-3">
            <template x-for="(exp, idx) in content.experiences" :key="exp.id || idx">
                <div class="rounded-2xl bg-[#F5F6F8] p-3.5 space-y-2.5">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-extrabold text-[#141414]" x-text="exp.role || 'Pengalaman #' + (idx + 1)"></span>
                        <button type="button" @click="removeExperience(idx)" class="text-[11px] font-bold text-rose-600 hover:underline">Hapus</button>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <input type="text" x-model="exp.role" @input="markDirty()" placeholder="Jabatan / Posisi" class="col-span-2 rounded-xl border border-neutral-200 bg-white px-3 py-2 text-xs outline-none focus:border-[#EA4C2A]">
                        <input type="text" x-model="exp.company" @input="markDirty()" placeholder="Nama Perusahaan" class="rounded-xl border border-neutral-200 bg-white px-3 py-2 text-xs outline-none focus:border-[#EA4C2A]">
                        <input type="text" x-model="exp.location" @input="markDirty()" placeholder="Lokasi (Jakarta)" class="rounded-xl border border-neutral-200 bg-white px-3 py-2 text-xs outline-none focus:border-[#EA4C2A]">
                        <input type="text" x-model="exp.startDate" @input="markDirty()" placeholder="Mulai (Mar 2023)" class="rounded-xl border border-neutral-200 bg-white px-3 py-2 text-xs outline-none focus:border-[#EA4C2A]">
                        <input type="text" x-model="exp.endDate" @input="markDirty()" :disabled="exp.isCurrent" placeholder="Selesai (Feb 2025)" class="rounded-xl border border-neutral-200 bg-white px-3 py-2 text-xs outline-none focus:border-[#EA4C2A] disabled:bg-neutral-100">
                    </div>
                    <label class="flex items-center gap-2 text-[11px] font-semibold text-neutral-600">
                        <input type="checkbox" x-model="exp.isCurrent" @change="markDirty()" class="rounded border-neutral-300 text-[#EA4C2A]">
                        Masih bekerja di sini sampai sekarang
                    </label>

                    <div class="space-y-1.5 pt-1">
                        <div class="text-[11px] font-bold text-neutral-500">Poin Pencapaian</div>
                        <template x-for="(hl, hIdx) in exp.highlights" :key="hIdx">
                            <div class="flex items-start gap-1.5">
                                <textarea rows="2" x-model="exp.highlights[hIdx]" @input="markDirty()" placeholder="Jelaskan dampak terukur yang kamu buat..."
                                    class="flex-1 rounded-xl border border-neutral-200 bg-white px-3 py-2 text-xs outline-none focus:border-[#EA4C2A]"></textarea>
                                <button type="button" @click="removeHighlight(idx, hIdx)" class="mt-1 rounded-full p-1 text-neutral-400 hover:bg-rose-50 hover:text-rose-600">&times;</button>
                            </div>
                        </template>
                        <button type="button" @click="addHighlight(idx)" class="text-[11px] font-extrabold text-[#EA4C2A] hover:underline">+ Tambah Poin Pencapaian</button>
                    </div>
                </div>
            </template>

            <button type="button" @click="addExperience()" class="w-full rounded-full bg-[#141414] py-2.5 text-xs font-bold text-white transition hover:bg-[#EA4C2A]">
                + Tambah Pengalaman Kerja
            </button>
        </div>
    </div>

    {{-- 4. Education --}}
    <div class="overflow-hidden rounded-2xl bg-white shadow-xs ring-1 ring-black/5">
        <button type="button" @click="openSection = openSection === 'educations' ? '' : 'educations'"
            class="flex w-full items-center justify-between px-4 py-3.5 text-left text-xs font-extrabold text-[#141414] hover:bg-neutral-50">
            <span class="flex items-center gap-2.5">
                <span class="flex h-6 w-6 items-center justify-center rounded-full text-[11px] font-extrabold"
                    :class="openSection === 'educations' ? 'bg-[#EA4C2A] text-white' : 'bg-neutral-100 text-neutral-600'">4</span>
                Pendidikan
                <span class="rounded-full bg-neutral-100 px-2 py-0.5 text-[10px] font-bold text-neutral-600" x-text="content.educations.length"></span>
            </span>
            <span class="text-base font-bold text-neutral-400" x-text="openSection === 'educations' ? '−' : '+'"></span>
        </button>

        <div x-show="openSection === 'educations'" x-cloak class="border-t border-neutral-100 p-3.5 space-y-3">
            <template x-for="(edu, idx) in content.educations" :key="edu.id || idx">
                <div class="rounded-2xl bg-[#F5F6F8] p-3.5 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-extrabold text-[#141414]" x-text="edu.institution || 'Pendidikan #' + (idx + 1)"></span>
                        <button type="button" @click="removeEducation(idx)" class="text-[11px] font-bold text-rose-600 hover:underline">Hapus</button>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <input type="text" x-model="edu.institution" @input="markDirty()" placeholder="Universitas / Institusi" class="col-span-2 rounded-xl border border-neutral-200 bg-white px-3 py-2 text-xs outline-none focus:border-[#EA4C2A]">
                        <input type="text" x-model="edu.degree" @input="markDirty()" placeholder="Gelar (S.Kom / S.T.)" class="rounded-xl border border-neutral-200 bg-white px-3 py-2 text-xs outline-none focus:border-[#EA4C2A]">
                        <input type="text" x-model="edu.field" @input="markDirty()" placeholder="Jurusan" class="rounded-xl border border-neutral-200 bg-white px-3 py-2 text-xs outline-none focus:border-[#EA4C2A]">
                        <input type="text" x-model="edu.startDate" @input="markDirty()" placeholder="Tahun Masuk" class="rounded-xl border border-neutral-200 bg-white px-3 py-2 text-xs outline-none focus:border-[#EA4C2A]">
                        <input type="text" x-model="edu.endDate" @input="markDirty()" placeholder="Tahun Lulus" class="rounded-xl border border-neutral-200 bg-white px-3 py-2 text-xs outline-none focus:border-[#EA4C2A]">
                        <input type="text" x-model="edu.gpa" @input="markDirty()" placeholder="IPK / GPA (opsional)" class="col-span-2 rounded-xl border border-neutral-200 bg-white px-3 py-2 text-xs outline-none focus:border-[#EA4C2A]">
                        <input type="text" x-model="edu.notes" @input="markDirty()" placeholder="Catatan / Prestasi akademik (opsional)" class="col-span-2 rounded-xl border border-neutral-200 bg-white px-3 py-2 text-xs outline-none focus:border-[#EA4C2A]">
                    </div>
                </div>
            </template>

            <button type="button" @click="addEducation()" class="w-full rounded-full bg-[#141414] py-2.5 text-xs font-bold text-white transition hover:bg-[#EA4C2A]">
                + Tambah Pendidikan
            </button>
        </div>
    </div>

    {{-- 5. Skills --}}
    <div class="overflow-hidden rounded-2xl bg-white shadow-xs ring-1 ring-black/5">
        <button type="button" @click="openSection = openSection === 'skills' ? '' : 'skills'"
            class="flex w-full items-center justify-between px-4 py-3.5 text-left text-xs font-extrabold text-[#141414] hover:bg-neutral-50">
            <span class="flex items-center gap-2.5">
                <span class="flex h-6 w-6 items-center justify-center rounded-full text-[11px] font-extrabold"
                    :class="openSection === 'skills' ? 'bg-[#EA4C2A] text-white' : 'bg-neutral-100 text-neutral-600'">5</span>
                Keahlian (Skills)
                <span class="rounded-full bg-neutral-100 px-2 py-0.5 text-[10px] font-bold text-neutral-600" x-text="content.skills.length"></span>
            </span>
            <span class="text-base font-bold text-neutral-400" x-text="openSection === 'skills' ? '−' : '+'"></span>
        </button>

        <div x-show="openSection === 'skills'" x-cloak class="border-t border-neutral-100 p-3.5 space-y-3">
            <template x-for="(sk, idx) in content.skills" :key="sk.id || idx">
                <div class="rounded-2xl bg-[#F5F6F8] p-3.5 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-extrabold text-[#141414]" x-text="sk.category || 'Kategori #' + (idx + 1)"></span>
                        <button type="button" @click="removeSkill(idx)" class="text-[11px] font-bold text-rose-600 hover:underline">Hapus</button>
                    </div>
                    <input type="text" x-model="sk.category" @input="markDirty()" placeholder="Kategori (mis. Backend, Frontend)"
                        class="w-full rounded-xl border border-neutral-200 bg-white px-3 py-2 text-xs outline-none focus:border-[#EA4C2A]">
                    <textarea rows="2" x-model="sk.items" @input="markDirty()" placeholder="Pisahkan dengan koma: PHP 8, Laravel, MySQL, Docker"
                        class="w-full rounded-xl border border-neutral-200 bg-white px-3 py-2 text-xs outline-none focus:border-[#EA4C2A]"></textarea>
                </div>
            </template>

            <button type="button" @click="addSkill()" class="w-full rounded-full bg-[#141414] py-2.5 text-xs font-bold text-white transition hover:bg-[#EA4C2A]">
                + Tambah Kelompok Keahlian
            </button>
        </div>
    </div>

    {{-- 6. Projects --}}
    <div class="overflow-hidden rounded-2xl bg-white shadow-xs ring-1 ring-black/5">
        <button type="button" @click="openSection = openSection === 'projects' ? '' : 'projects'"
            class="flex w-full items-center justify-between px-4 py-3.5 text-left text-xs font-extrabold text-[#141414] hover:bg-neutral-50">
            <span class="flex items-center gap-2.5">
                <span class="flex h-6 w-6 items-center justify-center rounded-full text-[11px] font-extrabold"
                    :class="openSection === 'projects' ? 'bg-[#EA4C2A] text-white' : 'bg-neutral-100 text-neutral-600'">6</span>
                Proyek Pilihan
                <span class="rounded-full bg-neutral-100 px-2 py-0.5 text-[10px] font-bold text-neutral-600" x-text="content.projects.length"></span>
            </span>
            <span class="text-base font-bold text-neutral-400" x-text="openSection === 'projects' ? '−' : '+'"></span>
        </button>

        <div x-show="openSection === 'projects'" x-cloak class="border-t border-neutral-100 p-3.5 space-y-3">
            <template x-for="(proj, idx) in content.projects" :key="proj.id || idx">
                <div class="rounded-2xl bg-[#F5F6F8] p-3.5 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-extrabold text-[#141414]" x-text="proj.name || 'Proyek #' + (idx + 1)"></span>
                        <button type="button" @click="removeProject(idx)" class="text-[11px] font-bold text-rose-600 hover:underline">Hapus</button>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <input type="text" x-model="proj.name" @input="markDirty()" placeholder="Nama Proyek" class="col-span-2 rounded-xl border border-neutral-200 bg-white px-3 py-2 text-xs outline-none focus:border-[#EA4C2A]">
                        <input type="text" x-model="proj.role" @input="markDirty()" placeholder="Peran" class="rounded-xl border border-neutral-200 bg-white px-3 py-2 text-xs outline-none focus:border-[#EA4C2A]">
                        <input type="text" x-model="proj.date" @input="markDirty()" placeholder="Tahun" class="rounded-xl border border-neutral-200 bg-white px-3 py-2 text-xs outline-none focus:border-[#EA4C2A]">
                        <input type="text" x-model="proj.url" @input="markDirty()" placeholder="Link proyek (opsional)" class="col-span-2 rounded-xl border border-neutral-200 bg-white px-3 py-2 text-xs outline-none focus:border-[#EA4C2A]">
                        <textarea rows="2" x-model="proj.description" @input="markDirty()" placeholder="Ringkasan hasil & teknologi..." class="col-span-2 rounded-xl border border-neutral-200 bg-white px-3 py-2 text-xs outline-none focus:border-[#EA4C2A]"></textarea>
                    </div>
                </div>
            </template>

            <button type="button" @click="addProject()" class="w-full rounded-full bg-[#141414] py-2.5 text-xs font-bold text-white transition hover:bg-[#EA4C2A]">
                + Tambah Proyek
            </button>
        </div>
    </div>

    {{-- 7. Certifications --}}
    <div class="overflow-hidden rounded-2xl bg-white shadow-xs ring-1 ring-black/5">
        <button type="button" @click="openSection = openSection === 'certifications' ? '' : 'certifications'"
            class="flex w-full items-center justify-between px-4 py-3.5 text-left text-xs font-extrabold text-[#141414] hover:bg-neutral-50">
            <span class="flex items-center gap-2.5">
                <span class="flex h-6 w-6 items-center justify-center rounded-full text-[11px] font-extrabold"
                    :class="openSection === 'certifications' ? 'bg-[#EA4C2A] text-white' : 'bg-neutral-100 text-neutral-600'">7</span>
                Sertifikasi & Penghargaan
                <span class="rounded-full bg-neutral-100 px-2 py-0.5 text-[10px] font-bold text-neutral-600" x-text="content.certifications.length"></span>
            </span>
            <span class="text-base font-bold text-neutral-400" x-text="openSection === 'certifications' ? '−' : '+'"></span>
        </button>

        <div x-show="openSection === 'certifications'" x-cloak class="border-t border-neutral-100 p-3.5 space-y-2.5">
            <template x-for="(cert, idx) in content.certifications" :key="cert.id || idx">
                <div class="rounded-2xl bg-[#F5F6F8] p-3.5 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-extrabold text-[#141414]" x-text="cert.name || 'Sertifikasi #' + (idx + 1)"></span>
                        <button type="button" @click="removeCertification(idx)" class="text-[11px] font-bold text-rose-600 hover:underline">Hapus</button>
                    </div>
                    <input type="text" x-model="cert.name" @input="markDirty()" placeholder="Nama Sertifikasi / Penghargaan" class="w-full rounded-xl border border-neutral-200 bg-white px-3 py-2 text-xs outline-none focus:border-[#EA4C2A]">
                    <div class="grid grid-cols-3 gap-2">
                        <input type="text" x-model="cert.issuer" @input="markDirty()" placeholder="Penyelenggara" class="col-span-2 rounded-xl border border-neutral-200 bg-white px-3 py-2 text-xs outline-none focus:border-[#EA4C2A]">
                        <input type="text" x-model="cert.date" @input="markDirty()" placeholder="Tahun" class="rounded-xl border border-neutral-200 bg-white px-3 py-2 text-xs outline-none focus:border-[#EA4C2A]">
                    </div>
                </div>
            </template>

            <button type="button" @click="addCertification()" class="w-full rounded-full bg-[#141414] py-2.5 text-xs font-bold text-white transition hover:bg-[#EA4C2A]">
                + Tambah Sertifikasi
            </button>
        </div>
    </div>

    {{-- 8. Languages --}}
    <div class="overflow-hidden rounded-2xl bg-white shadow-xs ring-1 ring-black/5">
        <button type="button" @click="openSection = openSection === 'languages' ? '' : 'languages'"
            class="flex w-full items-center justify-between px-4 py-3.5 text-left text-xs font-extrabold text-[#141414] hover:bg-neutral-50">
            <span class="flex items-center gap-2.5">
                <span class="flex h-6 w-6 items-center justify-center rounded-full text-[11px] font-extrabold"
                    :class="openSection === 'languages' ? 'bg-[#EA4C2A] text-white' : 'bg-neutral-100 text-neutral-600'">8</span>
                Bahasa
                <span class="rounded-full bg-neutral-100 px-2 py-0.5 text-[10px] font-bold text-neutral-600" x-text="content.languages.length"></span>
            </span>
            <span class="text-base font-bold text-neutral-400" x-text="openSection === 'languages' ? '−' : '+'"></span>
        </button>

        <div x-show="openSection === 'languages'" x-cloak class="border-t border-neutral-100 p-3.5 space-y-2.5">
            <template x-for="(lg, idx) in content.languages" :key="lg.id || idx">
                <div class="flex items-center gap-2">
                    <input type="text" x-model="lg.name" @input="markDirty()" placeholder="Bahasa (mis. Inggris)" class="flex-1 rounded-xl border border-neutral-200 bg-neutral-50/70 px-3 py-2 text-xs outline-none focus:border-[#EA4C2A] focus:bg-white">
                    <input type="text" x-model="lg.level" @input="markDirty()" placeholder="Tingkat (Profesional)" class="flex-1 rounded-xl border border-neutral-200 bg-neutral-50/70 px-3 py-2 text-xs outline-none focus:border-[#EA4C2A] focus:bg-white">
                    <button type="button" @click="removeLanguage(idx)" class="rounded-full p-1.5 text-neutral-400 hover:bg-rose-50 hover:text-rose-600">&times;</button>
                </div>
            </template>

            <button type="button" @click="addLanguage()" class="w-full rounded-full bg-[#141414] py-2.5 text-xs font-bold text-white transition hover:bg-[#EA4C2A]">
                + Tambah Bahasa
            </button>
        </div>
    </div>

    {{-- 9. Custom Sections --}}
    <div class="overflow-hidden rounded-2xl bg-white shadow-xs ring-1 ring-black/5">
        <button type="button" @click="openSection = openSection === 'custom' ? '' : 'custom'"
            class="flex w-full items-center justify-between px-4 py-3.5 text-left text-xs font-extrabold text-[#141414] hover:bg-neutral-50">
            <span class="flex items-center gap-2.5">
                <span class="flex h-6 w-6 items-center justify-center rounded-full text-[11px] font-extrabold"
                    :class="openSection === 'custom' ? 'bg-[#EA4C2A] text-white' : 'bg-neutral-100 text-neutral-600'">9</span>
                Bagian Tambahan
                <span class="rounded-full bg-neutral-100 px-2 py-0.5 text-[10px] font-bold text-neutral-600" x-text="content.customSections.length"></span>
            </span>
            <span class="text-base font-bold text-neutral-400" x-text="openSection === 'custom' ? '−' : '+'"></span>
        </button>

        <div x-show="openSection === 'custom'" x-cloak class="border-t border-neutral-100 p-3.5 space-y-2.5">
            <template x-for="(cust, idx) in content.customSections" :key="cust.id || idx">
                <div class="rounded-2xl bg-[#F5F6F8] p-3.5 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-extrabold text-[#141414]" x-text="cust.title || 'Item #' + (idx + 1)"></span>
                        <button type="button" @click="removeCustomSection(idx)" class="text-[11px] font-bold text-rose-600 hover:underline">Hapus</button>
                    </div>
                    <input type="text" x-model="cust.title" @input="markDirty()" placeholder="Judul (Organisasi / Pembicara)" class="w-full rounded-xl border border-neutral-200 bg-white px-3 py-2 text-xs outline-none focus:border-[#EA4C2A]">
                    <div class="grid grid-cols-3 gap-2">
                        <input type="text" x-model="cust.subtitle" @input="markDirty()" placeholder="Institusi" class="col-span-2 rounded-xl border border-neutral-200 bg-white px-3 py-2 text-xs outline-none focus:border-[#EA4C2A]">
                        <input type="text" x-model="cust.date" @input="markDirty()" placeholder="Tahun" class="rounded-xl border border-neutral-200 bg-white px-3 py-2 text-xs outline-none focus:border-[#EA4C2A]">
                    </div>
                    <textarea rows="2" x-model="cust.description" @input="markDirty()" placeholder="Deskripsi singkat..." class="w-full rounded-xl border border-neutral-200 bg-white px-3 py-2 text-xs outline-none focus:border-[#EA4C2A]"></textarea>
                </div>
            </template>

            <button type="button" @click="addCustomSection()" class="w-full rounded-full bg-[#141414] py-2.5 text-xs font-bold text-white transition hover:bg-[#EA4C2A]">
                + Tambah Bagian Kustom
            </button>
        </div>
    </div>
</div>
