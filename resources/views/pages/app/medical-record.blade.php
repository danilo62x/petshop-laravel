<x-layout.app :pageTitle="$pageTitle ?? null">
    @if (! $pet)
        <x-app.page-header title="record.title" />
        <x-ui.empty-state icon="paw" titleKey="record.notFound">
            <x-slot:action>
                <a href="{{ route('app.pets') }}" class="text-sm font-medium text-brand-600" x-data x-text="$t('common.back')"></a>
            </x-slot:action>
        </x-ui.empty-state>
    @else
        <div x-data="medicalRecord({{ $petId }})">
            {{-- Breadcrumb header --}}
            <div class="mb-6">
                <nav aria-label="Breadcrumb" class="mb-2">
                    <ol class="flex flex-wrap items-center gap-1.5 text-sm">
                        <li class="flex items-center gap-1.5">
                            <a href="{{ route('app.pets') }}" class="inline-flex items-center gap-1.5 text-muted transition hover:text-brand-600" x-text="$t('appNav.pets')"></a>
                            <x-icon name="chevron-right" :size="14" class="text-gray-400" />
                        </li>
                        <li class="flex items-center gap-1.5"><span class="font-medium text-heading" aria-current="page">{{ $pet['name'] }}</span></li>
                    </ol>
                </nav>
                <h1 class="text-2xl font-bold text-heading" x-text="$t('record.title')"></h1>
            </div>

            {{-- Pet header --}}
            <div class="surface-card rounded-2xl border p-6">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                    <img src="{{ $pet['photo'] }}" alt="{{ $pet['name'] }}" class="h-16 w-16 rounded-full object-cover" />
                    <div class="flex-1">
                        <h2 class="flex items-center gap-2 text-xl font-bold text-heading">
                            <x-ps.species-icon value="'{{ $pet['species'] }}'" :size="20" /> {{ $pet['name'] }}
                        </h2>
                        <p class="text-sm text-muted">
                            {{ $pet['breed'] }} ·
                            <span x-text="window.psHelpers.petAgeLabel(@js($pet['birthdate']))"></span> ·
                            {{ $pet['weight'] }} kg ·
                            <span x-text="$t('pets.sexes.{{ $pet['sex'] }}')"></span>
                        </p>
                        <div class="mt-2 flex flex-wrap items-center gap-2">
                            <x-ui.badge color="gray" icon="paw">{{ $pet['species'] }}</x-ui.badge>
                            @foreach ($pet['conditions'] as $c)
                                <x-ui.badge color="warning">{{ $c }}</x-ui.badge>
                            @endforeach
                        </div>
                    </div>
                    <div class="flex flex-col gap-2 text-sm text-muted">
                        <span class="flex items-center gap-2"><x-icon name="user" :size="15" /> {{ $tutor['name'] ?? '—' }}</span>
                        <span class="flex items-center gap-2"><x-icon name="phone" :size="15" /> {{ $tutor['phone'] ?? '—' }}</span>
                        <span class="flex items-center gap-2"><x-icon name="mail" :size="15" /> {{ $tutor['email'] ?? '—' }}</span>
                    </div>
                </div>

                {{-- Allergy alert — ALWAYS prominently visible --}}
                <div class="mt-5">
                    @if (count($pet['allergies']) > 0)
                        <div role="alert" class="flex flex-wrap items-center gap-2 rounded-xl border-l-4 border-error-500 bg-error-50 px-4 py-3 dark:bg-error-500/10">
                            <span class="flex items-center gap-2 text-sm font-semibold text-error-600 dark:text-error-400">
                                <x-icon name="alert-triangle" :size="18" :strokeWidth="2.2" /> <span x-text="$t('record.allergyAlert')"></span>
                            </span>
                            @foreach ($pet['allergies'] as $a)
                                <x-ui.badge color="error">{{ $a }}</x-ui.badge>
                            @endforeach
                        </div>
                    @else
                        <div class="flex items-center gap-2 rounded-xl border border-success-200 bg-success-50 px-4 py-3 text-sm font-medium text-success-700 dark:border-success-500/30 dark:bg-success-500/10 dark:text-success-500">
                            <x-icon name="check-circle" :size="18" /> <span x-text="$t('record.noAllergies')"></span>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Tabs --}}
            <div class="mt-5 surface-card rounded-2xl border p-6">
                <div class="flex flex-wrap gap-1 border-b border-themed">
                    <button type="button" @click="tab = 0"
                        class="flex items-center gap-2 border-b-2 px-4 py-2.5 text-sm font-medium transition"
                        :class="tab === 0 ? 'border-brand-500 text-brand-600 dark:text-brand-400' : 'border-transparent text-muted hover:text-heading'">
                        <x-icon name="clipboard" :size="16" /> <span x-text="$t('record.tabs.consults')"></span>
                    </button>
                    <button type="button" @click="tab = 1"
                        class="flex items-center gap-2 border-b-2 px-4 py-2.5 text-sm font-medium transition"
                        :class="tab === 1 ? 'border-brand-500 text-brand-600 dark:text-brand-400' : 'border-transparent text-muted hover:text-heading'">
                        <x-icon name="syringe" :size="16" /> <span x-text="$t('record.tabs.vaccines')"></span>
                    </button>
                </div>

                {{-- Consults tab --}}
                <div x-show="tab === 0" class="mt-6 space-y-8">
                    <div class="surface-card rounded-2xl border p-5">
                        <h3 class="mb-4 flex items-center gap-2 text-base font-semibold text-heading">
                            <x-icon name="clipboard" :size="18" class="text-brand-500" /> <span x-text="$t('evolution.newTitle')"></span>
                        </h3>
                        <form class="space-y-4" @submit.prevent="saveEvolution()">
                            <div class="space-y-1.5">
                                <label class="block text-sm font-medium text-heading" x-text="$t('evolution.complaint')"></label>
                                <textarea x-model="draft.complaint" @blur="syncDraft()" rows="2" :placeholder="$t('evolution.complaintPlaceholder')"
                                    class="focus-ring w-full rounded-lg border bg-transparent px-3 py-2 text-sm text-body" :class="errors.complaint ? 'border-error-500' : 'border-themed'"></textarea>
                                <p x-show="errors.complaint" x-cloak class="text-xs text-error-500" x-text="errors.complaint"></p>
                            </div>
                            <div class="space-y-1.5">
                                <label class="block text-sm font-medium text-heading" x-text="$t('evolution.exam')"></label>
                                <textarea x-model="draft.exam" @blur="syncDraft()" rows="2" :placeholder="$t('evolution.examPlaceholder')"
                                    class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2 text-sm text-body"></textarea>
                            </div>
                            <div class="grid gap-4 sm:grid-cols-[1fr_140px]">
                                <div class="space-y-1.5">
                                    <label class="block text-sm font-medium text-heading" x-text="$t('evolution.diagnosis')"></label>
                                    <input x-model="draft.diagnosis" @blur="syncDraft()" :placeholder="$t('evolution.diagnosisPlaceholder')"
                                        class="focus-ring w-full rounded-lg border bg-transparent px-3 py-2 text-sm text-body" :class="errors.diagnosis ? 'border-error-500' : 'border-themed'" />
                                    <p x-show="errors.diagnosis" x-cloak class="text-xs text-error-500" x-text="errors.diagnosis"></p>
                                </div>
                                <div class="space-y-1.5">
                                    <label class="block text-sm font-medium text-heading" x-text="$t('evolution.weight')"></label>
                                    <input x-model="draft.weight" @blur="syncDraft()" type="number" step="0.1" placeholder="0.0"
                                        class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2 text-sm text-body" />
                                </div>
                            </div>
                            <div class="space-y-1.5">
                                <label class="block text-sm font-medium text-heading" x-text="$t('evolution.prescription')"></label>
                                <textarea x-model="draft.prescription" @blur="syncDraft()" rows="2" :placeholder="$t('evolution.prescriptionPlaceholder')"
                                    class="focus-ring w-full rounded-lg border bg-transparent px-3 py-2 text-sm text-body" :class="errors.prescription ? 'border-error-500' : 'border-themed'"></textarea>
                                <p x-show="errors.prescription" x-cloak class="text-xs text-error-500" x-text="errors.prescription"></p>
                            </div>
                            <div class="flex items-center justify-between border-t border-themed pt-4">
                                <p class="text-xs text-muted" x-text="$t('evolution.draftHint')"></p>
                                <button type="submit" class="flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600">
                                    <x-icon name="check" :size="16" /> <span x-text="$t('evolution.save')"></span>
                                </button>
                            </div>
                        </form>
                    </div>
                    <div>
                        <h3 class="mb-4 text-base font-semibold text-heading" x-text="$t('record.timeline.title')"></h3>
                        <x-ps.medical-record-timeline records="history" />
                    </div>
                </div>

                {{-- Vaccines tab --}}
                <div x-show="tab === 1" x-cloak class="mt-6">
                    <h3 class="mb-4 flex items-center gap-2 text-base font-semibold text-heading">
                        <x-icon name="syringe" :size="18" class="text-brand-500" /> <span x-text="$t('vaccines.title')"></span>
                    </h3>
                    <x-ps.vaccine-timeline vaccines="petVacs" />
                </div>
            </div>
        </div>

        @push('scripts')
            <script>
                function medicalRecord(pid) {
                    return {
                        pid,
                        tab: 0,
                        errors: {},
                        draft: { complaint: '', exam: '', diagnosis: '', prescription: '', weight: '' },
                        init() { this.draft = { ...$store.shop.getEvolutionDraft(this.pid) }; },
                        get history() { return window.psHelpers.petHistory($store.shop.records, this.pid); },
                        get petVacs() { return window.psHelpers.petVaccines($store.shop.vaccines, this.pid); },
                        syncDraft() { $store.shop.setEvolutionDraft(this.pid, this.draft); },
                        saveEvolution() {
                            const e = {};
                            if (!this.draft.complaint.trim()) e.complaint = $t('evolution.errors.complaint');
                            if (!this.draft.diagnosis.trim()) e.diagnosis = $t('evolution.errors.diagnosis');
                            if (!this.draft.prescription.trim()) e.prescription = $t('evolution.errors.prescription');
                            this.errors = e;
                            if (Object.keys(e).length) return;
                            const pet = window.psHelpers.petById(this.pid);
                            $store.shop.addEvolution({
                                petId: this.pid,
                                vet: $store.auth.user?.name || 'Dra. Marina Vet',
                                complaint: this.draft.complaint,
                                exam: this.draft.exam,
                                diagnosis: this.draft.diagnosis,
                                prescription: this.draft.prescription,
                                weight: this.draft.weight ? parseFloat(this.draft.weight) : (pet?.weight || 0),
                            });
                            $store.shop.clearEvolutionDraft(this.pid);
                            this.draft = { complaint: '', exam: '', diagnosis: '', prescription: '', weight: '' };
                            this.errors = {};
                            $store.ui.notifySuccess($t('evolution.saved'));
                        },
                    };
                }
            </script>
        @endpush
    @endif
</x-layout.app>
