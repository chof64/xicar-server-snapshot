<template>
    <div class="mt-5 overflow-hidden rounded-2xl border border-border bg-card shadow-sm">
        <div class="h-1 w-full bg-linear-to-r from-yellow-500 via-red-500 to-brand-blue" />
        <div class="flex flex-row items-center gap-2 border-b border-border px-6 pt-5 pb-3">
            <i class="pi pi-history text-red-500" />
            <p class="font-semibold text-foreground">
                Suspension & Incident History
            </p>
        </div>

        <div class="p-6">
            <Tabs value="0">
                <TabList>
                    <Tab value="0" class="flex items-center gap-2">
                        <i class="pi pi-ban" />
                        <span>Suspension History ({{ suspensionHistory.length }})</span>
                    </Tab>
                    <Tab value="1" class="flex items-center gap-2">
                        <i class="pi pi-exclamation-triangle" />
                        <span>Customer Reports ({{ reports.length }})</span>
                    </Tab>
                    <Tab value="2" class="flex items-center gap-2">
                        <i class="pi pi-star" />
                        <span>Ratings & Reviews ({{ ratings.length }})</span>
                    </Tab>
                </TabList>

                <TabPanels>
                    <!-- Tab 1: Suspension Log -->
                    <TabPanel value="0">
                        <div
                            v-if="suspensionHistory.length > 0"
                            class="flex flex-col gap-4"
                        >
                            <div
                                v-for="item in suspensionHistory"
                                :key="item.id"
                                class="rounded-xl border border-border bg-muted/20 p-4"
                            >
                                <div class="mb-2 flex items-center justify-between">
                                    <span class="flex items-center gap-1.5 text-sm font-semibold text-red-500">
                                        <i class="pi pi-ban" />
                                        Suspended for {{ item.duration_days }} Days
                                    </span>
                                    <span class="text-xs text-muted-foreground">
                                        {{ formatDateTime(item.created_at) }}
                                    </span>
                                </div>
                                <p class="mb-1 text-sm font-medium text-foreground">
                                    Admin Reason:
                                </p>
                                <p class="rounded border border-border/50 bg-background p-2.5 text-xs text-muted-foreground">
                                    {{ item.reason }}
                                </p>
                                <div class="mt-2 text-[10px] text-muted-foreground">
                                    Suspended until: {{ formatDateTime(item.suspended_until) }}
                                </div>
                            </div>
                        </div>
                        <div
                            v-else
                            class="py-8 text-center text-sm text-muted-foreground"
                        >
                            <i class="pi pi-check-circle mb-2 block text-2xl text-green-500" />
                            No suspension history found for this driver.
                        </div>
                    </TabPanel>

                    <!-- Tab 2: Customer Reports -->
                    <TabPanel value="1">
                        <div
                            v-if="reports.length > 0"
                            class="flex flex-col gap-4"
                        >
                            <div
                                v-for="report in reports"
                                :key="report.id"
                                class="rounded-xl border border-border bg-muted/20 p-4"
                            >
                                <div class="mb-2 flex items-center justify-between">
                                    <span class="flex items-center gap-1.5 text-sm font-semibold text-foreground">
                                        <i class="pi pi-user" />
                                        {{ report.reporter_name }}
                                    </span>
                                    <span class="text-xs text-muted-foreground">
                                        {{ formatDateTime(report.created_at) }}
                                    </span>
                                </div>
                                <div class="mb-2 flex items-center gap-2">
                                    <Badge
                                        :severity="report.status === 'pending' ? 'warn' : 'success'"
                                        size="small"
                                    >
                                        {{ report.status.toUpperCase() }}
                                    </Badge>
                                    <span class="rounded border border-border/50 bg-background px-1.5 py-0.5 font-mono text-xs text-muted-foreground">
                                        Type: {{ report.report_type }}
                                    </span>
                                </div>
                                <p class="rounded border border-border/50 bg-background p-2.5 text-xs text-muted-foreground">
                                    {{ report.description }}
                                </p>
                            </div>
                        </div>
                        <div
                            v-else
                            class="py-8 text-center text-sm text-muted-foreground"
                        >
                            <i class="pi pi-thumbs-up mb-2 block text-2xl text-green-500" />
                            No customer reports filed against this driver.
                        </div>
                    </TabPanel>

                    <!-- Tab 3: Ratings & Reviews -->
                    <TabPanel value="2">
                        <div
                            v-if="ratings.length > 0"
                            class="flex flex-col gap-4"
                        >
                            <div
                                v-for="rating in ratings"
                                :key="rating.id"
                                class="rounded-xl border border-border bg-muted/20 p-4"
                            >
                                <div class="mb-2 flex items-center justify-between">
                                    <span class="flex items-center gap-1.5 text-sm font-semibold text-foreground">
                                        <i class="pi pi-user" />
                                        {{ rating.customer_name }}
                                    </span>
                                    <span class="text-xs text-muted-foreground">
                                        {{ formatDateTime(rating.created_at) }}
                                    </span>
                                </div>
                                <div class="mb-2 flex items-center gap-1">
                                    <i
                                        v-for="n in 5"
                                        :key="n"
                                        :class="[
                                            'pi',
                                            n <= rating.rating
                                                ? 'pi-star-fill text-yellow-400'
                                                : 'pi-star text-slate-300',
                                        ]"
                                        class="text-xs"
                                    />
                                    <span class="ml-1 text-xs font-semibold text-foreground">
                                        {{ rating.rating }}.0 / 5.0
                                    </span>
                                </div>
                                <p class="rounded border border-border/50 bg-background p-2.5 text-xs text-muted-foreground">
                                    {{ rating.review || 'No review message provided.' }}
                                </p>
                            </div>
                        </div>
                        <div
                            v-else
                            class="py-8 text-center text-sm text-muted-foreground"
                        >
                            <i class="pi pi-star mb-2 block text-2xl text-muted-foreground" />
                            No reviews left for this driver yet.
                        </div>
                    </TabPanel>
                </TabPanels>
            </Tabs>
        </div>
    </div>
</template>

<script setup>
import { Tabs, TabList, Tab, TabPanels, TabPanel, Badge } from 'primevue';
import { useDateFormatter } from '@/composables/useDateFormatter.js';

const props = defineProps({
    suspensionHistory: {
        type: Array,
        default: () => [],
    },
    reports: {
        type: Array,
        default: () => [],
    },
    ratings: {
        type: Array,
        default: () => [],
    },
});

const { formatDateTime } = useDateFormatter();
</script>
