{{-- Real-time Alpine.js Live A4 Paper Mirroring All 3 Blade Templates --}}
<div class="cv-sheet text-slate-900 overflow-hidden" :style="sheetStyle">

    {{-- ================= TEMPLATE 1: ATS CLASSIC ================= --}}
    <template x-if="templateSlug === 'ats-classic'">
        <div class="space-y-4">
            <header class="border-b-2 pb-3.5" :style="`border-color: ${theme.accentColor};`">
                <div class="flex items-start justify-between gap-4">
                    <div class="flex-1">
                        <h1 class="text-[22px] font-bold tracking-tight leading-tight" :style="`color: ${theme.accentColor};`"
                            x-text="content.personal.fullName || 'Nama Lengkap Anda'"></h1>
                        <p x-show="content.personal.jobTitle" class="mt-0.5 text-[13px] font-semibold text-slate-600" x-text="content.personal.jobTitle"></p>
                        <div x-show="contactItems.length > 0" class="mt-2 flex flex-wrap items-center gap-x-2 gap-y-0.5 text-[10.5px] text-slate-600">
                            <template x-for="(item, i) in contactItems" :key="i">
                                <span class="inline-flex items-center gap-2">
                                    <span x-text="item"></span>
                                    <span x-show="i < contactItems.length - 1" class="text-slate-300">|</span>
                                </span>
                            </template>
                        </div>
                    </div>
                    <img x-show="content.personal.photoUrl" :src="content.personal.photoUrl" alt="Foto"
                        class="h-16 w-16 shrink-0 rounded-lg border border-slate-200 object-cover">
                </div>
            </header>

            <template x-for="sec in visibleSections" :key="sec.key">
                <div>
                    {{-- Summary --}}
                    <section x-show="sec.key === 'summary' && hasContent('summary')">
                        <h2 class="mb-1.5 border-b border-slate-300 pb-0.5 text-[11px] font-bold uppercase tracking-[0.12em]" :style="`color: ${theme.accentColor};`" x-text="sectionLabel(sec)"></h2>
                        <p class="text-slate-700 whitespace-pre-line" x-text="content.summary"></p>
                    </section>

                    {{-- Experiences --}}
                    <section x-show="sec.key === 'experiences' && hasContent('experiences')">
                        <h2 class="mb-2 border-b border-slate-300 pb-0.5 text-[11px] font-bold uppercase tracking-[0.12em]" :style="`color: ${theme.accentColor};`" x-text="sectionLabel(sec)"></h2>
                        <div class="space-y-3">
                            <template x-for="(exp, i) in content.experiences" :key="exp.id || i">
                                <div>
                                    <div class="flex items-baseline justify-between gap-2">
                                        <h3 class="font-bold text-slate-900 text-[12px]" x-text="exp.role"></h3>
                                        <span class="shrink-0 text-[10.5px] font-medium text-slate-500"
                                            x-text="(exp.startDate || '') + (exp.startDate ? ' – ' : '') + (exp.isCurrent ? (language === 'en' ? 'Present' : 'Sekarang') : (exp.endDate || ''))"></span>
                                    </div>
                                    <div class="flex items-baseline justify-between gap-2 text-[11px] font-semibold text-slate-600">
                                        <span x-text="exp.company"></span>
                                        <span x-show="exp.location" class="font-normal text-slate-500" x-text="exp.location"></span>
                                    </div>
                                    <ul x-show="exp.highlights && exp.highlights.length" class="mt-1 list-disc space-y-0.5 pl-4 text-slate-700">
                                        <template x-for="(hl, hIdx) in exp.highlights" :key="hIdx">
                                            <li x-show="hl && hl.trim()" x-text="hl"></li>
                                        </template>
                                    </ul>
                                </div>
                            </template>
                        </div>
                    </section>

                    {{-- Educations --}}
                    <section x-show="sec.key === 'educations' && hasContent('educations')">
                        <h2 class="mb-2 border-b border-slate-300 pb-0.5 text-[11px] font-bold uppercase tracking-[0.12em]" :style="`color: ${theme.accentColor};`" x-text="sectionLabel(sec)"></h2>
                        <div class="space-y-2.5">
                            <template x-for="(edu, i) in content.educations" :key="edu.id || i">
                                <div>
                                    <div class="flex items-baseline justify-between gap-2">
                                        <h3 class="font-bold text-slate-900" x-text="edu.institution"></h3>
                                        <span class="shrink-0 text-[10.5px] text-slate-500" x-text="(edu.startDate || '') + (edu.endDate ? ' – ' + edu.endDate : '')"></span>
                                    </div>
                                    <div class="flex items-baseline justify-between gap-2 text-slate-700">
                                        <span x-text="[edu.degree, edu.field].filter(Boolean).join(', ')"></span>
                                        <span x-show="edu.gpa" class="text-[10.5px] font-medium text-slate-600" x-text="'IPK/GPA: ' + edu.gpa"></span>
                                    </div>
                                    <p x-show="edu.notes" class="mt-0.5 text-[10.5px] text-slate-600" x-text="edu.notes"></p>
                                </div>
                            </template>
                        </div>
                    </section>

                    {{-- Skills --}}
                    <section x-show="sec.key === 'skills' && hasContent('skills')">
                        <h2 class="mb-1.5 border-b border-slate-300 pb-0.5 text-[11px] font-bold uppercase tracking-[0.12em]" :style="`color: ${theme.accentColor};`" x-text="sectionLabel(sec)"></h2>
                        <div class="space-y-1">
                            <template x-for="(sk, i) in content.skills" :key="sk.id || i">
                                <div class="text-slate-700">
                                    <span x-show="sk.category" class="font-bold text-slate-900" x-text="sk.category + ': '"></span>
                                    <span x-text="sk.items"></span>
                                </div>
                            </template>
                        </div>
                    </section>

                    {{-- Projects --}}
                    <section x-show="sec.key === 'projects' && hasContent('projects')">
                        <h2 class="mb-2 border-b border-slate-300 pb-0.5 text-[11px] font-bold uppercase tracking-[0.12em]" :style="`color: ${theme.accentColor};`" x-text="sectionLabel(sec)"></h2>
                        <div class="space-y-2.5">
                            <template x-for="(proj, i) in content.projects" :key="proj.id || i">
                                <div>
                                    <div class="flex items-baseline justify-between gap-2">
                                        <div class="font-bold text-slate-900">
                                            <span x-text="proj.name"></span>
                                            <span x-show="proj.role" class="font-normal text-slate-600" x-text="' — ' + proj.role"></span>
                                        </div>
                                        <span class="shrink-0 text-[10.5px] text-slate-500" x-text="proj.date"></span>
                                    </div>
                                    <div x-show="proj.url" class="text-[10.5px]" :style="`color: ${theme.accentColor};`" x-text="proj.url"></div>
                                    <p x-show="proj.description" class="mt-0.5 text-slate-700" x-text="proj.description"></p>
                                </div>
                            </template>
                        </div>
                    </section>

                    {{-- Certifications --}}
                    <section x-show="sec.key === 'certifications' && hasContent('certifications')">
                        <h2 class="mb-1.5 border-b border-slate-300 pb-0.5 text-[11px] font-bold uppercase tracking-[0.12em]" :style="`color: ${theme.accentColor};`" x-text="sectionLabel(sec)"></h2>
                        <div class="space-y-1">
                            <template x-for="(cert, i) in content.certifications" :key="cert.id || i">
                                <div class="flex items-baseline justify-between gap-2">
                                    <div>
                                        <span class="font-semibold text-slate-900" x-text="cert.name"></span>
                                        <span x-show="cert.issuer" class="text-slate-600" x-text="' — ' + cert.issuer"></span>
                                    </div>
                                    <span class="shrink-0 text-[10.5px] text-slate-500" x-text="cert.date"></span>
                                </div>
                            </template>
                        </div>
                    </section>

                    {{-- Languages --}}
                    <section x-show="sec.key === 'languages' && hasContent('languages')">
                        <h2 class="mb-1.5 border-b border-slate-300 pb-0.5 text-[11px] font-bold uppercase tracking-[0.12em]" :style="`color: ${theme.accentColor};`" x-text="sectionLabel(sec)"></h2>
                        <div class="flex flex-wrap gap-x-6 gap-y-1 text-slate-700">
                            <template x-for="(lg, i) in content.languages" :key="lg.id || i">
                                <div>
                                    <span class="font-semibold text-slate-900" x-text="lg.name"></span>
                                    <span x-show="lg.level" class="text-slate-600" x-text="' (' + lg.level + ')'"></span>
                                </div>
                            </template>
                        </div>
                    </section>

                    {{-- Custom Sections --}}
                    <section x-show="sec.key === 'customSections' && hasContent('customSections')">
                        <h2 class="mb-1.5 border-b border-slate-300 pb-0.5 text-[11px] font-bold uppercase tracking-[0.12em]" :style="`color: ${theme.accentColor};`" x-text="sectionLabel(sec)"></h2>
                        <div class="space-y-2">
                            <template x-for="(cust, i) in content.customSections" :key="cust.id || i">
                                <div>
                                    <div class="flex items-baseline justify-between gap-2">
                                        <div>
                                            <span class="font-bold text-slate-900" x-text="cust.title"></span>
                                            <span x-show="cust.subtitle" class="text-slate-600" x-text="' — ' + cust.subtitle"></span>
                                        </div>
                                        <span class="shrink-0 text-[10.5px] text-slate-500" x-text="cust.date"></span>
                                    </div>
                                    <p x-show="cust.description" class="mt-0.5 text-slate-700" x-text="cust.description"></p>
                                </div>
                            </template>
                        </div>
                    </section>
                </div>
            </template>
        </div>
    </template>

    {{-- ================= TEMPLATE 2: MODERN MINIMAL ================= --}}
    <template x-if="templateSlug === 'modern-minimal'">
        <div class="space-y-4">
            <div class="-mx-2 -mt-2 mb-4 h-1.5 rounded-full" :style="`background-color: ${theme.accentColor};`"></div>

            <header class="flex items-start justify-between gap-6 border-b border-slate-200 pb-3">
                <div class="flex items-center gap-4">
                    <img x-show="content.personal.photoUrl" :src="content.personal.photoUrl" alt="Foto"
                        class="h-16 w-16 shrink-0 rounded-full object-cover ring-2 ring-offset-2"
                        :style="`--tw-ring-color: ${theme.accentColor};`">
                    <div>
                        <h1 class="text-[24px] font-extrabold tracking-tight text-slate-900 leading-tight"
                            x-text="content.personal.fullName || 'Nama Lengkap Anda'"></h1>
                        <p x-show="content.personal.jobTitle" class="mt-0.5 text-[13px] font-semibold" :style="`color: ${theme.accentColor};`" x-text="content.personal.jobTitle"></p>
                    </div>
                </div>
                <div x-show="contactItems.length > 0" class="max-w-[230px] space-y-0.5 text-right text-[10px] leading-relaxed text-slate-600">
                    <template x-for="(item, i) in contactItems" :key="i">
                        <div class="truncate" x-text="item"></div>
                    </template>
                </div>
            </header>

            <template x-for="sec in visibleSections" :key="sec.key">
                <div>
                    <section x-show="sec.key === 'summary' && hasContent('summary')">
                        <div class="mb-1.5 flex items-center gap-2">
                            <span class="h-2 w-2 rounded-full" :style="`background-color: ${theme.accentColor};`"></span>
                            <h2 class="text-[11px] font-bold uppercase tracking-[0.14em]" :style="`color: ${theme.accentColor};`" x-text="sectionLabel(sec)"></h2>
                        </div>
                        <p class="text-slate-700 whitespace-pre-line" x-text="content.summary"></p>
                    </section>

                    <section x-show="sec.key === 'experiences' && hasContent('experiences')">
                        <div class="mb-2 flex items-center gap-2">
                            <span class="h-2 w-2 rounded-full" :style="`background-color: ${theme.accentColor};`"></span>
                            <h2 class="text-[11px] font-bold uppercase tracking-[0.14em]" :style="`color: ${theme.accentColor};`" x-text="sectionLabel(sec)"></h2>
                        </div>
                        <div class="space-y-3 border-l-2 border-slate-200 pl-3.5">
                            <template x-for="(exp, i) in content.experiences" :key="exp.id || i">
                                <div>
                                    <div class="flex items-baseline justify-between gap-2">
                                        <h3 class="font-bold text-slate-900 text-[12px]" x-text="exp.role"></h3>
                                        <span class="shrink-0 rounded-full bg-slate-100 px-2 py-0.5 text-[9.5px] font-semibold text-slate-600"
                                            x-text="(exp.startDate || '') + (exp.startDate ? ' – ' : '') + (exp.isCurrent ? (language === 'en' ? 'Present' : 'Sekarang') : (exp.endDate || ''))"></span>
                                    </div>
                                    <div class="text-[11px] font-medium" :style="`color: ${theme.accentColor};`">
                                        <span x-text="exp.company"></span>
                                        <span x-show="exp.location" class="text-slate-400" x-text="' · ' + exp.location"></span>
                                    </div>
                                    <ul x-show="exp.highlights && exp.highlights.length" class="mt-1 list-disc space-y-0.5 pl-4 text-slate-700">
                                        <template x-for="(hl, hIdx) in exp.highlights" :key="hIdx">
                                            <li x-show="hl && hl.trim()" x-text="hl"></li>
                                        </template>
                                    </ul>
                                </div>
                            </template>
                        </div>
                    </section>

                    <section x-show="sec.key === 'educations' && hasContent('educations')">
                        <div class="mb-2 flex items-center gap-2">
                            <span class="h-2 w-2 rounded-full" :style="`background-color: ${theme.accentColor};`"></span>
                            <h2 class="text-[11px] font-bold uppercase tracking-[0.14em]" :style="`color: ${theme.accentColor};`" x-text="sectionLabel(sec)"></h2>
                        </div>
                        <div class="space-y-2">
                            <template x-for="(edu, i) in content.educations" :key="edu.id || i">
                                <div class="flex items-start justify-between gap-3 rounded-lg border border-slate-100 bg-slate-50/80 p-2.5">
                                    <div>
                                        <div class="font-bold text-slate-900" x-text="edu.institution"></div>
                                        <div class="text-slate-700" x-text="[edu.degree, edu.field].filter(Boolean).join(' · ')"></div>
                                        <div x-show="edu.notes" class="mt-0.5 text-[10px] text-slate-500" x-text="edu.notes"></div>
                                    </div>
                                    <div class="shrink-0 text-right text-[10px] text-slate-500">
                                        <div class="font-semibold text-slate-700" x-text="(edu.startDate || '') + (edu.endDate ? ' – ' + edu.endDate : '')"></div>
                                        <div x-show="edu.gpa" x-text="'GPA ' + edu.gpa"></div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </section>

                    <section x-show="sec.key === 'skills' && hasContent('skills')">
                        <div class="mb-2 flex items-center gap-2">
                            <span class="h-2 w-2 rounded-full" :style="`background-color: ${theme.accentColor};`"></span>
                            <h2 class="text-[11px] font-bold uppercase tracking-[0.14em]" :style="`color: ${theme.accentColor};`" x-text="sectionLabel(sec)"></h2>
                        </div>
                        <div class="space-y-2">
                            <template x-for="(sk, i) in content.skills" :key="sk.id || i">
                                <div>
                                    <div x-show="sk.category" class="mb-1 text-[10.5px] font-bold text-slate-700" x-text="sk.category"></div>
                                    <div class="flex flex-wrap gap-1.5">
                                        <template x-for="(pill, pIdx) in splitSkillItems(sk.items)" :key="pIdx">
                                            <span class="rounded-md border border-slate-200 bg-slate-50 px-2 py-0.5 text-[10px] font-medium text-slate-700" x-text="pill"></span>
                                        </template>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </section>

                    <section x-show="sec.key === 'projects' && hasContent('projects')">
                        <div class="mb-2 flex items-center gap-2">
                            <span class="h-2 w-2 rounded-full" :style="`background-color: ${theme.accentColor};`"></span>
                            <h2 class="text-[11px] font-bold uppercase tracking-[0.14em]" :style="`color: ${theme.accentColor};`" x-text="sectionLabel(sec)"></h2>
                        </div>
                        <div class="grid grid-cols-1 gap-2">
                            <template x-for="(proj, i) in content.projects" :key="proj.id || i">
                                <div class="rounded-lg border border-slate-200/80 p-2.5">
                                    <div class="flex items-baseline justify-between gap-2">
                                        <div class="font-bold text-slate-900" x-text="proj.name"></div>
                                        <span class="text-[10px] text-slate-500" x-text="proj.date"></span>
                                    </div>
                                    <div class="flex flex-wrap items-center gap-2 text-[10px]">
                                        <span x-show="proj.role" class="font-semibold text-slate-600" x-text="proj.role"></span>
                                        <span x-show="proj.url" :style="`color: ${theme.accentColor};`" x-text="proj.url"></span>
                                    </div>
                                    <p x-show="proj.description" class="mt-1 text-slate-700" x-text="proj.description"></p>
                                </div>
                            </template>
                        </div>
                    </section>

                    <section x-show="sec.key === 'certifications' && hasContent('certifications')">
                        <div class="mb-1.5 flex items-center gap-2">
                            <span class="h-2 w-2 rounded-full" :style="`background-color: ${theme.accentColor};`"></span>
                            <h2 class="text-[11px] font-bold uppercase tracking-[0.14em]" :style="`color: ${theme.accentColor};`" x-text="sectionLabel(sec)"></h2>
                        </div>
                        <div class="space-y-1">
                            <template x-for="(cert, i) in content.certifications" :key="cert.id || i">
                                <div class="flex items-baseline justify-between gap-2">
                                    <div>
                                        <span class="font-semibold text-slate-900" x-text="cert.name"></span>
                                        <span x-show="cert.issuer" class="text-slate-500" x-text="' · ' + cert.issuer"></span>
                                    </div>
                                    <span class="text-[10px] text-slate-500" x-text="cert.date"></span>
                                </div>
                            </template>
                        </div>
                    </section>

                    <section x-show="sec.key === 'languages' && hasContent('languages')">
                        <div class="mb-1.5 flex items-center gap-2">
                            <span class="h-2 w-2 rounded-full" :style="`background-color: ${theme.accentColor};`"></span>
                            <h2 class="text-[11px] font-bold uppercase tracking-[0.14em]" :style="`color: ${theme.accentColor};`" x-text="sectionLabel(sec)"></h2>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <template x-for="(lg, i) in content.languages" :key="lg.id || i">
                                <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-[10.5px] text-slate-700">
                                    <strong class="text-slate-900" x-text="lg.name"></strong>
                                    <span x-show="lg.level" x-text="' · ' + lg.level"></span>
                                </span>
                            </template>
                        </div>
                    </section>

                    <section x-show="sec.key === 'customSections' && hasContent('customSections')">
                        <div class="mb-1.5 flex items-center gap-2">
                            <span class="h-2 w-2 rounded-full" :style="`background-color: ${theme.accentColor};`"></span>
                            <h2 class="text-[11px] font-bold uppercase tracking-[0.14em]" :style="`color: ${theme.accentColor};`" x-text="sectionLabel(sec)"></h2>
                        </div>
                        <div class="space-y-2">
                            <template x-for="(cust, i) in content.customSections" :key="cust.id || i">
                                <div>
                                    <div class="flex items-baseline justify-between gap-2">
                                        <div>
                                            <span class="font-bold text-slate-900" x-text="cust.title"></span>
                                            <span x-show="cust.subtitle" class="text-slate-600" x-text="' — ' + cust.subtitle"></span>
                                        </div>
                                        <span class="text-[10px] text-slate-500" x-text="cust.date"></span>
                                    </div>
                                    <p x-show="cust.description" class="mt-0.5 text-slate-700" x-text="cust.description"></p>
                                </div>
                            </template>
                        </div>
                    </section>
                </div>
            </template>
        </div>
    </template>

    {{-- ================= TEMPLATE 3: TWO-COLUMN PRO ================= --}}
    <template x-if="templateSlug === 'two-column'">
        <div class="grid min-h-[297mm] grid-cols-12">
            {{-- Left Sidebar --}}
            <aside class="col-span-4 px-5 py-7 text-white" :style="`background-color: ${theme.accentColor};`">
                <div x-show="content.personal.photoUrl" class="mb-4 flex justify-center">
                    <img :src="content.personal.photoUrl" alt="Foto" class="h-24 w-24 rounded-full border-4 border-white/25 object-cover shadow-md">
                </div>

                <div class="mb-6">
                    <h1 class="text-[20px] font-extrabold leading-tight tracking-tight text-white"
                        x-text="content.personal.fullName || 'Nama Lengkap Anda'"></h1>
                    <p x-show="content.personal.jobTitle" class="mt-1 text-[11.5px] font-medium text-white/85" x-text="content.personal.jobTitle"></p>
                </div>

                <div x-show="contactItems.length > 0" class="mb-5">
                    <h2 class="mb-2 border-b border-white/25 pb-1 text-[10px] font-bold uppercase tracking-[0.15em] text-white/90"
                        x-text="language === 'en' ? 'Contact' : 'Kontak'"></h2>
                    <ul class="space-y-1.5 text-[10px] text-white/90 break-words">
                        <template x-for="(item, i) in contactItems" :key="i">
                            <li x-text="item"></li>
                        </template>
                    </ul>
                </div>

                <template x-for="sec in visibleSections.filter(s => ['skills','languages','certifications'].includes(s.key))" :key="sec.key">
                    <div>
                        <div x-show="sec.key === 'skills' && hasContent('skills')" class="mb-5">
                            <h2 class="mb-2 border-b border-white/25 pb-1 text-[10px] font-bold uppercase tracking-[0.15em] text-white/90" x-text="sectionLabel(sec)"></h2>
                            <div class="space-y-2.5">
                                <template x-for="(sk, i) in content.skills" :key="sk.id || i">
                                    <div>
                                        <div x-show="sk.category" class="mb-1 text-[10px] font-bold text-white" x-text="sk.category"></div>
                                        <div class="flex flex-wrap gap-1">
                                            <template x-for="(pill, pIdx) in splitSkillItems(sk.items)" :key="pIdx">
                                                <span class="rounded bg-white/15 px-1.5 py-0.5 text-[9.5px] text-white" x-text="pill"></span>
                                            </template>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>

                        <div x-show="sec.key === 'languages' && hasContent('languages')" class="mb-5">
                            <h2 class="mb-2 border-b border-white/25 pb-1 text-[10px] font-bold uppercase tracking-[0.15em] text-white/90" x-text="sectionLabel(sec)"></h2>
                            <div class="space-y-1.5 text-[10px]">
                                <template x-for="(lg, i) in content.languages" :key="lg.id || i">
                                    <div>
                                        <div class="font-semibold text-white" x-text="lg.name"></div>
                                        <div x-show="lg.level" class="text-white/75" x-text="lg.level"></div>
                                    </div>
                                </template>
                            </div>
                        </div>

                        <div x-show="sec.key === 'certifications' && hasContent('certifications')" class="mb-5">
                            <h2 class="mb-2 border-b border-white/25 pb-1 text-[10px] font-bold uppercase tracking-[0.15em] text-white/90" x-text="sectionLabel(sec)"></h2>
                            <div class="space-y-2 text-[10px]">
                                <template x-for="(cert, i) in content.certifications" :key="cert.id || i">
                                    <div>
                                        <div class="font-semibold text-white" x-text="cert.name"></div>
                                        <div class="text-white/75" x-text="[cert.issuer, cert.date].filter(Boolean).join(' · ')"></div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </template>
            </aside>

            {{-- Right Main Column --}}
            <div class="col-span-8 space-y-4 bg-white px-6 py-7">
                <template x-for="sec in visibleSections.filter(s => !['skills','languages','certifications'].includes(s.key))" :key="sec.key">
                    <div>
                        <section x-show="sec.key === 'summary' && hasContent('summary')">
                            <h2 class="mb-1.5 border-b-2 pb-1 text-[11px] font-extrabold uppercase tracking-[0.13em]"
                                :style="`color: ${theme.accentColor}; border-color: ${theme.accentColor};`" x-text="sectionLabel(sec)"></h2>
                            <p class="text-slate-700 whitespace-pre-line" x-text="content.summary"></p>
                        </section>

                        <section x-show="sec.key === 'experiences' && hasContent('experiences')">
                            <h2 class="mb-2 border-b-2 pb-1 text-[11px] font-extrabold uppercase tracking-[0.13em]"
                                :style="`color: ${theme.accentColor}; border-color: ${theme.accentColor};`" x-text="sectionLabel(sec)"></h2>
                            <div class="space-y-3">
                                <template x-for="(exp, i) in content.experiences" :key="exp.id || i">
                                    <div>
                                        <div class="flex items-baseline justify-between gap-2">
                                            <h3 class="font-bold text-slate-900 text-[12px]" x-text="exp.role"></h3>
                                            <span class="shrink-0 text-[10px] font-semibold text-slate-500"
                                                x-text="(exp.startDate || '') + (exp.startDate ? ' – ' : '') + (exp.isCurrent ? (language === 'en' ? 'Present' : 'Sekarang') : (exp.endDate || ''))"></span>
                                        </div>
                                        <div class="text-[10.5px] font-semibold" :style="`color: ${theme.accentColor};`">
                                            <span x-text="exp.company"></span>
                                            <span x-show="exp.location" class="font-normal text-slate-500" x-text="' · ' + exp.location"></span>
                                        </div>
                                        <ul x-show="exp.highlights && exp.highlights.length" class="mt-1 list-disc space-y-0.5 pl-4 text-slate-700">
                                            <template x-for="(hl, hIdx) in exp.highlights" :key="hIdx">
                                                <li x-show="hl && hl.trim()" x-text="hl"></li>
                                            </template>
                                        </ul>
                                    </div>
                                </template>
                            </div>
                        </section>

                        <section x-show="sec.key === 'educations' && hasContent('educations')">
                            <h2 class="mb-2 border-b-2 pb-1 text-[11px] font-extrabold uppercase tracking-[0.13em]"
                                :style="`color: ${theme.accentColor}; border-color: ${theme.accentColor};`" x-text="sectionLabel(sec)"></h2>
                            <div class="space-y-2">
                                <template x-for="(edu, i) in content.educations" :key="edu.id || i">
                                    <div>
                                        <div class="flex items-baseline justify-between gap-2">
                                            <div class="font-bold text-slate-900" x-text="edu.institution"></div>
                                            <span class="shrink-0 text-[10px] text-slate-500" x-text="(edu.startDate || '') + (edu.endDate ? ' – ' + edu.endDate : '')"></span>
                                        </div>
                                        <div class="text-slate-700">
                                            <span x-text="[edu.degree, edu.field].filter(Boolean).join(', ')"></span>
                                            <span x-show="edu.gpa" class="text-slate-500" x-text="' · GPA ' + edu.gpa"></span>
                                        </div>
                                        <p x-show="edu.notes" class="mt-0.5 text-[10px] text-slate-500" x-text="edu.notes"></p>
                                    </div>
                                </template>
                            </div>
                        </section>

                        <section x-show="sec.key === 'projects' && hasContent('projects')">
                            <h2 class="mb-2 border-b-2 pb-1 text-[11px] font-extrabold uppercase tracking-[0.13em]"
                                :style="`color: ${theme.accentColor}; border-color: ${theme.accentColor};`" x-text="sectionLabel(sec)"></h2>
                            <div class="space-y-2">
                                <template x-for="(proj, i) in content.projects" :key="proj.id || i">
                                    <div>
                                        <div class="flex items-baseline justify-between gap-2">
                                            <span class="font-bold text-slate-900" x-text="proj.name"></span>
                                            <span class="text-[10px] text-slate-500" x-text="proj.date"></span>
                                        </div>
                                        <div x-show="proj.role || proj.url" class="text-[10px]" :style="`color: ${theme.accentColor};`"
                                            x-text="[proj.role, proj.url].filter(Boolean).join(' · ')"></div>
                                        <p x-show="proj.description" class="mt-0.5 text-slate-700" x-text="proj.description"></p>
                                    </div>
                                </template>
                            </div>
                        </section>

                        <section x-show="sec.key === 'customSections' && hasContent('customSections')">
                            <h2 class="mb-2 border-b-2 pb-1 text-[11px] font-extrabold uppercase tracking-[0.13em]"
                                :style="`color: ${theme.accentColor}; border-color: ${theme.accentColor};`" x-text="sectionLabel(sec)"></h2>
                            <div class="space-y-2">
                                <template x-for="(cust, i) in content.customSections" :key="cust.id || i">
                                    <div>
                                        <div class="flex items-baseline justify-between gap-2">
                                            <div>
                                                <span class="font-bold text-slate-900" x-text="cust.title"></span>
                                                <span x-show="cust.subtitle" class="text-slate-600" x-text="' — ' + cust.subtitle"></span>
                                            </div>
                                            <span class="text-[10px] text-slate-500" x-text="cust.date"></span>
                                        </div>
                                        <p x-show="cust.description" class="mt-0.5 text-slate-700" x-text="cust.description"></p>
                                    </div>
                                </template>
                            </div>
                        </section>
                    </div>
                </template>
            </div>
        </div>
    </template>
</div>
