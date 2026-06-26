<template>
    <ConfirmDialog />
    <Toast />

    <div class="flex flex-row">
        <div class="relative w-70 h-screen bg-slate-800 dark:bg-slate-900 shadow-md">
            <div class="absolute inset-0 overflow-hidden z-0 pointer-events-none">
                <DotGridOverlay />
                <div class="absolute -top-12 -left-12 size-50 rounded-full outline-30 outline-brand-green/20" />
                <div class="absolute top-60 -right-8 size-35 rounded-full outline-20 outline-brand-blue/20" />
                <div class="absolute -bottom-12 -right-12 size-50 rounded-full outline-30 outline-brand-red/20" />
                <div class="absolute top-10 right-10 size-100 rounded-full blur-3xl opacity-25 bg-brand-blue/30" />
                <div class="absolute bottom-10 left-10 size-100 rounded-full blur-3xl opacity-25 bg-brand-blue/30" />
            </div>

            <div class="relative flex flex-row items-center gap-3 p-4 w-full h-20 border-b border-white/20 shadow-md z-10">
                <div class="border border-white/20 rounded-xl p-1 bg-white/5 backdrop-blur-xl">
                    <Image :src="appIcon" width="30" />
                </div>
                <div>
                    <a class="font-extrabold text-md text-brand-blue">XI</a>
                    <a class="font-extrabold text-md text-brand-green">CAR</a>
                    <a class="font-extrabold text-md text-brand-red"> ADMIN</a>
                </div>
            </div>

            <div class="relative flex flex-col flex-1 p-3 z-10">
                <div v-for="menu in menus">
                    <SidebarButton v-if="menu.routeName" :data="menu" :active="route().current(menu.activePattern ?? menu.routeName)"/>
                    <div v-else-if="menu.group">
                        <p class="text-muted-foreground pt-3">{{ menu.label }}</p>
                        <SidebarButton v-for="submenu in menu.group" :data="submenu" :active="route().current(submenu.activePattern ?? submenu.routeName)"/>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex flex-col w-full h-screen">
            <div class="w-full h-20 border-b border-white/20 shadow-md">

            </div>
            <div class="scroll-box w-full flex-1 p-6 min-h-0 overflow-y-auto"">
                <slot />
            </div>
        </div>
    </div>
</template>

<script setup>
    import { Image, Button, Breadcrumb } from 'primevue';
    import { ref } from 'vue';
    import appIcon from '@/images/icons/app_icon.png';
    import DotGridOverlay from '@/designs/DotGridOverlay.vue';
    import SidebarButton from '@/components/SidebarButton.vue';
    import { ConfirmDialog, Toast } from 'primevue';

    const menus = ref([
        {
            label: 'Dashboard',
            icon: 'pi pi-home',
            routeName: 'admin.dashboard',
        },
        {
            label: 'Driver Management',
            group: [
                // { label: 'Drivers', icon: 'pi pi-car', routeName: 'admin.driver.list', },
                { label: 'Registrations', icon: 'pi pi-id-card', routeName: 'admin.driver.registration.index', activePattern: 'admin.driver.registration.*' },
            ],
        },
    ]);
</script>