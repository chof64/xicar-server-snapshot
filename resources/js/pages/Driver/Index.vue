<template>
    <AuthenticatedLayout>
        <div class="flex flex-col gap-4">
            <div class="flex flex-row items-center gap-4">
                <InputGroup class="min-w-0 flex-1">
                    <Select
                        v-model="params.status"
                        :options="statusOptions"
                        optionLabel="label"
                        optionValue="value"
                        class="w-40! flex-none!"
                        @change="onSearch"
                    />
                    <InputText
                        v-model="params.basicSearch"
                        placeholder="Search by name, license number, or plate number"
                        @update:modelValue="debouncedSearch"
                    />
                </InputGroup>
                <Paginator
                    :rows="10"
                    :totalRecords="totalRecords"
                    @page="onPageChange"
                    class="whitespace-nowrap"
                />
            </div>

            <DataTable
                :value="data"
                @row-click="onRowClick"
                class="cursor-pointer"
            >
                <Column field="name" header="Name" />
                <Column field="contact_number" header="Contact Number" />
                <Column field="submitted_at" header="Submitted At">
                    <template #body="slotProps">
                        {{ formatDateTime(slotProps.data.submitted_at) }}
                    </template>
                </Column>
                <Column field="status" header="Status">
                    <template #body="slotProps">
                        <Badge :severity="severityMap[slotProps.data.status]">{{
                            statusMap[slotProps.data.status]
                        }}</Badge>
                    </template>
                </Column>
                <Column
                    header="Actions"
                    headerClass="text-center"
                    bodyClass="text-center"
                    class="w-24 text-end!"
                >
                    <template #body="slotProps">
                        <div class="flex flex-row gap-2">
                            <Button
                                size="small"
                                severity="secondary"
                                icon="pi pi-eye"
                                @click.stop="navigateToShow(slotProps.data.uid)"
                            />
                            <template
                                v-if="slotProps.data.status === 'suspended'"
                            >
                                <Button
                                    size="small"
                                    severity="success"
                                    icon="pi pi-user-plus"
                                    label="Enable"
                                    @click.stop="unsuspend(slotProps.data.uid)"
                                />
                            </template>
                            <template v-else>
                                <Button
                                    size="small"
                                    severity="success"
                                    icon="pi pi-check"
                                    @click.stop="
                                        updateStatus(
                                            slotProps.data.uid,
                                            'approved',
                                        )
                                    "
                                />
                                <Button
                                    size="small"
                                    severity="danger"
                                    icon="pi pi-times"
                                    @click.stop="
                                        updateStatus(
                                            slotProps.data.uid,
                                            'rejected',
                                        )
                                    "
                                />
                            </template>
                        </div>
                    </template>
                </Column>
            </DataTable>
        </div>
    </AuthenticatedLayout>
</template>
<script setup>
import { router } from '@inertiajs/vue3';
import debounce from 'lodash/debounce';
import {
    InputText,
    InputGroup,
    Select,
    DataTable,
    Column,
    Paginator,
    Badge,
    Button,
} from 'primevue';
import { ref, computed } from 'vue';
import { useDateFormatter } from '@/composables/useDateFormatter.js';
import { useStatusFormatter } from '@/composables/useStatusFormatter.js';
import AuthenticatedLayout from '@/layouts/AuthenticatedLayout.vue';

const { formatDateTime } = useDateFormatter();
const { statusMap, severityMap } = useStatusFormatter();

const props = defineProps({
    driverApplication: {
        type: Object,
        required: true,
    },
});

const data = computed(() => props.driverApplication.data);
const totalRecords = computed(() => props.driverApplication.meta.total);

const statusOptions = [
    { label: 'Pending', value: 'pending' },
    { label: 'Re-Approval', value: 're-approval' },
    { label: 'Approved', value: 'approved' },
    { label: 'Rejected', value: 'rejected' },
    { label: 'Suspended', value: 'suspended' },
    { label: 'All', value: 'all' },
];

const params = ref({
    page: 1,
    limit: 10,
    status: 'pending',
    basicSearch: '',
});

const onPageChange = (event) => {
    params.value.page = event.first / event.rows + 1;
    params.value.limit = event.rows;
    fetchData();
};

const onSearch = () => {
    params.value.page = 1;
    fetchData();
};

const debouncedSearch = debounce(() => {
    onSearch();
}, 400);

const fetchData = () => {
    router.get(route('admin.driver.registration.index'), params.value, {
        preserveState: true,
        replace: true,
    });
};

const onRowClick = (event) => {
    navigateToShow(event.data.uid);
};

const navigateToShow = (uid) => {
    router.visit(route('admin.driver.registration.show', { uid }));
};

const updateStatus = (uid, newStatus) => {
    router.patch(
        route('admin.driver.registration.update-status', { uid }),
        {
            status: newStatus,
        },
        {
            preserveScroll: true,
        },
    );
};

const unsuspend = (uid) => {
    router.post(
        route('admin.driver.registration.unsuspend', { uid }),
        {},
        {
            preserveScroll: true,
        },
    );
};
</script>
