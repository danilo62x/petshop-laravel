<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="{
        view: 'day',
        get list() {
            const appts = $store.shop.appointments;
            return this.view === 'day'
                ? window.psHelpers.todaysAppointments(appts)
                : window.psHelpers.weekAppointments(appts, 7);
        },
        start(id) { $store.shop.setAppointmentStatus(id, 'in_progress'); $store.ui.notifySuccess($t('agenda.startedToast')); },
        complete(id) { $store.shop.setAppointmentStatus(id, 'completed'); $store.ui.notifySuccess($t('agenda.completedToast')); },
    }">
        <x-app.page-header title="agenda.title" subtitle="agenda.subtitle" />

        <div class="mb-5 flex items-center justify-between">
            <div class="inline-flex rounded-lg border border-themed p-1 surface-card">
                <button type="button" @click="view = 'day'"
                    class="rounded-md px-4 py-1.5 text-sm font-medium transition"
                    :class="view === 'day' ? 'bg-brand-500 text-white' : 'text-body'" x-text="$t('agenda.dayView')"></button>
                <button type="button" @click="view = 'week'"
                    class="rounded-md px-4 py-1.5 text-sm font-medium transition"
                    :class="view === 'week' ? 'bg-brand-500 text-white' : 'text-body'" x-text="$t('agenda.weekView')"></button>
            </div>
            <p class="text-sm text-muted"><span x-text="$t('agenda.total')"></span>: <span class="font-semibold text-heading" x-text="list.length"></span></p>
        </div>

        <template x-if="list.length === 0">
            <x-ui.empty-state icon="calendar" titleKey="agenda.empty" descKey="agenda.emptyDesc" />
        </template>

        <div x-show="list.length > 0" class="space-y-3">
            <template x-for="a in list" :key="a.id">
                <div class="surface-card flex flex-col gap-3 rounded-2xl border p-4 sm:flex-row sm:items-center"
                    x-data="{ p: window.psHelpers.petById(a.petId), s: window.psHelpers.serviceById(a.serviceId) }">
                    <div class="flex w-full items-center gap-3 sm:w-auto">
                        <div class="flex flex-col items-center rounded-xl bg-brand-50 px-3 py-2 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">
                            <span class="text-sm font-bold" x-text="$time(a.datetime)"></span>
                            <span class="text-[10px] uppercase" x-text="$date(a.datetime)"></span>
                        </div>
                    </div>
                    <template x-if="p"><img :src="p.photo" :alt="p.name" class="h-11 w-11 rounded-full object-cover" /></template>
                    <div class="min-w-0 flex-1">
                        <p class="flex items-center gap-1.5 text-sm font-semibold text-heading">
                            <span x-text="p?.name || '—'"></span>
                            <span class="text-xs font-normal text-muted" x-text="'· ' + (p?.breed || '')"></span>
                        </p>
                        <p class="text-xs text-muted"><span x-text="s?.name || ''"></span> · <span x-text="window.psHelpers.tutorName(a.tutorId)"></span></p>
                    </div>
                    <div class="flex items-center gap-2">
                        <x-ps.status-pill value="a.status" />
                        <a :href="`/app/prontuario/${a.petId}`" class="rounded-lg border border-themed px-2.5 py-1.5 text-xs font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('agenda.record')"></a>
                        <button type="button" x-show="a.status === 'scheduled'" @click="start(a.id)"
                            class="flex items-center gap-1.5 rounded-lg bg-brand-500 px-3 py-1.5 text-xs font-medium text-white transition hover:bg-brand-600">
                            <x-icon name="play" :size="12" /> <span x-text="$t('agenda.start')"></span>
                        </button>
                        <button type="button" x-show="a.status === 'in_progress'" @click="complete(a.id)"
                            class="flex items-center gap-1.5 rounded-lg bg-success-500 px-3 py-1.5 text-xs font-medium text-white transition hover:bg-success-600">
                            <x-icon name="check" :size="12" /> <span x-text="$t('agenda.complete')"></span>
                        </button>
                    </div>
                </div>
            </template>
        </div>
    </div>
</x-layout.app>
