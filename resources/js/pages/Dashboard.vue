<template>
    <AuthenticatedLayout activeRoute="admin.dashboard">
        <div class="flex flex-col gap-6 p-6 max-w-7xl mx-auto">
            <!-- Header section -->
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-extrabold tracking-tight text-foreground bg-linear-to-r from-brand-red via-brand-blue to-brand-green bg-clip-text text-transparent">
                        Operations Dashboard
                    </h1>
                    <p class="text-sm text-muted-foreground mt-1">
                        Real-time analytics and management for your 2-wheeler transportation network.
                    </p>
                </div>
                <div class="flex items-center gap-2 text-xs font-semibold text-muted-foreground bg-muted/40 backdrop-blur-md px-3 py-2 rounded-xl border border-border/50 shadow-xs">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>Live Network Sync Active</span>
                </div>
            </div>

            <!-- Metric Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <!-- Registered Drivers -->
                <div class="group relative overflow-hidden rounded-2xl border border-border bg-card p-5 shadow-xs transition-all duration-300 hover:shadow-md hover:-translate-y-0.5">
                    <div class="absolute top-0 left-0 w-full h-1 bg-brand-blue" />
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-semibold uppercase tracking-wider text-muted-foreground">Registered Drivers</p>
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-blue/10 text-brand-blue group-hover:scale-110 transition-transform">
                            <i class="pi pi-users text-lg"></i>
                        </div>
                    </div>
                    <div class="mt-4 flex items-baseline gap-2">
                        <span class="text-3xl font-bold tracking-tight text-foreground">{{ stats.total_drivers }}</span>
                        <span class="text-xs text-muted-foreground font-medium">accounts</span>
                    </div>
                    <p class="mt-2 text-xs text-muted-foreground flex items-center gap-1">
                        <i class="pi pi-info-circle" style="font-size: 0.7rem;"></i>
                        All registered 2-wheel operators
                    </p>
                </div>

                <!-- Active Drivers -->
                <div class="group relative overflow-hidden rounded-2xl border border-border bg-card p-5 shadow-xs transition-all duration-300 hover:shadow-md hover:-translate-y-0.5">
                    <div class="absolute top-0 left-0 w-full h-1 bg-brand-green" />
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-semibold uppercase tracking-wider text-muted-foreground">Active Drivers</p>
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-green/10 text-brand-green group-hover:scale-110 transition-transform">
                            <i class="pi pi-car text-lg"></i>
                        </div>
                    </div>
                    <div class="mt-4 flex items-baseline gap-2">
                        <span class="text-3xl font-bold tracking-tight text-foreground">{{ stats.active_drivers }}</span>
                        <span class="text-xs text-emerald-500 font-semibold flex items-center gap-0.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 inline-block animate-ping"></span>
                            Online
                        </span>
                    </div>
                    <p class="mt-2 text-xs text-muted-foreground flex items-center gap-1">
                        <i class="pi pi-check-circle text-brand-green" style="font-size: 0.7rem;"></i>
                        Approved & active accounts
                    </p>
                </div>

                <!-- Canceled Bookings -->
                <div class="group relative overflow-hidden rounded-2xl border border-border bg-card p-5 shadow-xs transition-all duration-300 hover:shadow-md hover:-translate-y-0.5">
                    <div class="absolute top-0 left-0 w-full h-1 bg-brand-red" />
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-semibold uppercase tracking-wider text-muted-foreground">Canceled Bookings</p>
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-red/10 text-brand-red group-hover:scale-110 transition-transform">
                            <i class="pi pi-times-circle text-lg"></i>
                        </div>
                    </div>
                    <div class="mt-4 flex items-baseline gap-2">
                        <span class="text-3xl font-bold tracking-tight text-foreground">{{ stats.cancelled_trips }}</span>
                        <span class="text-xs text-brand-red font-semibold bg-brand-red/10 px-1.5 py-0.5 rounded-md">
                            {{ stats.total_trips > 0 ? ((stats.cancelled_trips / stats.total_trips) * 100).toFixed(1) : '0.0' }}% rate
                        </span>
                    </div>
                    <p class="mt-2 text-xs text-muted-foreground flex items-center gap-1">
                        <i class="pi pi-exclamation-triangle text-brand-red" style="font-size: 0.7rem;"></i>
                        Trips cancelled by user or driver
                    </p>
                </div>

                <!-- Completed Bookings -->
                <div class="group relative overflow-hidden rounded-2xl border border-border bg-card p-5 shadow-xs transition-all duration-300 hover:shadow-md hover:-translate-y-0.5">
                    <div class="absolute top-0 left-0 w-full h-1 bg-emerald-500" />
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-semibold uppercase tracking-wider text-muted-foreground">Completed Bookings</p>
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-500/10 text-emerald-600 group-hover:scale-110 transition-transform">
                            <i class="pi pi-verified text-lg"></i>
                        </div>
                    </div>
                    <div class="mt-4 flex items-baseline gap-2">
                        <span class="text-3xl font-bold tracking-tight text-foreground">{{ stats.completed_trips }}</span>
                        <span class="text-xs text-emerald-600 font-semibold bg-emerald-500/10 px-1.5 py-0.5 rounded-md">
                            {{ stats.total_trips > 0 ? ((stats.completed_trips / stats.total_trips) * 100).toFixed(1) : '0.0' }}% success
                        </span>
                    </div>
                    <p class="mt-2 text-xs text-muted-foreground flex items-center gap-1">
                        <i class="pi pi-thumbs-up text-emerald-500" style="font-size: 0.7rem;"></i>
                        Trips successfully fulfilled
                    </p>
                </div>
            </div>

            <!-- Daily Bookings Chart (Visual Area) -->
            <div class="rounded-2xl border border-border bg-card shadow-sm p-6 overflow-hidden">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-lg font-bold text-foreground">Trips Trend Analysis</h2>
                        <p class="text-xs text-muted-foreground mt-0.5">Trips completed vs cancelled over the last 14 days.</p>
                    </div>
                    <!-- Legend -->
                    <div class="flex items-center gap-4 text-xs font-semibold">
                        <div class="flex items-center gap-1.5">
                            <span class="w-3 h-3 rounded-md bg-emerald-500 inline-block"></span>
                            <span class="text-muted-foreground">Completed</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="w-3 h-3 rounded-md bg-rose-500 inline-block"></span>
                            <span class="text-muted-foreground">Cancelled</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="w-3 h-3 rounded-md bg-slate-400 inline-block"></span>
                            <span class="text-muted-foreground">Other / Pending</span>
                        </div>
                    </div>
                </div>

                <!-- Custom SVG Bar Chart -->
                <div class="relative w-full">
                    <!-- Y-Axis reference lines -->
                    <div class="absolute inset-0 flex flex-col justify-between pointer-events-none border-b border-border/40 pb-7">
                        <div v-for="i in 4" :key="i" class="w-full border-t border-border/30 h-0 text-[10px] text-muted-foreground/80 flex items-start pt-1">
                            <span class="bg-card pr-2">{{ Math.round(maxCount * (1 - (i - 1)/3)) }}</span>
                        </div>
                    </div>

                    <!-- Bars Area -->
                    <div class="flex flex-row items-end justify-between gap-2 h-64 pt-6 pb-7 z-10 relative">
                        <div
                            v-for="(day, idx) in chartData"
                            :key="day.date"
                            class="flex-1 flex flex-col items-center group/bar h-full justify-end cursor-pointer"
                            @mouseenter="hoveredDay = day"
                            @mouseleave="hoveredDay = null"
                        >
                            <!-- Stacked bar container -->
                            <div class="w-full flex flex-col justify-end gap-[2px] transition-all duration-200 group-hover/bar:brightness-110 h-full">
                                <!-- Empty fill space for alignment -->
                                <div class="flex-1"></div>

                                <!-- Cancelled bar segment -->
                                <div
                                    v-if="day.cancelled > 0"
                                    :style="{ height: getBarPercentage(day.cancelled) + '%' }"
                                    class="w-full min-h-[4px] bg-rose-500 rounded-xs transition-all duration-300"
                                ></div>

                                <!-- Other bar segment -->
                                <div
                                    v-if="day.other > 0"
                                    :style="{ height: getBarPercentage(day.other) + '%' }"
                                    class="w-full min-h-[4px] bg-slate-400 rounded-xs transition-all duration-300"
                                ></div>

                                <!-- Completed bar segment -->
                                <div
                                    v-if="day.completed > 0"
                                    :style="{ height: getBarPercentage(day.completed) + '%' }"
                                    class="w-full min-h-[4px] bg-emerald-500 rounded-xs transition-all duration-300"
                                ></div>
                            </div>

                            <!-- X-Axis label -->
                            <span class="absolute bottom-0 text-[10px] font-medium text-muted-foreground mt-2 group-hover/bar:text-foreground transition-colors">
                                {{ day.label }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Hover Details Bar -->
                <div class="mt-4 min-h-12 border border-border/50 bg-muted/20 rounded-xl px-4 py-2.5 flex items-center justify-between text-xs text-muted-foreground transition-all">
                    <template v-if="hoveredDay">
                        <div class="flex items-center gap-3">
                            <span class="font-bold text-foreground">{{ formatDateLong(hoveredDay.date) }}</span>
                            <span class="w-1.5 h-1.5 rounded-full bg-border"></span>
                            <span>Total Bookings: <strong class="text-foreground text-sm font-semibold">{{ hoveredDay.total }}</strong></span>
                        </div>
                        <div class="flex items-center gap-4 font-medium">
                            <span class="flex items-center gap-1 text-emerald-600">
                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                Completed: {{ hoveredDay.completed }}
                            </span>
                            <span class="flex items-center gap-1 text-rose-500">
                                <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                                Cancelled: {{ hoveredDay.cancelled }}
                            </span>
                            <span v-if="hoveredDay.other > 0" class="flex items-center gap-1 text-slate-500">
                                <span class="w-2 h-2 rounded-full bg-slate-400"></span>
                                Other: {{ hoveredDay.other }}
                            </span>
                        </div>
                    </template>
                    <template v-else>
                        <div class="flex items-center gap-2">
                            <i class="pi pi-chart-bar text-brand-blue" />
                            <span>Hover over any bar to view detailed metrics for that specific day.</span>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Table & Filters Section -->
            <div class="rounded-2xl border border-border bg-card shadow-sm overflow-hidden">
                <div class="h-1.5 w-full bg-linear-to-r from-brand-red via-brand-blue to-brand-green" />
                
                <!-- Table Header and Search Form -->
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 p-5 border-b border-border">
                    <div>
                        <h2 class="text-lg font-bold text-foreground">Trips & Bookings Ledger</h2>
                        <p class="text-xs text-muted-foreground mt-0.5">Filter, search, and audit ride records on the network.</p>
                    </div>

                    <!-- Search / Filters Form -->
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                        <InputGroup class="max-w-md">
                            <Select
                                v-model="params.status"
                                :options="statusOptions"
                                optionLabel="label"
                                optionValue="value"
                                class="flex-none! w-40!"
                                @change="onSearch"
                            />
                            <InputText
                                v-model="params.search"
                                placeholder="Search driver or customer..."
                                class="w-full sm:w-60"
                                @update:modelValue="debouncedSearch"
                            />
                        </InputGroup>
                    </div>
                </div>

                <!-- Table Content -->
                <DataTable
                    :value="bookings.data"
                    class="w-full"
                    tableClass="min-w-full divide-y divide-border"
                >
                    <template #empty>
                        <div class="flex flex-col items-center justify-center py-10 px-4 text-center">
                            <div class="w-12 h-12 rounded-full bg-muted flex items-center justify-center mb-3">
                                <i class="pi pi-search text-muted-foreground text-xl"></i>
                            </div>
                            <h3 class="text-sm font-semibold text-foreground">No bookings found</h3>
                            <p class="text-xs text-muted-foreground mt-1">Try adjusting your filters or search terms.</p>
                        </div>
                    </template>

                    <!-- ID Column -->
                    <Column field="id" header="Booking ID">
                        <template #body="slotProps">
                            <span class="text-xs font-mono font-semibold bg-muted/65 px-1.5 py-0.5 rounded border border-border text-muted-foreground">
                                #{{ slotProps.data.id }}
                            </span>
                        </template>
                    </Column>

                    <!-- Customer -->
                    <Column header="Customer">
                        <template #body="slotProps">
                            <div class="flex flex-col">
                                <span class="text-xs font-semibold text-foreground">
                                    {{ slotProps.data.customer ? `${slotProps.data.customer.first_name} ${slotProps.data.customer.last_name}` : 'Unknown Customer' }}
                                </span>
                                <span class="text-[10px] text-muted-foreground">
                                    {{ slotProps.data.customer?.phone_number || '' }}
                                </span>
                            </div>
                        </template>
                    </Column>

                    <!-- Driver -->
                    <Column header="Driver">
                        <template #body="slotProps">
                            <div v-if="slotProps.data.driver" class="flex flex-col">
                                <span class="text-xs font-semibold text-foreground">
                                    {{ slotProps.data.driver.first_name }} {{ slotProps.data.driver.last_name }}
                                </span>
                                <span class="text-[10px] text-muted-foreground">
                                    {{ slotProps.data.driver.phone_number }}
                                </span>
                            </div>
                            <div v-else class="flex items-center gap-1 text-[11px] text-yellow-500 font-medium">
                                <i class="pi pi-question-circle" style="font-size: 0.65rem;"></i>
                                Unassigned
                            </div>
                        </template>
                    </Column>

                    <!-- Fare -->
                    <Column header="Fare">
                        <template #body="slotProps">
                            <span class="text-xs font-extrabold text-foreground">
                                ₱{{ Number(slotProps.data.fare).toFixed(2) }}
                            </span>
                        </template>
                    </Column>

                    <!-- Scheduled At -->
                    <Column header="Scheduled Date">
                        <template #body="slotProps">
                            <span class="text-xs text-muted-foreground">
                                {{ formatDateTime(slotProps.data.scheduled_at) }}
                            </span>
                        </template>
                    </Column>

                    <!-- Status -->
                    <Column header="Status">
                        <template #body="slotProps">
                            <Badge :severity="severityMap[slotProps.data.status]">
                                {{ statusMap[slotProps.data.status] }}
                            </Badge>
                        </template>
                    </Column>
                </DataTable>

                <!-- Custom Pagination -->
                <div class="flex items-center justify-between border-t border-border/60 bg-muted/10 px-5 py-4">
                    <div class="flex flex-1 justify-between sm:hidden">
                        <Button
                            label="Previous"
                            :disabled="!bookings.prev_page_url"
                            @click="navigatePage(bookings.prev_page_url)"
                            severity="secondary"
                            size="small"
                        />
                        <Button
                            label="Next"
                            :disabled="!bookings.next_page_url"
                            @click="navigatePage(bookings.next_page_url)"
                            severity="secondary"
                            size="small"
                        />
                    </div>
                    <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
                        <div>
                            <p class="text-xs text-muted-foreground">
                                Showing
                                <span class="font-bold text-foreground">{{ bookings.from || 0 }}</span>
                                to
                                <span class="font-bold text-foreground">{{ bookings.to || 0 }}</span>
                                of
                                <span class="font-bold text-foreground">{{ bookings.total || 0 }}</span>
                                bookings
                            </p>
                        </div>
                        <div>
                            <nav class="isolate inline-flex -space-x-px rounded-xl border border-border bg-card overflow-hidden shadow-xs" aria-label="Pagination">
                                <button
                                    v-for="(link, idx) in bookings.links"
                                    :key="idx"
                                    v-html="link.label"
                                    :disabled="!link.url || link.active"
                                    @click="navigatePage(link.url)"
                                    :class="[
                                        'relative inline-flex items-center px-3 py-2 text-xs font-semibold transition-all focus:z-20 border-r border-border last:border-r-0',
                                        link.active
                                            ? 'bg-brand-blue text-white font-bold'
                                            : 'text-muted-foreground hover:bg-muted/50',
                                        !link.url ? 'opacity-40 cursor-not-allowed' : 'cursor-pointer'
                                    ]"
                                />
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
    import AuthenticatedLayout from '@/layouts/AuthenticatedLayout.vue';
    import { InputText, InputGroup, Select, DataTable, Column, Badge, Button } from 'primevue';
    import { ref, computed } from 'vue';
    import { router } from '@inertiajs/vue3';
    import debounce from 'lodash/debounce';
    import { useDateFormatter } from '@/composables/useDateFormatter.js';
    import { useStatusFormatter } from '@/composables/useStatusFormatter.js';

    const { formatDateTime } = useDateFormatter();
    const { statusMap, severityMap } = useStatusFormatter();

    const props = defineProps({
        stats: {
            type: Object,
            required: true,
        },
        chartData: {
            type: Array,
            required: true,
        },
        bookings: {
            type: Object,
            required: true,
        },
        filters: {
            type: Object,
            required: true,
        }
    });

    // Chart interaction
    const hoveredDay = ref(null);

    const maxCount = computed(() => {
        const max = Math.max(...props.chartData.map(d => d.total), 1);
        // Round up to nearest nice interval
        if (max <= 5) return 5;
        if (max <= 10) return 10;
        return Math.ceil(max / 5) * 5;
    });

    const getBarPercentage = (value) => {
        if (maxCount.value === 0) return 0;
        return (value / maxCount.value) * 100;
    };

    const formatDateLong = (dateString) => {
        if (!dateString) return 'N/A';
        return new Intl.DateTimeFormat('en-US', {
            weekday: 'short',
            month: 'long',
            day: 'numeric',
            year: 'numeric',
        }).format(new Date(dateString));
    };

    // Filter Options
    const statusOptions = [
        { label: 'All Bookings', value: '' },
        { label: 'Completed', value: 'completed' },
        { label: 'Closed / Canceled', value: 'closed' },
        { label: 'Cancelled', value: 'cancelled' },
        { label: 'Pending', value: 'pending' },
        { label: 'In Progress', value: 'in_progress' },
        { label: 'No Driver Found', value: 'no_driver_found' },
    ];

    // Params for search/filter state
    const params = ref({
        search: props.filters.search || '',
        status: props.filters.status || '',
    });

    const onSearch = () => {
        fetchData();
    };

    const debouncedSearch = debounce(() => {
        onSearch();
    }, 400);

    const navigatePage = (url) => {
        if (!url) return;
        router.visit(url, {
            preserveState: true,
            preserveScroll: true,
        });
    };

    const fetchData = () => {
        router.get(route('admin.dashboard'), params.value, {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        });
    };
</script>

<style scoped>
    /* Styling adjustments */
</style>