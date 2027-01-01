export default function resumeEditor(config) {
    return {
        resumeUuid: config.uuid,
        updateUrl: config.updateUrl,
        photoUrl: config.photoUrl,
        aiFillUrl: config.aiFillUrl,
        aiConfigured: Boolean(config.aiConfigured),
        pdfUrl: config.pdfUrl,
        jsonUrl: config.jsonUrl,
        csrfToken: config.csrfToken,
        fontOptions: config.fontOptions,
        sampleContent: config.sampleContent,
        emptyContent: config.emptyContent,
        defaultSectionOrder: config.defaultSectionOrder,

        title: config.initial.title,
        slug: config.initial.slug,
        templateSlug: config.initial.template_slug,
        language: config.initial.language || 'id',
        isPublic: Boolean(config.initial.is_public),
        publicUrl: config.initial.public_url,
        theme: structuredClone(config.initial.theme_config),
        sectionOrder: structuredClone(config.initial.section_order),
        content: structuredClone(config.initial.content),

        // UI state
        activeTab: 'content', // 'content' | 'design'
        mobileView: 'editor', // 'editor' | 'preview'
        openSection: 'personal',
        zoom: 0.78,
        saveStatus: 'saved', // 'saved' | 'saving' | 'unsaved' | 'error'
        lastSavedAt: config.initial.saved_at || '',
        saveTimer: null,
        isExportingPdf: false,
        isUploadingPhoto: false,
        showAiModal: false,
        isGeneratingAi: false,
        aiError: '',
        aiForm: {
            full_name: '',
            target_role: '',
            story: '',
            provider: 'auto',
            api_key: '',
        },
        showShareModal: false,
        showAtsPopover: false,
        copiedPublicUrl: false,
        toastMessage: '',
        toastType: 'success',
        dragIndex: null,

        // Undo / Redo history
        history: [],
        historyIndex: -1,
        isRestoringHistory: false,

        init() {
            this.ensureStructure();
            this.pushHistory();
            this.autoFitZoom();

            window.addEventListener('resize', () => {
                if (window.innerWidth >= 1024 && this.zoom > 0.95) {
                    this.autoFitZoom();
                }
            });

            window.addEventListener('keydown', (e) => {
                if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 's') {
                    e.preventDefault();
                    this.saveNow();
                }
            });
        },

        ensureStructure() {
            if (!this.content || typeof this.content !== 'object') {
                this.content = structuredClone(this.emptyContent);
            }
            this.content.personal = Object.assign(
                {
                    fullName: '',
                    jobTitle: '',
                    email: '',
                    phone: '',
                    location: '',
                    website: '',
                    linkedin: '',
                    github: '',
                    photoUrl: '',
                },
                this.content.personal || {}
            );
            this.content.summary = this.content.summary ?? '';
            this.content.experiences = Array.isArray(this.content.experiences) ? this.content.experiences : [];
            this.content.educations = Array.isArray(this.content.educations) ? this.content.educations : [];
            this.content.skills = Array.isArray(this.content.skills) ? this.content.skills : [];
            this.content.projects = Array.isArray(this.content.projects) ? this.content.projects : [];
            this.content.certifications = Array.isArray(this.content.certifications) ? this.content.certifications : [];
            this.content.languages = Array.isArray(this.content.languages) ? this.content.languages : [];
            this.content.customSections = Array.isArray(this.content.customSections) ? this.content.customSections : [];

            if (!Array.isArray(this.sectionOrder) || this.sectionOrder.length === 0) {
                this.sectionOrder = structuredClone(this.defaultSectionOrder);
            }
        },

        autoFitZoom() {
            const w = window.innerWidth;
            if (w >= 1536) this.zoom = 0.88;
            else if (w >= 1280) this.zoom = 0.76;
            else if (w >= 1024) this.zoom = 0.62;
            else this.zoom = Math.min(0.85, Math.max(0.42, (w - 32) / 794));
        },

        markDirty() {
            if (this.isRestoringHistory) return;
            this.saveStatus = 'unsaved';
            this.pushHistoryDebounced();

            clearTimeout(this.saveTimer);
            this.saveTimer = setTimeout(() => {
                this.saveNow();
            }, 900);
        },

        historyTimer: null,
        pushHistoryDebounced() {
            clearTimeout(this.historyTimer);
            this.historyTimer = setTimeout(() => this.pushHistory(), 450);
        },

        snapshot() {
            return JSON.stringify({
                title: this.title,
                templateSlug: this.templateSlug,
                language: this.language,
                theme: this.theme,
                sectionOrder: this.sectionOrder,
                content: this.content,
            });
        },

        pushHistory() {
            const snap = this.snapshot();
            if (this.history[this.historyIndex] === snap) return;
            this.history = this.history.slice(0, this.historyIndex + 1);
            this.history.push(snap);
            if (this.history.length > 35) {
                this.history.shift();
            }
            this.historyIndex = this.history.length - 1;
        },

        get canUndo() {
            return this.historyIndex > 0;
        },

        get canRedo() {
            return this.historyIndex < this.history.length - 1;
        },

        undo() {
            if (!this.canUndo) return;
            this.historyIndex--;
            this.applySnapshot(this.history[this.historyIndex]);
        },

        redo() {
            if (!this.canRedo) return;
            this.historyIndex++;
            this.applySnapshot(this.history[this.historyIndex]);
        },

        applySnapshot(snap) {
            const data = JSON.parse(snap);
            this.isRestoringHistory = true;
            this.title = data.title;
            this.templateSlug = data.templateSlug;
            this.language = data.language;
            this.theme = data.theme;
            this.sectionOrder = data.sectionOrder;
            this.content = data.content;
            this.$nextTick(() => {
                this.isRestoringHistory = false;
                this.saveNow();
            });
        },

        async saveNow(silent = true) {
            clearTimeout(this.saveTimer);
            this.saveStatus = 'saving';

            try {
                const response = await fetch(this.updateUrl, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': this.csrfToken,
                    },
                    body: JSON.stringify({
                        title: this.title || 'CV Tanpa Judul',
                        slug: this.slug,
                        template_slug: this.templateSlug,
                        language: this.language,
                        theme_config: this.theme,
                        section_order: this.sectionOrder,
                        content: this.content,
                        is_public: this.isPublic,
                    }),
                });

                if (!response.ok) {
                    throw new Error('Save failed');
                }

                const result = await response.json();
                this.saveStatus = 'saved';
                this.lastSavedAt = result.saved_at;
                this.slug = result.slug;
                this.isPublic = result.is_public;
                this.publicUrl = result.public_url;

                if (!silent) {
                    this.showToast('Perubahan berhasil disimpan!');
                }
            } catch (err) {
                console.error(err);
                this.saveStatus = 'error';
                this.showToast('Gagal menyimpan otomatis. Cek koneksi kamu.', 'error');
            }
        },

        async downloadPdf() {
            if (this.isExportingPdf) return;
            this.isExportingPdf = true;
            try {
                await this.saveNow(true);
                const response = await fetch(this.pdfUrl, {
                    method: 'GET',
                    headers: { 'Accept': 'application/pdf' },
                });
                if (!response.ok) {
                    throw new Error('Export PDF gagal');
                }
                const blob = await response.blob();
                const url = URL.createObjectURL(blob);
                const link = document.createElement('a');
                const safeName = (this.content.personal.fullName || this.title || 'CV-Kita')
                    .toLowerCase()
                    .replace(/[^a-z0-9]+/g, '-')
                    .replace(/^-|-$/g, '');
                link.href = url;
                link.download = `CV-${safeName || 'kita'}.pdf`;
                document.body.appendChild(link);
                link.click();
                link.remove();
                URL.revokeObjectURL(url);
                this.showToast('PDF berhasil dibuat & diunduh!');
            } catch (err) {
                console.error(err);
                this.showToast('Gagal membuat PDF. Coba lagi sebentar.', 'error');
            } finally {
                this.isExportingPdf = false;
            }
        },

        async uploadPhoto(event) {
            const file = event.target.files?.[0];
            if (!file) return;

            this.isUploadingPhoto = true;
            const formData = new FormData();
            formData.append('photo', file);

            try {
                const res = await fetch(this.photoUrl, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': this.csrfToken,
                    },
                    body: formData,
                });
                if (!res.ok) throw new Error('Upload gagal');
                const data = await res.json();
                this.content.personal.photoUrl = data.photoUrl;
                this.markDirty();
                this.showToast('Foto profil berhasil diunggah.');
            } catch (err) {
                this.showToast('Gagal mengunggah foto (maks 2MB, JPG/PNG/WEBP).', 'error');
            } finally {
                this.isUploadingPhoto = false;
                event.target.value = '';
            }
        },

        removePhoto() {
            this.content.personal.photoUrl = '';
            this.markDirty();
        },

        importJson(event) {
            const file = event.target.files?.[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = (e) => {
                try {
                    const parsed = JSON.parse(e.target.result);
                    if (!parsed.content || typeof parsed.content !== 'object') {
                        throw new Error('Format JSON tidak valid');
                    }
                    if (parsed.title) this.title = parsed.title;
                    if (parsed.template_slug && ['ats-classic', 'modern-minimal', 'two-column'].includes(parsed.template_slug)) {
                        this.templateSlug = parsed.template_slug;
                    }
                    if (parsed.language && ['id', 'en'].includes(parsed.language)) {
                        this.language = parsed.language;
                    }
                    if (parsed.theme_config) this.theme = Object.assign(this.theme, parsed.theme_config);
                    if (Array.isArray(parsed.section_order)) this.sectionOrder = parsed.section_order;
                    this.content = parsed.content;
                    this.ensureStructure();
                    this.markDirty();
                    this.saveNow();
                    this.showToast('File cadangan CV berhasil dibuka!');
                } catch (err) {
                    this.showToast('File cadangan tidak bisa dibaca.', 'error');
                }
            };
            reader.readAsText(file);
            event.target.value = '';
        },

        loadSampleData() {
            if (!confirm('Isi CV saat ini akan diganti dengan contoh data profesional. Lanjutkan?')) {
                return;
            }
            this.content = structuredClone(this.sampleContent);
            this.ensureStructure();
            this.markDirty();
            this.showToast('Contoh data CV berhasil dimuat.');
        },

        clearAllData() {
            if (!confirm('Kosongkan seluruh isian CV ini?')) return;
            this.content = structuredClone(this.emptyContent);
            this.ensureStructure();
            this.markDirty();
            this.showToast('Isian CV dikosongkan.');
        },

        async copyPublicLink() {
            try {
                await navigator.clipboard.writeText(this.publicUrl);
                this.copiedPublicUrl = true;
                setTimeout(() => (this.copiedPublicUrl = false), 2000);
            } catch {
                this.showToast('Salin URL secara manual dari kotak link.', 'error');
            }
        },

        showToast(message, type = 'success') {
            this.toastMessage = message;
            this.toastType = type;
            setTimeout(() => {
                if (this.toastMessage === message) {
                    this.toastMessage = '';
                }
            }, 3200);
        },

        openAiModal() {
            this.aiError = '';
            if (!this.aiForm.full_name && this.content?.personal?.fullName) {
                this.aiForm.full_name = this.content.personal.fullName;
            }
            if (!this.aiForm.target_role && this.content?.personal?.jobTitle) {
                this.aiForm.target_role = this.content.personal.jobTitle;
            }
            this.showAiModal = true;
        },

        async generateWithAi() {
            if (this.isGeneratingAi) return;
            const story = (this.aiForm.story || '').trim();
            if (story.length < 20) {
                this.aiError = 'Tulis cerita singkat minimal 20 karakter dulu ya supaya AI bisa menyusun CV dengan rapi.';
                return;
            }
            if (!this.aiConfigured && !(this.aiForm.api_key || '').trim()) {
                this.aiError = 'Tempel API key OpenAI / Groq / OpenRouter dulu untuk mencoba.';
                return;
            }

            this.isGeneratingAi = true;
            this.aiError = '';

            try {
                const res = await fetch(this.aiFillUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': this.csrfToken,
                    },
                    body: JSON.stringify({
                        full_name: this.aiForm.full_name,
                        target_role: this.aiForm.target_role,
                        story,
                        language: this.language,
                        provider: this.aiForm.provider,
                        api_key: this.aiForm.api_key || undefined,
                    }),
                });

                const data = await res.json();
                if (!res.ok || !data.ok) {
                    this.aiError = data.message || 'Gagal menyusun CV dengan AI. Coba lagi sebentar.';
                    return;
                }

                this.title = data.title || this.title;
                this.content = data.content;
                this.ensureStructure();
                this.pushHistory();
                this.saveStatus = 'saved';
                this.lastSavedAt = data.saved_at || this.lastSavedAt;
                this.showAiModal = false;
                this.aiForm.api_key = '';
                this.showToast('CV berhasil disusun oleh AI! Langsung bisa kamu edit.');
            } catch (err) {
                console.error(err);
                this.aiError = 'Koneksi terputus saat menghubungi AI. Silakan coba lagi.';
            } finally {
                this.isGeneratingAi = false;
            }
        },

        // Section helpers
        uid(prefix = 'id') {
            return `${prefix}-${Date.now()}-${Math.random().toString(36).slice(2, 7)}`;
        },

        sectionLabel(sec) {
            return this.language === 'en' ? sec.label_en : sec.label_id;
        },

        get visibleSections() {
            return this.sectionOrder.filter((s) => s.visible);
        },

        isSectionVisible(key) {
            const found = this.sectionOrder.find((s) => s.key === key);
            return found ? Boolean(found.visible) : false;
        },

        labelFor(key) {
            const found = this.sectionOrder.find((s) => s.key === key);
            if (!found) return key;
            return this.language === 'en' ? found.label_en : found.label_id;
        },

        moveSection(index, delta) {
            const target = index + delta;
            if (target < 0 || target >= this.sectionOrder.length) return;
            const item = this.sectionOrder.splice(index, 1)[0];
            this.sectionOrder.splice(target, 0, item);
            this.markDirty();
        },

        onDragStart(index) {
            this.dragIndex = index;
        },

        onDrop(targetIndex) {
            if (this.dragIndex === null || this.dragIndex === targetIndex) return;
            const item = this.sectionOrder.splice(this.dragIndex, 1)[0];
            this.sectionOrder.splice(targetIndex, 0, item);
            this.dragIndex = null;
            this.markDirty();
        },

        // CRUD list items
        addExperience() {
            this.content.experiences.push({
                id: this.uid('exp'),
                company: '',
                role: '',
                location: '',
                startDate: '',
                endDate: '',
                isCurrent: false,
                highlights: [''],
            });
            this.markDirty();
        },
        removeExperience(idx) {
            this.content.experiences.splice(idx, 1);
            this.markDirty();
        },
        addHighlight(expIdx) {
            this.content.experiences[expIdx].highlights.push('');
            this.markDirty();
        },
        removeHighlight(expIdx, hIdx) {
            this.content.experiences[expIdx].highlights.splice(hIdx, 1);
            this.markDirty();
        },

        addEducation() {
            this.content.educations.push({
                id: this.uid('edu'),
                institution: '',
                degree: '',
                field: '',
                startDate: '',
                endDate: '',
                gpa: '',
                notes: '',
            });
            this.markDirty();
        },
        removeEducation(idx) {
            this.content.educations.splice(idx, 1);
            this.markDirty();
        },

        addSkill() {
            this.content.skills.push({
                id: this.uid('sk'),
                category: '',
                items: '',
            });
            this.markDirty();
        },
        removeSkill(idx) {
            this.content.skills.splice(idx, 1);
            this.markDirty();
        },

        addProject() {
            this.content.projects.push({
                id: this.uid('proj'),
                name: '',
                role: '',
                url: '',
                date: '',
                description: '',
            });
            this.markDirty();
        },
        removeProject(idx) {
            this.content.projects.splice(idx, 1);
            this.markDirty();
        },

        addCertification() {
            this.content.certifications.push({
                id: this.uid('cert'),
                name: '',
                issuer: '',
                date: '',
            });
            this.markDirty();
        },
        removeCertification(idx) {
            this.content.certifications.splice(idx, 1);
            this.markDirty();
        },

        addLanguage() {
            this.content.languages.push({
                id: this.uid('lang'),
                name: '',
                level: '',
            });
            this.markDirty();
        },
        removeLanguage(idx) {
            this.content.languages.splice(idx, 1);
            this.markDirty();
        },

        addCustomSection() {
            this.content.customSections.push({
                id: this.uid('cust'),
                title: '',
                subtitle: '',
                date: '',
                description: '',
            });
            const sec = this.sectionOrder.find((s) => s.key === 'customSections');
            if (sec && !sec.visible) sec.visible = true;
            this.markDirty();
        },
        removeCustomSection(idx) {
            this.content.customSections.splice(idx, 1);
            this.markDirty();
        },

        // Styling getters for live A4 sheet
        get sheetStyle() {
            const fontStack = this.fontOptions[this.theme.fontFamily] || this.fontOptions['Inter'];
            const fontSizes = { small: '10.5px', normal: '11.5px', large: '12.5px' };
            const lineHeights = { compact: '1.38', normal: '1.52', relaxed: '1.68' };
            const paddings = { compact: '12mm 14mm', normal: '16mm 18mm', wide: '20mm 22mm' };

            const pad = this.templateSlug === 'two-column' ? '0' : (paddings[this.theme.pageMargin] || paddings.normal);

            return `font-family: ${fontStack}; font-size: ${fontSizes[this.theme.fontSize] || '11.5px'}; line-height: ${lineHeights[this.theme.lineHeight] || '1.52'}; padding: ${pad}; --cv-accent: ${this.theme.accentColor};`;
        },

        get contactItems() {
            const p = this.content.personal || {};
            return [p.email, p.phone, p.location, p.website, p.linkedin, p.github].filter((v) => v && v.trim() !== '');
        },

        splitSkillItems(str) {
            if (!str) return [];
            return str
                .split(',')
                .map((s) => s.trim())
                .filter(Boolean);
        },

        hasContent(key) {
            if (key === 'summary') return Boolean((this.content.summary || '').trim());
            const arr = this.content[key];
            return Array.isArray(arr) && arr.length > 0;
        },

        get currentSectionTip() {
            const tips = {
                personal: 'Gunakan email profesional (nama@domain.com) dan sertakan tautan LinkedIn atau portofolio agar HRD bisa memverifikasi profilmu.',
                summary: 'Tulis 2–4 kalimat padat yang merangkum lama pengalaman, keahlian inti, dan pencapaian terbesarmu.',
                experiences: 'Awali tiap bullet point dengan kata kerja aktif + angka terukur (contoh: "Mengurangi waktu muat 62%" atau "Mengelola 12 klien").',
                educations: 'Cantumkan IPK jika ≥ 3.30 serta prestasi akademik atau asisten laboratorium yang relevan.',
                skills: 'Kelompokkan keahlian (mis. Backend, Frontend, Tools) dan masukkan kata kunci yang sesuai dengan deskripsi lowongan.',
                projects: 'Tampilkan 1–3 proyek terbaik lengkap dengan peran, teknologi, dan dampak nyata atau tautan demo.',
                certifications: 'Prioritaskan sertifikasi resmi industri yang masih berlaku atau relevan dengan posisi target.',
                languages: 'Tuliskan tingkat kemahiran secara jelas (Penutur Asli, Profesional, Menengah, atau skor IELTS/TOEFL).',
                custom: 'Gunakan bagian tambahan untuk organisasi, publikasi, pembicara komunitas, atau kegiatan sukarela.',
            };
            return tips[this.openSection] || tips.personal;
        },

        get atsChecks() {
            const p = this.content.personal || {};
            const hasIdentity = Boolean((p.fullName || '').trim() && (p.jobTitle || '').trim());
            const hasContact = Boolean((p.email || '').trim() && ((p.phone || '').trim() || (p.linkedin || '').trim()));
            const summaryLen = (this.content.summary || '').trim().length;
            const hasSummary = summaryLen >= 60;
            const exps = Array.isArray(this.content.experiences) ? this.content.experiences : [];
            const hasExperience = exps.length > 0 && exps.some((e) => (e.role || '').trim() && (e.company || '').trim());
            const allHighlights = exps.flatMap((e) => Array.isArray(e.highlights) ? e.highlights : []).filter((h) => (h || '').trim().length > 10);
            const hasMetrics = allHighlights.some((h) => /\d/.test(h));
            const hasEducation = Array.isArray(this.content.educations) && this.content.educations.some((e) => (e.institution || '').trim());
            const hasSkills = Array.isArray(this.content.skills) && this.content.skills.some((s) => (s.items || '').trim());

            return [
                { label: 'Nama lengkap & posisi terisi', ok: hasIdentity, weight: 15 },
                { label: 'Email + nomor HP / LinkedIn terisi', ok: hasContact, weight: 15 },
                { label: 'Ringkasan diri cukup jelas (≥ 60 karakter)', ok: hasSummary, weight: 15 },
                { label: 'Minimal 1 pengalaman kerja / magang terisi', ok: hasExperience, weight: 20 },
                { label: 'Poin pengalaman menyertakan hasil angka', ok: hasMetrics, weight: 15 },
                { label: 'Riwayat pendidikan tercantum', ok: hasEducation, weight: 10 },
                { label: 'Daftar keahlian sudah terisi', ok: hasSkills, weight: 10 },
            ];
        },

        get atsScore() {
            return this.atsChecks.reduce((sum, item) => sum + (item.ok ? item.weight : 0), 0);
        },

        get atsLabel() {
            if (this.atsScore >= 85) return 'Sangat Siap Kirim';
            if (this.atsScore >= 60) return 'Cukup Baik';
            return 'Perlu Dilengkapi';
        },
    };
}
