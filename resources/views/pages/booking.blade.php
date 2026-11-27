<x-layout.public :pageTitle="$pageTitle ?? null">
    @php($stepKeys = ['booking.steps.service', 'booking.steps.pet', 'booking.steps.datetime'])
    @php($slots = ['09:00', '09:40', '10:20', '11:00', '13:00', '13:40', '14:20', '15:00', '15:40', '16:20', '17:00'])
    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8"
        x-data="booking({{ json_encode($slots) }})">
        <div class="mb-8 text-center">
            <h1 class="text-2xl font-bold text-heading sm:text-3xl" x-text="$t('booking.title')"></h1>
            <p class="mt-2 text-muted" x-text="$t('booking.subtitle')"></p>
        </div>

        {{-- Step indicator --}}
        <div x-show="step < 3" class="mb-8 flex items-center justify-center gap-2 sm:gap-4">
            @foreach ($stepKeys as $i => $k)
                <button type="button" @click="{{ $i }} < step && setStep({{ $i }})" class="flex items-center gap-2">
                    <span class="flex h-9 w-9 items-center justify-center rounded-full text-sm font-semibold transition"
                        :class="{{ $i }} <= step ? 'bg-brand-500 text-white' : 'border border-themed text-muted'">{{ $i + 1 }}</span>
                    <span class="hidden text-sm font-medium sm:block" :class="{{ $i }} <= step ? 'text-heading' : 'text-muted'" x-text="$t('{{ $k }}')"></span>
                    @if ($i < 2)<span class="hidden h-px w-8 bg-gray-200 dark:bg-gray-700 sm:block"></span>@endif
                </button>
            @endforeach
        </div>

        <div class="grid gap-8 lg:grid-cols-[1fr_320px]">
            <div class="min-w-0">
                {{-- Step 0 — service --}}
                <div x-show="step === 0">
                    <h2 class="mb-5 text-lg font-semibold text-heading" x-text="$t('booking.chooseService')"></h2>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <template x-for="s in services" :key="s.id">
                            <button type="button" @click="setService(s.id); next()"
                                class="surface-card flex items-center gap-4 rounded-2xl border p-4 text-left transition hover:border-brand-300"
                                :class="serviceId === s.id ? 'border-brand-500 ring-1 ring-brand-500' : ''">
                                <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                                    <x-icon name="paw" :size="26" x-show="false" />
                                    <span x-html="serviceIcon(s.icon)"></span>
                                </span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate font-semibold text-heading" x-text="s.name"></p>
                                    <p class="mt-0.5 flex items-center gap-1.5 text-xs text-muted"><span x-text="s.duration"></span> <span x-text="$t('common.minutes')"></span></p>
                                    <p class="mt-1 text-sm font-semibold text-brand-600 dark:text-brand-400" x-text="$currency(s.price)"></p>
                                </div>
                            </button>
                        </template>
                    </div>
                </div>

                {{-- Step 1 — pet --}}
                <div x-show="step === 1" x-cloak>
                    <h2 class="mb-5 text-lg font-semibold text-heading" x-text="$t('booking.choosePet')"></h2>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <template x-for="p in pets" :key="p.id">
                            <button type="button" @click="setPet(p.id); next()"
                                class="surface-card flex items-center gap-3 rounded-2xl border p-4 text-left transition hover:border-brand-300"
                                :class="petId === p.id ? 'border-brand-500 ring-1 ring-brand-500' : ''">
                                <img :src="p.photo" :alt="p.name" class="h-11 w-11 rounded-full object-cover" />
                                <div class="min-w-0">
                                    <p class="truncate font-semibold text-heading" x-text="p.name"></p>
                                    <p class="truncate text-xs text-muted"><span x-text="p.breed"></span> · <span x-text="window.psHelpers.petAgeLabel(p.birthdate)"></span></p>
                                    <p class="truncate text-xs text-muted" x-text="window.psHelpers.tutorName(p.tutorId)"></p>
                                </div>
                            </button>
                        </template>
                    </div>
                </div>

                {{-- Step 2 — date & time --}}
                <div x-show="step === 2" x-cloak class="grid gap-6 md:grid-cols-2">
                    <div class="surface-card rounded-2xl border p-5">
                        <h2 class="mb-4 text-lg font-semibold text-heading" x-text="$t('booking.chooseDate')"></h2>
                        <input type="date" :min="todayStr" :value="date" @change="setDate($event.target.value)"
                            class="focus-ring h-11 w-full rounded-lg border border-themed bg-card-bg px-3.5 text-sm text-body surface-card" />
                    </div>
                    <div class="surface-card rounded-2xl border p-5">
                        <h2 class="mb-4 text-lg font-semibold text-heading" x-text="$t('booking.chooseTime')"></h2>
                        <template x-if="date">
                            <div class="grid grid-cols-3 gap-2">
                                <template x-for="s in slots" :key="s">
                                    <button type="button" @click="setTime(s)"
                                        class="rounded-lg border py-2 text-sm font-medium transition"
                                        :class="time === s ? 'border-brand-500 bg-brand-500 text-white' : 'border-themed text-body hover:border-brand-300'"
                                        x-text="s"></button>
                                </template>
                            </div>
                        </template>
                        <template x-if="!date"><p class="py-10 text-center text-sm text-muted" x-text="$t('booking.selectDateFirst')"></p></template>
                    </div>
                </div>

                {{-- Step 3 — success --}}
                <div x-show="step === 3" x-cloak class="surface-card mx-auto max-w-lg rounded-2xl border p-8 text-center">
                    <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-success-50 text-success-500 dark:bg-success-500/15">
                        <x-icon name="check-circle" :size="32" />
                    </span>
                    <h2 class="mt-5 text-xl font-bold text-heading" x-text="$t('booking.successTitle')"></h2>
                    <p class="mt-2 text-sm text-muted" x-text="$t('booking.successDesc')"></p>
                    <div class="mt-6 rounded-xl border border-themed p-4 text-left text-sm">
                        <div class="flex justify-between gap-3"><span class="text-muted" x-text="$t('booking.summaryService')"></span><span class="font-medium text-heading" x-text="service?.name || '—'"></span></div>
                        <div class="mt-2 flex justify-between gap-3"><span class="text-muted" x-text="$t('booking.summaryPet')"></span><span class="font-medium text-heading" x-text="pet?.name || '—'"></span></div>
                        <div class="mt-2 flex justify-between gap-3"><span class="text-muted" x-text="$t('booking.summaryDate')"></span><span class="font-medium text-heading" x-text="date ? $date(date) : '—'"></span></div>
                        <div class="mt-2 flex justify-between gap-3"><span class="text-muted" x-text="$t('booking.summaryTime')"></span><span class="font-medium text-heading" x-text="time || '—'"></span></div>
                    </div>
                    <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                        <a href="{{ route('shop') }}" class="flex h-11 flex-1 items-center justify-center rounded-lg bg-brand-500 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('booking.goShop')"></a>
                        <button type="button" @click="$store.booking.reset(); window.location.reload()" class="flex h-11 flex-1 items-center justify-center rounded-lg border border-themed text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('booking.bookAnother')"></button>
                    </div>
                </div>

                {{-- Navigation --}}
                <div x-show="step < 3" class="mt-8 flex items-center justify-between">
                    <button type="button" @click="back()" :disabled="step === 0"
                        class="flex h-11 items-center gap-2 rounded-lg border border-themed px-5 text-sm font-medium text-body transition hover:bg-gray-50 disabled:opacity-40 dark:hover:bg-gray-800">
                        <x-icon name="arrow-left" :size="16" /> <span x-text="$t('common.back')"></span>
                    </button>
                    <button type="button" x-show="step === 2" @click="confirm()" :disabled="!canNext"
                        class="flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-6 text-sm font-medium text-white transition hover:bg-brand-600 disabled:opacity-40">
                        <x-icon name="check" :size="16" /> <span x-text="$t('booking.confirmButton')"></span>
                    </button>
                    <button type="button" x-show="step < 2" @click="next()" :disabled="!canNext"
                        class="flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-6 text-sm font-medium text-white transition hover:bg-brand-600 disabled:opacity-40">
                        <span x-text="$t('common.continue')"></span> <x-icon name="arrow-right" :size="16" />
                    </button>
                </div>
            </div>

            {{-- Summary sidebar --}}
            <aside x-show="step < 3" class="lg:sticky lg:top-24 lg:h-fit">
                <div class="surface-card rounded-2xl border p-5">
                    <h3 class="text-base font-semibold text-heading" x-text="$t('booking.summary')"></h3>
                    <dl class="mt-4 space-y-3 text-sm">
                        <div class="flex justify-between gap-3"><dt class="text-muted" x-text="$t('booking.summaryService')"></dt><dd class="font-medium" :class="service ? 'text-heading' : 'text-muted'" x-text="service?.name || '—'"></dd></div>
                        <div class="flex justify-between gap-3"><dt class="text-muted" x-text="$t('booking.summaryPet')"></dt><dd class="font-medium" :class="pet ? 'text-heading' : 'text-muted'" x-text="pet?.name || '—'"></dd></div>
                        <div class="flex justify-between gap-3"><dt class="text-muted" x-text="$t('booking.summaryDate')"></dt><dd class="font-medium" :class="date ? 'text-heading' : 'text-muted'" x-text="date ? $date(date) : '—'"></dd></div>
                        <div class="flex justify-between gap-3"><dt class="text-muted" x-text="$t('booking.summaryTime')"></dt><dd class="font-medium" :class="time ? 'text-heading' : 'text-muted'" x-text="time || '—'"></dd></div>
                        <template x-if="service"><div class="flex justify-between gap-3"><dt class="text-muted" x-text="$t('booking.summaryDuration')"></dt><dd class="font-medium text-heading"><span x-text="service.duration"></span> <span x-text="$t('common.minutes')"></span></dd></div></template>
                    </dl>
                    <template x-if="service">
                        <div class="mt-4 flex items-center justify-between border-t border-themed pt-4">
                            <span class="text-sm font-medium text-heading" x-text="$t('booking.summaryTotal')"></span>
                            <span class="text-lg font-bold text-brand-600 dark:text-brand-400" x-text="$currency(service.price)"></span>
                        </div>
                    </template>
                </div>
            </aside>
        </div>
    </div>

    @push('scripts')
        <script>
            function booking(slots) {
                return {
                    slots,
                    todayStr: new Date().toISOString().slice(0, 10),
                    get services() { return $store.shop.services; },
                    get pets() { return $store.shop.pets; },
                    get step() { return $store.booking.step; },
                    get serviceId() { return $store.booking.serviceId; },
                    get petId() { return $store.booking.petId; },
                    get date() { return $store.booking.date; },
                    get time() { return $store.booking.time; },
                    get service() { return this.services.find((s) => s.id === this.serviceId) || null; },
                    get pet() { return this.pets.find((p) => p.id === this.petId) || null; },
                    get canNext() {
                        if (this.step === 0) return this.serviceId != null;
                        if (this.step === 1) return this.petId != null;
                        if (this.step === 2) return this.date != null && this.time != null;
                        return true;
                    },
                    setStep(s) { $store.booking.setStep(s); },
                    next() { $store.booking.next(); },
                    back() { $store.booking.back(); },
                    setService(id) { $store.booking.setService(id); },
                    setPet(id) { $store.booking.setPet(id); },
                    setDate(d) { $store.booking.setDate(d); },
                    setTime(t) { $store.booking.setTime(t); },
                    serviceIcon(icon) {
                        const map = {
                            droplet: '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2.5 6.3 8.2a8 8 0 1 0 11.4 0z"/></svg>',
                            bath: '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12V6a2 2 0 0 1 2-2 2 2 0 0 1 2 2"/><line x1="6" y1="9" x2="6" y2="9.01"/><path d="M3 12h18v3a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4z"/><line x1="7" y1="19" x2="6" y2="21"/><line x1="17" y1="19" x2="18" y2="21"/></svg>',
                            scissors: '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="6" cy="6" r="3"/><circle cx="6" cy="18" r="3"/><line x1="20" y1="4" x2="8.12" y2="15.88"/><line x1="14.47" y1="14.48" x2="20" y2="20"/><line x1="8.12" y1="8.12" x2="12" y2="12"/></svg>',
                            stethoscope: '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4.5 3v5a4 4 0 0 0 8 0V3"/><path d="M4.5 3H3m1.5 0H6m6.5 0H11m1.5 0H14"/><path d="M8.5 12v3a5 5 0 0 0 10 0v-2"/><circle cx="18.5" cy="11" r="2"/></svg>',
                            syringe: '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m18 2 4 4"/><path d="m17 7 3-3"/><path d="M19 9 8.7 19.3c-.5.5-1 .7-1.7.7H4v-3c0-.7.2-1.2.7-1.7L15 5"/><path d="m9 11 4 4"/><path d="m6 14 4 4"/><path d="m2 22 3-3"/></svg>',
                            clipboard: '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="8" y="3" width="8" height="4" rx="1"/><path d="M16 5h1.5A1.5 1.5 0 0 1 19 6.5v13A1.5 1.5 0 0 1 17.5 21h-11A1.5 1.5 0 0 1 5 19.5v-13A1.5 1.5 0 0 1 6.5 5H8"/></svg>',
                        };
                        return map[icon] || map.clipboard;
                    },
                    confirm() {
                        if (!this.service || !this.pet || !this.date || !this.time) return;
                        const [h, m] = this.time.split(':').map(Number);
                        const dt = new Date(this.date);
                        dt.setHours(h, m, 0, 0);
                        $store.shop.bookAppointment({
                            serviceId: this.service.id, petId: this.pet.id, tutorId: this.pet.tutorId,
                            datetime: dt.toISOString(), duration: this.service.duration, price: this.service.price,
                            status: 'scheduled', notes: '',
                        });
                        $store.ui.notifySuccess($t('booking.created'));
                        this.next();
                    },
                };
            }
        </script>
    @endpush
</x-layout.public>
