<template>
    <Button v-if="data.routeName" v-slot="slotProps" asChild>
        <Link 
            :href="route(data.routeName)"
            v-bind="slotProps.a11yAttrs" 
            class="group w-full flex flex-row items-center rounded-lg cursor-pointer transition-transform duration-200"
            :class="active ? 'bg-teal-300/10 border border-teal-300/40' : 'hover:bg-white/10'"
        >
            <div class="w-1 h-6 rounded-sm" :class="active ? 'bg-teal-300' : ''" />
            <div class="flex flex-row gap-3 p-2 items-center transition-transform duration-200 group-hover:translate-x-1">
                <i :class="data.icon"></i>
                <a class="font-medium">{{ data.label }}</a>
            </div>
        </Link>
    </Button>
</template>
<script setup>
    import { Button } from 'primevue';
    import { Link } from '@inertiajs/vue3';

    const props = defineProps({
        data: {
            type: Object,
            required: true,
        },

        active: {
            type: Boolean,
            required: false,
            default: () => (false),
        }
    });
</script>