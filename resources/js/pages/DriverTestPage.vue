<template>
    <div class="w-screen h-screen flex justify-center items-center">
    <Toast position="bottom-right" />
        <div class="flex flex-col justify-center gap-4 border-2 p-4 bg-slate-200 rounded-2xl">
            <a>Xicar Driver</a>
            <Button v-if="!isOnline" @click="goOnline" label="Online" />
            <Button v-if="isOnline" @click="goOffline" label="Offline" severity="danger" />
        </div>
    </div>
</template>

<script setup>
    import { InputText, Button, useToast } from 'primevue';
    import { reactive, ref } from 'vue';
    import Toast from "primevue/toast";
    import axios from 'axios';
    import { useIntervalFn } from '@vueuse/core'

    const updateInterval = 2000;

    const toast = useToast();
    const isOnline = ref(false);

    function goOnline()
    {
        console.log(route('driver.goOnline'));
        const coords = getLocation();

        axios.post(route('driver.goOnline', coords))
            .then((res) => {
                isOnline.value = true;
                resume();
                console.log(res);
                connectWebsocket(res.data.user_id);
            });
    }

    function goOffline()
    {
        isOnline.value = false;
        pause();
    }

    function getLocation() {
        return {
            latitude: 1,
            longitude: 1,
        }
    }

    const { pause, resume } = useIntervalFn(() => {
        const coords = getLocation();
        axios.post(route('driver.updateLocation', coords));
    }, updateInterval, { immediate: false })

    function connectWebsocket(user_id)
    {
        const channel = window.Echo.channel(`driver.${user_id}`)
            .listen('.BookingNotification', (e) => {
                toast.add({ severity: 'success', summary: `Booking received with id: ${e}`, life: 3000 });
                console.log(e);
            });
    }
</script>