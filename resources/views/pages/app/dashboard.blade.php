<x-layout.app :pageTitle="$pageTitle ?? null">
    @push('head')
        <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.49.1/dist/apexcharts.min.js"></script>
    @endpush

    <div x-data="{
        get orders() { return $store.shop.orders; },
        get appointments() { return $store.shop.appointments; },
        get products() { return $store.shop.products; },
        get m() { return window.psHelpers.metrics(this.orders, this.appointments); },
        get today() { return window.psHelpers.todaysAppointments(this.appointments); },
        get low() { return window.psHelpers.lowStock(this.products).slice(0, 6); },
    }">
        <x-app.page-header title="dashboard.title" />
        <p class="-mt-4 mb-6 text-sm text-muted" x-text="$t('dashboard.welcome', { name: $store.auth.user?.name || '' })"></p>

        {{-- KPIs --}}
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
            <x-ps.kpi-card titleKey="dashboard.kpis.revenue" value="$currency(m.revenue)" icon="dollar" accent="brand" trend="up" trendValue="11%" />
            <x-ps.kpi-card titleKey="dashboard.kpis.today" value="m.todayAppointments" icon="calendar" accent="info" trend="up" trendValue="8%" />
            <x-ps.kpi-card titleKey="dashboard.kpis.petsAttended" value="m.petsAttended" icon="paw" accent="success" />
            <x-ps.kpi-card titleKey="dashboard.kpis.productsSold" value="m.productsSold" icon="package" accent="warning" trend="up" trendValue="5%" />
        </div>

        {{-- Charts --}}
        <div class="mt-5 grid grid-cols-1 gap-5 xl:grid-cols-3">
            <div class="surface-card rounded-2xl border p-5 xl:col-span-2">
                <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.salesTitle')"></h3>
                <div class="mt-4" x-data="salesChart()" x-init="render()" x-ref="el"></div>
            </div>
            <div class="surface-card rounded-2xl border p-5">
                <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.byServiceTitle')"></h3>
                <div class="mt-4" x-data="serviceChart()" x-init="render()" x-ref="el"></div>
            </div>
        </div>

        {{-- Today's agenda + low stock --}}
        <div class="mt-5 grid grid-cols-1 gap-5 xl:grid-cols-3">
            <div class="surface-card rounded-2xl border p-5 xl:col-span-2">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.todayTitle')"></h3>
                    <a href="{{ route('app.agenda') }}" class="text-sm font-medium text-brand-600 hover:text-brand-700" x-text="$t('common.viewAll')"></a>
                </div>
                <template x-if="today.length === 0"><p class="mt-6 text-center text-sm text-muted" x-text="$t('dashboard.noToday')"></p></template>
                <ul class="mt-4 divide-y divide-themed" x-show="today.length > 0">
                    <template x-for="a in today" :key="a.id">
                        <li class="flex items-center gap-3 py-3" x-data="{ p: window.psHelpers.petById(a.petId), s: window.psHelpers.serviceById(a.serviceId) }">
                            <span class="w-14 shrink-0 text-sm font-bold text-brand-600 dark:text-brand-400" x-text="$time(a.datetime)"></span>
                            <template x-if="p"><img :src="p.photo" :alt="p.name" class="h-9 w-9 rounded-full object-cover" /></template>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-heading" x-text="p?.name || '—'"></p>
                                <p class="truncate text-xs text-muted" x-text="s?.name || ''"></p>
                            </div>
                            <x-ps.status-pill value="a.status" />
                        </li>
                    </template>
                </ul>
            </div>

            <div class="surface-card rounded-2xl border p-5">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.lowStockTitle')"></h3>
                    <a href="{{ route('app.products') }}" class="text-sm font-medium text-brand-600 hover:text-brand-700" x-text="$t('common.viewAll')"></a>
                </div>
                <template x-if="low.length === 0"><p class="mt-6 text-center text-sm text-muted" x-text="$t('dashboard.noLowStock')"></p></template>
                <ul class="mt-4 divide-y divide-themed" x-show="low.length > 0">
                    <template x-for="p in low" :key="p.id">
                        <li class="flex items-center gap-3 py-3">
                            <img :src="window.psHelpers.productImage(p.photoSeed, 80)" :alt="p.name" class="h-9 w-9 rounded-lg object-cover" />
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-heading" x-text="p.name"></p>
                                <p class="truncate text-xs text-muted" x-text="p.brand"></p>
                            </div>
                            <x-ps.stock-badge stock="p.stock" reorder="p.reorderLevel" />
                        </li>
                    </template>
                </ul>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            const PS_SALES = window.PS.salesSeries;

            function chartBase() {
                const dark = Alpine.store('ui').darkMode;
                const fg = dark ? '#98a2b3' : '#667085';
                const grid = dark ? '#1f2937' : '#e4e7ec';
                return {
                    chart: { fontFamily: 'Outfit, sans-serif', foreColor: fg, toolbar: { show: false }, zoom: { enabled: false } },
                    grid: { borderColor: grid, strokeDashArray: 4 },
                    tooltip: { theme: dark ? 'dark' : 'light' },
                    legend: { labels: { colors: fg } },
                    dataLabels: { enabled: false },
                    stroke: { curve: 'smooth', width: 2 },
                };
            }

            function salesChart() {
                return {
                    chart: null,
                    render() {
                        const base = chartBase();
                        this.chart = new ApexCharts(this.$refs.el, {
                            ...base,
                            chart: { ...base.chart, type: 'area', height: 300 },
                            colors: ['#465fff'],
                            fill: { type: 'gradient', gradient: { opacityFrom: 0.4, opacityTo: 0.05 } },
                            xaxis: { categories: PS_SALES.categories },
                            series: [{ name: $t('dashboard.legendSales'), data: PS_SALES.revenue }],
                        });
                        this.chart.render();
                    },
                };
            }

            function serviceChart() {
                return {
                    chart: null,
                    render() {
                        const base = chartBase();
                        const by = window.psHelpers.appointmentsByService(Alpine.store('shop').appointments, Alpine.store('shop').services);
                        const colors = ['#465fff', '#0ba5ec', '#f79009', '#12b76a', '#ee46bc', '#9333ea'];
                        this.chart = new ApexCharts(this.$refs.el, {
                            ...base,
                            chart: { ...base.chart, type: 'donut', height: 320 },
                            labels: by.map((s) => s.service.name),
                            colors: by.map((_, i) => colors[i % colors.length]),
                            legend: { ...base.legend, position: 'bottom' },
                            dataLabels: { enabled: true },
                            plotOptions: { pie: { donut: { size: '62%' } } },
                            series: by.map((s) => s.count),
                        });
                        this.chart.render();
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
