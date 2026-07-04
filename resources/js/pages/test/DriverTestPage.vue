<template>
    <div class="flex h-screen w-screen items-center justify-center">
        <Toast position="bottom-right" />
        <div
            class="flex flex-col justify-center gap-4 rounded-2xl border-2 bg-slate-200 p-4"
        >
            <a>Xicar Driver</a>
            <Button
                v-if="!isOnline"
                @click="goOnline"
                label="Online"
                :loading="buttonLoading"
            />
            <Button
                v-if="isOnline"
                @click="goOffline"
                label="Offline"
                severity="danger"
                :loading="buttonLoading"
            />

            <Dialog
                v-model:visible="notificationModal"
                modal
                header="Booking Found!"
            >
                <div class="flex flex-col gap-4">
                    <a>{{ `Booking ID: ${notificationData.bookingID}` }}</a>

                    <div class="flex flex-row gap-8">
                        <a>{{
                            `Pickup Latitude: ${notificationData.pickupLatitude}`
                        }}</a>
                        <a>{{
                            `Pickup Longitude: ${notificationData.pickupLongitude}`
                        }}</a>
                    </div>

                    <div class="flex flex-row gap-8">
                        <a>{{
                            `Dropoff Latitude: ${notificationData.dropoffLatitude}`
                        }}</a>
                        <a>{{
                            `Dropoff Longitude: ${notificationData.dropoffLongitude}`
                        }}</a>
                    </div>

                    <div class="flex flex-col">
                        <Button
                            fluid
                            @click="acceptBooking"
                            label="Accept Booking"
                        />
                    </div>
                </div>
            </Dialog>
        </div>
    </div>
</template>

<script setup>
import { router } from '@inertiajs/vue3';
import { useIntervalFn } from '@vueuse/core';
import axios from 'axios';
import { Button, Dialog, ProgressBar } from 'primevue';
import Toast from 'primevue/toast';
import { reactive, ref, watch } from 'vue';

const updateInterval = 2000;

const buttonLoading = ref(false);
const isOnline = ref(false);
let timer = null;

const notificationModal = ref(false);
const notificationData = reactive({
    bookingID: '',
    pickupLongitude: '',
    pickupLatitude: '',
    dropoffLongitude: '',
    dropoffLatitude: '',
});

function goOnline() {
    buttonLoading.value = true;
    console.log(route('driver.goOnline'));
    const coords = getLocation();

    axios.post(route('driver.goOnline', coords)).then((res) => {
        buttonLoading.value = false;
        isOnline.value = true;
        resume();
        console.log(res);
        connectWebsocket(res.data.user_id);
    });
}

function goOffline() {
    buttonLoading.value = true;
    pause();
    axios.post(route('driver.goOffline')).then(() => {
        isOnline.value = false;
        buttonLoading.value = false;
    });
}

function getLocation() {
    return {
        latitude: 1,
        longitude: 1,
    };
}

const { pause, resume } = useIntervalFn(
    () => {
        const coords = getLocation();
        axios.post(route('driver.updateLocation', coords));
    },
    updateInterval,
    { immediate: false },
);

function connectWebsocket(user_id) {
    const channel = window.Echo.channel(`driver.${user_id}`).listen(
        'BookingFoundEvent',
        (e) => {
            console.log(e);
            notificationModal.value = true;
            notificationData.bookingID = e.booking_id;
            notificationData.pickupLatitude = e.pickup_latitude;
            notificationData.pickupLongitude = e.pickup_longitude;
            notificationData.dropoffLatitude = e.dropoff_latitude;
            notificationData.dropoffLongitude = e.dropoff_longitude;
        },
    );
}

function acceptBooking() {
    router.post(route('driver.acceptBooking', notificationData.bookingID));
    notificationModal.value = false;
}

watch(notificationModal, (val) => {
    if (val) {
        // clear any existing timer
        if (timer) {
            clearTimeout(timer);
        }

        timer = setTimeout(() => {
            notificationModal.value = false;
        }, 5000); // ⬅️ change seconds here
    } else {
        // cleanup if manually closed
        if (timer) {
            clearTimeout(timer);
        }

        timer = null;
    }
});
</script>
