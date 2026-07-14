<template>
    <AuthenticatedLayout>
        <div class="flex flex-col gap-6">
            <!-- Header Section -->
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <h1 class="text-2xl font-extrabold tracking-tight text-foreground">
                        {{ pageTitle }}
                    </h1>
                    <p class="mt-1 text-sm text-muted-foreground">
                        {{ pageDescription }}
                    </p>
                </div>
            </div>

            <!-- Table & Filters Container -->
            <div class="overflow-hidden rounded-2xl border border-border bg-card shadow-xs">
                <!-- Filters Toolbar -->
                <div class="flex flex-col justify-between gap-4 border-b border-border p-5 lg:flex-row lg:items-center bg-card/60 backdrop-blur-xs">
                    <div class="flex flex-row items-center gap-4 flex-1">
                        <InputGroup class="max-w-xl">
                            <Select
                                v-if="params.status !== 'suspended'"
                                v-model="params.status"
                                :options="statusOptions"
                                optionLabel="label"
                                optionValue="value"
                                class="w-40! flex-none!"
                                @change="onSearch"
                            >
                                <template #value="slotProps">
                                    <div class="flex items-center gap-2">
                                        <i class="pi pi-filter text-xs text-muted-foreground" />
                                        <span>{{ slotProps.value ? statusOptions.find(o => o.value === slotProps.value)?.label : 'Status' }}</span>
                                    </div>
                                </template>
                            </Select>
                            <InputText
                                v-model="params.basicSearch"
                                placeholder="Search by name, license number, or plate number..."
                                class="w-full"
                                @update:modelValue="debouncedSearch"
                            />
                        </InputGroup>
                    </div>
                    
                    <!-- Paginator -->
                    <Paginator
                        :first="(params.page - 1) * params.limit"
                        :rows="params.limit"
                        :totalRecords="totalRecords"
                        @page="onPageChange"
                        class="p-0 border-none bg-transparent flex-none select-none"
                    />
                </div>

                <!-- Drivers DataTable -->
                <DataTable
                    :value="data"
                    @row-click="onRowClick"
                    class="cursor-pointer"
                    tableClass="min-w-full divide-y divide-border"
                >
                    <template #empty>
                        <div class="flex flex-col items-center justify-center px-4 py-12 text-center">
                            <div class="mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-muted text-muted-foreground">
                                <i class="pi pi-users text-xl"></i>
                            </div>
                            <h3 class="text-sm font-semibold text-foreground">No drivers found</h3>
                            <p class="mt-1 text-xs text-muted-foreground">
                                Try searching for another driver or clear the status filter.
                            </p>
                        </div>
                    </template>

                    <!-- Avatar & Name Column -->
                    <Column header="Driver Name">
                        <template #body="slotProps">
                            <div class="flex items-center gap-3">
                                <div class="flex size-8 shrink-0 items-center justify-center rounded-full bg-brand-blue/10 text-brand-blue font-bold text-xs uppercase">
                                    {{ slotProps.data.name?.charAt(0) || 'D' }}
                                </div>
                                <div class="flex flex-col">
                                    <span class="text-xs font-semibold text-foreground hover:text-brand-blue transition-colors">
                                        {{ slotProps.data.name }}
                                    </span>
                                </div>
                            </div>
                        </template>
                    </Column>

                    <!-- Contact Details -->
                    <Column field="contact_number" header="Contact Number">
                        <template #body="slotProps">
                            <span class="text-xs font-medium text-foreground">
                                {{ slotProps.data.contact_number }}
                            </span>
                        </template>
                    </Column>

                    <!-- Date Submitted -->
                    <Column v-if="params.status !== 'approved' && params.status !== 'suspended'" field="submitted_at" header="Submitted Date">
                        <template #body="slotProps">
                            <span class="text-xs text-muted-foreground">
                                {{ formatDateTime(slotProps.data.submitted_at) }}
                            </span>
                        </template>
                    </Column>

                    <!-- Approved Date -->
                    <Column v-if="params.status === 'approved'" field="approved_at" header="Approved Date">
                        <template #body="slotProps">
                            <span class="text-xs text-muted-foreground">
                                {{ formatDateTime(slotProps.data.approved_at) }}
                            </span>
                        </template>
                    </Column>

                    <!-- Rejection Reason -->
                    <Column v-if="params.status === 'rejected'" field="rejected_reason" header="Rejection Reason">
                        <template #body="slotProps">
                            <span class="text-xs font-semibold text-red-500 block max-w-[30ch] break-words whitespace-normal">
                                {{ slotProps.data.rejected_reason || 'No reason provided' }}
                            </span>
                        </template>
                    </Column>

                    <!-- Rejected Date -->
                    <Column v-if="params.status === 'rejected'" field="rejected_at" header="Rejected Date">
                        <template #body="slotProps">
                            <span class="text-xs text-muted-foreground">
                                {{ formatDateTime(slotProps.data.rejected_at) }}
                            </span>
                        </template>
                    </Column>

                    <!-- Suspension Reason -->
                    <Column v-if="params.status === 'suspended'" field="suspension_reason" header="Suspension Reason">
                        <template #body="slotProps">
                            <span class="text-xs font-semibold text-red-500 block max-w-[30ch] break-words whitespace-normal">
                                {{ slotProps.data.suspension_reason || 'No reason provided' }}
                            </span>
                        </template>
                    </Column>

                    <!-- Suspended Until -->
                    <Column v-if="params.status === 'suspended'" field="suspended_until" header="Suspended Until">
                        <template #body="slotProps">
                            <span class="text-xs text-muted-foreground">
                                {{ formatDateTime(slotProps.data.suspended_until) }}
                            </span>
                        </template>
                    </Column>

                    <!-- Registration Status Badge -->
                    <Column v-if="params.status !== 'suspended'" field="status" header="Status">
                        <template #body="slotProps">
                            <Badge :severity="severityMap[slotProps.data.status]">
                                {{ statusMap[slotProps.data.status] }}
                            </Badge>
                        </template>
                    </Column>

                    <!-- Actions Panel -->
                    <Column
                        header="Actions"
                        headerClass="text-center"
                        bodyClass="text-center"
                        class="w-32 text-end!"
                    >
                        <template #body="slotProps">
                            <div class="flex flex-row items-center gap-2 justify-end">
                                <Button
                                    size="small"
                                    severity="secondary"
                                    icon="pi pi-eye"
                                    outlined
                                    class="rounded-lg"
                                    @click.stop="navigateToShow(slotProps.data.uid)"
                                />
                                <template v-if="slotProps.data.status === 'suspended'">
                                    <Button
                                        size="small"
                                        severity="success"
                                        icon="pi pi-user-plus"
                                        label="Enable"
                                        class="rounded-lg"
                                        @click.stop="unsuspend(slotProps.data.uid)"
                                    />
                                </template>
                                <template v-else-if="slotProps.data.status === 'pending' || slotProps.data.status === 're-approval'">
                                    <Button
                                        size="small"
                                        severity="success"
                                        icon="pi pi-check"
                                        class="rounded-lg"
                                        @click.stop="updateStatus(slotProps.data.uid, 'approved')"
                                    />
                                    <Button
                                        size="small"
                                        severity="danger"
                                        icon="pi pi-times"
                                        outlined
                                        class="rounded-lg"
                                        @click.stop="triggerReject(slotProps.data.uid)"
                                    />
                                </template>
                            </div>
                        </template>
                    </Column>
                </DataTable>
            </div>
        </div>

        <!-- Reject Application Dialog -->
        <Dialog
            v-model:visible="showRejectDialog"
            header="Reject Registration"
            :modal="true"
            :closable="true"
            class="w-full max-w-md"
            contentClass="p-6"
        >
            <div class="flex flex-col gap-4">
                <div class="flex items-center gap-3 rounded-lg border border-red-500/20 bg-red-500/5 p-3 text-red-600 dark:text-red-400">
                    <i class="pi pi-exclamation-triangle text-lg" />
                    <p class="text-xs font-semibold">
                        Rejecting this application will notify the driver. Please provide a clear, detailed reason.
                    </p>
                </div>

                <div class="flex flex-col gap-2">
                    <label for="rejection-reason" class="text-xs font-semibold text-foreground">
                        Reason for Rejection <span class="text-red-500">*</span>
                    </label>
                    <Textarea
                        id="rejection-reason"
                        v-model="rejectionReason"
                        placeholder="e.g. Blurred driver license upload, invalid plate number mismatch, etc."
                        rows="4"
                        class="w-full text-sm resize-none rounded-xl border border-border bg-card p-3 text-foreground focus:border-brand-red focus:outline-none"
                    />
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <Button
                        label="Cancel"
                        severity="secondary"
                        outlined
                        size="small"
                        @click="showRejectDialog = false"
                    />
                    <Button
                        label="Confirm Reject"
                        severity="danger"
                        size="small"
                        icon="pi pi-times"
                        :loading="isSubmittingReject"
                        :disabled="!rejectionReason.trim()"
                        @click="submitReject"
                    />
                </div>
            </div>
        </Dialog>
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
    Dialog,
    Textarea,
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

// Dialog State
const showRejectDialog = ref(false);
const rejectionReason = ref('');
const activeRejectUid = ref(null);
const isSubmittingReject = ref(false);

const statusOptions = [
    { label: 'Pending', value: 'pending' },
    { label: 'Re-Approval', value: 're-approval' },
    { label: 'Approved', value: 'approved' },
    { label: 'Rejected', value: 'rejected' },
];

const params = ref({
    page: 1,
    limit: 10,
    status: route().params.status || 'pending',
    basicSearch: '',
});

// Dynamic Headings based on current filter status
const pageTitle = computed(() => {
    const status = params.value.status;
    if (status === 'approved') return 'Active Drivers';
    if (status === 'suspended') return 'Suspended Drivers';
    if (status === 'rejected') return 'Rejected Applications';
    if (status === 're-approval') return 'Re-Approval Queue';
    if (status === 'all') return 'Drivers Directory';
    return 'Driver Registrations';
});

const pageDescription = computed(() => {
    const status = params.value.status;
    if (status === 'approved') return 'Manage verified active drivers on the network.';
    if (status === 'suspended') return 'View and reactivate drivers under temporary bans.';
    if (status === 'rejected') return 'Review registrations that were not approved.';
    if (status === 're-approval') return 'Review updated registration documents submitted for verification.';
    if (status === 'all') return 'Search and view all registered driver profiles.';
    return 'Verify and manage pending driver registration requests.';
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
        { status: newStatus },
        { preserveScroll: true }
    );
};

const triggerReject = (uid) => {
    activeRejectUid.value = uid;
    rejectionReason.value = '';
    showRejectDialog.value = true;
};

const submitReject = () => {
    if (!rejectionReason.value.trim() || !activeRejectUid.value) return;

    isSubmittingReject.value = true;
    router.patch(
        route('admin.driver.registration.update-status', { uid: activeRejectUid.value }),
        {
            status: 'rejected',
            rejected_reason: rejectionReason.value,
        },
        {
            preserveScroll: true,
            onFinish: () => {
                isSubmittingReject.value = false;
                showRejectDialog.value = false;
                activeRejectUid.value = null;
            },
        }
    );
};

const unsuspend = (uid) => {
    router.post(
        route('admin.driver.registration.unsuspend', { uid }),
        {},
        { preserveScroll: true }
    );
};
</script>
