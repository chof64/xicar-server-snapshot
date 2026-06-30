<template>
    <AuthenticatedLayout>
        <div class="flex flex-col gap-6">
            <div class="flex flex-row items-center gap-3">
                <Button icon="pi pi-arrow-left" severity="secondary" size="small" rounded @click="goBack" />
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
                    <Badge :severity="severityMap[app.status]" class="px-3 py-1 text-sm font-semibold">{{ statusMap[app.status] }}</Badge>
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
                                    <Image v-if="profile.profile_picture_url" :src="profile.profile_picture_url" alt="Profile Picture" image-class="size-24 object-cover" preview />
                                    <i v-else class="pi pi-user text-4xl text-muted-foreground" />
                                </div>
                                <div class="absolute -bottom-1 -right-1 size-6 rounded-full bg-brand-green flex items-center justify-center">
                                    <i class="pi pi-check text-white" style="font-size: 0.6rem;" />
                                </div>
                            </div>
                            <div class="text-center">
                                <p class="font-bold text-lg text-foreground">{{ user.first_name }} {{ user.last_name }}</p>
                                <p class="text-muted-foreground text-sm">{{ user.phone_number }}</p>
                            </div>
                            <div class="flex flex-row gap-2">
                                <span class="px-3 py-0.5 rounded-full text-xs font-semibold bg-brand-blue/15 text-brand-blue border border-brand-blue/30 capitalize">{{ user.role }}</span>
                                <span class="px-3 py-0.5 rounded-full text-xs font-semibold bg-brand-green/15 text-brand-green border border-brand-green/30 capitalize">{{ user.status }}</span>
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
                                <span class="text-sm text-foreground font-mono font-medium text-right truncate">{{ user.user_id }}</span>
                            </div>
                            <div class="flex flex-row items-start justify-between gap-4 px-4 py-3">
                                <span class="text-xs text-muted-foreground whitespace-nowrap shrink-0 w-36">First Name</span>
                                <span class="text-sm text-foreground font-medium text-right">{{ user.first_name }}</span>
                            </div>
                            <div class="flex flex-row items-start justify-between gap-4 px-4 py-3">
                                <span class="text-xs text-muted-foreground whitespace-nowrap shrink-0 w-36">Middle Name</span>
                                <span class="text-sm text-foreground font-medium text-right">{{ user.middle_name }}</span>
                            </div>
                            <div class="flex flex-row items-start justify-between gap-4 px-4 py-3">
                                <span class="text-xs text-muted-foreground whitespace-nowrap shrink-0 w-36">Last Name</span>
                                <span class="text-sm text-foreground font-medium text-right">{{ user.last_name }}</span>
                            </div>
                            <div class="flex flex-row items-start justify-between gap-4 px-4 py-3">
                                <span class="text-xs text-muted-foreground whitespace-nowrap shrink-0 w-36">Phone Number</span>
                                <span class="text-sm text-foreground font-medium text-right">{{ user.phone_number }}</span>
                            </div>
                            <div class="flex flex-row items-start justify-between gap-4 px-4 py-3">
                                <span class="text-xs text-muted-foreground whitespace-nowrap shrink-0 w-36">Role</span>
                                <span class="text-sm text-foreground font-medium text-right capitalize">{{ user.role }}</span>
                            </div>
                            <div class="flex flex-row items-start justify-between gap-4 px-4 py-3">
                                <span class="text-xs text-muted-foreground whitespace-nowrap shrink-0 w-36">Account Status</span>
                                <span class="text-sm text-brand-green font-semibold text-right capitalize">{{ user.status }}</span>
                            </div>
                            <div class="flex flex-row items-start justify-between gap-4 px-4 py-3">
                                <span class="text-xs text-muted-foreground whitespace-nowrap shrink-0 w-36">Registered On</span>
                                <span class="text-sm text-foreground font-medium text-right">{{ formatDate(user.registered_at) }}</span>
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
                                <!-- Step: Under Review (active if pending) -->
                                <div class="flex flex-row items-start gap-3">
                                    <div :class="[
                                        'size-5 rounded-full border-2 flex items-center justify-center flex-shrink-0 mt-0.5',
                                        app.status === 'pending' ? 'border-brand-blue bg-brand-blue/20' : 'border-brand-green bg-brand-green'
                                    ]">
                                        <div v-if="app.status === 'pending'" class="size-2 rounded-full bg-brand-blue" />
                                        <i v-else class="pi pi-check text-white" style="font-size: 0.55rem;" />
                                    </div>
                                    <div class="flex flex-col gap-0.5">
                                        <p :class="['text-xs font-semibold', app.status === 'pending' ? 'text-brand-blue' : 'text-brand-green']">Under Review</p>
                                        <p class="text-xs text-muted-foreground">Being reviewed by admin</p>
                                    </div>
                                </div>
                                <!-- Step: Decision -->
                                <div class="flex flex-row items-start gap-3">
                                    <div :class="[
                                        'size-5 rounded-full border-2 flex items-center justify-center flex-shrink-0 mt-0.5',
                                        app.status === 'approved' ? 'border-brand-green bg-brand-green' :
                                        app.status === 'rejected' ? 'border-red-500 bg-red-500' :
                                        'border-border bg-muted/40'
                                    ]">
                                        <i v-if="app.status === 'approved'" class="pi pi-check text-white" style="font-size: 0.55rem;" />
                                        <i v-else-if="app.status === 'rejected'" class="pi pi-times text-white" style="font-size: 0.55rem;" />
                                    </div>
                                    <div class="flex flex-col gap-0.5">
                                        <p :class="[
                                            'text-xs font-semibold',
                                            app.status === 'approved' ? 'text-brand-green' :
                                            app.status === 'rejected' ? 'text-red-500' :
                                            'text-muted-foreground'
                                        ]">{{ app.status === 'approved' ? 'Approved' : app.status === 'rejected' ? 'Rejected' : 'Approved / Rejected' }}</p>
                                        <p class="text-xs text-muted-foreground">{{ app.status === 'approved' || app.status === 'rejected' ? 'Decision has been made' : 'Final decision pending' }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="rounded-xl border border-border bg-muted/40 p-4 flex flex-col gap-1">
                                <p class="text-xs text-muted-foreground font-medium">Current Status</p>
                                <Badge :severity="severityMap[app.status]">{{ statusMap[app.status] }}</Badge>
                                <p class="text-xs text-muted-foreground mt-1">Submitted at: {{ formatDateTime(app.submitted_at) }}</p>
                            </div>

                            <div v-if="app.status === 'pending' || app.status === 're-approval'" class="flex flex-col gap-2 pt-1">
                                <Button
                                    label="Approve"
                                    icon="pi pi-check"
                                    severity="success"
                                    size="small"
                                    fluid
                                    class="hover:shadow-[0_0_12px_rgba(34,197,94,0.5)] transition-all duration-300"
                                    @click="updateStatus('approved')"
                                />
                                <Button
                                    label="Reject"
                                    icon="pi pi-times"
                                    severity="danger"
                                    size="small"
                                    fluid
                                    outlined
                                    @click="updateStatus('rejected')"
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
                                <span class="text-sm text-foreground font-mono font-medium text-right">{{ profile.driver_license_number }}</span>
                            </div>
                            <div class="flex flex-row items-start justify-between gap-4 px-5 py-3 border-b border-border/50">
                                <span class="text-xs text-muted-foreground whitespace-nowrap shrink-0 w-44">LTFRB Case Number</span>
                                <span class="text-sm text-foreground font-mono font-medium text-right">{{ profile.ltfrb_case_number }}</span>
                            </div>

                            <div class="col-span-2 px-5 pt-4 pb-2 border-b border-border bg-muted/20">
                                <p class="text-xs font-semibold text-muted-foreground uppercase tracking-wider">Address</p>
                            </div>
                            <div class="col-span-2 flex flex-row items-start justify-between gap-4 px-5 py-3 border-b border-border/50">
                                <span class="text-xs text-muted-foreground whitespace-nowrap shrink-0 w-44">Home Address</span>
                                <span class="text-sm text-foreground font-medium text-right">{{ profile.home_address }}</span>
                            </div>
                            <div class="flex flex-row items-start justify-between gap-4 px-5 py-3 border-b border-border/50">
                                <span class="text-xs text-muted-foreground whitespace-nowrap shrink-0 w-44">City</span>
                                <span class="text-sm text-foreground font-medium text-right">{{ profile.city }}</span>
                            </div>
                            <div class="flex flex-row items-start justify-between gap-4 px-5 py-3 border-b border-border/50">
                                <span class="text-xs text-muted-foreground whitespace-nowrap shrink-0 w-44">Province</span>
                                <span class="text-sm text-foreground font-medium text-right">{{ profile.province }}</span>
                            </div>
                            <div class="flex flex-row items-start justify-between gap-4 px-5 py-3 border-b border-border/50">
                                <span class="text-xs text-muted-foreground whitespace-nowrap shrink-0 w-44">ZIP Code</span>
                                <span class="text-sm text-foreground font-mono font-medium text-right">{{ profile.zip_code }}</span>
                            </div>

                            <div class="col-span-2 px-5 pt-4 pb-2 border-b border-border bg-muted/20">
                                <p class="text-xs font-semibold text-muted-foreground uppercase tracking-wider">Vehicle Information</p>
                            </div>
                            <div class="flex flex-row items-start justify-between gap-4 px-5 py-3 border-b border-border/50">
                                <span class="text-xs text-muted-foreground whitespace-nowrap shrink-0 w-44">Vehicle Type</span>
                                <span class="text-sm text-foreground font-medium text-right capitalize">{{ profile.vehicle_type }}</span>
                            </div>
                            <div class="flex flex-row items-start justify-between gap-4 px-5 py-3 border-b border-border/50">
                                <span class="text-xs text-muted-foreground whitespace-nowrap shrink-0 w-44">License Plate Number</span>
                                <span class="text-sm text-foreground font-mono font-medium text-right">{{ profile.license_plate_number }}</span>
                            </div>
                            <div class="flex flex-row items-start justify-between gap-4 px-5 py-3 border-b border-border/50">
                                <span class="text-xs text-muted-foreground whitespace-nowrap shrink-0 w-44">Vehicle Color</span>
                                <span class="text-sm text-foreground font-medium text-right capitalize">{{ profile.vehicle_color }}</span>
                            </div>
                            <div class="flex flex-row items-start justify-between gap-4 px-5 py-3 border-b border-border/50">
                                <span class="text-xs text-muted-foreground whitespace-nowrap shrink-0 w-44">Body Number</span>
                                <span class="text-sm text-foreground font-mono font-medium text-right">{{ profile.body_number }}</span>
                            </div>
                            <div class="col-span-2 flex flex-row items-start justify-between gap-4 px-5 py-3 border-b border-border/50">
                                <span class="text-xs text-muted-foreground whitespace-nowrap shrink-0 w-44">Vehicle Registration Date</span>
                                <span class="text-sm text-foreground font-medium text-right">{{ formatDate(profile.vehicle_registration_date) }}</span>
                            </div>

                            <div class="col-span-2 px-5 pt-4 pb-2 border-b border-border bg-muted/20">
                                <p class="text-xs font-semibold text-muted-foreground uppercase tracking-wider">Performance</p>
                            </div>
                            <div class="flex flex-row items-start justify-between gap-4 px-5 py-3">
                                <span class="text-xs text-muted-foreground whitespace-nowrap shrink-0 w-44">Driver Rating</span>
                                <div class="flex flex-row items-center gap-1">
                                    <i class="pi pi-star-fill text-yellow-400 text-xs" />
                                    <span class="text-foreground font-semibold text-sm">{{ profile.rating ? Number(profile.rating).toFixed(2) : 'N/A' }}</span>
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
                            <span class="ml-auto text-xs text-muted-foreground">{{ uploadedCount }} of 6 uploaded</span>
                        </div>

                        <div class="grid grid-cols-3 gap-4 p-5">

                            <!-- 1. Profile Picture -->
                            <div class="group relative rounded-xl border-2 border-brand-blue/40 bg-muted/30 overflow-hidden cursor-pointer transition-all duration-200 hover:shadow-md hover:bg-muted/50">
                                <div class="aspect-video flex flex-col items-center justify-center bg-slate-100 dark:bg-slate-800/60 overflow-hidden">
                                    <Image v-if="profile.profile_picture_url" :src="profile.profile_picture_url" alt="Profile Picture" class="w-full h-full" image-class="w-full h-full object-cover" preview />
                                    <template v-else>
                                        <i class="pi pi-user text-3xl text-brand-blue opacity-60 group-hover:opacity-90 transition-opacity" />
                                        <span class="text-xs text-muted-foreground opacity-60">No preview</span>
                                    </template>
                                </div>
                                <div class="px-3 py-2 border-t border-border/50">
                                    <p class="text-xs font-semibold text-foreground truncate">Profile Picture</p>
                                    <p class="text-xs text-muted-foreground mt-0.5 flex items-center gap-1">
                                        <i :class="['pi', profile.profile_picture_url ? 'pi-check-circle text-brand-green' : 'pi-exclamation-circle text-yellow-500']" style="font-size: 0.65rem;" />
                                        {{ profile.profile_picture_url ? 'Uploaded' : 'Missing' }}
                                    </p>
                                </div>
                            </div>

                            <!-- 2. Driver License -->
                            <div class="group relative rounded-xl border-2 border-brand-green/40 bg-muted/30 overflow-hidden cursor-pointer transition-all duration-200 hover:shadow-md hover:bg-muted/50">
                                <div class="aspect-video flex flex-col items-center justify-center bg-slate-100 dark:bg-slate-800/60 overflow-hidden">
                                    <Image v-if="profile.driver_license_url" :src="profile.driver_license_url" alt="Driver License" class="w-full h-full" image-class="w-full h-full object-cover" preview />
                                    <template v-else>
                                        <i class="pi pi-id-card text-3xl text-brand-green opacity-60 group-hover:opacity-90 transition-opacity" />
                                        <span class="text-xs text-muted-foreground opacity-60">No preview</span>
                                    </template>
                                </div>
                                <div class="px-3 py-2 border-t border-border/50">
                                    <p class="text-xs font-semibold text-foreground truncate">Driver License</p>
                                    <p class="text-xs text-muted-foreground mt-0.5 flex items-center gap-1">
                                        <i :class="['pi', profile.driver_license_url ? 'pi-check-circle text-brand-green' : 'pi-exclamation-circle text-yellow-500']" style="font-size: 0.65rem;" />
                                        {{ profile.driver_license_url ? 'Uploaded' : 'Missing' }}
                                    </p>
                                </div>
                            </div>

                            <!-- 3. License Plate -->
                            <div class="group relative rounded-xl border-2 border-brand-blue/40 bg-muted/30 overflow-hidden cursor-pointer transition-all duration-200 hover:shadow-md hover:bg-muted/50">
                                <div class="aspect-video flex flex-col items-center justify-center bg-slate-100 dark:bg-slate-800/60 overflow-hidden">
                                    <Image v-if="profile.license_plate_url" :src="profile.license_plate_url" alt="License Plate" class="w-full h-full" image-class="w-full h-full object-cover" preview />
                                    <template v-else>
                                        <i class="pi pi-car text-3xl text-brand-blue opacity-60 group-hover:opacity-90 transition-opacity" />
                                        <span class="text-xs text-muted-foreground opacity-60">No preview</span>
                                    </template>
                                </div>
                                <div class="px-3 py-2 border-t border-border/50">
                                    <p class="text-xs font-semibold text-foreground truncate">License Plate</p>
                                    <p class="text-xs text-muted-foreground mt-0.5 flex items-center gap-1">
                                        <i :class="['pi', profile.license_plate_url ? 'pi-check-circle text-brand-green' : 'pi-exclamation-circle text-yellow-500']" style="font-size: 0.65rem;" />
                                        {{ profile.license_plate_url ? 'Uploaded' : 'Missing' }}
                                    </p>
                                </div>
                            </div>

                            <!-- 4. Vehicle Photo -->
                            <div class="group relative rounded-xl border-2 border-brand-green/40 bg-muted/30 overflow-hidden cursor-pointer transition-all duration-200 hover:shadow-md hover:bg-muted/50">
                                <div class="aspect-video flex flex-col items-center justify-center bg-slate-100 dark:bg-slate-800/60 overflow-hidden">
                                    <Image v-if="profile.vehicle_photo_url" :src="profile.vehicle_photo_url" alt="Vehicle Photo" class="w-full h-full" image-class="w-full h-full object-cover" preview />
                                    <template v-else>
                                        <i class="pi pi-camera text-3xl text-brand-green opacity-60 group-hover:opacity-90 transition-opacity" />
                                        <span class="text-xs text-muted-foreground opacity-60">No preview</span>
                                    </template>
                                </div>
                                <div class="px-3 py-2 border-t border-border/50">
                                    <p class="text-xs font-semibold text-foreground truncate">Vehicle Photo</p>
                                    <p class="text-xs text-muted-foreground mt-0.5 flex items-center gap-1">
                                        <i :class="['pi', profile.vehicle_photo_url ? 'pi-check-circle text-brand-green' : 'pi-exclamation-circle text-yellow-500']" style="font-size: 0.65rem;" />
                                        {{ profile.vehicle_photo_url ? 'Uploaded' : 'Missing' }}
                                    </p>
                                </div>
                            </div>

                            <!-- 5. LTFRB Franchise -->
                            <div class="group relative rounded-xl border-2 border-brand-red/40 bg-muted/30 overflow-hidden cursor-pointer transition-all duration-200 hover:shadow-md hover:bg-muted/50">
                                <div class="aspect-video flex flex-col items-center justify-center bg-slate-100 dark:bg-slate-800/60 overflow-hidden">
                                    <Image v-if="profile.ltfrb_franchise_url" :src="profile.ltfrb_franchise_url" alt="LTFRB Franchise" class="w-full h-full" image-class="w-full h-full object-cover" preview />
                                    <template v-else>
                                        <i class="pi pi-file text-3xl text-brand-red opacity-60 group-hover:opacity-90 transition-opacity" />
                                        <span class="text-xs text-muted-foreground opacity-60">No preview</span>
                                    </template>
                                </div>
                                <div class="px-3 py-2 border-t border-border/50">
                                    <p class="text-xs font-semibold text-foreground truncate">LTFRB Franchise</p>
                                    <p class="text-xs text-muted-foreground mt-0.5 flex items-center gap-1">
                                        <i :class="['pi', profile.ltfrb_franchise_url ? 'pi-check-circle text-brand-green' : 'pi-exclamation-circle text-yellow-500']" style="font-size: 0.65rem;" />
                                        {{ profile.ltfrb_franchise_url ? 'Uploaded' : 'Missing' }}
                                    </p>
                                </div>
                            </div>

                            <!-- 6. OR/CR -->
                            <div class="group relative rounded-xl border-2 border-brand-red/40 bg-muted/30 overflow-hidden cursor-pointer transition-all duration-200 hover:shadow-md hover:bg-muted/50">
                                <div class="aspect-video flex flex-col items-center justify-center bg-slate-100 dark:bg-slate-800/60 overflow-hidden">
                                    <Image v-if="profile.orcr_url" :src="profile.orcr_url" alt="OR/CR" class="w-full h-full" image-class="w-full h-full object-cover" preview />
                                    <template v-else>
                                        <i class="pi pi-file-pdf text-3xl text-brand-red opacity-60 group-hover:opacity-90 transition-opacity" />
                                        <span class="text-xs text-muted-foreground opacity-60">No preview</span>
                                    </template>
                                </div>
                                <div class="px-3 py-2 border-t border-border/50">
                                    <p class="text-xs font-semibold text-foreground truncate">OR / CR</p>
                                    <p class="text-xs text-muted-foreground mt-0.5 flex items-center gap-1">
                                        <i :class="['pi', profile.orcr_url ? 'pi-check-circle text-brand-green' : 'pi-exclamation-circle text-yellow-500']" style="font-size: 0.65rem;" />
                                        {{ profile.orcr_url ? 'Uploaded' : 'Missing' }}
                                    </p>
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
    import { Badge, Button, Image } from 'primevue';
    import { computed } from 'vue';
    import { router } from '@inertiajs/vue3';
    import { useDateFormatter } from '@/composables/useDateFormatter.js';
    import { useStatusFormatter } from '@/composables/useStatusFormatter.js';

    const { formatDateTime } = useDateFormatter();
    const { statusMap, severityMap } = useStatusFormatter();

    const props = defineProps({
        driverApplication: {
            type: Object,
            required: true,
        }
    });

    const app = computed(() => props.driverApplication);
    const user = computed(() => props.driverApplication.user);
    const profile = computed(() => props.driverApplication.driver_profile);

    const uploadedCount = computed(() => {
        if (!profile.value) return 0;
        const keys = [
            'profile_picture_url',
            'driver_license_url',
            'license_plate_url',
            'vehicle_photo_url',
            'ltfrb_franchise_url',
            'orcr_url'
        ];
        return keys.filter(key => !!profile.value[key]).length;
    });

    const formatDate = (dateString) => {
        if (!dateString) return 'N/A';
        return new Intl.DateTimeFormat('en-US', {
            month: 'long',
            day: 'numeric',
            year: 'numeric',
        }).format(new Date(dateString));
    };

    const goBack = () => {
        router.visit(route('admin.driver.registration.index'));
    };

    const updateStatus = (newStatus) => {
        router.patch(route('admin.driver.registration.update-status', { uid: app.value.uid }), {
            status: newStatus,
        }, {
            preserveScroll: true,
        });
    };
</script>