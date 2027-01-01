{{-- Clean Friendly Single-Section Forms --}}
<div>
    {{-- 01. PERSONAL --}}
    <div x-show="openSection === 'personal'" class="space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h2 class="text-lg font-extrabold text-slate-900">Data Pribadi</h2>
            <span class="text-xs font-medium text-slate-400">Bagian Atas CV</span>
        </div>

        <div class="flex items-center gap-3.5 rounded-2xl border border-slate-200/80 bg-slate-50/70 p-3.5">
            <template x-if="content.personal.photoUrl">
                <img :src="content.personal.photoUrl" alt="Foto" class="h-12 w-12 rounded-full border border-slate-200 object-cover">
            </template>
            <template x-if="!content.personal.photoUrl">
                <div class="flex h-12 w-12 items-center justify-center rounded-full bg-white text-xs font-bold text-slate-400 ring-1 ring-slate-200">Foto</div>
            </template>
            <div class="flex items-center gap-2">
                <label class="cursor-pointer rounded-full bg-blue-600 px-3.5 py-1.5 text-xs font-bold text-white shadow-xs transition hover:bg-blue-700">
                    <span x-text="isUploadingPhoto ? 'Mengunggah...' : 'Unggah Foto'"></span>
                    <input type="file" accept="image/png,image/jpeg,image/webp" @change="uploadPhoto($event)" class="hidden">
                </label>
                <button type="button" x-show="content.personal.photoUrl" @click="removePhoto()" class="text-xs font-bold text-rose-600 hover:underline">Hapus</button>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label class="mb-1 block text-xs font-bold text-slate-600">Nama Lengkap</label>
                <input type="text" x-model="content.personal.fullName" @input="markDirty()" placeholder="Contoh: Raka Pratama"
                    class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-xs font-semibold text-slate-900 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100">
            </div>
            <div class="sm:col-span-2">
                <label class="mb-1 block text-xs font-bold text-slate-600">Posisi / Pekerjaan yang Dilamar</label>
                <input type="text" x-model="content.personal.jobTitle" @input="markDirty()" placeholder="Contoh: Staf Administrasi / Desainer / Marketing"
                    class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-xs font-semibold text-slate-900 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100">
            </div>
            <div>
                <label class="mb-1 block text-xs font-bold text-slate-600">Email</label>
                <input type="email" x-model="content.personal.email" @input="markDirty()" placeholder="nama@email.com"
                    class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-xs font-medium text-slate-900 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100">
            </div>
            <div>
                <label class="mb-1 block text-xs font-bold text-slate-600">Nomor HP / WhatsApp</label>
                <input type="text" x-model="content.personal.phone" @input="markDirty()" placeholder="0812-xxxx-xxxx"
                    class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-xs font-medium text-slate-900 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100">
            </div>
            <div class="sm:col-span-2">
                <label class="mb-1 block text-xs font-bold text-slate-600">Domisili / Kota</label>
                <input type="text" x-model="content.personal.location" @input="markDirty()" placeholder="Jakarta Selatan, Indonesia"
                    class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-xs font-medium text-slate-900 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100">
            </div>
            <div>
                <label class="mb-1 block text-xs font-bold text-slate-600">Website (Opsional)</label>
                <input type="text" x-model="content.personal.website" @input="markDirty()" placeholder="nama-kamu.com"
                    class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-xs font-medium text-slate-900 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100">
            </div>
            <div>
                <label class="mb-1 block text-xs font-bold text-slate-600">LinkedIn (Opsional)</label>
                <input type="text" x-model="content.personal.linkedin" @input="markDirty()" placeholder="linkedin.com/in/nama"
                    class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-xs font-medium text-slate-900 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100">
            </div>
            <div class="sm:col-span-2">
                <label class="mb-1 block text-xs font-bold text-slate-600">Media Sosial / Link Karya (Opsional)</label>
                <input type="text" x-model="content.personal.github" @input="markDirty()" placeholder="instagram.com/nama atau link portofolio"
                    class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-xs font-medium text-slate-900 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100">
            </div>
        </div>
    </div>

    {{-- 02. SUMMARY --}}
    <div x-show="openSection === 'summary'" x-cloak class="space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h2 class="text-lg font-extrabold text-slate-900">Ringkasan Diri</h2>
            <span class="text-xs text-slate-400" x-text="(content.summary || '').length + ' karakter'"></span>
        </div>
        <textarea rows="6" x-model="content.summary" @input="markDirty()" placeholder="Ceritakan singkat tentang pengalaman, kelebihan utama, dan tujuan kariermu dalam 2–4 kalimat..."
            class="w-full rounded-2xl border border-slate-200 bg-slate-50/70 p-4 text-xs leading-relaxed text-slate-900 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100"></textarea>
    </div>

    {{-- 03. EXPERIENCES --}}
    <div x-show="openSection === 'experiences'" x-cloak class="space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h2 class="text-lg font-extrabold text-slate-900">Pengalaman Kerja</h2>
            <button type="button" @click="addExperience()" class="rounded-full bg-blue-600 px-3.5 py-1.5 text-xs font-bold text-white shadow-xs hover:bg-blue-700">+ Tambah</button>
        </div>

        <div class="space-y-3">
            <template x-for="(exp, idx) in content.experiences" :key="exp.id || idx">
                <div class="rounded-2xl border border-slate-200/80 bg-slate-50/70 p-4 space-y-2.5">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-extrabold text-slate-900" x-text="exp.role || 'Pengalaman #' + (idx + 1)"></span>
                        <button type="button" @click="removeExperience(idx)" class="text-xs font-bold text-rose-600 hover:underline">Hapus</button>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <input type="text" x-model="exp.role" @input="markDirty()" placeholder="Jabatan / Posisi" class="col-span-2 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold outline-none focus:border-blue-500">
                        <input type="text" x-model="exp.company" @input="markDirty()" placeholder="Nama Perusahaan" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs outline-none focus:border-blue-500">
                        <input type="text" x-model="exp.location" @input="markDirty()" placeholder="Kota / Lokasi" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs outline-none focus:border-blue-500">
                        <input type="text" x-model="exp.startDate" @input="markDirty()" placeholder="Mulai (mis. Jan 2023)" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs outline-none focus:border-blue-500">
                        <input type="text" x-model="exp.endDate" @input="markDirty()" :disabled="exp.isCurrent" placeholder="Selesai" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs outline-none focus:border-blue-500 disabled:bg-slate-100">
                    </div>
                    <label class="flex items-center gap-2 text-xs font-medium text-slate-600">
                        <input type="checkbox" x-model="exp.isCurrent" @change="markDirty()" class="rounded border-slate-300 text-blue-600">
                        Masih bekerja di sini sampai sekarang
                    </label>
                    <div class="space-y-1.5 pt-1">
                        <template x-for="(hl, hIdx) in exp.highlights" :key="hIdx">
                            <div class="flex items-start gap-1.5">
                                <textarea rows="2" x-model="exp.highlights[hIdx]" @input="markDirty()" placeholder="Tulis tugas utama atau hasil kerja (sertakan angka bila ada)..."
                                    class="flex-1 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs outline-none focus:border-blue-500"></textarea>
                                <button type="button" @click="removeHighlight(idx, hIdx)" class="mt-1 rounded-full p-1 text-slate-400 hover:text-rose-600">&times;</button>
                            </div>
                        </template>
                        <button type="button" @click="addHighlight(idx)" class="text-xs font-bold text-blue-600 hover:underline">+ Tambah Poin Tugas / Prestasi</button>
                    </div>
                </div>
            </template>
        </div>
    </div>

    {{-- 04. EDUCATIONS --}}
    <div x-show="openSection === 'educations'" x-cloak class="space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h2 class="text-lg font-extrabold text-slate-900">Pendidikan</h2>
            <button type="button" @click="addEducation()" class="rounded-full bg-blue-600 px-3.5 py-1.5 text-xs font-bold text-white shadow-xs hover:bg-blue-700">+ Tambah</button>
        </div>

        <div class="space-y-3">
            <template x-for="(edu, idx) in content.educations" :key="edu.id || idx">
                <div class="rounded-2xl border border-slate-200/80 bg-slate-50/70 p-4 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-extrabold text-slate-900" x-text="edu.institution || 'Sekolah / Kampus #' + (idx + 1)"></span>
                        <button type="button" @click="removeEducation(idx)" class="text-xs font-bold text-rose-600 hover:underline">Hapus</button>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <input type="text" x-model="edu.institution" @input="markDirty()" placeholder="Nama Kampus / Sekolah" class="col-span-2 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold outline-none focus:border-blue-500">
                        <input type="text" x-model="edu.degree" @input="markDirty()" placeholder="Jenjang / Gelar" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs outline-none focus:border-blue-500">
                        <input type="text" x-model="edu.field" @input="markDirty()" placeholder="Jurusan" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs outline-none focus:border-blue-500">
                        <input type="text" x-model="edu.startDate" @input="markDirty()" placeholder="Tahun Masuk" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs outline-none focus:border-blue-500">
                        <input type="text" x-model="edu.endDate" @input="markDirty()" placeholder="Tahun Lulus" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs outline-none focus:border-blue-500">
                        <input type="text" x-model="edu.gpa" @input="markDirty()" placeholder="IPK / Nilai (opsional)" class="col-span-2 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs outline-none focus:border-blue-500">
                        <input type="text" x-model="edu.notes" @input="markDirty()" placeholder="Prestasi / Organisasi (opsional)" class="col-span-2 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs outline-none focus:border-blue-500">
                    </div>
                </div>
            </template>
        </div>
    </div>

    {{-- 05. SKILLS --}}
    <div x-show="openSection === 'skills'" x-cloak class="space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h2 class="text-lg font-extrabold text-slate-900">Keahlian</h2>
            <button type="button" @click="addSkill()" class="rounded-full bg-blue-600 px-3.5 py-1.5 text-xs font-bold text-white shadow-xs hover:bg-blue-700">+ Tambah</button>
        </div>

        <div class="space-y-3">
            <template x-for="(sk, idx) in content.skills" :key="sk.id || idx">
                <div class="rounded-2xl border border-slate-200/80 bg-slate-50/70 p-4 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-extrabold text-slate-900" x-text="sk.category || 'Kelompok #' + (idx + 1)"></span>
                        <button type="button" @click="removeSkill(idx)" class="text-xs font-bold text-rose-600 hover:underline">Hapus</button>
                    </div>
                    <input type="text" x-model="sk.category" @input="markDirty()" placeholder="Kelompok Keahlian (mis. Komputer, Komunikasi)" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold outline-none focus:border-blue-500">
                    <textarea rows="2" x-model="sk.items" @input="markDirty()" placeholder="Pisahkan dengan koma: Microsoft Excel, Komunikasi, Canva, Kerja Tim" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs outline-none focus:border-blue-500"></textarea>
                </div>
            </template>
        </div>
    </div>

    {{-- 06. PROJECTS --}}
    <div x-show="openSection === 'projects'" x-cloak class="space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h2 class="text-lg font-extrabold text-slate-900">Proyek & Karya</h2>
            <button type="button" @click="addProject()" class="rounded-full bg-blue-600 px-3.5 py-1.5 text-xs font-bold text-white shadow-xs hover:bg-blue-700">+ Tambah</button>
        </div>

        <div class="space-y-3">
            <template x-for="(proj, idx) in content.projects" :key="proj.id || idx">
                <div class="rounded-2xl border border-slate-200/80 bg-slate-50/70 p-4 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-extrabold text-slate-900" x-text="proj.name || 'Karya #' + (idx + 1)"></span>
                        <button type="button" @click="removeProject(idx)" class="text-xs font-bold text-rose-600 hover:underline">Hapus</button>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <input type="text" x-model="proj.name" @input="markDirty()" placeholder="Nama Proyek / Kegiatan" class="col-span-2 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold outline-none focus:border-blue-500">
                        <input type="text" x-model="proj.role" @input="markDirty()" placeholder="Peran" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs outline-none focus:border-blue-500">
                        <input type="text" x-model="proj.date" @input="markDirty()" placeholder="Tahun" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs outline-none focus:border-blue-500">
                        <input type="text" x-model="proj.url" @input="markDirty()" placeholder="Tautan (opsional)" class="col-span-2 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs outline-none focus:border-blue-500">
                        <textarea rows="2" x-model="proj.description" @input="markDirty()" placeholder="Ceritakan singkat hasilnya..." class="col-span-2 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs outline-none focus:border-blue-500"></textarea>
                    </div>
                </div>
            </template>
        </div>
    </div>

    {{-- 07. CERTIFICATIONS --}}
    <div x-show="openSection === 'certifications'" x-cloak class="space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h2 class="text-lg font-extrabold text-slate-900">Sertifikasi & Penghargaan</h2>
            <button type="button" @click="addCertification()" class="rounded-full bg-blue-600 px-3.5 py-1.5 text-xs font-bold text-white shadow-xs hover:bg-blue-700">+ Tambah</button>
        </div>

        <div class="space-y-3">
            <template x-for="(cert, idx) in content.certifications" :key="cert.id || idx">
                <div class="rounded-2xl border border-slate-200/80 bg-slate-50/70 p-4 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-extrabold text-slate-900" x-text="cert.name || 'Sertifikat #' + (idx + 1)"></span>
                        <button type="button" @click="removeCertification(idx)" class="text-xs font-bold text-rose-600 hover:underline">Hapus</button>
                    </div>
                    <input type="text" x-model="cert.name" @input="markDirty()" placeholder="Nama Sertifikat / Penghargaan" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold outline-none focus:border-blue-500">
                    <div class="grid grid-cols-3 gap-2">
                        <input type="text" x-model="cert.issuer" @input="markDirty()" placeholder="Lembaga Penyelenggara" class="col-span-2 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs outline-none focus:border-blue-500">
                        <input type="text" x-model="cert.date" @input="markDirty()" placeholder="Tahun" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs outline-none focus:border-blue-500">
                    </div>
                </div>
            </template>
        </div>
    </div>

    {{-- 08. LANGUAGES --}}
    <div x-show="openSection === 'languages'" x-cloak class="space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h2 class="text-lg font-extrabold text-slate-900">Bahasa</h2>
            <button type="button" @click="addLanguage()" class="rounded-full bg-blue-600 px-3.5 py-1.5 text-xs font-bold text-white shadow-xs hover:bg-blue-700">+ Tambah</button>
        </div>

        <div class="space-y-2.5">
            <template x-for="(lg, idx) in content.languages" :key="lg.id || idx">
                <div class="flex items-center gap-2">
                    <input type="text" x-model="lg.name" @input="markDirty()" placeholder="Bahasa (mis. Inggris)" class="flex-1 rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-2.5 text-xs font-semibold outline-none focus:border-blue-500 focus:bg-white">
                    <input type="text" x-model="lg.level" @input="markDirty()" placeholder="Tingkat (mis. Fasih)" class="flex-1 rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-2.5 text-xs outline-none focus:border-blue-500 focus:bg-white">
                    <button type="button" @click="removeLanguage(idx)" class="rounded-full p-1.5 text-slate-400 hover:bg-rose-50 hover:text-rose-600">&times;</button>
                </div>
            </template>
        </div>
    </div>

    {{-- 09. CUSTOM --}}
    <div x-show="openSection === 'custom'" x-cloak class="space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h2 class="text-lg font-extrabold text-slate-900">Bagian Tambahan</h2>
            <button type="button" @click="addCustomSection()" class="rounded-full bg-blue-600 px-3.5 py-1.5 text-xs font-bold text-white shadow-xs hover:bg-blue-700">+ Tambah</button>
        </div>

        <div class="space-y-3">
            <template x-for="(cust, idx) in content.customSections" :key="cust.id || idx">
                <div class="rounded-2xl border border-slate-200/80 bg-slate-50/70 p-4 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-extrabold text-slate-900" x-text="cust.title || 'Item #' + (idx + 1)"></span>
                        <button type="button" @click="removeCustomSection(idx)" class="text-xs font-bold text-rose-600 hover:underline">Hapus</button>
                    </div>
                    <input type="text" x-model="cust.title" @input="markDirty()" placeholder="Judul (Organisasi / Relawan / Hobi)" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold outline-none focus:border-blue-500">
                    <div class="grid grid-cols-3 gap-2">
                        <input type="text" x-model="cust.subtitle" @input="markDirty()" placeholder="Komunitas / Tempat" class="col-span-2 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs outline-none focus:border-blue-500">
                        <input type="text" x-model="cust.date" @input="markDirty()" placeholder="Tahun" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs outline-none focus:border-blue-500">
                    </div>
                    <textarea rows="2" x-model="cust.description" @input="markDirty()" placeholder="Keterangan singkat..." class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs outline-none focus:border-blue-500"></textarea>
                </div>
            </template>
        </div>
    </div>
</div>
