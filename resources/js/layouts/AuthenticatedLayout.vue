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

        <div class="flex h-screen w-full flex-col bg-background text-foreground transition-colors duration-300">
            <!-- Top Navbar Header -->
            <div class="flex h-20 w-full items-center justify-between border-b border-border bg-card/50 px-6 shadow-xs backdrop-blur-md">
                <!-- Empty spacer to push theme toggle to the right -->
                <div />

                <!-- Theme Toggle Button -->
                <div class="flex items-center gap-3">
                    <button
                        @click="toggleTheme"
                        class="relative flex size-9 items-center justify-center rounded-xl border border-border bg-card hover:bg-muted text-foreground transition-all duration-300 shadow-xs cursor-pointer focus:outline-none"
                        :title="theme === 'dark' ? 'Switch to Light Mode' : 'Switch to Dark Mode'"
                    >
                        <!-- Sun Icon for Light Mode -->
                        <transition name="fade" mode="out-in">
                            <i v-if="theme === 'light'" class="pi pi-sun text-yellow-500 text-lg transition-transform duration-500 hover:rotate-45" />
                            <!-- Moon Icon for Dark Mode -->
                            <i v-else class="pi pi-moon text-indigo-400 text-lg transition-transform duration-500 hover:-rotate-12" />
                        </transition>
                    </button>
                </div>
            </div>
            
            <div class="scroll-box min-h-0 w-full flex-1 overflow-y-auto p-6 bg-slate-50 dark:bg-slate-950/20">
                <slot />
            </div>
        </div>
    </div>
</template>

<script setup>
import { Image, Button, Breadcrumb } from 'primevue';
import { ConfirmDialog, Toast } from 'primevue';
import { ref, onMounted, onUnmounted } from 'vue';
import { usePage } from '@inertiajs/vue3';
import SidebarButton from '@/components/SidebarButton.vue';
import DotGridOverlay from '@/designs/DotGridOverlay.vue';
import appIcon from '@/images/icons/app_icon.png';

const page = usePage();
const theme = ref('light');

const getCookie = (name) => {
    const value = `; ${document.cookie}`;
    const parts = value.split(`; ${name}=`);
    if (parts.length === 2) return parts.pop().split(';').shift();
    return 'light';
};

onMounted(() => {
    // Detect starting theme
    const savedTheme = getCookie('appearance');
    theme.value = savedTheme === 'dark' ? 'dark' : 'light';
    
    // Ensure document element has corresponding class
    if (theme.value === 'dark') {
        document.documentElement.classList.add('dark');
    } else {
        document.documentElement.classList.remove('dark');
    }

    // WebSocket listener for live reports notifications
    if (window.Echo) {
        window.Echo.channel('admin-notifications')
            .listen('.report.submitted', (e) => {
                if (page.props.pendingReportsCount !== undefined) {
                    page.props.pendingReportsCount++;
                }
            });
    }
});

onUnmounted(() => {
    if (window.Echo) {
        window.Echo.leaveChannel('admin-notifications');
    }
});

const toggleTheme = () => {
    const nextTheme = theme.value === 'light' ? 'dark' : 'light';
    theme.value = nextTheme;
    
    // Set cookie (valid for 1 year)
    document.cookie = `appearance=${nextTheme}; path=/; max-age=31536000; SameSite=Lax`;
    
    // Toggle class on documentElement
    if (nextTheme === 'dark') {
        document.documentElement.classList.add('dark');
    } else {
        document.documentElement.classList.remove('dark');
    }
};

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
        label: 'Bookings & Ledgers',
        icon: 'pi pi-list',
        routeName: 'admin.bookings.index',
        activePattern: 'admin.bookings.*',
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
                label: 'Suspended Drivers',
                icon: 'pi pi-ban',
                routeName: 'admin.driver.registration.index',
                routeParams: { status: 'suspended' },
            },
            {
                label: 'Driver Live Tracking',
                icon: 'pi pi-car',
                routeName: 'admin.driver.tracking',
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
