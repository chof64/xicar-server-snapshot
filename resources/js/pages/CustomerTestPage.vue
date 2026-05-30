<template>
    <div class="w-screen h-screen flex justify-center items-center">
    <Toast position="bottom-right" />
        <div class="flex flex-col justify-center gap-4 border-2 p-4 bg-slate-200 rounded-2xl">
            <a class="pb-4">Xicar Customer</a>
            <FloatLabel>
                <InputText id="pickup_latitude" type="number" v-model="form.pickup_latitude" />
                <label for="pickup_latitude">Pickup Latitude</label>
            </FloatLabel>
            <FloatLabel>
                <InputText id="pickup_longitude" type="number" v-model="form.pickup_longitude" />
                <label for="pickup_longitude">Pickup Longitude</label>
            </FloatLabel>
            <FloatLabel>
                <InputText id="dropoff_latitude" type="number" v-model="form.dropoff_latitude" />
                <label for="dropoff_latitude">Dropoff Latitude</label>
            </FloatLabel>
            <FloatLabel>
                <InputText id="dropoff_longitude" type="number" v-model="form.dropoff_longitude" />
                <label for="dropoff_longitude">Dropoff Longitude</label>
            </FloatLabel>

            <Button @click="createBooking" label="Create Booking"/>
        </div>
    </div>
</template>

<script setup>
    import { InputText, useToast, FloatLabel, Button } from 'primevue';
    import Toast from "primevue/toast";
    import { useForm } from "@inertiajs/vue3";

    const toast = useToast();

    const form = useForm({
        pickup_latitude: "",
        pickup_longitude: "",
        dropoff_latitude: "",
        dropoff_longitude: "",
        scheduled_at: "",
        fare: "10.10",
    });

    function createBooking()
    {
        form.post(route('customer.createBooking'), {
            onSuccess: (msg) => {
                toast.add({ severity: 'success', summary: 'Booking created', detail: msg, life: 3000 });
            },
            onError: (msg) => {
                toast.add({ severity: 'error', summary: 'Error', detail: msg, life: 3000 });
            }
        });
    }

</script>