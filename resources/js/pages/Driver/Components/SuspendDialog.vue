<template>
    <Dialog
        v-model:visible="showDialog"
        modal
        header="Suspend Driver Account"
        :style="{ width: '30vw' }"
    >
        <div class="flex flex-col gap-4">
            <p class="text-sm text-muted-foreground">
                Select the suspension duration for this driver:
            </p>

            <div class="flex flex-col gap-2">
                <div class="flex items-center gap-2">
                    <input
                        type="radio"
                        id="suspend_3"
                        value="3"
                        v-model="suspendDaysOption"
                    />
                    <label for="suspend_3" class="text-sm text-foreground">3 Days</label>
                </div>
                <div class="flex items-center gap-2">
                    <input
                        type="radio"
                        id="suspend_5"
                        value="5"
                        v-model="suspendDaysOption"
                    />
                    <label for="suspend_5" class="text-sm text-foreground">5 Days</label>
                </div>
                <div class="flex items-center gap-2">
                    <input
                        type="radio"
                        id="suspend_7"
                        value="7"
                        v-model="suspendDaysOption"
                    />
                    <label for="suspend_7" class="text-sm text-foreground">7 Days</label>
                </div>
                <div class="flex items-center gap-2">
                    <input
                        type="radio"
                        id="suspend_custom"
                        value="custom"
                        v-model="suspendDaysOption"
                    />
                    <label for="suspend_custom" class="text-sm text-foreground">Custom Duration</label>
                </div>
            </div>

            <div
                v-if="suspendDaysOption === 'custom'"
                class="mt-2 flex flex-col gap-2"
            >
                <div class="grid grid-cols-3 gap-2">
                    <div>
                        <label
                            for="custom_days"
                            class="text-xs font-semibold text-muted-foreground"
                            >Days</label
                        >
                        <InputNumber
                            id="custom_days"
                            v-model="customSuspendDays"
                            :min="0"
                            placeholder="0"
                            fluid
                        />
                    </div>
                    <div>
                        <label
                            for="custom_hours"
                            class="text-xs font-semibold text-muted-foreground"
                            >Hours</label
                        >
                        <InputNumber
                            id="custom_hours"
                            v-model="customSuspendHours"
                            :min="0"
                            placeholder="0"
                            fluid
                        />
                    </div>
                    <div>
                        <label
                            for="custom_seconds"
                            class="text-xs font-semibold text-muted-foreground"
                            >Seconds</label
                        >
                        <InputNumber
                            id="custom_seconds"
                            v-model="customSuspendSeconds"
                            :min="0"
                            placeholder="0"
                            fluid
                        />
                    </div>
                </div>
            </div>

            <div class="mt-2 flex flex-col gap-1">
                <label
                    for="suspend_reason"
                    class="text-xs font-semibold text-muted-foreground"
                    >Reason for Suspension</label
                >
                <Textarea
                    id="suspend_reason"
                    v-model="suspendReason"
                    rows="3"
                    placeholder="Please write down the reason for suspending this driver..."
                    fluid
                />
            </div>
        </div>
        <template #footer>
            <Button
                label="Cancel"
                icon="pi pi-times"
                text
                severity="secondary"
                @click="showDialog = false"
            />
            <Button
                label="Suspend"
                icon="pi pi-ban"
                severity="danger"
                :disabled="isSuspendDisabled"
                @click="confirmSuspend"
            />
        </template>
    </Dialog>
</template>

<script setup>
import { router } from '@inertiajs/vue3';
import { Dialog, InputNumber, Textarea, Button } from 'primevue';
import { ref, computed } from 'vue';

const props = defineProps({
    visible: {
        type: Boolean,
        required: true,
    },
    uid: {
        type: String,
        required: true,
    },
});

const emit = defineEmits(['update:visible']);

const showDialog = computed({
    get: () => props.visible,
    set: (val) => emit('update:visible', val),
});

const suspendDaysOption = ref('3');
const customSuspendDays = ref(0);
const customSuspendHours = ref(0);
const customSuspendSeconds = ref(0);
const suspendReason = ref('');

const isSuspendDisabled = computed(() => {
    if (!suspendReason.value || !suspendReason.value.trim()) {
        return true;
    }

    if (suspendDaysOption.value === 'custom') {
        const d = customSuspendDays.value || 0;
        const h = customSuspendHours.value || 0;
        const s = customSuspendSeconds.value || 0;
        return d <= 0 && h <= 0 && s <= 0;
    }

    return false;
});

const confirmSuspend = () => {
    let days = 0;
    let hours = 0;
    let seconds = 0;

    if (suspendDaysOption.value === 'custom') {
        days = customSuspendDays.value || 0;
        hours = customSuspendHours.value || 0;
        seconds = customSuspendSeconds.value || 0;
    } else {
        days = parseInt(suspendDaysOption.value);
    }

    router.post(
        route('admin.driver.registration.suspend', { uid: props.uid }),
        {
            days,
            hours,
            seconds,
            reason: suspendReason.value,
        },
        {
            onSuccess: () => {
                showDialog.value = false;
                suspendReason.value = '';
                customSuspendDays.value = 0;
                customSuspendHours.value = 0;
                customSuspendSeconds.value = 0;
            },
            preserveScroll: true,
        },
    );
};
</script>
