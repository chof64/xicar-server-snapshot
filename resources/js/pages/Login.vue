<template>
    <div class="h-screen w-screen flex flex-row">
        <div class="relative flex flex-col w-2/3 h-full p-10 bg-background overflow-hidden">
            <div class="absolute top-2 left-2 w-20 h-20">
                <div class="absolute inset-0 rounded-full blur-3xl opacity-60 bg-teal-500"></div>
            </div>
            <div class="absolute bottom-2 right-2 w-20 h-20">
                <div class="absolute inset-0 rounded-full blur-3xl opacity-60 bg-green-500"></div>
            </div>
            <div>
                <a class="font-extrabold text-xl text-brand-blue">XI</a>
                <a class="font-extrabold text-xl text-brand-green">CAR</a>
                <a class="font-extrabold text-xl text-brand-red"> ADMIN</a>
            </div>

            <div class="flex flex-col flex-1 justify-center gap-4 p-30">
                <div flex flex-col gap-3>
                    <p class="font-bold text-2xl text-foreground">Welcome Back!</p>
                    <p class="text-muted-foreground">Enter your email and password to access your dashboard</p>
                </div>
                <div class="flex flex-row gap-1">
                    <div class="bg-brand-blue w-6 h-1" />
                    <div class="bg-brand-green w-6 h-1" />
                    <div class="bg-brand-red w-6 h-1" />
                </div>
                <div class="w-full flex flex-col gap-3">
                    <InputField icon="pi pi-envelope" label="Email" />
                    <InputField icon="pi pi-lock" label="Password" />
                </div>
                <Button class="
                    mt-2 bg-linear-to-r!
                    from-brand-blue! to-brand-green!
                    hover:shadow-[0_0_15px_rgba(59,130,246,0.8)] 
                    transition-all duration-300
                    text-white!"
                    label="Login" fluid />
            </div>
        </div>

        <div class="relative w-full h-full bg-slate-800 dark:bg-slate-900 flex justify-center items-center overflow-hidden">
            <DotGridOverlay />
            <div class="absolute -top-20 -left-20 size-110 rounded-full outline-60 outline-brand-green/20" />
            <div class="absolute top-27 -right-10 size-60 rounded-full outline-42 outline-brand-blue/20" />
            <div class="absolute -bottom-20 -right-20 size-110 rounded-full outline-60 outline-brand-red/20" />
            <div class="absolute top-25 left-35 size-100 rounded-full blur-3xl opacity-60 bg-brand-green/30" />
            <div class="absolute bottom-25 right-25 size-100 rounded-full blur-3xl opacity-60 bg-brand-red/30" />
            <div class="absolute top-10 right-10 size-100 rounded-full blur-3xl opacity-60 bg-brand-blue/30" />
            <div class="absolute bottom-10 left-10 size-100 rounded-full blur-3xl opacity-60 bg-brand-blue/30" />
            <div class="absolute bottom-5 right-5 flex flex-row gap-2">
                <div class="rounded-full bg-brand-green size-2" />
                <div class="rounded-full bg-brand-blue size-2" />
                <div class="rounded-full bg-brand-red size-2" />
            </div>
            
            <div class="flex flex-col gap-3 items-center text-center max-w-100">
                <div class="border border-white/20 rounded-3xl p-6 bg-white/5 backdrop-blur-xl">
                    <Image :src="appIcon" width="70" />
                </div>
                <div class="mt-4">
                    <a class="font-bold text-2xl text-brand-green">Every ride.</a>
                    <a class="font-bold text-2xl text-brand-red"> Multiplied.</a>
                </div>
                <p class="text-muted-foreground">A powerful admin platform to manage your entire XICAR fleet, passengers, and operations — all in one place.</p>
            </div>
        </div>
    </div>
</template>

<script setup>
    import { Image, Button } from 'primevue';
    import appIcon from '@/images/icons/app_icon.png';
    import InputField from '@/components/InputField.vue';
    import DotGridOverlay from '@/designs/DotGridOverlay.vue';
</script>