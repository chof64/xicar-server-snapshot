<template>
    <div class="h-screen w-screen flex flex-row">
        <div class="flex flex-col w-2/3 h-full p-10 bg-background">
            <div class="flex flex-row gap-6 items-center">
                <Image :src="appIcon" width="40" />
                <div>
                    <a class="font-bold text-xl text-sky-500">XI</a>
                    <a class="font-bold text-xl text-emerald-500">CAR</a>
                    <a class="font-bold text-xl text-rose-400"> ADMIN</a>
                </div>
            </div>

            <div class="flex flex-col flex-1 justify-center items-center text-center gap-4 p-20">
                <a class="font-semibold text-2xl text-foreground">Welcome Back!</a>
                <a class="text-foreground">Enter your email and password to access your dashboard</a>
                <div class="w-full flex flex-col gap-3 mt-2">
                    <InputField icon="pi pi-envelope" label="Email" />
                    <InputField icon="pi pi-lock" label="Password" />
                </div>
                <Button class="mt-2" label="Login" fluid />
            </div>
        </div>

        <div class="w-full h-full bg-muted">
            
        </div>
    </div>
</template>

<script setup>
    import { Image, Button } from 'primevue';
    import appIcon from '@/images/icons/app_icon.png';
    import InputField from '@/components/InputField.vue';

</script>