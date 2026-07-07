<template>
    <AuthenticatedLayout>
        <div class="flex flex-col gap-6">
            <!-- Breadcrumbs / Top Actions -->
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <h1 class="text-2xl font-extrabold tracking-tight text-foreground">
                        Bookings & Ledgers
                    </h1>
                    <p class="mt-1 text-sm text-muted-foreground">
                        Audit, search, and monitor trips across the network.
                    </p>
                </div>
            </div>

            <!-- Ledger Table Container -->
            <div class="overflow-hidden rounded-2xl border border-border bg-card shadow-xs">
                <!-- Table Header and Search Form -->
                <div class="flex flex-col justify-between gap-4 border-b border-border p-5 lg:flex-row lg:items-center">
                    <div>
                        <h2 class="text-base font-bold text-foreground">
                            Ride Transactions
                        </h2>
                        <p class="mt-0.5 text-xs text-muted-foreground">
                            Double click rows for details or apply status filters.
                        </p>
                    </div>

                    <!-- Search / Filters Form -->
                    <div class="flex flex-col items-stretch gap-3 sm:flex-row sm:items-center">
                        <InputGroup class="max-w-md">
                            <Select
                                v-model="params.status"
                                :options="statusOptions"
                                optionLabel="label"
                                optionValue="value"
                                class="w-40! flex-none!"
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

                <!-- Active Date Filter Banner -->
                <div
                    v-if="selectedDay || params.date"
                    id="bookings-table"
                    class="flex items-center justify-between border-b border-brand-blue/20 bg-brand-blue/5 px-5 py-2.5"
                >
                    <div class="flex items-center gap-2 text-xs">
                        <i class="pi pi-calendar text-brand-blue" />
                        <span class="font-semibold text-foreground">Showing trips for:</span>
                        <span class="font-bold text-brand-blue">{{ formatDateLong(params.date) }}</span>
                    </div>
                    <button
                        class="flex items-center gap-1 rounded-md px-2 py-1 text-xs text-muted-foreground transition hover:bg-border hover:text-foreground cursor-pointer"
                        @click="clearDateFilter"
                    >
                        <i class="pi pi-times" style="font-size: 0.65rem" />
                        Clear filter
                    </button>
                </div>

                <!-- Table Content -->
                <DataTable
                    :value="isLoadingBookings ? [{}, {}, {}, {}, {}] : bookings?.data"
                    class="w-full"
                    tableClass="min-w-full divide-y divide-border"
                >
                    <template #empty>
                        <div class="flex flex-col items-center justify-center px-4 py-10 text-center">
                            <div class="mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-muted">
                                <i class="pi pi-search text-xl text-muted-foreground"></i>
                            </div>
                            <h3 class="text-sm font-semibold text-foreground">
                                No bookings found
                            </h3>
                            <p class="mt-1 text-xs text-muted-foreground">
                                Try adjusting your filters or search terms.
                            </p>
                        </div>
                    </template>

                    <!-- ID Column -->
                    <Column field="id" header="Booking ID">
                        <template #body="slotProps">
                            <Skeleton v-if="isLoadingBookings" width="4rem" height="1.5rem" />
                            <span
                                v-else
                                class="rounded border border-border bg-muted/65 px-1.5 py-0.5 font-mono text-xs font-semibold text-muted-foreground"
                            >
                                #{{ slotProps.data.id }}
                            </span>
                        </template>
                    </Column>

                    <!-- Customer -->
                    <Column header="Customer">
                        <template #body="slotProps">
                            <div v-if="isLoadingBookings" class="flex flex-col gap-1.5">
                                <Skeleton width="7rem" height="0.8rem" />
                                <Skeleton width="5rem" height="0.6rem" />
                            </div>
                            <div v-else class="flex flex-col">
                                <span class="text-xs font-semibold text-foreground">
                                    {{
                                        slotProps.data.customer
                                            ? `${slotProps.data.customer.first_name} ${slotProps.data.customer.last_name}`
                                            : 'Unknown Customer'
                                    }}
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
                            <div v-if="isLoadingBookings" class="flex flex-col gap-1.5">
                                <Skeleton width="7rem" height="0.8rem" />
                                <Skeleton width="5rem" height="0.6rem" />
                            </div>
                            <div v-else-if="slotProps.data.driver" class="flex flex-col">
                                <span class="text-xs font-semibold text-foreground">
                                    {{ slotProps.data.driver.first_name }}
                                    {{ slotProps.data.driver.last_name }}
                                </span>
                                <span class="text-[10px] text-muted-foreground">
                                    {{ slotProps.data.driver.phone_number }}
                                </span>
                            </div>
                            <div
                                v-else
                                class="flex items-center gap-1 text-[11px] font-medium text-yellow-500"
                            >
                                <i class="pi pi-question-circle" style="font-size: 0.65rem"></i>
                                Unassigned
                            </div>
                        </template>
                    </Column>

                    <!-- Fare -->
                    <Column header="Fare">
                        <template #body="slotProps">
                            <Skeleton v-if="isLoadingBookings" width="3.5rem" height="1rem" />
                            <span v-else class="text-xs font-extrabold text-foreground">
                                ₱{{ Number(slotProps.data.fare).toFixed(2) }}
                            </span>
                        </template>
                    </Column>

                    <!-- Scheduled At -->
                    <Column header="Scheduled Date">
                        <template #body="slotProps">
                            <Skeleton v-if="isLoadingBookings" width="8rem" height="0.8rem" />
                            <span v-else class="text-xs text-muted-foreground">
                                {{ formatDateTime(slotProps.data.scheduled_at) }}
                            </span>
                        </template>
                    </Column>

                    <!-- Status -->
                    <Column header="Status">
                        <template #body="slotProps">
                            <Skeleton v-if="isLoadingBookings" width="4.5rem" height="1.4rem" class="rounded-full" />
                            <Badge v-else :severity="severityMap[slotProps.data.status]">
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
                            :disabled="!bookings?.prev_page_url"
                            @click="navigatePage(bookings?.prev_page_url)"
                            severity="secondary"
                            size="small"
                        />
                        <Button
                            label="Next"
                            :disabled="!bookings?.next_page_url"
                            @click="navigatePage(bookings?.next_page_url)"
                            severity="secondary"
                            size="small"
                        />
                    </div>
                    <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
                        <div>
                            <p class="text-xs text-muted-foreground">
                                Showing
                                <span class="font-bold text-foreground">{{ bookings?.from || 0 }}</span>
                                to
                                <span class="font-bold text-foreground">{{ bookings?.to || 0 }}</span>
                                of
                                <span class="font-bold text-foreground">{{ bookings?.total || 0 }}</span>
                                bookings
                            </p>
                        </div>
                        <div>
                            <nav
                                class="isolate inline-flex -space-x-px overflow-hidden rounded-xl border border-border bg-card shadow-xs"
                                aria-label="Pagination"
                            >
                                <button
                                    v-for="(link, idx) in bookings?.links"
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
    Badge,
    Button,
    Skeleton,
} from 'primevue';
import { ref, computed, onMounted } from 'vue';
import { useDateFormatter } from '@/composables/useDateFormatter.js';
import { useStatusFormatter } from '@/composables/useStatusFormatter.js';
import AuthenticatedLayout from '@/layouts/AuthenticatedLayout.vue';

const { formatDateTime } = useDateFormatter();
const { statusMap, severityMap } = useStatusFormatter();

const props = defineProps({
    bookings: {
        type: Object,
        required: false,
        default: () => ({ data: [], links: [] }),
    },
    filters: {
        type: Object,
        required: true,
    },
});

const isLoadingBookings = ref(false);
const selectedDay = ref(null);

onMounted(() => {
    // Force load if data is empty or loading for first time
    if (!props.bookings?.data || props.bookings.data.length === 0) {
        isLoadingBookings.value = true;
        router.reload({
            only: ['bookings'],
            onFinish: () => {
                isLoadingBookings.value = false;
            },
        });
    }
});

const formatDateLong = (dateString) => {
    if (!dateString) return 'N/A';
    return new Intl.DateTimeFormat('en-US', {
        weekday: 'short',
        month: 'long',
        day: 'numeric',
        year: 'numeric',
    }).format(new Date(dateString));
};

const clearDateFilter = () => {
    params.value.date = '';
    fetchData();
};

const statusOptions = [
    { label: 'All Bookings', value: '' },
    { label: 'Completed', value: 'completed' },
    { label: 'Closed / Canceled', value: 'closed' },
    { label: 'Cancelled', value: 'cancelled' },
    { label: 'Pending', value: 'pending' },
    { label: 'In Progress', value: 'in_progress' },
    { label: 'No Driver Found', value: 'no_driver_found' },
];

const params = ref({
    search: props.filters.search || '',
    status: props.filters.status || '',
    date: props.filters.date || '',
});

const onSearch = () => {
    fetchData();
};

const debouncedSearch = debounce(() => {
    onSearch();
}, 400);

const navigatePage = (url) => {
    if (!url) return;
    isLoadingBookings.value = true;
    router.visit(url, {
        preserveState: true,
        preserveScroll: true,
        only: ['bookings', 'filters'],
        onFinish: () => {
            isLoadingBookings.value = false;
        }
    });
};

const fetchData = () => {
    isLoadingBookings.value = true;
    router.get(route('admin.bookings.index'), params.value, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
        only: ['bookings', 'filters'],
        onFinish: () => {
            isLoadingBookings.value = false;
        }
    });
};
</script>
