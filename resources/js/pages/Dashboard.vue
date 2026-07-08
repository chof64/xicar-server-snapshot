<template>
    <AuthenticatedLayout activeRoute="admin.dashboard">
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
                class="overflow-hidden rounded-2xl border border-border bg-card p-6 shadow-sm"
            >
                <div
                    class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center"
                >
                    <div>
                        <h2 class="text-lg font-bold text-foreground">
                            Trips Trend Analysis
                        </h2>
                        <p class="mt-0.5 text-xs text-muted-foreground">
                            Trips completed vs cancelled over the last 14 days.
                        </p>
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
                            :key="day.date"
                            class="group/bar flex h-full flex-1 cursor-pointer flex-col items-center justify-end"
                            @mouseenter="hoveredDay = day"
                            @mouseleave="hoveredDay = null"
                            @click="onBarClick(day)"
                        >
                            <!-- Stacked bar container -->
                            <div
                                class="flex h-full w-full flex-col justify-end gap-[2px] transition-all duration-200 group-hover/bar:brightness-110"
                            >
                                <!-- Empty fill space for alignment -->
                                <div class="flex-1"></div>

                                <!-- Cancelled bar segment -->
                                <div
                                    v-if="day.cancelled > 0"
                                    :style="{
                                        height:
                                            getBarPercentage(day.cancelled) +
                                            '%',
                                    }"
                                    :class="[
                                        'min-h-[4px] w-full rounded-xs bg-rose-500 transition-all duration-300',
                                        selectedDay?.date === day.date ? 'ring-2 ring-offset-1 ring-rose-400' : ''
                                    ]"
                                ></div>

                                <!-- Other bar segment -->
                                <div
                                    v-if="day.other > 0"
                                    :style="{
                                        height:
                                            getBarPercentage(day.other) + '%',
                                    }"
                                    :class="[
                                        'min-h-[4px] w-full rounded-xs bg-slate-400 transition-all duration-300',
                                        selectedDay?.date === day.date ? 'ring-2 ring-offset-1 ring-slate-300' : ''
                                    ]"
                                ></div>

                                <!-- Completed bar segment -->
                                <div
                                    v-if="day.completed > 0"
                                    :style="{
                                        height:
                                            getBarPercentage(day.completed) +
                                            '%',
                                    }"
                                    :class="[
                                        'min-h-[4px] w-full rounded-xs bg-emerald-500 transition-all duration-300',
                                        selectedDay?.date === day.date ? 'ring-2 ring-offset-1 ring-emerald-400' : ''
                                    ]"
                                ></div>
                            </div>

                            <!-- X-Axis label -->
                            <span
                                :class="[
                                    'absolute bottom-0 mt-2 text-[10px] font-medium transition-colors group-hover/bar:text-foreground',
                                    selectedDay?.date === day.date
                                        ? 'font-bold text-brand-blue'
                                        : 'text-muted-foreground'
                                ]"
                            >
                                {{ day.label }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Hover Details Bar -->
                <div
                    class="mt-4 flex min-h-12 items-center justify-between rounded-xl border border-border/50 bg-muted/20 px-4 py-2.5 text-xs text-muted-foreground transition-all"
                >
                    <template v-if="hoveredDay">
                        <div class="flex items-center gap-3">
                            <span class="font-bold text-foreground">{{
                                formatDateLong(hoveredDay.date)
                            }}</span>
                            <span
                                class="h-1.5 w-1.5 rounded-full bg-border"
                            ></span>
                            <span
                                >Total Bookings:
                                <strong
                                    class="text-sm font-semibold text-foreground"
                                    >{{ hoveredDay.total }}</strong
                                ></span
                            >
                        </div>
                        <div class="flex items-center gap-4 font-medium">
                            <span
                                class="flex items-center gap-1 text-emerald-600"
                            >
                                <span
                                    class="h-2 w-2 rounded-full bg-emerald-500"
                                ></span>
                                Completed: {{ hoveredDay.completed }}
                            </span>
                            <span class="flex items-center gap-1 text-rose-500">
                                <span
                                    class="h-2 w-2 rounded-full bg-rose-500"
                                ></span>
                                Cancelled: {{ hoveredDay.cancelled }}
                            </span>
                            <span
                                v-if="hoveredDay.other > 0"
                                class="flex items-center gap-1 text-slate-500"
                            >
                                <span
                                    class="h-2 w-2 rounded-full bg-slate-400"
                                ></span>
                                Other: {{ hoveredDay.other }}
                            </span>
                        </div>
                    </template>
                    <template v-else>
                        <div class="flex items-center gap-2">
                            <i class="pi pi-chart-bar text-brand-blue" />
                            <span
                                >Hover over any bar to view detailed metrics for
                                that specific day.</span
                            >
                        </div>
                    </template>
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

onMounted(() => {
    statsPoller = setInterval(() => {
        router.reload({ only: ['stats'] });
    }, 30_000);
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
});

// Chart interaction
const hoveredDay = ref(null);

const onBarClick = (day) => {
    router.visit(route('admin.bookings.index'), {
        data: { date: day.date }
    });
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

    return new Intl.DateTimeFormat('en-US', {
        weekday: 'short',
        month: 'long',
        day: 'numeric',
        year: 'numeric',
    }).format(new Date(dateString));
};
</script>

<style scoped>
/* Styling adjustments */
</style>
