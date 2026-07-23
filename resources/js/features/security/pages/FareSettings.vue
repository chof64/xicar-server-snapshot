<template>
    <SuperAdminLayout>
        <template #header>
            <div class="flex flex-1 items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-amber-500/30 bg-amber-500/5 px-3.5 py-1.5 text-xs font-black uppercase tracking-wider shadow-xs backdrop-blur-md">
                        <span class="h-2 w-2 rounded-full animate-pulse bg-amber-500"></span>
                        <span class="bg-linear-to-r from-amber-500 via-amber-400 to-yellow-500 bg-clip-text text-transparent">
                            System Fare Settings
                        </span>
                    </span>
                </div>
                <div class="mr-4 flex items-center gap-2 rounded-full border border-amber-500/30 bg-amber-500/5 px-3.5 py-1.5 text-xs font-semibold text-amber-500 shadow-xs backdrop-blur-md">
                    <i class="pi pi-bolt animate-pulse"></i>
                    <span>Real-time Pricing Active</span>
                </div>
            </div>
        </template>

        <div class="mx-auto flex max-w-7xl flex-col gap-6 p-6">
            <!-- Header Banner -->
            <div class="relative overflow-hidden rounded-2xl border border-amber-500/20 bg-amber-500/5 p-6 shadow-sm backdrop-blur-md">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div>
                        <h2 class="text-lg font-black text-amber-500 uppercase tracking-wider mb-2 font-mono">Fare Matrix Configurations</h2>
                        <p class="text-xs text-muted-foreground font-medium leading-relaxed max-w-2xl">
                            Configure baseline rates, base fares, distance tiers, and duration fees for 2-wheel and 4-wheel categories. These settings directly compute live dispatch route prices.
                        </p>
                    </div>
                    <Button 
                        @click="saveFareSettings" 
                        :loading="saving"
                        icon="pi pi-check" 
                        label="Save Changes" 
                        class="bg-amber-500 border-amber-500 hover:bg-amber-600 hover:border-amber-600 text-zinc-950 font-black tracking-wider uppercase text-xs px-5 py-3 rounded-xl transition-all duration-200 shadow-lg shadow-amber-500/10 cursor-pointer self-start md:self-center"
                    />
                </div>
            </div>

            <!-- Loader State -->
            <div v-if="loading" class="flex flex-col items-center justify-center p-20 gap-3">
                <i class="pi pi-spin pi-spinner text-amber-500 text-3xl"></i>
                <span class="text-xs text-muted-foreground font-semibold uppercase tracking-wider font-mono">Retrieving Matrix Data...</span>
            </div>

            <!-- Config Form -->
            <div v-else class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- 2 Wheels Card -->
                <div class="rounded-2xl border border-border bg-card p-6 shadow-xs relative overflow-hidden group">
                    <div class="absolute top-0 left-0 w-1.5 h-full bg-amber-500/60 group-hover:bg-amber-500 transition-colors duration-300" />
                    
                    <div class="flex items-center gap-3 mb-5 border-b border-border pb-4">
                        <div class="size-10 rounded-xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center">
                            <i class="pi pi-directions text-amber-500 text-lg"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-black text-foreground uppercase tracking-wider">2-Wheels</h3>
                            
                        </div>
                    </div>

                    <div class="flex flex-col gap-5">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="flex flex-col gap-2">
                                <label class="text-xs font-bold text-muted-foreground uppercase font-mono">Base Fare</label>
                                <InputNumber 
                                    v-model="form.twoWheelsBaseFare" 
                                    mode="currency" 
                                    currency="PHP" 
                                    locale="en-PH"
                                    class="w-full"
                                    inputClass="bg-muted/30 border-border"
                                />
                                <span class="text-[10px] text-muted-foreground leading-normal">The entry cost added at the start of every trip (e.g. ₱20.00). Distance and time fares are added on top.</span>
                            </div>

                            <div class="flex flex-col gap-2">
                                <label class="text-xs font-bold text-muted-foreground uppercase font-mono">Minimum Fare</label>
                                <InputNumber 
                                    v-model="form.twoWheelsMinimumFare" 
                                    mode="currency" 
                                    currency="PHP" 
                                    locale="en-PH"
                                    class="w-full"
                                    inputClass="bg-muted/30 border-border"
                                />
                                <span class="text-[10px] text-muted-foreground leading-normal">The lowest charge allowed (e.g. ₱44.00). If Base + Distance + Time is lower than this, the Minimum Fare is applied instead.</span>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="flex flex-col gap-2">
                                <label class="text-xs font-bold text-muted-foreground uppercase font-mono">Rate (Less than 8 KM)</label>
                                <InputNumber 
                                    v-model="form.twoWheelsRateBelow8Km" 
                                    mode="currency" 
                                    currency="PHP" 
                                    locale="en-PH"
                                    class="w-full"
                                    inputClass="bg-muted/30 border-border"
                                />
                                <span class="text-[10px] text-muted-foreground leading-normal">Price per kilometer for short distances.</span>
                            </div>

                            <div class="flex flex-col gap-2">
                                <label class="text-xs font-bold text-muted-foreground uppercase font-mono">Rate (8 KM and above)</label>
                                <InputNumber 
                                    v-model="form.twoWheelsRateAbove8Km" 
                                    mode="currency" 
                                    currency="PHP" 
                                    locale="en-PH"
                                    class="w-full"
                                    inputClass="bg-muted/30 border-border"
                                />
                                <span class="text-[10px] text-muted-foreground leading-normal">Price per kilometer applied to entire route for long distances.</span>
                            </div>
                        </div>

                        <div class="flex flex-col gap-2">
                            <label class="text-xs font-bold text-muted-foreground uppercase font-mono">Rate Per Minute</label>
                            <InputNumber 
                                v-model="form.twoWheelsRatePerMinute" 
                                mode="currency" 
                                currency="PHP" 
                                locale="en-PH"
                                class="w-full"
                                inputClass="bg-muted/30 border-border"
                            />
                            <span class="text-[10px] text-muted-foreground leading-normal">Time-based travel duration rate (set to ₱0.00 if time isn't charged).</span>
                        </div>
                    </div>
                </div>

                <!-- 4 Wheels Card -->
                <div class="rounded-2xl border border-border bg-card p-6 shadow-xs relative overflow-hidden group">
                    <div class="absolute top-0 left-0 w-1.5 h-full bg-indigo-500/60 group-hover:bg-indigo-500 transition-colors duration-300" />
                    
                    <div class="flex items-center gap-3 mb-5 border-b border-border pb-4">
                        <div class="size-10 rounded-xl bg-indigo-500/10 border border-indigo-500/20 flex items-center justify-center">
                            <i class="pi pi-car text-indigo-500 text-lg"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-black text-foreground uppercase tracking-wider">4-Wheels</h3>
                            
                        </div>
                    </div>

                    <div class="flex flex-col gap-5">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="flex flex-col gap-2">
                                <label class="text-xs font-bold text-muted-foreground uppercase font-mono">Base Fare</label>
                                <InputNumber 
                                    v-model="form.fourWheelsBaseFare" 
                                    mode="currency" 
                                    currency="PHP" 
                                    locale="en-PH"
                                    class="w-full"
                                    inputClass="bg-muted/30 border-border"
                                />
                                <span class="text-[10px] text-muted-foreground leading-normal">The entry cost added at the start of every trip (e.g. ₱50.00). Distance and time fares are added on top.</span>
                            </div>

                            <div class="flex flex-col gap-2">
                                <label class="text-xs font-bold text-muted-foreground uppercase font-mono">Minimum Fare</label>
                                <InputNumber 
                                    v-model="form.fourWheelsMinimumFare" 
                                    mode="currency" 
                                    currency="PHP" 
                                    locale="en-PH"
                                    class="w-full"
                                    inputClass="bg-muted/30 border-border"
                                />
                                <span class="text-[10px] text-muted-foreground leading-normal">The lowest charge allowed (e.g. ₱70.00). If Base + Distance + Time is lower than this, the Minimum Fare is applied instead.</span>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="flex flex-col gap-2">
                                <label class="text-xs font-bold text-muted-foreground uppercase font-mono">Rate (Less than 8 KM)</label>
                                <InputNumber 
                                    v-model="form.fourWheelsRateBelow8Km" 
                                    mode="currency" 
                                    currency="PHP" 
                                    locale="en-PH"
                                    class="w-full"
                                    inputClass="bg-muted/30 border-border"
                                />
                                <span class="text-[10px] text-muted-foreground leading-normal">Price per kilometer for short distances.</span>
                            </div>

                            <div class="flex flex-col gap-2">
                                <label class="text-xs font-bold text-muted-foreground uppercase font-mono">Rate (8 KM and above)</label>
                                <InputNumber 
                                    v-model="form.fourWheelsRateAbove8Km" 
                                    mode="currency" 
                                    currency="PHP" 
                                    locale="en-PH"
                                    class="w-full"
                                    inputClass="bg-muted/30 border-border"
                                />
                                <span class="text-[10px] text-muted-foreground leading-normal">Price per kilometer applied to entire route for long distances.</span>
                            </div>
                        </div>

                        <div class="flex flex-col gap-2">
                            <label class="text-xs font-bold text-muted-foreground uppercase font-mono">Rate Per Minute</label>
                            <InputNumber 
                                v-model="form.fourWheelsRatePerMinute" 
                                mode="currency" 
                                currency="PHP" 
                                locale="en-PH"
                                class="w-full"
                                inputClass="bg-muted/30 border-border"
                            />
                            <span class="text-[10px] text-muted-foreground leading-normal">Time-based travel duration rate applied to active driving time.</span>
                        </div>
                    </div>
                </div>

                <!-- Surge & Dynamic Pricing Card -->
                <div class="rounded-2xl border border-border bg-card p-6 shadow-xs relative overflow-hidden group col-span-1 lg:col-span-2">
                    <div class="absolute top-0 left-0 w-1.5 h-full bg-red-500/60 group-hover:bg-red-500 transition-colors duration-300" />
                    
                    <div class="flex items-center gap-3 mb-5 border-b border-border pb-4">
                        <div class="size-10 rounded-xl bg-red-500/10 border border-red-500/20 flex items-center justify-center">
                            <i class="pi pi-bolt text-red-500 text-lg animate-pulse"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-black text-foreground uppercase tracking-wider">Dynamic Pricing & Surge Surcharges</h3>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="flex flex-col gap-2">
                            <label class="text-xs font-bold text-muted-foreground uppercase font-mono">Surge Multiplier</label>
                            <InputNumber 
                                v-model="form.surgeMultiplier" 
                                :min="1.0"
                                :max="5.0"
                                :minFractionDigits="1"
                                :maxFractionDigits="2"
                                class="w-full"
                                inputClass="bg-muted/30 border-border"
                            />
                            <span class="text-[10px] text-muted-foreground leading-normal">Price multiplier (e.g. 1.25 for 25% surge). 1.0 means no surge active.</span>
                        </div>

                        <div class="flex flex-col gap-2">
                            <label class="text-xs font-bold text-muted-foreground uppercase font-mono">Fixed Surcharge (Extra Fee)</label>
                            <InputNumber 
                                v-model="form.extraFee" 
                                mode="currency" 
                                currency="PHP" 
                                locale="en-PH"
                                class="w-full"
                                inputClass="bg-muted/30 border-border"
                            />
                            <span class="text-[10px] text-muted-foreground leading-normal">Flat peso surcharge added to every booking (e.g., peak-hour service fee).</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Fare Simulator Card -->
            <div v-if="!loading" class="rounded-2xl border border-border bg-card p-6 shadow-xs relative overflow-hidden group">
                <div class="absolute top-0 left-0 w-full h-1.5 bg-linear-to-r from-amber-500 via-yellow-400 to-indigo-500" />
                
                <div class="flex items-center gap-3 mb-6 pb-4 border-b border-border">
                    <div class="size-10 rounded-xl bg-slate-500/10 border border-slate-500/20 flex items-center justify-center">
                        <i class="pi pi-calculator text-muted-foreground text-lg"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-black text-foreground uppercase tracking-wider">Fare Simulator</h3>
                        <p class="text-[10px] text-muted-foreground">Test calculations instantly based on input route distance and estimated travel times</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-center">
                    <div class="flex flex-col gap-3">
                        <div class="flex flex-col gap-2">
                            <label class="text-xs font-bold text-muted-foreground uppercase font-mono">Simulated Distance</label>
                            <InputNumber 
                                v-model="simulatedDistance" 
                                suffix=" KM" 
                                :min="0"
                                :max="200"
                                :minFractionDigits="1"
                                :maxFractionDigits="2"
                                class="w-full"
                                inputClass="bg-muted/30 border-border"
                            />
                            <span class="text-[10px] text-muted-foreground leading-normal">Slide or type distance in kilometers.</span>
                        </div>
                    </div>

                    <!-- Simulator outputs -->
                    <div class="rounded-xl border border-amber-500/10 bg-amber-500/5 p-5 flex flex-col items-center justify-center shadow-xs">
                        <span class="text-[10px] font-bold tracking-wider text-amber-500 uppercase font-mono">Estimated 2-Wheel Fare</span>
                        <span class="text-3xl font-black mt-2 text-amber-500 font-mono tracking-tight">₱{{ simulatedTwoWheelsFare.toFixed(2) }}</span>
                        
                        <div class="flex flex-col gap-0.5 text-[9px] text-muted-foreground mt-3 text-center font-medium font-mono">
                            <div>Base: ₱{{ form.twoWheelsBaseFare.toFixed(2) }}</div>
                            <div>Distance ({{ simulatedDistance.toFixed(2) }}km): ₱{{ (simulatedDistance * (simulatedDistance < 8 ? form.twoWheelsRateBelow8Km : form.twoWheelsRateAbove8Km)).toFixed(2) }}</div>
                            <div v-if="simulatedTwoWheelsDuration * form.twoWheelsRatePerMinute > 0">Time ({{ simulatedTwoWheelsDuration.toFixed(1) }}m): ₱{{ (simulatedTwoWheelsDuration * form.twoWheelsRatePerMinute).toFixed(2) }}</div>
                            <div class="text-amber-500 font-bold">Minimum Fare: ₱{{ (form.twoWheelsMinimumFare || 0).toFixed(2) }}</div>
                            <div v-if="form.surgeMultiplier > 1.0" class="text-red-400 font-bold">Surge: x{{ form.surgeMultiplier.toFixed(2) }}</div>
                            <div v-if="form.extraFee > 0.0" class="text-red-400 font-bold">Surcharge: +₱{{ form.extraFee.toFixed(2) }}</div>
                        </div>
                    </div>

                    <div class="rounded-xl border border-indigo-500/10 bg-indigo-500/5 p-5 flex flex-col items-center justify-center shadow-xs">
                        <span class="text-[10px] font-bold tracking-wider text-indigo-500 uppercase font-mono">Estimated 4-Wheel Fare</span>
                        <span class="text-3xl font-black mt-2 text-indigo-400 font-mono tracking-tight">₱{{ simulatedFourWheelsFare.toFixed(2) }}</span>
                        
                        <div class="flex flex-col gap-0.5 text-[9px] text-muted-foreground mt-3 text-center font-medium font-mono">
                            <div>Base: ₱{{ form.fourWheelsBaseFare.toFixed(2) }}</div>
                            <div>Distance ({{ simulatedDistance.toFixed(2) }}km): ₱{{ (simulatedDistance * (simulatedDistance < 8 ? form.fourWheelsRateBelow8Km : form.fourWheelsRateAbove8Km)).toFixed(2) }}</div>
                            <div>Time ({{ simulatedFourWheelsDuration.toFixed(1) }}m): ₱{{ (simulatedFourWheelsDuration * form.fourWheelsRatePerMinute).toFixed(2) }}</div>
                            <div class="text-indigo-400 font-bold">Minimum Fare: ₱{{ (form.fourWheelsMinimumFare || 0).toFixed(2) }}</div>
                            <div v-if="form.surgeMultiplier > 1.0" class="text-indigo-400 font-bold">Surge: x{{ form.surgeMultiplier.toFixed(2) }}</div>
                            <div v-if="form.extraFee > 0.0" class="text-indigo-400 font-bold">Surcharge: +₱{{ form.extraFee.toFixed(2) }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </SuperAdminLayout>
</template>

<script setup>
import { ref, reactive, computed, onMounted } from 'vue';
import SuperAdminLayout from '@/layouts/SuperAdminLayout.vue';
import { InputNumber, Button, useToast } from 'primevue';
import axios from 'axios';

const toast = useToast();

const loading = ref(true);
const saving = ref(false);
const simulatedDistance = ref(5.0);

const form = reactive({
    twoWheelsBaseFare: 20.0,
    twoWheelsMinimumFare: 44.0,
    twoWheelsRateBelow8Km: 16.0,
    twoWheelsRateAbove8Km: 20.0,
    twoWheelsRatePerMinute: 0.0,
    fourWheelsBaseFare: 50.0,
    fourWheelsMinimumFare: 70.0,
    fourWheelsRateBelow8Km: 20.0,
    fourWheelsRateAbove8Km: 30.0,
    fourWheelsRatePerMinute: 2.0,
    surgeMultiplier: 1.0,
    extraFee: 0.0,
});

onMounted(async () => {
    try {
        const response = await axios.get(route('admin.super.fare.data'));
        Object.assign(form, response.data);
    } catch (e) {
        toast.add({
            severity: 'error',
            summary: 'Error',
            detail: 'Failed to retrieve active fare matrix settings.',
            life: 3000
        });
    } finally {
        loading.value = false;
    }
});

const saveFareSettings = async () => {
    saving.value = true;
    try {
        const response = await axios.patch(route('admin.super.fare.update'), form);
        toast.add({
            severity: 'success',
            summary: 'Saved Successfully',
            detail: response.data.message || 'Fare settings updated.',
            life: 3000
        });
    } catch (e) {
        const errorMsg = e.response?.data?.message || 'Failed to update fare settings.';
        toast.add({
            severity: 'error',
            summary: 'Update Failed',
            detail: errorMsg,
            life: 3000
        });
    } finally {
        saving.value = false;
    }
};

// Travel time simulations:
// 2-Wheel Motorcycle: Speed avg 40km/h => Duration minutes = (distance / 40) * 60
const simulatedTwoWheelsDuration = computed(() => {
    return (simulatedDistance.value / 40.0) * 60.0;
});

// 4-Wheel Cab: Speed avg 30km/h => Duration minutes = (distance / 30) * 60
const simulatedFourWheelsDuration = computed(() => {
    return (simulatedDistance.value / 30.0) * 60.0;
});

const simulatedTwoWheelsFare = computed(() => {
    const distance = simulatedDistance.value || 0;
    const rate = distance < 8.0 ? form.twoWheelsRateBelow8Km : form.twoWheelsRateAbove8Km;
    const timeFare = simulatedTwoWheelsDuration.value * form.twoWheelsRatePerMinute;
    const calculatedFare = form.twoWheelsBaseFare + (distance * rate) + timeFare;
    const rawFare = Math.max(calculatedFare, form.twoWheelsMinimumFare || 0);
    return (rawFare * (form.surgeMultiplier || 1.0)) + (form.extraFee || 0.0);
});

const simulatedFourWheelsFare = computed(() => {
    const distance = simulatedDistance.value || 0;
    const rate = distance < 8.0 ? form.fourWheelsRateBelow8Km : form.fourWheelsRateAbove8Km;
    const timeFare = simulatedFourWheelsDuration.value * form.fourWheelsRatePerMinute;
    const calculatedFare = form.fourWheelsBaseFare + (distance * rate) + timeFare;
    const rawFare = Math.max(calculatedFare, form.fourWheelsMinimumFare || 0);
    return (rawFare * (form.surgeMultiplier || 1.0)) + (form.extraFee || 0.0);
});
</script>
