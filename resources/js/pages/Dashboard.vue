<template>
    <AuthenticatedLayout>
        <div class="mx-auto flex max-w-7xl flex-col gap-6 p-6">
            <!-- Header section -->
            <div
                class="flex flex-col justify-between gap-4 md:flex-row md:items-center"
            >
                <div>
                    <h1
                        class="bg-linear-to-r from-brand-red via-brand-blue to-brand-green bg-clip-text text-3xl font-extrabold tracking-tight text-foreground text-transparent"
                    >
                        Operations Dashboard
                    </h1>
                    <p class="mt-1 text-sm text-muted-foreground">
                        Real-time analytics and management for your 2-wheeler
                        transportation network.
                    </p>
                </div>
                <div
                    class="flex items-center gap-2 rounded-xl border border-border/50 bg-muted/40 px-3 py-2 text-xs font-semibold text-muted-foreground shadow-xs backdrop-blur-md"
                >
                    <span
                        class="h-2.5 w-2.5 animate-pulse rounded-full bg-emerald-500"
                    ></span>
                    <span>Live Network Sync Active</span>
                </div>
            </div>

            <!-- Metric Cards -->
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                <!-- Registered Drivers -->
                <div
                    class="group relative overflow-hidden rounded-2xl border border-border bg-card p-5 shadow-xs transition-all duration-300 hover:-translate-y-0.5 hover:shadow-md"
                >
                    <div
                        class="absolute top-0 left-0 h-1 w-full bg-brand-blue"
                    />
                    <div class="flex items-center justify-between">
                        <p
                            class="text-xs font-semibold tracking-wider text-muted-foreground uppercase"
                        >
                            Registered Drivers
                        </p>
                        <div
                            class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-blue/10 text-brand-blue transition-transform group-hover:scale-110"
                        >
                            <i class="pi pi-users text-lg"></i>
                        </div>
                    </div>
                    <div class="mt-4 flex items-baseline gap-2">
                        <span
                            class="text-3xl font-bold tracking-tight text-foreground"
                            >{{ stats.total_drivers }}</span
                        >
                        <span class="text-xs font-medium text-muted-foreground"
                            >accounts</span
                        >
                    </div>
                    <p
                        class="mt-2 flex items-center gap-1 text-xs text-muted-foreground"
                    >
                        <i
                            class="pi pi-info-circle"
                            style="font-size: 0.7rem"
                        ></i>
                        All registered 2-wheel operators
                    </p>
                </div>

                <!-- Active Drivers -->
                <div
                    class="group relative overflow-hidden rounded-2xl border border-border bg-card p-5 shadow-xs transition-all duration-300 hover:-translate-y-0.5 hover:shadow-md"
                >
                    <div
                        class="absolute top-0 left-0 h-1 w-full bg-brand-green"
                    />
                    <div class="flex items-center justify-between">
                        <p
                            class="text-xs font-semibold tracking-wider text-muted-foreground uppercase"
                        >
                            Active Drivers
                        </p>
                        <div
                            class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-green/10 text-brand-green transition-transform group-hover:scale-110"
                        >
                            <i class="pi pi-car text-lg"></i>
                        </div>
                    </div>
                    <div class="mt-4 flex items-baseline gap-2">
                        <span
                            class="text-3xl font-bold tracking-tight text-foreground"
                            >{{ stats.active_drivers }}</span
                        >
                        <span
                            class="flex items-center gap-0.5 text-xs font-semibold text-emerald-500"
                        >
                            <span
                                class="inline-block h-1.5 w-1.5 animate-ping rounded-full bg-emerald-500"
                            ></span>
                            Online
                        </span>
                    </div>
                    <p
                        class="mt-2 flex items-center gap-1 text-xs text-muted-foreground"
                    >
                        <i
                            class="pi pi-check-circle text-brand-green"
                            style="font-size: 0.7rem"
                        ></i>
                        Approved & active accounts
                    </p>
                </div>

                <!-- Canceled Bookings -->
                <div
                    class="group relative overflow-hidden rounded-2xl border border-border bg-card p-5 shadow-xs transition-all duration-300 hover:-translate-y-0.5 hover:shadow-md"
                >
                    <div
                        class="absolute top-0 left-0 h-1 w-full bg-brand-red"
                    />
                    <div class="flex items-center justify-between">
                        <p
                            class="text-xs font-semibold tracking-wider text-muted-foreground uppercase"
                        >
                            Canceled Bookings
                        </p>
                        <div
                            class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-red/10 text-brand-red transition-transform group-hover:scale-110"
                        >
                            <i class="pi pi-times-circle text-lg"></i>
                        </div>
                    </div>
                    <div class="mt-4 flex items-baseline gap-2">
                        <span
                            class="text-3xl font-bold tracking-tight text-foreground"
                            >{{ stats.cancelled_trips }}</span
                        >
                        <span
                            class="rounded-md bg-brand-red/10 px-1.5 py-0.5 text-xs font-semibold text-brand-red"
                        >
                            {{
                                stats.total_trips > 0
                                    ? (
                                          (stats.cancelled_trips /
                                              stats.total_trips) *
                                          100
                                      ).toFixed(1)
                                    : '0.0'
                            }}% rate
                        </span>
                    </div>
                    <p
                        class="mt-2 flex items-center gap-1 text-xs text-muted-foreground"
                    >
                        <i
                            class="pi pi-exclamation-triangle text-brand-red"
                            style="font-size: 0.7rem"
                        ></i>
                        Trips cancelled by user or driver
                    </p>
                </div>

                <!-- Completed Bookings -->
                <div
                    class="group relative overflow-hidden rounded-2xl border border-border bg-card p-5 shadow-xs transition-all duration-300 hover:-translate-y-0.5 hover:shadow-md"
                >
                    <div
                        class="absolute top-0 left-0 h-1 w-full bg-emerald-500"
                    />
                    <div class="flex items-center justify-between">
                        <p
                            class="text-xs font-semibold tracking-wider text-muted-foreground uppercase"
                        >
                            Completed Bookings
                        </p>
                        <div
                            class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-500/10 text-emerald-600 transition-transform group-hover:scale-110"
                        >
                            <i class="pi pi-verified text-lg"></i>
                        </div>
                    </div>
                    <div class="mt-4 flex items-baseline gap-2">
                        <span
                            class="text-3xl font-bold tracking-tight text-foreground"
                            >{{ stats.completed_trips }}</span
                        >
                        <span
                            class="rounded-md bg-emerald-500/10 px-1.5 py-0.5 text-xs font-semibold text-emerald-600"
                        >
                            {{
                                stats.total_trips > 0
                                    ? (
                                          (stats.completed_trips /
                                              stats.total_trips) *
                                          100
                                      ).toFixed(1)
                                    : '0.0'
                            }}% success
                        </span>
                    </div>
                    <p
                        class="mt-2 flex items-center gap-1 text-xs text-muted-foreground"
                    >
                        <i
                            class="pi pi-thumbs-up text-emerald-500"
                            style="font-size: 0.7rem"
                        ></i>
                        Trips successfully fulfilled
                    </p>
                </div>
            </div>

            <!-- Daily Bookings Chart (Visual Area) -->
            <div
                class="overflow-hidden rounded-2xl border border-border bg-card p-6 shadow-sm transition-opacity duration-200"
                :class="{ 'opacity-50 pointer-events-none': isUpdatingChart }"
            >
                <div
                    class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center"
                >
                    <div>
                        <h2 class="text-lg font-bold text-foreground">
                            Trips Trend Analysis
                        </h2>
                        <p class="mt-0.5 text-xs text-muted-foreground">
                            {{ chartViewDescription }}
                        </p>
                    </div>

                    <!-- View Selector Tabs -->
                    <div class="flex items-center gap-1.5 rounded-xl border border-border bg-muted/30 p-1">
                        <button
                            v-for="view in ['day', 'month', 'year']"
                            :key="view"
                            @click="changeChartView(view)"
                            :class="[
                                'rounded-lg px-3 py-1.5 text-xs font-semibold uppercase transition-all duration-200 cursor-pointer',
                                activeChartView === view
                                    ? 'bg-brand-blue text-white shadow-xs'
                                    : 'text-muted-foreground hover:bg-muted hover:text-foreground'
                            ]"
                        >
                            {{ view }}
                        </button>
                    </div>
                    <!-- Legend -->
                    <div class="flex items-center gap-4 text-xs font-semibold">
                        <div class="flex items-center gap-1.5">
                            <span
                                class="inline-block h-3 w-3 rounded-md bg-emerald-500"
                            ></span>
                            <span class="text-muted-foreground">Completed</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span
                                class="inline-block h-3 w-3 rounded-md bg-rose-500"
                            ></span>
                            <span class="text-muted-foreground">Cancelled</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span
                                class="inline-block h-3 w-3 rounded-md bg-slate-400"
                            ></span>
                            <span class="text-muted-foreground"
                                >Other / Pending</span
                            >
                        </div>
                    </div>
                </div>

                <!-- Custom SVG Bar Chart -->
                <div class="relative w-full">
                    <!-- Y-Axis reference lines -->
                    <div
                        class="pointer-events-none absolute inset-0 flex flex-col justify-between border-b border-border/40 pb-7"
                    >
                        <div
                            v-for="i in 4"
                            :key="i"
                            class="flex h-0 w-full items-start border-t border-border/30 pt-1 text-[10px] text-muted-foreground/80"
                        >
                            <span class="bg-card pr-2">{{
                                Math.round(maxCount * (1 - (i - 1) / 3))
                            }}</span>
                        </div>
                    </div>

                    <!-- Bars Area -->
                    <div
                        class="relative z-10 flex h-64 flex-row items-end justify-between gap-2 pt-6 pb-7"
                    >
                        <div
                            v-for="(day, idx) in chartData"
                            :key="day.date + '-' + idx"
                            class="group/bar relative flex h-full flex-1 cursor-pointer flex-col items-center justify-end"
                            @mouseenter="hoveredDay = day"
                            @mouseleave="hoveredDay = null"
                            @click="onBarClick(day)"
                        >
                            <!-- Stacked bar container -->
                            <div
                                class="relative w-full flex flex-col justify-end bg-slate-100/5 hover:bg-slate-100/10 dark:bg-muted/10 dark:hover:bg-muted/20 rounded-t-md overflow-hidden transition-all duration-500 ease-out"
                                :style="{ height: (isAnimated ? getBarPercentage(day.total) : 0) + '%' }"
                            >
                                <!-- Cancelled bar segment -->
                                <div
                                    v-if="day.cancelled > 0"
                                    :style="{
                                        height: (day.cancelled / day.total * 100) + '%',
                                    }"
                                    class="w-full bg-rose-500"
                                ></div>

                                <!-- Other bar segment -->
                                <div
                                    v-if="day.other > 0"
                                    :style="{
                                        height: (day.other / day.total * 100) + '%',
                                    }"
                                    class="w-full bg-slate-400"
                                ></div>

                                <!-- Completed bar segment -->
                                <div
                                    v-if="day.completed > 0"
                                    :style="{
                                        height: (day.completed / day.total * 100) + '%',
                                    }"
                                    class="w-full bg-emerald-500"
                                ></div>
                            </div>

                            <!-- Floating Tooltip popup -->
                            <div 
                                v-if="hoveredDay === day && day.total > 0"
                                class="absolute z-30 bottom-full mb-3 left-1/2 -translate-x-1/2 w-48 rounded-xl border border-border bg-popover/95 backdrop-blur-md p-3 shadow-lg pointer-events-none animate-in fade-in slide-in-from-bottom-2 duration-200"
                            >
                                <div class="text-[10px] font-extrabold text-foreground mb-1.5 border-b border-border pb-1 text-center">
                                    {{ formatDateLong(day.date) }}
                                </div>
                                <div class="flex flex-col gap-1 text-[10px]">
                                    <div class="flex justify-between items-center text-emerald-500">
                                        <span class="flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Completed</span>
                                        <span class="font-bold">{{ day.completed }}</span>
                                    </div>
                                    <div class="flex justify-between items-center text-rose-500">
                                        <span class="flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>Cancelled</span>
                                        <span class="font-bold">{{ day.cancelled }}</span>
                                    </div>
                                    <div v-if="day.other > 0" class="flex justify-between items-center text-slate-400">
                                        <span class="flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>Other</span>
                                        <span class="font-bold">{{ day.other }}</span>
                                    </div>
                                    <div class="flex justify-between items-center text-foreground font-bold border-t border-border pt-1 mt-0.5">
                                        <span>Total Trips</span>
                                        <span>{{ day.total }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- X-Axis label -->
                            <span
                                v-if="shouldShowLabel(idx)"
                                class="absolute bottom-0 mt-2 text-[10px] font-bold text-black dark:text-white transition-colors"
                            >
                                {{ day.label }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Chart Guide -->
                <div class="mt-4 flex items-center justify-between rounded-xl border border-border/40 bg-muted/5 px-4 py-2.5 text-xs text-muted-foreground">
                    <div class="flex items-center gap-2">
                        <i class="pi pi-info-circle text-brand-blue" />
                        <span>Hover over any bar to see detailed stats, or click to filter transactions in Bookings & Ledgers.</span>
                    </div>
                </div>
            </div>

            <!-- Daily Peak & Activity Statistics -->
            <div class="overflow-hidden rounded-2xl border border-border bg-card p-6 shadow-sm mt-6">
                <div class="mb-4">
                    <h2 class="text-lg font-bold text-foreground">
                        Daily Peak & Activity Statistics
                    </h2>
                    <p class="mt-0.5 text-xs text-muted-foreground">
                        Real-time peak metrics and registration counts recorded today.
                    </p>
                </div>
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div class="flex flex-col gap-4">
                        <!-- Stat row 1 -->
                        <div class="flex items-center justify-between border-b border-border/50 pb-3">
                            <div class="flex items-center gap-2.5">
                                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-brand-blue/10 text-brand-blue">
                                    <i class="pi pi-id-card text-sm"></i>
                                </div>
                                <span class="text-xs font-semibold text-foreground">Driver Applicants Today</span>
                            </div>
                            <span class="text-lg font-bold text-foreground">{{ stats.driver_applicants_today }}</span>
                        </div>
                        
                        <!-- Stat row 2 -->
                        <div class="flex items-center justify-between border-b border-border/50 pb-3">
                            <div class="flex items-center gap-2.5">
                                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-brand-green/10 text-brand-green">
                                    <i class="pi pi-bolt text-sm"></i>
                                </div>
                                <span class="text-xs font-semibold text-foreground">Peak Online Drivers (Today)</span>
                            </div>
                            <span class="text-lg font-bold text-foreground">{{ stats.peak_online_drivers }}</span>
                        </div>
                    </div>
                    
                    <div class="rounded-xl bg-muted/20 p-4 text-xs text-muted-foreground flex flex-col justify-center">
                        <div class="flex gap-2 items-start">
                            <i class="pi pi-info-circle text-brand-blue mt-0.5" />
                            <div>
                                <p class="font-bold text-foreground mb-1">About Peak Metrics</p>
                                <p class="leading-relaxed">
                                    Peak metrics represent the maximum concurrent count of online drivers active at a single point in time today. 
                                    The statistics reset automatically at midnight and refresh in real-time as driver heartbeats are registered.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { router, Link } from '@inertiajs/vue3';
import { ref, computed, onMounted, onUnmounted } from 'vue';
import AuthenticatedLayout from '@/layouts/AuthenticatedLayout.vue';

// Poll every 30s — matches the heartbeat timeout window.
// Only the `stats` prop is reloaded, not the full page.
let statsPoller;

const isAnimated = ref(false);
const isUpdatingChart = ref(false);

onMounted(() => {
    statsPoller = setInterval(() => {
        router.reload({ only: ['stats'] });
    }, 30_000);

    setTimeout(() => {
        isAnimated.value = true;
    }, 100);
});

onUnmounted(() => {
    clearInterval(statsPoller);
});

const props = defineProps({
    stats: {
        type: Object,
        required: true,
    },
    chartData: {
        type: Array,
        required: true,
    },
    filters: {
        type: Object,
        required: false,
        default: () => ({ chart_view: 'day' }),
    },
});

// Chart interaction
const hoveredDay = ref(null);

const activeChartView = computed(() => props.filters.chart_view || 'day');

const chartViewDescription = computed(() => {
    if (activeChartView.value === 'year') {
        return 'Monthly aggregate of completed vs cancelled trips for this year.';
    }
    if (activeChartView.value === 'month') {
        return 'Day-by-day aggregate of completed vs cancelled trips for this month.';
    }
    return 'Quarterly aggregate of completed vs cancelled trips for today.';
});

const changeChartView = (view) => {
    if (activeChartView.value === view) return;
    isAnimated.value = false; // Reset to 0% before loading
    isUpdatingChart.value = true;
    router.get(
        route('admin.dashboard'),
        { chart_view: view },
        {
            preserveState: true,
            preserveScroll: true,
            only: ['chartData', 'filters'],
            onFinish: () => {
                isUpdatingChart.value = false;
                setTimeout(() => {
                    isAnimated.value = true;
                }, 100);
            },
        }
    );
};

const onBarClick = (day) => {
    if (activeChartView.value === 'day') {
        router.visit(route('admin.bookings.index'), {
            data: { 
                date: day.date,
                quarter: day.quarterIndex 
            }
        });
        return;
    }

    if (activeChartView.value === 'month') {
        router.visit(route('admin.bookings.index'), {
            data: { date: day.date }
        });
        return;
    }

    if (activeChartView.value === 'year') {
        const parts = day.date.split('-');
        if (parts.length === 2) {
            router.visit(route('admin.bookings.index'), {
                data: { 
                    year: parts[0],
                    month: String(parseInt(parts[1], 10))
                }
            });
        }
    }
};

const shouldShowLabel = (idx) => {
    if (activeChartView.value === 'day') return true;
    if (activeChartView.value === 'year') return true;
    // For month view, show every 5th label (1, 6, 11, 16, 21, 26, 31)
    return idx % 5 === 0 || idx === props.chartData.length - 1;
};

const maxCount = computed(() => {
    const max = Math.max(...props.chartData.map((d) => d.total), 1);

    // Round up to nearest nice interval
    if (max <= 5) {
        return 5;
    }

    if (max <= 10) {
        return 10;
    }

    return Math.ceil(max / 5) * 5;
});

const getBarPercentage = (value) => {
    if (maxCount.value === 0) {
        return 0;
    }

    return (value / maxCount.value) * 100;
};

const formatDateLong = (dateString) => {
    if (!dateString) {
        return 'N/A';
    }

    if (activeChartView.value === 'day') {
        return `Today: ${hoveredDay.value?.label || ''}`;
    }

    if (activeChartView.value === 'year') {
        const parts = dateString.split('-');
        if (parts.length === 2) {
            const date = new Date(Number(parts[0]), Number(parts[1]) - 1, 1);
            return new Intl.DateTimeFormat('en-US', {
                month: 'long',
                year: 'numeric',
            }).format(date);
        }
    }

    const parsed = new Date(dateString);
    if (isNaN(parsed.getTime())) {
        return dateString;
    }

    return new Intl.DateTimeFormat('en-US', {
        weekday: 'short',
        month: 'long',
        day: 'numeric',
        year: 'numeric',
    }).format(parsed);
};
</script>

<style scoped>
/* Styling adjustments */
</style>
