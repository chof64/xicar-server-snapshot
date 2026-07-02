<template>
    <ConfirmDialog />
    <Toast />

    <div class="flex flex-row">
        <div
            class="relative h-screen w-70 bg-slate-800 shadow-md dark:bg-slate-900"
        >
            <div
                class="pointer-events-none absolute inset-0 z-0 overflow-hidden"
            >
                <DotGridOverlay />
                <div
                    class="absolute -top-12 -left-12 size-50 rounded-full outline-30 outline-brand-green/20"
                />
                <div
                    class="absolute top-60 -right-8 size-35 rounded-full outline-20 outline-brand-blue/20"
                />
                <div
                    class="absolute -right-12 -bottom-12 size-50 rounded-full outline-30 outline-brand-red/20"
                />
                <div
                    class="absolute top-10 right-10 size-100 rounded-full bg-brand-blue/30 opacity-25 blur-3xl"
                />
                <div
                    class="absolute bottom-10 left-10 size-100 rounded-full bg-brand-blue/30 opacity-25 blur-3xl"
                />
            </div>

            <div
                class="relative z-10 flex h-20 w-full flex-row items-center gap-3 border-b border-white/20 p-4 shadow-md"
            >
                <div
                    class="rounded-xl border border-white/20 bg-white/5 p-1 backdrop-blur-xl"
                >
                    <Image :src="appIcon" width="30" />
                </div>
                <div>
                    <a class="text-md font-extrabold text-brand-blue">XI</a>
                    <a class="text-md font-extrabold text-brand-green">CAR</a>
                    <a class="text-md font-extrabold text-brand-red"> ADMIN</a>
                </div>
            </div>

            <div class="relative z-10 flex flex-1 flex-col p-3">
                <div v-for="menu in menus">
                    <SidebarButton
                        v-if="menu.routeName"
                        :data="menu"
                        :active="isActive(menu)"
                    />
                    <div v-else-if="menu.group">
                        <p class="pt-3 text-muted-foreground">
                            {{ menu.label }}
                        </p>
                        <SidebarButton
                            v-for="submenu in menu.group"
                            :data="submenu"
                            :active="isActive(submenu)"
                        />
                    </div>
                </div>
            </div>
        </div>

        <div class="flex h-screen w-full flex-col">
            <div class="h-20 w-full border-b border-white/20 shadow-md"></div>
            <div class="scroll-box min-h-0 w-full flex-1 overflow-y-auto p-6">
                <slot />
            </div>
        </div>
    </div>
</template>

<script setup>
import { Image, Button, Breadcrumb } from 'primevue';
import { ConfirmDialog, Toast } from 'primevue';
import { ref } from 'vue';
import { usePage } from '@inertiajs/vue3';
import SidebarButton from '@/components/SidebarButton.vue';
import DotGridOverlay from '@/designs/DotGridOverlay.vue';
import appIcon from '@/images/icons/app_icon.png';

const page = usePage();

const isActive = (item) => {
    const currentRoute = route().current();

    if (currentRoute === 'admin.driver.registration.show') {
        const appStatus = page.props.driverApplication?.status;
        if (item.label === 'Drivers') {
            return appStatus === 'approved';
        }
        if (item.label === 'Registrations') {
            return appStatus === 'pending';
        }
    }

    if (currentRoute === 'admin.driver.registration.index') {
        const currentStatus = route().params.status || 'pending';
        const itemStatus = item.routeParams?.status || 'pending';
        if (item.routeName === 'admin.driver.registration.index') {
            return currentStatus === itemStatus;
        }
    }

    if (item.activePattern) {
        return route().current(item.activePattern);
    }

    return route().current(item.routeName, item.routeParams ?? {});
};

const menus = ref([
    {
        label: 'Dashboard',
        icon: 'pi pi-home',
        routeName: 'admin.dashboard',
    },
    {
        label: 'Driver Management',
        group: [
            {
                label: 'Registrations',
                icon: 'pi pi-id-card',
                routeName: 'admin.driver.registration.index',
                routeParams: { status: 'pending' },
            },
            {
                label: 'Active Drivers',
                icon: 'pi pi-car',
                routeName: 'admin.driver.registration.index',
                routeParams: { status: 'approved' },
            },
            {
                label: 'Reports',
                icon: 'pi pi-exclamation-triangle',
                routeName: 'admin.reports.index',
                activePattern: 'admin.reports.*',
            },
        ],
    },
]);
</script>
