<template>
    <Dialog
        v-model:visible="showDialog"
        modal
        header="Edit Driver Details"
        :style="{ width: '50vw' }"
        class="p-fluid"
    >
        <div class="grid grid-cols-2 gap-4 pt-2">
            <h3 class="col-span-2 border-b pb-1 text-sm font-bold text-muted-foreground uppercase">
                Personal Details
            </h3>
            <div class="flex flex-col gap-1">
                <label for="first_name" class="text-xs font-semibold text-muted-foreground">First Name</label>
                <InputText id="first_name" v-model="editForm.first_name" class="w-full" />
            </div>
            <div class="flex flex-col gap-1">
                <label for="middle_name" class="text-xs font-semibold text-muted-foreground">Middle Name</label>
                <InputText id="middle_name" v-model="editForm.middle_name" class="w-full" />
            </div>
            <div class="flex flex-col gap-1">
                <label for="last_name" class="text-xs font-semibold text-muted-foreground">Last Name</label>
                <InputText id="last_name" v-model="editForm.last_name" class="w-full" />
            </div>
            <div class="flex flex-col gap-1">
                <label for="phone_number" class="text-xs font-semibold text-muted-foreground">Phone Number</label>
                <InputText id="phone_number" v-model="editForm.phone_number" class="w-full" />
            </div>

            <h3 class="col-span-2 mt-2 border-b pb-1 text-sm font-bold text-muted-foreground uppercase">
                Driver License & LTFRB
            </h3>
            <div class="flex flex-col gap-1">
                <label for="driver_license_number" class="text-xs font-semibold text-muted-foreground">Driver License Number</label>
                <InputText id="driver_license_number" v-model="editForm.driver_license_number" class="w-full" />
            </div>
            <div class="flex flex-col gap-1">
                <label for="ltfrb_case_number" class="text-xs font-semibold text-muted-foreground">LTFRB Case Number</label>
                <InputText id="ltfrb_case_number" v-model="editForm.ltfrb_case_number" class="w-full" />
            </div>

            <h3 class="col-span-2 mt-2 border-b pb-1 text-sm font-bold text-muted-foreground uppercase">
                Address
            </h3>
            <div class="col-span-2 flex flex-col gap-1">
                <label for="home_address" class="text-xs font-semibold text-muted-foreground">Home Address</label>
                <InputText id="home_address" v-model="editForm.home_address" class="w-full" />
            </div>
            <div class="flex flex-col gap-1">
                <label for="city" class="text-xs font-semibold text-muted-foreground">City</label>
                <InputText id="city" v-model="editForm.city" class="w-full" />
            </div>
            <div class="flex flex-col gap-1">
                <label for="province" class="text-xs font-semibold text-muted-foreground">Province</label>
                <InputText id="province" v-model="editForm.province" class="w-full" />
            </div>
            <div class="flex flex-col gap-1">
                <label for="zip_code" class="text-xs font-semibold text-muted-foreground">ZIP Code</label>
                <InputNumber id="zip_code" v-model="editForm.zip_code" class="w-full" :useGrouping="false" />
            </div>

            <h3 class="col-span-2 mt-2 border-b pb-1 text-sm font-bold text-muted-foreground uppercase">
                Vehicle Details
            </h3>
            <div class="flex flex-col gap-1">
                <label for="vehicle_type" class="text-xs font-semibold text-muted-foreground">Vehicle Type</label>
                <InputText id="vehicle_type" v-model="editForm.vehicle_type" class="w-full" />
            </div>
            <div class="flex flex-col gap-1">
                <label for="license_plate_number" class="text-xs font-semibold text-muted-foreground">License Plate Number</label>
                <InputText id="license_plate_number" v-model="editForm.license_plate_number" class="w-full" />
            </div>
            <div class="flex flex-col gap-1">
                <label for="vehicle_color" class="text-xs font-semibold text-muted-foreground">Vehicle Color</label>
                <InputText id="vehicle_color" v-model="editForm.vehicle_color" class="w-full" />
            </div>
            <div class="flex flex-col gap-1">
                <label for="body_number" class="text-xs font-semibold text-muted-foreground">Body Number</label>
                <InputNumber id="body_number" v-model="editForm.body_number" class="w-full" :useGrouping="false" />
            </div>
            <div class="col-span-2 flex flex-col gap-1">
                <label for="vehicle_registration_date" class="text-xs font-semibold text-muted-foreground">Vehicle Registration Date</label>
                <input
                    type="date"
                    id="vehicle_registration_date"
                    v-model="editForm.vehicle_registration_date"
                    class="w-full rounded-md border border-border bg-background p-2 text-sm text-foreground"
                />
            </div>
        </div>
        <template #footer>
            <Button
                label="Cancel"
                icon="pi pi-times"
                text
                severity="secondary"
                @click="showDialog = false"
            />
            <Button
                label="Save Changes"
                icon="pi pi-check"
                @click="saveDetails"
            />
        </template>
    </Dialog>
</template>

<script setup>
import { router } from '@inertiajs/vue3';
import { Dialog, InputText, InputNumber, Button } from 'primevue';
import { ref, computed, watch } from 'vue';

const props = defineProps({
    visible: {
        type: Boolean,
        required: true,
    },
    user: {
        type: Object,
        required: true,
    },
    profile: {
        type: Object,
        required: true,
    },
    uid: {
        type: String,
        required: true,
    },
});

const emit = defineEmits(['update:visible']);

const showDialog = computed({
    get: () => props.visible,
    set: (val) => emit('update:visible', val),
});

const editForm = ref({
    first_name: '',
    middle_name: '',
    last_name: '',
    phone_number: '',
    driver_license_number: '',
    ltfrb_case_number: '',
    home_address: '',
    city: '',
    province: '',
    zip_code: null,
    vehicle_type: '',
    license_plate_number: '',
    vehicle_color: '',
    body_number: null,
    vehicle_registration_date: '',
});

watch(
    () => props.visible,
    (newVal) => {
        if (newVal) {
            editForm.value = {
                first_name: props.user?.first_name || '',
                middle_name: props.user?.middle_name || '',
                last_name: props.user?.last_name || '',
                phone_number: props.user?.phone_number || '',
                driver_license_number: props.profile?.driver_license_number || '',
                ltfrb_case_number: props.profile?.ltfrb_case_number || '',
                home_address: props.profile?.home_address || '',
                city: props.profile?.city || '',
                province: props.profile?.province || '',
                zip_code: props.profile?.zip_code || null,
                vehicle_type: props.profile?.vehicle_type || '',
                license_plate_number: props.profile?.license_plate_number || '',
                vehicle_color: props.profile?.vehicle_color || '',
                body_number: props.profile?.body_number || null,
                vehicle_registration_date: props.profile?.vehicle_registration_date || '',
            };
        }
    },
    { immediate: true }
);

const saveDetails = () => {
    router.patch(
        route('admin.driver.registration.update-details', {
            uid: props.uid,
        }),
        editForm.value,
        {
            onSuccess: () => {
                showDialog.value = false;
            },
            preserveScroll: true,
        }
    );
};
</script>
