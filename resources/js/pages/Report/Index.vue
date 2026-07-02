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
                class="overflow-hidden rounded-lg shadow-sm"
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
                            class="whitespace-nowrap"
                        />
                    </template>
                </Column>
            </DataTable>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { router } from '@inertiajs/vue3';
import { DataTable, Column, Badge, Button } from 'primevue';
import { computed } from 'vue';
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

const navigateToShow = (uid) => {
    router.visit(route('admin.driver.registration.show', { uid }));
};
</script>
