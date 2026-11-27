<x-layout.public :pageTitle="$pageTitle ?? null">
    @php($info = [
        ['icon' => 'map-pin', 'label' => 'contact.address', 'value' => 'contact.addressValue'],
        ['icon' => 'phone', 'label' => 'contact.phone', 'value' => 'contact.phoneValue'],
        ['icon' => 'mail', 'label' => 'contact.email', 'value' => 'contact.emailValue'],
        ['icon' => 'clock', 'label' => 'contact.hours', 'value' => 'contact.hoursValue'],
    ])
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8"
        x-data="{
            form: { name: '', email: '', message: '' },
            errors: {},
            submit() {
                const e = {};
                if (!this.form.name.trim()) e.name = $t('contact.errors.name');
                if (!/^[^@]+@[^@]+\.[^@]+$/.test(this.form.email)) e.email = $t('contact.errors.email');
                if (!this.form.message.trim()) e.message = $t('contact.errors.message');
                this.errors = e;
                if (Object.keys(e).length) return;
                $store.ui.notifySuccess($t('contact.success'));
                this.form = { name: '', email: '', message: '' };
            },
        }">
        <div class="mb-10 text-center">
            <h1 class="text-2xl font-bold text-heading sm:text-3xl" x-text="$t('contact.title')"></h1>
            <p class="mt-2 text-muted" x-text="$t('contact.subtitle')"></p>
        </div>

        <div class="grid gap-8 lg:grid-cols-[1.4fr_1fr]">
            <div class="surface-card rounded-2xl border p-6 md:p-8">
                <h2 class="text-lg font-semibold text-heading" x-text="$t('contact.formTitle')"></h2>
                <form class="mt-5 space-y-4" @submit.prevent="submit()">
                    <div>
                        <label class="block text-sm font-medium text-heading" x-text="$t('contact.name')"></label>
                        <input x-model="form.name" class="focus-ring mt-1.5 w-full rounded-lg border bg-transparent px-3 py-2.5 text-sm text-body" :class="errors.name ? 'border-error-500' : 'border-themed'" />
                        <p x-show="errors.name" x-cloak class="mt-1 text-xs text-error-500" x-text="errors.name"></p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-heading" x-text="$t('contact.email')"></label>
                        <input x-model="form.email" type="email" class="focus-ring mt-1.5 w-full rounded-lg border bg-transparent px-3 py-2.5 text-sm text-body" :class="errors.email ? 'border-error-500' : 'border-themed'" />
                        <p x-show="errors.email" x-cloak class="mt-1 text-xs text-error-500" x-text="errors.email"></p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-heading" x-text="$t('contact.message')"></label>
                        <textarea x-model="form.message" rows="5" class="focus-ring mt-1.5 w-full rounded-lg border bg-transparent px-3 py-2.5 text-sm text-body" :class="errors.message ? 'border-error-500' : 'border-themed'"></textarea>
                        <p x-show="errors.message" x-cloak class="mt-1 text-xs text-error-500" x-text="errors.message"></p>
                    </div>
                    <button type="submit" class="flex h-11 w-full items-center justify-center gap-2 rounded-lg bg-brand-500 text-sm font-medium text-white transition hover:bg-brand-600">
                        <x-icon name="mail" :size="16" /> <span x-text="$t('contact.send')"></span>
                    </button>
                </form>
            </div>

            <div class="surface-card rounded-2xl border p-6 md:p-8">
                <h2 class="text-lg font-semibold text-heading" x-text="$t('contact.infoTitle')"></h2>
                <ul class="mt-5 space-y-5">
                    @foreach ($info as $it)
                        <li class="flex items-start gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15"><x-icon name="{{ $it['icon'] }}" :size="18" /></span>
                            <div>
                                <p class="text-xs font-medium uppercase tracking-wide text-muted" x-text="$t('{{ $it['label'] }}')"></p>
                                <p class="mt-0.5 text-sm font-medium text-heading" x-text="$t('{{ $it['value'] }}')"></p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</x-layout.public>
