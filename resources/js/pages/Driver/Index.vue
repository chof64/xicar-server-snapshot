<template>
    <AuthenticatedLayout>
        <div class="flex flex-col gap-4">
            <div class="flex flex-row items-center gap-4">
                <InputGroup>
                    <Select v-model="params.status" :options="statusOptions" optionLabel="label" optionValue="value" class="flex-none! w-40!" @change="onSearch" />
                    <InputText v-model="params.basicSearch" placeholder="Search by name, license number, or plate number" fluid @update:modelValue="debouncedSearch" />
                    <Paginator :rows="10" :totalRecords="totalRecords" @page="onPageChange" />
                </InputGroup>
            </div>

            <DataTable :value="data">
                <Column field="name" header="Name" />
                <Column field="contact_number" header="Contact Number" />
                <Column field="submitted_at" header="Submitted At" />
                <Column field="status" header="Status" />
                <Column header="Actions" />
            </DataTable>
        </div>
    </AuthenticatedLayout>
</template>
<script setup>
    import AuthenticatedLayout from '@/layouts/AuthenticatedLayout.vue';
    import { InputText, InputGroup, Select, DataTable, Column, Paginator } from 'primevue';
    import { ref, computed } from 'vue';
    import { router } from '@inertiajs/vue3';
    import debounce from 'lodash/debounce';

    const props = defineProps({
        driverApplication: {
            type: Object,
            required: true,
        }
    });

    const data = computed(() => props.driverApplication.data);
    const totalRecords = computed(() => props.driverApplication.meta.total);

    const statusOptions = [
        { label: 'Pending', value: 'pending' },
        { label: 'Re-Approval', value: 're-approval' },
        { label: 'Approved', value: 'approved' },
        { label: 'Rejected', value: 'rejected' },
        { label: 'All', value: 'all' },
    ];

    const params = ref({
        page: 1,
        limit: 10,
        status: 'pending',
        basicSearch: '',
    });

    const onPageChange = (event) => {
        params.value.page = (event.first / event.rows) + 1;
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
</script>