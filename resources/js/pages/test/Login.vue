<template>
    <div class="flex h-screen w-screen items-center justify-center">
        <Toast position="bottom-right" />
        <div
            class="flex flex-col justify-center gap-4 rounded-2xl border-2 bg-slate-200 p-4"
        >
            <a>Xicar</a>
            <InputText
                v-model="credentials.email"
                placeholder="Email"
                type="text"
            />
            <InputText
                v-model="credentials.password"
                placeholder="Password"
                type="password"
            />
            <Button @click="onLogin" label="Login" />
            <Button @click="onLogout" label="Logout" />
        </div>
    </div>
</template>

<script setup>
import { router } from '@inertiajs/vue3';
import { InputText, Button, useToast } from 'primevue';
import Toast from 'primevue/toast';
import { reactive } from 'vue';
import { login, logout } from '@/services/authService.js';

const toast = useToast();

const credentials = reactive({
    email: '',
    password: '',
});

function onLogin() {
    login(credentials, {
        onSuccess: (result) => {
            toast.add({
                severity: 'success',
                summary: 'Account logged in successfully',
                life: 3000,
            });
            router.visit(route('dashboard'));
            console.log(result);
        },
        onError: (result) => {
            toast.add({
                severity: 'error',
                summary: `Login Error with Message: ${result}`,
                life: 3000,
            });
        },
    });
}

function onLogout() {
    toast.add({
        severity: 'success',
        summary: 'Account logged out successfully',
        life: 3000,
    });
    logout();
}
</script>
