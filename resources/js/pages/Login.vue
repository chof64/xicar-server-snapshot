<template>
    <div class="flex h-screen w-screen flex-row">
        <div
            class="relative flex h-full w-2/3 flex-col overflow-hidden bg-background p-10"
        >
            <div class="absolute top-2 left-2 h-20 w-20">
                <div
                    class="absolute inset-0 rounded-full bg-teal-500 opacity-60 blur-3xl"
                ></div>
            </div>
            <div class="absolute right-2 bottom-2 h-20 w-20">
                <div
                    class="absolute inset-0 rounded-full bg-green-500 opacity-60 blur-3xl"
                ></div>
            </div>
            <div>
                <a class="text-xl font-extrabold text-brand-blue">XI</a>
                <a class="text-xl font-extrabold text-brand-green">CAR</a>
                <a class="text-xl font-extrabold text-brand-red"> ADMIN</a>
            </div>

            <div class="flex flex-1 flex-col justify-center gap-4 p-30">
                <div flex flex-col gap-3>
                    <p class="text-2xl font-bold text-foreground">
                        Welcome Back!
                    </p>
                    <p class="text-muted-foreground">
                        Enter your email and password to access your dashboard
                    </p>
                </div>
                <div class="flex flex-row gap-1">
                    <div class="h-1 w-6 bg-brand-blue" />
                    <div class="h-1 w-6 bg-brand-green" />
                    <div class="h-1 w-6 bg-brand-red" />
                </div>
                <div class="flex w-full flex-col gap-3">
                    <InputField icon="pi pi-envelope" label="Email" />
                    <InputField icon="pi pi-lock" label="Password" />
                </div>
                <Button
                    class="mt-2 bg-linear-to-r! from-brand-blue! to-brand-green! text-white! transition-all duration-300 hover:shadow-[0_0_15px_rgba(59,130,246,0.8)]"
                    label="Login"
                    fluid
                />
            </div>
        </div>

        <div
            class="relative flex h-full w-full items-center justify-center overflow-hidden bg-slate-800 dark:bg-slate-900"
        >
            <DotGridOverlay />
            <div
                class="absolute -top-20 -left-20 size-110 rounded-full outline-60 outline-brand-green/20"
            />
            <div
                class="absolute top-27 -right-10 size-60 rounded-full outline-42 outline-brand-blue/20"
            />
            <div
                class="absolute -right-20 -bottom-20 size-110 rounded-full outline-60 outline-brand-red/20"
            />
            <div
                class="absolute top-25 left-35 size-100 rounded-full bg-brand-green/30 opacity-60 blur-3xl"
            />
            <div
                class="absolute right-25 bottom-25 size-100 rounded-full bg-brand-red/30 opacity-60 blur-3xl"
            />
            <div
                class="absolute top-10 right-10 size-100 rounded-full bg-brand-blue/30 opacity-60 blur-3xl"
            />
            <div
                class="absolute bottom-10 left-10 size-100 rounded-full bg-brand-blue/30 opacity-60 blur-3xl"
            />
            <div class="absolute right-5 bottom-5 flex flex-row gap-2">
                <div class="size-2 rounded-full bg-brand-green" />
                <div class="size-2 rounded-full bg-brand-blue" />
                <div class="size-2 rounded-full bg-brand-red" />
            </div>

            <div class="flex max-w-100 flex-col items-center gap-3 text-center">
                <div
                    class="rounded-3xl border border-white/20 bg-white/5 p-6 backdrop-blur-xl"
                >
                    <Image :src="appIcon" width="70" />
                </div>
                <div class="mt-4">
                    <a class="text-2xl font-bold text-brand-green"
                        >Every ride.</a
                    >
                    <a class="text-2xl font-bold text-brand-red">
                        Multiplied.</a
                    >
                </div>
                <p class="text-muted-foreground">
                    A powerful admin platform to manage your entire XICAR fleet,
                    passengers, and operations — all in one place.
                </p>
            </div>
        </div>
    </div>
</template>

<script setup>
import { Image, Button } from 'primevue';
import InputField from '@/components/InputField.vue';
import DotGridOverlay from '@/designs/DotGridOverlay.vue';
import appIcon from '@/images/icons/app_icon.png';
</script>
