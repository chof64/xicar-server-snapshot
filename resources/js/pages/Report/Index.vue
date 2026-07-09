<template>
    <AuthenticatedLayout>
        <div class="flex flex-col gap-4">
            <h1
                class="mb-2 text-2xl font-bold tracking-tight text-slate-900 dark:text-slate-100"
            >
                Passenger Concerns & Incident Reports
            </h1>

            <DataTable
                :value="reportsData"
                class="overflow-hidden rounded-lg shadow-sm transition-opacity duration-200"
                :class="{ 'opacity-50 pointer-events-none': isLoadingReports }"
            >
                <Column
                    field="reporter_name"
                    header="Customer Name"
                    class="font-medium text-slate-800 dark:text-slate-200"
                />
                <Column
                    field="driver_name"
                    header="Driver Name"
                    class="font-medium text-slate-800 dark:text-slate-200"
                />
                <Column field="report_type" header="Report Type">
                    <template #body="slotProps">
                        <span
                            class="inline-flex items-center rounded-md bg-slate-100 px-2 py-1 text-xs font-semibold text-slate-600 capitalize dark:bg-slate-800 dark:text-slate-300"
                        >
                            {{ slotProps.data.report_type.replace('_', ' ') }}
                        </span>
                    </template>
                </Column>
                <Column
                    field="description"
                    header="Description"
                    class="text-slate-600 dark:text-slate-400"
                />
                <Column field="status" header="Status">
                    <template #body="slotProps">
                        <Badge
                            :severity="
                                slotProps.data.status === 'pending'
                                    ? 'warn'
                                    : 'success'
                            "
                        >
                            {{ slotProps.data.status.toUpperCase() }}
                        </Badge>
                    </template>
                </Column>
                <Column
                    field="created_at"
                    header="Reported At"
                    class="text-sm text-slate-500"
                >
                    <template #body="slotProps">
                        {{ formatDateTime(slotProps.data.created_at) }}
                    </template>
                </Column>
                <Column header="Actions" class="w-32 text-end!">
                    <template #body="slotProps">
                        <Button
                            size="small"
                            severity="secondary"
                            icon="pi pi-eye"
                            label="View Driver"
                            @click="navigateToShow(slotProps.data.driver_uid)"
                            v-if="slotProps.data.driver_uid"
                            class="whitespace-nowrap cursor-pointer"
                        />
                    </template>
                </Column>
            </DataTable>

            <!-- Custom Pagination -->
            <div class="flex items-center justify-between border-t border-border/60 bg-muted/10 px-5 py-4 mt-2 rounded-lg border">
                <div class="flex flex-1 justify-between sm:hidden">
                    <Button
                        label="Previous"
                        :disabled="!reports?.prev_page_url"
                        @click="navigatePage(reports?.prev_page_url)"
                        severity="secondary"
                        size="small"
                    />
                    <Button
                        label="Next"
                        :disabled="!reports?.next_page_url"
                        @click="navigatePage(reports?.next_page_url)"
                        severity="secondary"
                        size="small"
                    />
                </div>
                <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
                    <div>
                        <p class="text-xs text-muted-foreground">
                            Showing
                            <span class="font-bold text-foreground">{{ reports?.from || 0 }}</span>
                            to
                            <span class="font-bold text-foreground">{{ reports?.to || 0 }}</span>
                            of
                            <span class="font-bold text-foreground">{{ reports?.total || 0 }}</span>
                            reports
                        </p>
                    </div>
                    <div>
                        <nav
                            class="isolate inline-flex -space-x-px overflow-hidden rounded-xl border border-border bg-card shadow-xs"
                            aria-label="Pagination"
                        >
                            <button
                                v-for="(link, idx) in reports?.links"
                                :key="idx"
                                v-html="link.label"
                                :disabled="!link.url || link.active"
                                @click="navigatePage(link.url)"
                                :class="[
                                    'relative inline-flex items-center border-r border-border px-3 py-2 text-xs font-semibold transition-all last:border-r-0 focus:z-20',
                                    link.active
                                        ? 'bg-brand-blue font-bold text-white'
                                        : 'text-muted-foreground hover:bg-muted/50',
                                    !link.url ? 'cursor-not-allowed opacity-40' : 'cursor-pointer',
                                ]"
                            />
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { router } from '@inertiajs/vue3';
import { DataTable, Column, Badge, Button } from 'primevue';
import { computed, ref } from 'vue';
import { useDateFormatter } from '@/composables/useDateFormatter.js';
import AuthenticatedLayout from '@/layouts/AuthenticatedLayout.vue';

const { formatDateTime } = useDateFormatter();

const props = defineProps({
    reports: {
        type: Object,
        required: true,
    },
});

const reportsData = computed(() => props.reports.data);
const isLoadingReports = ref(false);

const navigateToShow = (uid) => {
    router.visit(route('admin.driver.registration.show', { uid }));
};

const navigatePage = (url) => {
    if (!url) return;
    isLoadingReports.value = true;
    router.visit(url, {
        preserveState: true,
        preserveScroll: true,
        only: ['reports'],
        onFinish: () => {
            isLoadingReports.value = false;
        }
    });
};
</script>
