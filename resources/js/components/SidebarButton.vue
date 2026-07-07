<template>
    <Button v-if="data.routeName" v-slot="slotProps" asChild>
        <Link
            :href="route(data.routeName, data.routeParams ?? {})"
            v-bind="slotProps.a11yAttrs"
            class="group flex w-full cursor-pointer flex-row items-center rounded-lg transition-transform duration-200"
            :class="
                active
                    ? 'border border-teal-300/40 bg-teal-300/10'
                    : 'hover:bg-white/10'
            "
        >
            <div
                class="h-6 w-1 rounded-sm"
                :class="active ? 'bg-teal-300' : ''"
            />
            <div
                class="flex flex-row items-center gap-3 p-2 transition-transform duration-200 group-hover:translate-x-1"
            >
                <i :class="data.icon"></i>
                <a class="font-medium">{{ data.label }}</a>
            </div>
            
            <!-- Notification Count Badge -->
            <div
                v-if="data.label === 'Reports' && $page.props.pendingReportsCount > 0"
                class="ml-auto mr-3 flex h-5 min-w-5 items-center justify-center rounded-full bg-linear-to-r from-brand-red to-red-500 px-1.5 text-[10px] font-extrabold text-white shadow-sm transition-transform group-hover:scale-105"
            >
                {{ $page.props.pendingReportsCount }}
            </div>
        </Link>
    </Button>
</template>
<script setup>
import { Link } from '@inertiajs/vue3';
import { Button } from 'primevue';

const props = defineProps({
    data: {
        type: Object,
        required: true,
    },

    active: {
        type: Boolean,
        required: false,
        default: () => false,
    },
});
</script>
