<template>
    <div class="flex flex-col gap-2">
        <IconField>
            <FloatLabel variant="on">
            <InputIcon :class="icon" />
                <InputText 
                    v-if="inputType === 'text'"
                    v-model="model"
                    id="Input"
                    fluid
                    :invalid="!!errorText"
                    v-bind="inputProps"
                />
                <InputNumber 
                    v-else-if="inputType === 'number'"
                    id="Input"
                    v-model="model"
                    fluid
                    :invalid="!!errorText"
                    v-bind="inputProps"
                />
                <Select
                    v-else-if="inputType === 'select'"
                    id="Input"
                    v-model="model" 
                    fluid
                    :invalid="!!errorText"
                    v-bind="inputProps"
                />
                <DatePicker 
                    v-else-if="inputType === 'date'"
                    id="Input"
                    v-model="model"
                    fluid
                    :invalid="!!errorText"
                    showIcon
                    iconDisplay="input"
                    v-bind="inputProps"
                />
                <Textarea 
                    v-else-if="inputType === 'textArea'"
                    id="Input"
                    v-model="model"
                    fluid
                    :invalid="!!errorText"
                    v-bind="inputProps"
                />
                <Password 
                    v-else-if="inputType === 'password'"
                    id="Input"
                    v-model="model"
                    fluid
                    :invalid="!!errorText"
                    v-bind="inputProps"
                />
                <label for="Input">{{ label }}</label>
            </FloatLabel>
        </IconField>
        <small v-if="!!errorText" class="text-destructive">{{ errorText }}</small>
    </div>
</template>

<script setup>
    import { InputText, FloatLabel, IconField, InputIcon, DatePicker, Select, InputNumber, Textarea, Password } from 'primevue';

    const props = defineProps({
        label: {
            type: String,
            required: true,
        },

        icon: {
            type: String,
            required: true,
        },

        errorText: {
            type: String,
            required: false,
        },

        inputType: {
            type: String,
            required: false,
            default: () => 'text',
        },

        inputProps: {
            type: Object,
            default: () => ({}),
        }
    });

    const model = defineModel();
</script>