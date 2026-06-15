<template>
    <AuthenticatedLayout>
        <div class="flex flex-col gap-6">
            <div class="flex flex-row items-center gap-3">
                <Button icon="pi pi-arrow-left" severity="secondary" size="small" rounded />
                <div class="flex flex-col">
                    <p class="text-muted-foreground text-sm">Driver Management / Registrations</p>
                    <h1 class="font-bold text-xl text-foreground">Driver Details</h1>
                </div>
                <div class="flex flex-row gap-1 ml-2 self-end mb-1">
                    <div class="bg-brand-blue w-4 h-1 rounded-full" />
                    <div class="bg-brand-green w-4 h-1 rounded-full" />
                    <div class="bg-brand-red w-4 h-1 rounded-full" />
                </div>
                <div class="flex-1" />
                <div class="flex flex-row items-center gap-2">
                    <span class="text-muted-foreground text-sm">Application Status:</span>
                    <Badge severity="warn" class="px-3 py-1 text-sm font-semibold">Pending</Badge>
                </div>
            </div>

            <div class="grid grid-cols-3 gap-5">

                <!-- LEFT COLUMN -->
                <div class="col-span-1 flex flex-col gap-5">

                    <!-- Profile Card -->
                    <div class="relative rounded-2xl border border-border bg-card overflow-hidden shadow-sm">
                        <div class="h-1 w-full bg-linear-to-r from-brand-blue via-brand-green to-brand-red" />
                        <div class="flex flex-col items-center gap-3 p-6 pt-5">
                            <div class="relative">
                                <div class="size-24 rounded-full bg-slate-700 border-2 border-brand-green/40 overflow-hidden flex items-center justify-center">
                                    <i class="pi pi-user text-4xl text-muted-foreground" />
                                </div>
                                <div class="absolute -bottom-1 -right-1 size-6 rounded-full bg-brand-green flex items-center justify-center">
                                    <i class="pi pi-check text-white" style="font-size: 0.6rem;" />
                                </div>
                            </div>
                            <div class="text-center">
                                <p class="font-bold text-lg text-foreground">Juan Dela Cruz</p>
                                <p class="text-muted-foreground text-sm">+63 912 345 6789</p>
                            </div>
                            <div class="flex flex-row gap-2">
                                <span class="px-3 py-0.5 rounded-full text-xs font-semibold bg-brand-blue/15 text-brand-blue border border-brand-blue/30">Driver</span>
                                <span class="px-3 py-0.5 rounded-full text-xs font-semibold bg-brand-green/15 text-brand-green border border-brand-green/30">Active</span>
                            </div>
                        </div>
                    </div>

                    <!-- User Data Card -->
                    <div class="rounded-2xl border border-border bg-card shadow-sm overflow-hidden">
                        <div class="flex flex-row items-center gap-2 px-5 pt-5 pb-3 border-b border-border">
                            <i class="pi pi-user text-brand-blue" />
                            <p class="font-semibold text-foreground text-sm">User Information</p>
                        </div>
                        <div class="flex flex-col gap-0 divide-y divide-border px-1">
                            <div class="flex flex-row items-start justify-between gap-4 px-4 py-3">
                                <span class="text-xs text-muted-foreground whitespace-nowrap shrink-0 w-36">User ID</span>
                                <span class="text-sm text-foreground font-mono font-medium text-right">USR-20260523-001</span>
                            </div>
                            <div class="flex flex-row items-start justify-between gap-4 px-4 py-3">
                                <span class="text-xs text-muted-foreground whitespace-nowrap shrink-0 w-36">First Name</span>
                                <span class="text-sm text-foreground font-medium text-right">Juan</span>
                            </div>
                            <div class="flex flex-row items-start justify-between gap-4 px-4 py-3">
                                <span class="text-xs text-muted-foreground whitespace-nowrap shrink-0 w-36">Middle Name</span>
                                <span class="text-sm text-foreground font-medium text-right">Santos</span>
                            </div>
                            <div class="flex flex-row items-start justify-between gap-4 px-4 py-3">
                                <span class="text-xs text-muted-foreground whitespace-nowrap shrink-0 w-36">Last Name</span>
                                <span class="text-sm text-foreground font-medium text-right">Dela Cruz</span>
                            </div>
                            <div class="flex flex-row items-start justify-between gap-4 px-4 py-3">
                                <span class="text-xs text-muted-foreground whitespace-nowrap shrink-0 w-36">Phone Number</span>
                                <span class="text-sm text-foreground font-medium text-right">+63 912 345 6789</span>
                            </div>
                            <div class="flex flex-row items-start justify-between gap-4 px-4 py-3">
                                <span class="text-xs text-muted-foreground whitespace-nowrap shrink-0 w-36">Role</span>
                                <span class="text-sm text-foreground font-medium text-right">Driver</span>
                            </div>
                            <div class="flex flex-row items-start justify-between gap-4 px-4 py-3">
                                <span class="text-xs text-muted-foreground whitespace-nowrap shrink-0 w-36">Account Status</span>
                                <span class="text-sm text-brand-green font-semibold text-right">Active</span>
                            </div>
                            <div class="flex flex-row items-start justify-between gap-4 px-4 py-3">
                                <span class="text-xs text-muted-foreground whitespace-nowrap shrink-0 w-36">Registered On</span>
                                <span class="text-sm text-foreground font-medium text-right">May 23, 2026</span>
                            </div>
                        </div>
                    </div>

                    <!-- Application Status Card -->
                    <div class="rounded-2xl border border-border bg-card shadow-sm overflow-hidden">
                        <div class="flex flex-row items-center gap-2 px-5 pt-5 pb-3 border-b border-border">
                            <i class="pi pi-file-check text-brand-green" />
                            <p class="font-semibold text-foreground text-sm">Application Status</p>
                        </div>
                        <div class="flex flex-col gap-4 p-5">
                            <div class="flex flex-col gap-3">
                                <!-- Step: Submitted (done) -->
                                <div class="flex flex-row items-start gap-3">
                                    <div class="size-5 rounded-full border-2 flex items-center justify-center flex-shrink-0 mt-0.5 border-brand-green bg-brand-green">
                                        <i class="pi pi-check text-white" style="font-size: 0.55rem;" />
                                    </div>
                                    <div class="flex flex-col gap-0.5">
                                        <p class="text-xs font-semibold text-brand-green">Submitted</p>
                                        <p class="text-xs text-muted-foreground">Application submitted by driver</p>
                                    </div>
                                </div>
                                <!-- Step: Under Review (active) -->
                                <div class="flex flex-row items-start gap-3">
                                    <div class="size-5 rounded-full border-2 flex items-center justify-center flex-shrink-0 mt-0.5 border-brand-blue bg-brand-blue/20">
                                        <div class="size-2 rounded-full bg-brand-blue" />
                                    </div>
                                    <div class="flex flex-col gap-0.5">
                                        <p class="text-xs font-semibold text-brand-blue">Under Review</p>
                                        <p class="text-xs text-muted-foreground">Being reviewed by admin</p>
                                    </div>
                                </div>
                                <!-- Step: Decision (pending) -->
                                <div class="flex flex-row items-start gap-3">
                                    <div class="size-5 rounded-full border-2 flex items-center justify-center flex-shrink-0 mt-0.5 border-border bg-muted/40">
                                    </div>
                                    <div class="flex flex-col gap-0.5">
                                        <p class="text-xs font-semibold text-muted-foreground">Approved / Rejected</p>
                                        <p class="text-xs text-muted-foreground">Final decision pending</p>
                                    </div>
                                </div>
                            </div>

                            <div class="rounded-xl border border-border bg-muted/40 p-4 flex flex-col gap-1">
                                <p class="text-xs text-muted-foreground font-medium">Current Status</p>
                                <Badge severity="warn">Pending</Badge>
                                <p class="text-xs text-muted-foreground mt-1">Submitted at: May 23, 2026 - 2:34 PM</p>
                            </div>

                            <div class="flex flex-col gap-2 pt-1">
                                <Button
                                    label="Approve"
                                    icon="pi pi-check"
                                    severity="success"
                                    size="small"
                                    fluid
                                    class="hover:shadow-[0_0_12px_rgba(34,197,94,0.5)] transition-all duration-300"
                                />
                                <Button
                                    label="Reject"
                                    icon="pi pi-times"
                                    severity="danger"
                                    size="small"
                                    fluid
                                    outlined
                                />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- RIGHT COLUMN -->
                <div class="col-span-2 flex flex-col gap-5">

                    <!-- Driver Profile Card -->
                    <div class="rounded-2xl border border-border bg-card shadow-sm overflow-hidden">
                        <div class="h-1 w-full bg-linear-to-r from-brand-green to-brand-blue" />
                        <div class="flex flex-row items-center gap-2 px-6 pt-5 pb-3 border-b border-border">
                            <i class="pi pi-id-card text-brand-green" />
                            <p class="font-semibold text-foreground">Driver Profile</p>
                        </div>

                        <div class="grid grid-cols-2 gap-0">

                            <div class="col-span-2 px-5 pt-4 pb-2 border-b border-border bg-muted/20">
                                <p class="text-xs font-semibold text-muted-foreground uppercase tracking-wider">License and Identity</p>
                            </div>
                            <div class="flex flex-row items-start justify-between gap-4 px-5 py-3 border-b border-border/50">
                                <span class="text-xs text-muted-foreground whitespace-nowrap shrink-0 w-44">Driver License Number</span>
                                <span class="text-sm text-foreground font-mono font-medium text-right">N01-23-456789</span>
                            </div>
                            <div class="flex flex-row items-start justify-between gap-4 px-5 py-3 border-b border-border/50">
                                <span class="text-xs text-muted-foreground whitespace-nowrap shrink-0 w-44">LTFRB Case Number</span>
                                <span class="text-sm text-foreground font-mono font-medium text-right">NCR-2026-00123</span>
                            </div>

                            <div class="col-span-2 px-5 pt-4 pb-2 border-b border-border bg-muted/20">
                                <p class="text-xs font-semibold text-muted-foreground uppercase tracking-wider">Address</p>
                            </div>
                            <div class="col-span-2 flex flex-row items-start justify-between gap-4 px-5 py-3 border-b border-border/50">
                                <span class="text-xs text-muted-foreground whitespace-nowrap shrink-0 w-44">Home Address</span>
                                <span class="text-sm text-foreground font-medium text-right">123 Sampaguita Street, Brgy. Uno</span>
                            </div>
                            <div class="flex flex-row items-start justify-between gap-4 px-5 py-3 border-b border-border/50">
                                <span class="text-xs text-muted-foreground whitespace-nowrap shrink-0 w-44">City</span>
                                <span class="text-sm text-foreground font-medium text-right">Quezon City</span>
                            </div>
                            <div class="flex flex-row items-start justify-between gap-4 px-5 py-3 border-b border-border/50">
                                <span class="text-xs text-muted-foreground whitespace-nowrap shrink-0 w-44">Province</span>
                                <span class="text-sm text-foreground font-medium text-right">Metro Manila</span>
                            </div>
                            <div class="flex flex-row items-start justify-between gap-4 px-5 py-3 border-b border-border/50">
                                <span class="text-xs text-muted-foreground whitespace-nowrap shrink-0 w-44">ZIP Code</span>
                                <span class="text-sm text-foreground font-mono font-medium text-right">1100</span>
                            </div>

                            <div class="col-span-2 px-5 pt-4 pb-2 border-b border-border bg-muted/20">
                                <p class="text-xs font-semibold text-muted-foreground uppercase tracking-wider">Vehicle Information</p>
                            </div>
                            <div class="flex flex-row items-start justify-between gap-4 px-5 py-3 border-b border-border/50">
                                <span class="text-xs text-muted-foreground whitespace-nowrap shrink-0 w-44">Vehicle Type</span>
                                <span class="text-sm text-foreground font-medium text-right">Sedan</span>
                            </div>
                            <div class="flex flex-row items-start justify-between gap-4 px-5 py-3 border-b border-border/50">
                                <span class="text-xs text-muted-foreground whitespace-nowrap shrink-0 w-44">License Plate Number</span>
                                <span class="text-sm text-foreground font-mono font-medium text-right">ABC 1234</span>
                            </div>
                            <div class="flex flex-row items-start justify-between gap-4 px-5 py-3 border-b border-border/50">
                                <span class="text-xs text-muted-foreground whitespace-nowrap shrink-0 w-44">Vehicle Color</span>
                                <span class="text-sm text-foreground font-medium text-right">Pearl White</span>
                            </div>
                            <div class="flex flex-row items-start justify-between gap-4 px-5 py-3 border-b border-border/50">
                                <span class="text-xs text-muted-foreground whitespace-nowrap shrink-0 w-44">Body Number</span>
                                <span class="text-sm text-foreground font-mono font-medium text-right">9921</span>
                            </div>
                            <div class="col-span-2 flex flex-row items-start justify-between gap-4 px-5 py-3 border-b border-border/50">
                                <span class="text-xs text-muted-foreground whitespace-nowrap shrink-0 w-44">Vehicle Registration Date</span>
                                <span class="text-sm text-foreground font-medium text-right">January 15, 2025</span>
                            </div>

                            <div class="col-span-2 px-5 pt-4 pb-2 border-b border-border bg-muted/20">
                                <p class="text-xs font-semibold text-muted-foreground uppercase tracking-wider">Performance</p>
                            </div>
                            <div class="flex flex-row items-start justify-between gap-4 px-5 py-3">
                                <span class="text-xs text-muted-foreground whitespace-nowrap shrink-0 w-44">Driver Rating</span>
                                <div class="flex flex-row items-center gap-1">
                                    <i class="pi pi-star-fill text-yellow-400 text-xs" />
                                    <span class="text-foreground font-semibold text-sm">4.87</span>
                                    <span class="text-muted-foreground text-xs">/ 5.00</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Documents / Attachments Grid -->
                    <div class="rounded-2xl border border-border bg-card shadow-sm overflow-hidden">
                        <div class="h-1 w-full bg-linear-to-r from-brand-red to-brand-blue" />
                        <div class="flex flex-row items-center gap-2 px-6 pt-5 pb-3 border-b border-border">
                            <i class="pi pi-images text-brand-red" />
                            <p class="font-semibold text-foreground">Supporting Documents</p>
                            <span class="ml-auto text-xs text-muted-foreground">6 of 6 uploaded</span>
                        </div>

                        <div class="grid grid-cols-3 gap-4 p-5">

                            <!-- 1. Profile Picture -->
                            <div class="group relative rounded-xl border-2 border-brand-blue/40 bg-muted/30 overflow-hidden cursor-pointer transition-all duration-200 hover:shadow-md hover:bg-muted/50">
                                <div class="aspect-video flex flex-col items-center justify-center gap-2 bg-slate-100 dark:bg-slate-800/60">
                                    <i class="pi pi-user text-3xl text-brand-blue opacity-60 group-hover:opacity-90 transition-opacity" />
                                    <span class="text-xs text-muted-foreground opacity-60">No preview</span>
                                </div>
                                <div class="px-3 py-2 border-t border-border/50">
                                    <p class="text-xs font-semibold text-foreground truncate">Profile Picture</p>
                                    <p class="text-xs text-muted-foreground mt-0.5 flex items-center gap-1">
                                        <i class="pi pi-check-circle text-brand-green" style="font-size: 0.65rem;" />
                                        Uploaded
                                    </p>
                                </div>
                                <div class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <div class="bg-black/40 backdrop-blur-sm rounded-md p-1">
                                        <i class="pi pi-expand text-white" style="font-size: 0.7rem;" />
                                    </div>
                                </div>
                            </div>

                            <!-- 2. Driver License -->
                            <div class="group relative rounded-xl border-2 border-brand-green/40 bg-muted/30 overflow-hidden cursor-pointer transition-all duration-200 hover:shadow-md hover:bg-muted/50">
                                <div class="aspect-video flex flex-col items-center justify-center gap-2 bg-slate-100 dark:bg-slate-800/60">
                                    <i class="pi pi-id-card text-3xl text-brand-green opacity-60 group-hover:opacity-90 transition-opacity" />
                                    <span class="text-xs text-muted-foreground opacity-60">No preview</span>
                                </div>
                                <div class="px-3 py-2 border-t border-border/50">
                                    <p class="text-xs font-semibold text-foreground truncate">Driver License</p>
                                    <p class="text-xs text-muted-foreground mt-0.5 flex items-center gap-1">
                                        <i class="pi pi-check-circle text-brand-green" style="font-size: 0.65rem;" />
                                        Uploaded
                                    </p>
                                </div>
                                <div class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <div class="bg-black/40 backdrop-blur-sm rounded-md p-1">
                                        <i class="pi pi-expand text-white" style="font-size: 0.7rem;" />
                                    </div>
                                </div>
                            </div>

                            <!-- 3. License Plate -->
                            <div class="group relative rounded-xl border-2 border-brand-blue/40 bg-muted/30 overflow-hidden cursor-pointer transition-all duration-200 hover:shadow-md hover:bg-muted/50">
                                <div class="aspect-video flex flex-col items-center justify-center gap-2 bg-slate-100 dark:bg-slate-800/60">
                                    <i class="pi pi-car text-3xl text-brand-blue opacity-60 group-hover:opacity-90 transition-opacity" />
                                    <span class="text-xs text-muted-foreground opacity-60">No preview</span>
                                </div>
                                <div class="px-3 py-2 border-t border-border/50">
                                    <p class="text-xs font-semibold text-foreground truncate">License Plate</p>
                                    <p class="text-xs text-muted-foreground mt-0.5 flex items-center gap-1">
                                        <i class="pi pi-check-circle text-brand-green" style="font-size: 0.65rem;" />
                                        Uploaded
                                    </p>
                                </div>
                                <div class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <div class="bg-black/40 backdrop-blur-sm rounded-md p-1">
                                        <i class="pi pi-expand text-white" style="font-size: 0.7rem;" />
                                    </div>
                                </div>
                            </div>

                            <!-- 4. Vehicle Photo -->
                            <div class="group relative rounded-xl border-2 border-brand-green/40 bg-muted/30 overflow-hidden cursor-pointer transition-all duration-200 hover:shadow-md hover:bg-muted/50">
                                <div class="aspect-video flex flex-col items-center justify-center gap-2 bg-slate-100 dark:bg-slate-800/60">
                                    <i class="pi pi-camera text-3xl text-brand-green opacity-60 group-hover:opacity-90 transition-opacity" />
                                    <span class="text-xs text-muted-foreground opacity-60">No preview</span>
                                </div>
                                <div class="px-3 py-2 border-t border-border/50">
                                    <p class="text-xs font-semibold text-foreground truncate">Vehicle Photo</p>
                                    <p class="text-xs text-muted-foreground mt-0.5 flex items-center gap-1">
                                        <i class="pi pi-check-circle text-brand-green" style="font-size: 0.65rem;" />
                                        Uploaded
                                    </p>
                                </div>
                                <div class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <div class="bg-black/40 backdrop-blur-sm rounded-md p-1">
                                        <i class="pi pi-expand text-white" style="font-size: 0.7rem;" />
                                    </div>
                                </div>
                            </div>

                            <!-- 5. LTFRB Franchise -->
                            <div class="group relative rounded-xl border-2 border-brand-red/40 bg-muted/30 overflow-hidden cursor-pointer transition-all duration-200 hover:shadow-md hover:bg-muted/50">
                                <div class="aspect-video flex flex-col items-center justify-center gap-2 bg-slate-100 dark:bg-slate-800/60">
                                    <i class="pi pi-file text-3xl text-brand-red opacity-60 group-hover:opacity-90 transition-opacity" />
                                    <span class="text-xs text-muted-foreground opacity-60">No preview</span>
                                </div>
                                <div class="px-3 py-2 border-t border-border/50">
                                    <p class="text-xs font-semibold text-foreground truncate">LTFRB Franchise</p>
                                    <p class="text-xs text-muted-foreground mt-0.5 flex items-center gap-1">
                                        <i class="pi pi-check-circle text-brand-green" style="font-size: 0.65rem;" />
                                        Uploaded
                                    </p>
                                </div>
                                <div class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <div class="bg-black/40 backdrop-blur-sm rounded-md p-1">
                                        <i class="pi pi-expand text-white" style="font-size: 0.7rem;" />
                                    </div>
                                </div>
                            </div>

                            <!-- 6. OR/CR -->
                            <div class="group relative rounded-xl border-2 border-brand-red/40 bg-muted/30 overflow-hidden cursor-pointer transition-all duration-200 hover:shadow-md hover:bg-muted/50">
                                <div class="aspect-video flex flex-col items-center justify-center gap-2 bg-slate-100 dark:bg-slate-800/60">
                                    <i class="pi pi-file-pdf text-3xl text-brand-red opacity-60 group-hover:opacity-90 transition-opacity" />
                                    <span class="text-xs text-muted-foreground opacity-60">No preview</span>
                                </div>
                                <div class="px-3 py-2 border-t border-border/50">
                                    <p class="text-xs font-semibold text-foreground truncate">OR / CR</p>
                                    <p class="text-xs text-muted-foreground mt-0.5 flex items-center gap-1">
                                        <i class="pi pi-check-circle text-brand-green" style="font-size: 0.65rem;" />
                                        Uploaded
                                    </p>
                                </div>
                                <div class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <div class="bg-black/40 backdrop-blur-sm rounded-md p-1">
                                        <i class="pi pi-expand text-white" style="font-size: 0.7rem;" />
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
    import AuthenticatedLayout from '@/layouts/AuthenticatedLayout.vue';
    import { Badge, Button } from 'primevue';
</script>