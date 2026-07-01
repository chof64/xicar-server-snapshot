<template>
    <div class="flex h-screen w-screen items-center justify-center">
        <Toast position="bottom-right" />
        <div
            class="flex flex-col justify-center gap-4 rounded-2xl border-2 bg-slate-200 p-4"
        >
            <a class="pb-4">Xicar Customer</a>
            <FloatLabel>
                <InputText
                    id="pickup_latitude"
                    type="number"
                    v-model="form.pickup_latitude"
                />
                <label for="pickup_latitude">Pickup Latitude</label>
            </FloatLabel>
            <FloatLabel>
                <InputText
                    id="pickup_longitude"
                    type="number"
                    v-model="form.pickup_longitude"
                />
                <label for="pickup_longitude">Pickup Longitude</label>
            </FloatLabel>
            <FloatLabel>
                <InputText
                    id="dropoff_latitude"
                    type="number"
                    v-model="form.dropoff_latitude"
                />
                <label for="dropoff_latitude">Dropoff Latitude</label>
            </FloatLabel>
            <FloatLabel>
                <InputText
                    id="dropoff_longitude"
                    type="number"
                    v-model="form.dropoff_longitude"
                />
                <label for="dropoff_longitude">Dropoff Longitude</label>
            </FloatLabel>

            <Button @click="createBooking" label="Create Booking" />
            <Button @click="cancelBooking" label="Cancel Booking" />
            <Button @click="cancelTrip" label="Cancel Trip" />
        </div>
    </div>
</template>

<script setup>
import { useForm, router } from '@inertiajs/vue3';
import { InputText, useToast, FloatLabel, Button } from 'primevue';
import Toast from 'primevue/toast';

const toast = useToast();

const form = useForm({
    pickup_latitude: '',
    pickup_longitude: '',
    dropoff_latitude: '',
    dropoff_longitude: '',
    scheduled_at: '',
    fare: '10.10',
    payment_method: 'cash',
});

function createBooking() {
    form.post(route('customer.createBooking'), {
        onSuccess: (msg) => {
            toast.add({
                severity: 'success',
                summary: 'Booking created',
                detail: msg,
                life: 3000,
            });
        },
        onError: (msg) => {
            toast.add({
                severity: 'error',
                summary: 'Error',
                detail: msg,
                life: 3000,
            });
        },
    });
}

function cancelBooking() {
    router.post(route('customer.cancelBooking'));
}

function cancelTrip() {
    router.post(route('customer.cancelTrip'));
}
</script>
