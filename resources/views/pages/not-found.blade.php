<x-layout.public :pageTitle="$pageTitle ?? null">
    <div class="mx-auto flex min-h-[60vh] max-w-lg flex-col items-center justify-center px-4 py-16 text-center" x-data>
        <span class="flex h-20 w-20 items-center justify-center rounded-3xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
            <x-icon name="paw" :size="40" />
        </span>
        <h1 class="mt-6 text-4xl font-bold text-heading">404</h1>
        <p class="mt-2 text-lg font-semibold text-heading" x-text="$t('notFound.title')"></p>
        <p class="mt-2 text-muted" x-text="$t('notFound.desc')"></p>
        <div class="mt-8 flex flex-col gap-3 sm:flex-row">
            <a href="{{ route('home') }}" class="flex h-11 items-center justify-center rounded-lg bg-brand-500 px-6 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('notFound.home')"></a>
            <a href="{{ route('dashboard') }}" class="flex h-11 items-center justify-center rounded-lg border border-themed px-6 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('notFound.dashboard')"></a>
        </div>
    </div>
</x-layout.public>
