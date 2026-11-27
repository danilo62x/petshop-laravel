<x-layout.app :pageTitle="$pageTitle ?? null">
    @php($tabs = ['profile', 'business', 'notifications'])
    <div x-data="{
        tab: 0,
        profile: { name: $store.auth.user?.name || '', email: $store.auth.user?.email || '', phone: $store.auth.user?.phone || '' },
        business: { name: $store.auth.user?.business || 'Pet Vida — Loja & Clínica', address: 'Av. dos Animais, 1000 — São Paulo, SP', openTime: '08:00', closeTime: '19:00' },
        notif: { email: true, push: false, reminders: true, marketing: false },
        saveProfile() { $store.auth.updateProfile({ name: this.profile.name, email: this.profile.email, phone: this.profile.phone }); $store.ui.notifySuccess($t('settings.profile.saved')); },
        saveBusiness() { $store.auth.updateProfile({ business: this.business.name }); $store.ui.notifySuccess($t('settings.business.saved')); },
        saveNotif() { $store.ui.notifySuccess($t('settings.notifications.saved')); },
    }">
        <x-app.page-header title="settings.title" subtitle="settings.subtitle" />

        <div class="surface-card rounded-2xl border p-6">
            <div class="flex flex-wrap gap-1 border-b border-themed">
                @foreach ($tabs as $i => $tk)
                    <button type="button" @click="tab = {{ $i }}"
                        class="border-b-2 px-4 py-2.5 text-sm font-medium transition"
                        :class="tab === {{ $i }} ? 'border-brand-500 text-brand-600 dark:text-brand-400' : 'border-transparent text-muted hover:text-heading'"
                        x-text="$t('settings.tabs.{{ $tk }}')"></button>
                @endforeach
            </div>

            {{-- Profile --}}
            <form x-show="tab === 0" class="mt-6 max-w-xl space-y-4" @submit.prevent="saveProfile()">
                <div class="space-y-1.5">
                    <label class="block text-sm font-medium text-heading" x-text="$t('settings.profile.name')"></label>
                    <input x-model="profile.name" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body" />
                </div>
                <div class="space-y-1.5">
                    <label class="block text-sm font-medium text-heading" x-text="$t('settings.profile.email')"></label>
                    <input x-model="profile.email" type="email" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body" />
                </div>
                <div class="space-y-1.5">
                    <label class="block text-sm font-medium text-heading" x-text="$t('settings.profile.phone')"></label>
                    <input x-model="profile.phone" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body" />
                </div>
                <button type="submit" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('settings.profile.save')"></button>
            </form>

            {{-- Business --}}
            <form x-show="tab === 1" x-cloak class="mt-6 max-w-xl space-y-4" @submit.prevent="saveBusiness()">
                <div class="space-y-1.5">
                    <label class="block text-sm font-medium text-heading" x-text="$t('settings.business.name')"></label>
                    <input x-model="business.name" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body" />
                </div>
                <div class="space-y-1.5">
                    <label class="block text-sm font-medium text-heading" x-text="$t('settings.business.address')"></label>
                    <input x-model="business.address" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body" />
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-heading" x-text="$t('settings.business.openTime')"></label>
                        <input x-model="business.openTime" type="time" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body" />
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-heading" x-text="$t('settings.business.closeTime')"></label>
                        <input x-model="business.closeTime" type="time" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body" />
                    </div>
                </div>
                <button type="submit" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('settings.business.save')"></button>
            </form>

            {{-- Notifications --}}
            <form x-show="tab === 2" x-cloak class="mt-6 max-w-xl space-y-3" @submit.prevent="saveNotif()">
                @foreach (['email', 'push', 'reminders', 'marketing'] as $key)
                    <label class="flex cursor-pointer items-start justify-between gap-4 rounded-xl border border-themed p-4">
                        <span>
                            <span class="block text-sm font-medium text-heading" x-text="$t('settings.notifications.{{ $key }}')"></span>
                            <span class="mt-0.5 block text-xs text-muted" x-text="$t('settings.notifications.{{ $key }}Desc')"></span>
                        </span>
                        <button type="button" @click="notif.{{ $key }} = !notif.{{ $key }}"
                            class="relative mt-0.5 inline-flex h-6 w-11 shrink-0 items-center rounded-full transition"
                            :class="notif.{{ $key }} ? 'bg-brand-500' : 'bg-gray-300 dark:bg-gray-600'">
                            <span class="inline-block h-4 w-4 transform rounded-full bg-white transition" :class="notif.{{ $key }} ? 'translate-x-6' : 'translate-x-1'"></span>
                        </button>
                    </label>
                @endforeach
                <button type="submit" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('common.save')"></button>
            </form>
        </div>
    </div>
</x-layout.app>
