<div class="space-y-2.5">
    {{-- 1. Personal Info --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
        <button type="button" @click="openSection = openSection === 'personal' ? '' : 'personal'"
            class="flex w-full items-center justify-between px-4 py-3 text-left text-xs font-bold text-slate-900 hover:bg-slate-50">
            <span class="flex items-center gap-2">
                <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600">1</span>
                Informasi Pribadi & Foto
            </span>
            <span class="text-slate-400" x-text="openSection === 'personal' ? '−' : '+'"></span>
        </button>

        <div x-show="openSection === 'personal'" class="border-t border-slate-100 p-4 space-y-3">
            {{-- Photo upload --}}
            <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 p-3">
                <template x-if="content.personal.photoUrl">
                    <img :src="content.personal.photoUrl" alt="Foto" class="h-12 w-12 rounded-full border border-slate-200 object-cover">
                </template>
                <template x-if="!content.personal.photoUrl">
                    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-slate-200 text-xs font-bold text-slate-500">Foto</div>
                </template>
                <div class="flex-1">
                    <div class="text-xs font-bold text-slate-700">Foto Profil (Opsional)</div>
                    <div class="mt-1 flex items-center gap-2">
                        <label class="cursor-pointer rounded-lg bg-white px-2.5 py-1 text-[11px] font-bold text-slate-700 shadow-xs ring-1 ring-slate-200 hover:bg-slate-100">
                            <span x-text="isUploadingPhoto ? 'Mengunggah...' : 'Unggah Foto'"></span>
                            <input type="file" accept="image/png,image/jpeg,image/webp" @change="uploadPhoto($event)" class="hidden">
                        </label>
                        <button type="button" x-show="content.personal.photoUrl" @click="removePhoto()" class="text-[11px] font-semibold text-rose-600 hover:underline">Hapus</button>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label class="mb-1 block text-[11px] font-semibold text-slate-600">Nama Lengkap</label>
                    <input type="text" x-model="content.personal.fullName" @input="markDirty()" placeholder="Raka Pratama"
                        class="w-full rounded-lg border border-slate-200 px-3 py-2 text-xs outline-none focus:border-indigo-500">
                </div>
                <div class="sm:col-span-2">
                    <label class="mb-1 block text-[11px] font-semibold text-slate-600">Posisi / Headline</label>
                    <input type="text" x-model="content.personal.jobTitle" @input="markDirty()" placeholder="Senior Full-Stack Laravel Engineer"
                        class="w-full rounded-lg border border-slate-200 px-3 py-2 text-xs outline-none focus:border-indigo-500">
                </div>
                <div>
                    <label class="mb-1 block text-[11px] font-semibold text-slate-600">Email</label>
                    <input type="email" x-model="content.personal.email" @input="markDirty()" placeholder="nama@email.com"
                        class="w-full rounded-lg border border-slate-200 px-3 py-2 text-xs outline-none focus:border-indigo-500">
                </div>
                <div>
                    <label class="mb-1 block text-[11px] font-semibold text-slate-600">Nomor Telepon</label>
                    <input type="text" x-model="content.personal.phone" @input="markDirty()" placeholder="+62 812-xxxx-xxxx"
                        class="w-full rounded-lg border border-slate-200 px-3 py-2 text-xs outline-none focus:border-indigo-500">
                </div>
                <div class="sm:col-span-2">
                    <label class="mb-1 block text-[11px] font-semibold text-slate-600">Domisili / Lokasi</label>
                    <input type="text" x-model="content.personal.location" @input="markDirty()" placeholder="Jakarta Selatan, Indonesia"
                        class="w-full rounded-lg border border-slate-200 px-3 py-2 text-xs outline-none focus:border-indigo-500">
                </div>
                <div>
                    <label class="mb-1 block text-[11px] font-semibold text-slate-600">Website / Portofolio</label>
                    <input type="text" x-model="content.personal.website" @input="markDirty()" placeholder="domainkamu.dev"
                        class="w-full rounded-lg border border-slate-200 px-3 py-2 text-xs outline-none focus:border-indigo-500">
                </div>
                <div>
                    <label class="mb-1 block text-[11px] font-semibold text-slate-600">LinkedIn</label>
                    <input type="text" x-model="content.personal.linkedin" @input="markDirty()" placeholder="linkedin.com/in/username"
                        class="w-full rounded-lg border border-slate-200 px-3 py-2 text-xs outline-none focus:border-indigo-500">
                </div>
                <div class="sm:col-span-2">
                    <label class="mb-1 block text-[11px] font-semibold text-slate-600">GitHub / Sosial Lain</label>
                    <input type="text" x-model="content.personal.github" @input="markDirty()" placeholder="github.com/username"
                        class="w-full rounded-lg border border-slate-200 px-3 py-2 text-xs outline-none focus:border-indigo-500">
                </div>
            </div>
        </div>
    </div>

    {{-- 2. Summary --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
        <button type="button" @click="openSection = openSection === 'summary' ? '' : 'summary'"
            class="flex w-full items-center justify-between px-4 py-3 text-left text-xs font-bold text-slate-900 hover:bg-slate-50">
            <span class="flex items-center gap-2">
                <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600">2</span>
                Ringkasan Profil
            </span>
            <span class="text-slate-400" x-text="openSection === 'summary' ? '−' : '+'"></span>
        </button>

        <div x-show="openSection === 'summary'" x-cloak class="border-t border-slate-100 p-4">
            <label class="mb-1.5 block text-[11px] font-semibold text-slate-600">Deskripsikan kekuatan & pencapaian utamamu dalam 2–4 kalimat</label>
            <textarea rows="4" x-model="content.summary" @input="markDirty()" placeholder="Contoh: Full-Stack Engineer berpengalaman..."
                class="w-full rounded-lg border border-slate-200 p-3 text-xs leading-relaxed outline-none focus:border-indigo-500"></textarea>
        </div>
    </div>

    {{-- 3. Work Experience --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
        <button type="button" @click="openSection = openSection === 'experiences' ? '' : 'experiences'"
            class="flex w-full items-center justify-between px-4 py-3 text-left text-xs font-bold text-slate-900 hover:bg-slate-50">
            <span class="flex items-center gap-2">
                <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600">3</span>
                Pengalaman Kerja
                <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold text-slate-600" x-text="content.experiences.length"></span>
            </span>
            <span class="text-slate-400" x-text="openSection === 'experiences' ? '−' : '+'"></span>
        </button>

        <div x-show="openSection === 'experiences'" x-cloak class="border-t border-slate-100 p-3.5 space-y-3">
            <template x-for="(exp, idx) in content.experiences" :key="exp.id || idx">
                <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-3 space-y-2.5">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-bold text-slate-700" x-text="exp.role || 'Pengalaman #' + (idx + 1)"></span>
                        <button type="button" @click="removeExperience(idx)" class="text-[11px] font-semibold text-rose-600 hover:underline">Hapus</button>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <input type="text" x-model="exp.role" @input="markDirty()" placeholder="Jabatan / Posisi" class="col-span-2 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-indigo-500">
                        <input type="text" x-model="exp.company" @input="markDirty()" placeholder="Nama Perusahaan" class="rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-indigo-500">
                        <input type="text" x-model="exp.location" @input="markDirty()" placeholder="Lokasi (mis. Jakarta)" class="rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-indigo-500">
                        <input type="text" x-model="exp.startDate" @input="markDirty()" placeholder="Mulai (Mar 2023)" class="rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-indigo-500">
                        <input type="text" x-model="exp.endDate" @input="markDirty()" :disabled="exp.isCurrent" placeholder="Selesai (Feb 2025)" class="rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-indigo-500 disabled:bg-slate-100">
                    </div>
                    <label class="flex items-center gap-2 text-[11px] font-medium text-slate-600">
                        <input type="checkbox" x-model="exp.isCurrent" @change="markDirty()" class="rounded border-slate-300 text-indigo-600">
                        Masih bekerja di sini sampai sekarang
                    </label>

                    <div class="space-y-1.5 pt-1">
                        <div class="text-[11px] font-semibold text-slate-600">Poin Pencapaian (Bullet Points)</div>
                        <template x-for="(hl, hIdx) in exp.highlights" :key="hIdx">
                            <div class="flex items-start gap-1.5">
                                <textarea rows="2" x-model="exp.highlights[hIdx]" @input="markDirty()" placeholder="Jelaskan dampak terukur yang kamu buat..."
                                    class="flex-1 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-indigo-500"></textarea>
                                <button type="button" @click="removeHighlight(idx, hIdx)" class="mt-1 rounded p-1 text-slate-400 hover:bg-rose-50 hover:text-rose-600">&times;</button>
                            </div>
                        </template>
                        <button type="button" @click="addHighlight(idx)" class="text-[11px] font-bold text-indigo-600 hover:underline">+ Tambah Poin Pencapaian</button>
                    </div>
                </div>
            </template>

            <button type="button" @click="addExperience()" class="w-full rounded-xl border border-dashed border-indigo-300 bg-indigo-50/50 py-2 text-xs font-bold text-indigo-700 transition hover:bg-indigo-50">
                + Tambah Pengalaman Kerja
            </button>
        </div>
    </div>

    {{-- 4. Education --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
        <button type="button" @click="openSection = openSection === 'educations' ? '' : 'educations'"
            class="flex w-full items-center justify-between px-4 py-3 text-left text-xs font-bold text-slate-900 hover:bg-slate-50">
            <span class="flex items-center gap-2">
                <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600">4</span>
                Pendidikan
                <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold text-slate-600" x-text="content.educations.length"></span>
            </span>
            <span class="text-slate-400" x-text="openSection === 'educations' ? '−' : '+'"></span>
        </button>

        <div x-show="openSection === 'educations'" x-cloak class="border-t border-slate-100 p-3.5 space-y-3">
            <template x-for="(edu, idx) in content.educations" :key="edu.id || idx">
                <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-3 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-bold text-slate-700" x-text="edu.institution || 'Pendidikan #' + (idx + 1)"></span>
                        <button type="button" @click="removeEducation(idx)" class="text-[11px] font-semibold text-rose-600 hover:underline">Hapus</button>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <input type="text" x-model="edu.institution" @input="markDirty()" placeholder="Universitas / Institusi" class="col-span-2 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-indigo-500">
                        <input type="text" x-model="edu.degree" @input="markDirty()" placeholder="Gelar (mis. S.Kom / S.T.)" class="rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-indigo-500">
                        <input type="text" x-model="edu.field" @input="markDirty()" placeholder="Jurusan" class="rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-indigo-500">
                        <input type="text" x-model="edu.startDate" @input="markDirty()" placeholder="Tahun Masuk" class="rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-indigo-500">
                        <input type="text" x-model="edu.endDate" @input="markDirty()" placeholder="Tahun Lulus" class="rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-indigo-500">
                        <input type="text" x-model="edu.gpa" @input="markDirty()" placeholder="IPK / GPA (opsional)" class="col-span-2 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-indigo-500">
                        <input type="text" x-model="edu.notes" @input="markDirty()" placeholder="Catatan / Prestasi akademik (opsional)" class="col-span-2 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-indigo-500">
                    </div>
                </div>
            </template>

            <button type="button" @click="addEducation()" class="w-full rounded-xl border border-dashed border-indigo-300 bg-indigo-50/50 py-2 text-xs font-bold text-indigo-700 transition hover:bg-indigo-50">
                + Tambah Pendidikan
            </button>
        </div>
    </div>

    {{-- 5. Skills --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
        <button type="button" @click="openSection = openSection === 'skills' ? '' : 'skills'"
            class="flex w-full items-center justify-between px-4 py-3 text-left text-xs font-bold text-slate-900 hover:bg-slate-50">
            <span class="flex items-center gap-2">
                <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600">5</span>
                Keahlian (Skills)
                <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold text-slate-600" x-text="content.skills.length"></span>
            </span>
            <span class="text-slate-400" x-text="openSection === 'skills' ? '−' : '+'"></span>
        </button>

        <div x-show="openSection === 'skills'" x-cloak class="border-t border-slate-100 p-3.5 space-y-3">
            <template x-for="(sk, idx) in content.skills" :key="sk.id || idx">
                <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-3 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-bold text-slate-700" x-text="sk.category || 'Kategori #' + (idx + 1)"></span>
                        <button type="button" @click="removeSkill(idx)" class="text-[11px] font-semibold text-rose-600 hover:underline">Hapus</button>
                    </div>
                    <input type="text" x-model="sk.category" @input="markDirty()" placeholder="Kategori (mis. Backend, Frontend, Soft Skills)"
                        class="w-full rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-indigo-500">
                    <textarea rows="2" x-model="sk.items" @input="markDirty()" placeholder="Pisahkan dengan koma: PHP 8, Laravel, MySQL, Docker"
                        class="w-full rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-indigo-500"></textarea>
                </div>
            </template>

            <button type="button" @click="addSkill()" class="w-full rounded-xl border border-dashed border-indigo-300 bg-indigo-50/50 py-2 text-xs font-bold text-indigo-700 transition hover:bg-indigo-50">
                + Tambah Kelompok Keahlian
            </button>
        </div>
    </div>

    {{-- 6. Projects --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
        <button type="button" @click="openSection = openSection === 'projects' ? '' : 'projects'"
            class="flex w-full items-center justify-between px-4 py-3 text-left text-xs font-bold text-slate-900 hover:bg-slate-50">
            <span class="flex items-center gap-2">
                <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600">6</span>
                Proyek Pilihan
                <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold text-slate-600" x-text="content.projects.length"></span>
            </span>
            <span class="text-slate-400" x-text="openSection === 'projects' ? '−' : '+'"></span>
        </button>

        <div x-show="openSection === 'projects'" x-cloak class="border-t border-slate-100 p-3.5 space-y-3">
            <template x-for="(proj, idx) in content.projects" :key="proj.id || idx">
                <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-3 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-bold text-slate-700" x-text="proj.name || 'Proyek #' + (idx + 1)"></span>
                        <button type="button" @click="removeProject(idx)" class="text-[11px] font-semibold text-rose-600 hover:underline">Hapus</button>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <input type="text" x-model="proj.name" @input="markDirty()" placeholder="Nama Proyek" class="col-span-2 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-indigo-500">
                        <input type="text" x-model="proj.role" @input="markDirty()" placeholder="Peran (mis. Lead Dev)" class="rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-indigo-500">
                        <input type="text" x-model="proj.date" @input="markDirty()" placeholder="Tahun" class="rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-indigo-500">
                        <input type="text" x-model="proj.url" @input="markDirty()" placeholder="Link proyek (opsional)" class="col-span-2 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-indigo-500">
                        <textarea rows="2" x-model="proj.description" @input="markDirty()" placeholder="Ringkasan hasil & teknologi yang dipakai..." class="col-span-2 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-indigo-500"></textarea>
                    </div>
                </div>
            </template>

            <button type="button" @click="addProject()" class="w-full rounded-xl border border-dashed border-indigo-300 bg-indigo-50/50 py-2 text-xs font-bold text-indigo-700 transition hover:bg-indigo-50">
                + Tambah Proyek
            </button>
        </div>
    </div>

    {{-- 7. Certifications --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
        <button type="button" @click="openSection = openSection === 'certifications' ? '' : 'certifications'"
            class="flex w-full items-center justify-between px-4 py-3 text-left text-xs font-bold text-slate-900 hover:bg-slate-50">
            <span class="flex items-center gap-2">
                <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600">7</span>
                Sertifikasi & Penghargaan
                <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold text-slate-600" x-text="content.certifications.length"></span>
            </span>
            <span class="text-slate-400" x-text="openSection === 'certifications' ? '−' : '+'"></span>
        </button>

        <div x-show="openSection === 'certifications'" x-cloak class="border-t border-slate-100 p-3.5 space-y-2.5">
            <template x-for="(cert, idx) in content.certifications" :key="cert.id || idx">
                <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-3 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-bold text-slate-700" x-text="cert.name || 'Sertifikasi #' + (idx + 1)"></span>
                        <button type="button" @click="removeCertification(idx)" class="text-[11px] font-semibold text-rose-600 hover:underline">Hapus</button>
                    </div>
                    <input type="text" x-model="cert.name" @input="markDirty()" placeholder="Nama Sertifikasi / Penghargaan" class="w-full rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-indigo-500">
                    <div class="grid grid-cols-3 gap-2">
                        <input type="text" x-model="cert.issuer" @input="markDirty()" placeholder="Penyelenggara" class="col-span-2 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-indigo-500">
                        <input type="text" x-model="cert.date" @input="markDirty()" placeholder="Tahun" class="rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-indigo-500">
                    </div>
                </div>
            </template>

            <button type="button" @click="addCertification()" class="w-full rounded-xl border border-dashed border-indigo-300 bg-indigo-50/50 py-2 text-xs font-bold text-indigo-700 transition hover:bg-indigo-50">
                + Tambah Sertifikasi
            </button>
        </div>
    </div>

    {{-- 8. Languages --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
        <button type="button" @click="openSection = openSection === 'languages' ? '' : 'languages'"
            class="flex w-full items-center justify-between px-4 py-3 text-left text-xs font-bold text-slate-900 hover:bg-slate-50">
            <span class="flex items-center gap-2">
                <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600">8</span>
                Bahasa
                <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold text-slate-600" x-text="content.languages.length"></span>
            </span>
            <span class="text-slate-400" x-text="openSection === 'languages' ? '−' : '+'"></span>
        </button>

        <div x-show="openSection === 'languages'" x-cloak class="border-t border-slate-100 p-3.5 space-y-2.5">
            <template x-for="(lg, idx) in content.languages" :key="lg.id || idx">
                <div class="flex items-center gap-2">
                    <input type="text" x-model="lg.name" @input="markDirty()" placeholder="Bahasa (mis. Inggris)" class="flex-1 rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs outline-none focus:border-indigo-500">
                    <input type="text" x-model="lg.level" @input="markDirty()" placeholder="Tingkat (mis. Profesional)" class="flex-1 rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs outline-none focus:border-indigo-500">
                    <button type="button" @click="removeLanguage(idx)" class="rounded p-1 text-slate-400 hover:bg-rose-50 hover:text-rose-600">&times;</button>
                </div>
            </template>

            <button type="button" @click="addLanguage()" class="w-full rounded-xl border border-dashed border-indigo-300 bg-indigo-50/50 py-2 text-xs font-bold text-indigo-700 transition hover:bg-indigo-50">
                + Tambah Bahasa
            </button>
        </div>
    </div>

    {{-- 9. Custom Sections --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
        <button type="button" @click="openSection = openSection === 'custom' ? '' : 'custom'"
            class="flex w-full items-center justify-between px-4 py-3 text-left text-xs font-bold text-slate-900 hover:bg-slate-50">
            <span class="flex items-center gap-2">
                <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600">9</span>
                Bagian Tambahan (Organisasi / Publikasi)
                <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold text-slate-600" x-text="content.customSections.length"></span>
            </span>
            <span class="text-slate-400" x-text="openSection === 'custom' ? '−' : '+'"></span>
        </button>

        <div x-show="openSection === 'custom'" x-cloak class="border-t border-slate-100 p-3.5 space-y-2.5">
            <template x-for="(cust, idx) in content.customSections" :key="cust.id || idx">
                <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-3 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-bold text-slate-700" x-text="cust.title || 'Item #' + (idx + 1)"></span>
                        <button type="button" @click="removeCustomSection(idx)" class="text-[11px] font-semibold text-rose-600 hover:underline">Hapus</button>
                    </div>
                    <input type="text" x-model="cust.title" @input="markDirty()" placeholder="Judul (mis. Pembicara / Organisasi)" class="w-full rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-indigo-500">
                    <div class="grid grid-cols-3 gap-2">
                        <input type="text" x-model="cust.subtitle" @input="markDirty()" placeholder="Subjudul / Institusi" class="col-span-2 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-indigo-500">
                        <input type="text" x-model="cust.date" @input="markDirty()" placeholder="Tahun" class="rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-indigo-500">
                    </div>
                    <textarea rows="2" x-model="cust.description" @input="markDirty()" placeholder="Deskripsi singkat..." class="w-full rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs outline-none focus:border-indigo-500"></textarea>
                </div>
            </template>

            <button type="button" @click="addCustomSection()" class="w-full rounded-xl border border-dashed border-indigo-300 bg-indigo-50/50 py-2 text-xs font-bold text-indigo-700 transition hover:bg-indigo-50">
                + Tambah Bagian Kustom
            </button>
        </div>
    </div>
</div>
