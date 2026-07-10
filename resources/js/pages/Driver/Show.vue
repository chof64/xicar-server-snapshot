<template>
    <AuthenticatedLayout>
        <div class="flex flex-col gap-6">
            <div class="flex flex-row items-center gap-3">
                <Button
                    icon="pi pi-arrow-left"
                    severity="secondary"
                    size="small"
                    rounded
                    @click="goBack"
                />
                <div class="flex flex-col">
                    <p class="text-sm text-muted-foreground">
                        Driver Management / Registrations
                    </p>
                    <h1 class="text-xl font-bold text-foreground">
                        Driver Details
                    </h1>
                </div>
                <div class="mb-1 ml-2 flex flex-row gap-1 self-end">
                    <div class="h-1 w-4 rounded-full bg-brand-blue" />
                    <div class="h-1 w-4 rounded-full bg-brand-green" />
                    <div class="h-1 w-4 rounded-full bg-brand-red" />
                </div>
                <div class="flex-1" />
                <div class="flex flex-row items-center gap-2">
                    <Button
                        label="Edit Details"
                        icon="pi pi-pencil"
                        severity="secondary"
                        size="small"
                        outlined
                        @click="openEditDialog"
                    />
                    <Button
                        v-slot:default
                        v-if="app.status === 'approved'"
                        label="Suspend"
                        icon="pi pi-ban"
                        severity="danger"
                        size="small"
                        outlined
                        :disabled="user.status === 'suspended'"
                        @click="openSuspendDialog"
                    />
                    <Button
                        v-if="user.status === 'suspended'"
                        label="Enable"
                        icon="pi pi-user-plus"
                        severity="success"
                        size="small"
                        outlined
                        @click="unsuspend"
                    />
                    <span class="ml-2 text-sm text-muted-foreground"
                        >Application Status:</span
                    >
                    <Badge
                        :severity="severityMap[app.status]"
                        class="px-3 py-1 text-sm font-semibold"
                        >{{ statusMap[app.status] }}</Badge
                    >
                </div>
            </div>

            <!-- Active Appeal Banner -->
            <div
                v-if="app.appeal"
                class="flex flex-col gap-3 rounded-xl border border-yellow-500/30 bg-yellow-500/10 p-4 text-yellow-600 dark:text-yellow-400"
            >
                <div class="flex items-center gap-3">
                    <i class="pi pi-exclamation-triangle text-xl" />
                    <div class="flex-1">
                        <p class="text-sm font-semibold">
                            Active Suspension Appeal
                        </p>
                        <p
                            class="mt-0.5 flex items-center gap-1 text-xs text-muted-foreground"
                        >
                            Submitted at:
                            {{ formatDateTime(app.appeal.submitted_at) }}
                        </p>
                    </div>
                    <div class="flex items-center gap-2">
                        <Button
                            label="Approve Appeal"
                            icon="pi pi-check"
                            severity="success"
                            size="small"
                            @click="resolveAppeal('approve')"
                        />
                        <Button
                            label="Reject Appeal"
                            icon="pi pi-times"
                            severity="danger"
                            size="small"
                            outlined
                            @click="resolveAppeal('reject')"
                        />
                    </div>
                </div>
                <div
                    class="rounded-lg border border-border/30 bg-background/50 p-3 text-sm text-foreground"
                >
                    {{ app.appeal.message }}
                </div>
            </div>

            <!-- Suspension Detail Card -->
            <div
                v-if="user.status === 'suspended'"
                class="flex flex-col gap-4 rounded-xl border border-red-500/30 bg-red-500/5 p-5"
            >
                <div class="flex items-start justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <div
                            class="flex size-10 shrink-0 items-center justify-center rounded-full bg-red-500/15"
                        >
                            <i class="pi pi-ban text-lg text-red-500" />
                        </div>
                        <div>
                            <p class="font-semibold text-red-600 dark:text-red-400">
                                Account Currently Suspended
                            </p>
                            <p class="mt-0.5 text-xs text-muted-foreground">
                                This driver cannot go online or accept rides until the suspension expires.
                            </p>
                        </div>
                    </div>
                    <!-- <Button
                        label="Enable Account"
                        icon="pi pi-user-plus"
                        severity="success"
                        size="small"
                        outlined
                        @click="unsuspend"
                    /> -->
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div class="rounded-lg border border-border/40 bg-card p-3">
                        <p class="mb-1 text-[10px] font-semibold uppercase tracking-wide text-muted-foreground">
                            Suspended Until
                        </p>
                        <p class="text-sm font-semibold text-red-500">
                            {{ app.driver_profile?.suspended_until
                                ? formatDateTime(app.driver_profile.suspended_until)
                                : '—' }}
                        </p>
                    </div>
                    <div class="rounded-lg border border-border/40 bg-card p-3">
                        <p class="mb-1 text-[10px] font-semibold uppercase tracking-wide text-muted-foreground">
                            Reason
                        </p>
                        <p class="text-sm text-foreground">
                            {{ app.driver_profile?.suspension_reason || '—' }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-3 gap-5">
                <!-- LEFT COLUMN -->
                <div class="col-span-1 flex flex-col gap-5">
                    <!-- Profile Card -->
                    <div
                        class="relative overflow-hidden rounded-2xl border border-border bg-card shadow-sm"
                    >
                        <div
                            class="h-1 w-full bg-linear-to-r from-brand-blue via-brand-green to-brand-red"
                        />
                        <div class="flex flex-col items-center gap-3 p-6 pt-5">
                            <div class="relative">
                                <div
                                    class="flex size-24 items-center justify-center overflow-hidden rounded-full border-2 border-brand-green/40 bg-slate-700"
                                >
                                    <Image
                                        v-if="profile.profile_picture_url"
                                        :src="profile.profile_picture_url"
                                        alt="Profile Picture"
                                        image-class="size-24 object-cover"
                                        preview
                                        loading="lazy"
                                    />
                                    <i
                                        v-else
                                        class="pi pi-user text-4xl text-muted-foreground"
                                    />
                                </div>
                                <div
                                    class="absolute -right-1 -bottom-1 flex size-6 items-center justify-center rounded-full bg-brand-green"
                                >
                                    <i
                                        class="pi pi-check text-white"
                                        style="font-size: 0.6rem"
                                    />
                                </div>
                            </div>
                            <div class="text-center">
                                <p class="text-lg font-bold text-foreground">
                                    {{ user.first_name }} {{ user.last_name }}
                                </p>
                                <p class="text-sm text-muted-foreground">
                                    {{ user.phone_number }}
                                </p>
                            </div>
                            <div class="flex flex-row gap-2">
                                <span
                                    class="rounded-full border border-brand-blue/30 bg-brand-blue/15 px-3 py-0.5 text-xs font-semibold text-brand-blue capitalize"
                                    >{{ user.role }}</span
                                >
                                <span
                                    class="rounded-full border border-brand-green/30 bg-brand-green/15 px-3 py-0.5 text-xs font-semibold text-brand-green capitalize"
                                    >{{ user.status }}</span
                                >
                            </div>
                        </div>
                    </div>

                    <!-- User Data Card -->
                    <div
                        class="overflow-hidden rounded-2xl border border-border bg-card shadow-sm"
                    >
                        <div
                            class="flex flex-row items-center gap-2 border-b border-border px-5 pt-5 pb-3"
                        >
                            <i class="pi pi-user text-brand-blue" />
                            <p class="text-sm font-semibold text-foreground">
                                User Information
                            </p>
                        </div>
                        <div
                            class="flex flex-col gap-0 divide-y divide-border px-1"
                        >
                            <div
                                class="flex flex-row items-start justify-between gap-4 px-4 py-3"
                            >
                                <span
                                    class="w-36 shrink-0 text-xs whitespace-nowrap text-muted-foreground"
                                    >User ID</span
                                >
                                <span
                                    class="truncate text-right font-mono text-sm font-medium text-foreground"
                                    >{{ user.user_id }}</span
                                >
                            </div>
                            <div
                                class="flex flex-row items-start justify-between gap-4 px-4 py-3"
                            >
                                <span
                                    class="w-36 shrink-0 text-xs whitespace-nowrap text-muted-foreground"
                                    >First Name</span
                                >
                                <span
                                    class="text-right text-sm font-medium text-foreground"
                                    >{{ user.first_name }}</span
                                >
                            </div>
                            <div
                                class="flex flex-row items-start justify-between gap-4 px-4 py-3"
                            >
                                <span
                                    class="w-36 shrink-0 text-xs whitespace-nowrap text-muted-foreground"
                                    >Middle Name</span
                                >
                                <span
                                    class="text-right text-sm font-medium text-foreground"
                                    >{{ user.middle_name }}</span
                                >
                            </div>
                            <div
                                class="flex flex-row items-start justify-between gap-4 px-4 py-3"
                            >
                                <span
                                    class="w-36 shrink-0 text-xs whitespace-nowrap text-muted-foreground"
                                    >Last Name</span
                                >
                                <span
                                    class="text-right text-sm font-medium text-foreground"
                                    >{{ user.last_name }}</span
                                >
                            </div>
                            <div
                                class="flex flex-row items-start justify-between gap-4 px-4 py-3"
                            >
                                <span
                                    class="w-36 shrink-0 text-xs whitespace-nowrap text-muted-foreground"
                                    >Phone Number</span
                                >
                                <span
                                    class="text-right text-sm font-medium text-foreground"
                                    >{{ user.phone_number }}</span
                                >
                            </div>
                            <div
                                class="flex flex-row items-start justify-between gap-4 px-4 py-3"
                            >
                                <span
                                    class="w-36 shrink-0 text-xs whitespace-nowrap text-muted-foreground"
                                    >Role</span
                                >
                                <span
                                    class="text-right text-sm font-medium text-foreground capitalize"
                                    >{{ user.role }}</span
                                >
                            </div>
                            <div
                                class="flex flex-row items-start justify-between gap-4 px-4 py-3"
                            >
                                <span
                                    class="w-36 shrink-0 text-xs whitespace-nowrap text-muted-foreground"
                                    >Account Status</span
                                >
                                <span
                                    class="text-right text-sm font-semibold text-brand-green capitalize"
                                    >{{ user.status }}</span
                                >
                            </div>
                            <div
                                class="flex flex-row items-start justify-between gap-4 px-4 py-3"
                            >
                                <span
                                    class="w-36 shrink-0 text-xs whitespace-nowrap text-muted-foreground"
                                    >Registered On</span
                                >
                                <span
                                    class="text-right text-sm font-medium text-foreground"
                                    >{{ formatDate(user.registered_at) }}</span
                                >
                            </div>
                        </div>
                    </div>

                    <!-- Application Status Card -->
                    <div
                        class="overflow-hidden rounded-2xl border border-border bg-card shadow-sm"
                    >
                        <div
                            class="flex flex-row items-center gap-2 border-b border-border px-5 pt-5 pb-3"
                        >
                            <i class="pi pi-file-check text-brand-green" />
                            <p class="text-sm font-semibold text-foreground">
                                Application Status
                            </p>
                        </div>
                        <div class="flex flex-col gap-4 p-5">
                            <div class="flex flex-col gap-3">
                                <!-- Step: Submitted (done) -->
                                <div class="flex flex-row items-start gap-3">
                                    <div
                                        class="mt-0.5 flex size-5 flex-shrink-0 items-center justify-center rounded-full border-2 border-brand-green bg-brand-green"
                                    >
                                        <i
                                            class="pi pi-check text-white"
                                            style="font-size: 0.55rem"
                                        />
                                    </div>
                                    <div class="flex flex-col gap-0.5">
                                        <p
                                            class="text-xs font-semibold text-brand-green"
                                        >
                                            Submitted
                                        </p>
                                        <p
                                            class="text-xs text-muted-foreground"
                                        >
                                            Application submitted by driver
                                        </p>
                                    </div>
                                </div>
                                <!-- Step: Under Review (active if pending) -->
                                <div class="flex flex-row items-start gap-3">
                                    <div
                                        :class="[
                                            'mt-0.5 flex size-5 flex-shrink-0 items-center justify-center rounded-full border-2',
                                            app.status === 'pending'
                                                ? 'border-brand-blue bg-brand-blue/20'
                                                : 'border-brand-green bg-brand-green',
                                        ]"
                                    >
                                        <div
                                            v-if="app.status === 'pending'"
                                            class="size-2 rounded-full bg-brand-blue"
                                        />
                                        <i
                                            v-else
                                            class="pi pi-check text-white"
                                            style="font-size: 0.55rem"
                                        />
                                    </div>
                                    <div class="flex flex-col gap-0.5">
                                        <p
                                            :class="[
                                                'text-xs font-semibold',
                                                app.status === 'pending'
                                                    ? 'text-brand-blue'
                                                    : 'text-brand-green',
                                            ]"
                                        >
                                            Under Review
                                        </p>
                                        <p
                                            class="text-xs text-muted-foreground"
                                        >
                                            Being reviewed by admin
                                        </p>
                                    </div>
                                </div>
                                <!-- Step: Decision -->
                                <div class="flex flex-row items-start gap-3">
                                    <div
                                        :class="[
                                            'mt-0.5 flex size-5 flex-shrink-0 items-center justify-center rounded-full border-2',
                                            app.status === 'approved'
                                                ? 'border-brand-green bg-brand-green'
                                                : app.status === 'rejected'
                                                  ? 'border-red-500 bg-red-500'
                                                  : 'border-border bg-muted/40',
                                        ]"
                                    >
                                        <i
                                            v-if="app.status === 'approved'"
                                            class="pi pi-check text-white"
                                            style="font-size: 0.55rem"
                                        />
                                        <i
                                            v-else-if="
                                                app.status === 'rejected'
                                            "
                                            class="pi pi-times text-white"
                                            style="font-size: 0.55rem"
                                        />
                                    </div>
                                    <div class="flex flex-col gap-0.5">
                                        <p
                                            :class="[
                                                'text-xs font-semibold',
                                                app.status === 'approved'
                                                    ? 'text-brand-green'
                                                    : app.status === 'rejected'
                                                      ? 'text-red-500'
                                                      : 'text-muted-foreground',
                                            ]"
                                        >
                                            {{
                                                app.status === 'approved'
                                                    ? 'Approved'
                                                    : app.status === 'rejected'
                                                      ? 'Rejected'
                                                      : 'Approved / Rejected'
                                            }}
                                        </p>
                                        <p
                                            class="text-xs text-muted-foreground"
                                        >
                                            {{
                                                app.status === 'approved' ||
                                                app.status === 'rejected'
                                                    ? 'Decision has been made'
                                                    : 'Final decision pending'
                                            }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div
                                class="flex flex-col gap-1 rounded-xl border border-border bg-muted/40 p-4"
                            >
                                <p
                                    class="text-xs font-medium text-muted-foreground"
                                >
                                    Current Status
                                </p>
                                <Badge :severity="severityMap[app.status]">{{
                                    statusMap[app.status]
                                }}</Badge>
                                <p class="mt-1 text-xs text-muted-foreground">
                                    Submitted at:
                                    {{ formatDateTime(app.submitted_at) }}
                                </p>
                            </div>

                            <div
                                v-if="
                                    app.status === 'pending' ||
                                    app.status === 're-approval'
                                "
                                class="flex flex-col gap-2 pt-1"
                            >
                                <Button
                                    label="Approve"
                                    icon="pi pi-check"
                                    severity="success"
                                    size="small"
                                    fluid
                                    class="transition-all duration-300 hover:shadow-[0_0_12px_rgba(34,197,94,0.5)]"
                                    @click="updateStatus('approved')"
                                />
                                <Button
                                    label="Reject"
                                    icon="pi pi-times"
                                    severity="danger"
                                    size="small"
                                    fluid
                                    outlined
                                    @click="openRejectDialog"
                                />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- RIGHT COLUMN -->
                <div class="col-span-2 flex flex-col gap-5">
                    <!-- Driver Profile Card -->
                    <div
                        class="overflow-hidden rounded-2xl border border-border bg-card shadow-sm"
                    >
                        <div
                            class="h-1 w-full bg-linear-to-r from-brand-green to-brand-blue"
                        />
                        <div
                            class="flex flex-row items-center gap-2 border-b border-border px-6 pt-5 pb-3"
                        >
                            <i class="pi pi-id-card text-brand-green" />
                            <p class="font-semibold text-foreground">
                                Driver Profile
                            </p>
                        </div>

                        <div class="grid grid-cols-2 gap-0">
                            <div
                                class="col-span-2 border-b border-border bg-muted/20 px-5 pt-4 pb-2"
                            >
                                <p
                                    class="text-xs font-semibold tracking-wider text-muted-foreground uppercase"
                                >
                                    License and Identity
                                </p>
                            </div>
                            <div
                                class="flex flex-row items-start justify-between gap-4 border-b border-border/50 px-5 py-3"
                            >
                                <span
                                    class="w-44 shrink-0 text-xs whitespace-nowrap text-muted-foreground"
                                    >Submitted Date</span
                                >
                                <span
                                    class="text-right text-sm font-medium text-foreground"
                                    >{{ formatDateTime(app.submitted_at) }}</span
                                >
                            </div>
                            <div
                                v-if="app.approved_at"
                                class="flex flex-row items-start justify-between gap-4 border-b border-border/50 px-5 py-3"
                            >
                                <span
                                    class="w-44 shrink-0 text-xs whitespace-nowrap text-muted-foreground"
                                    >Approved Date</span
                                >
                                <span
                                    class="text-right text-sm font-medium text-foreground"
                                    >{{ formatDateTime(app.approved_at) }}</span
                                >
                            </div>
                            <div
                                class="flex flex-row items-start justify-between gap-4 border-b border-border/50 px-5 py-3"
                            >
                                <span
                                    class="w-44 shrink-0 text-xs whitespace-nowrap text-muted-foreground"
                                    >Driver License Number</span
                                >
                                <span
                                    class="text-right font-mono text-sm font-medium text-foreground"
                                    >{{ profile.driver_license_number }}</span
                                >
                            </div>
                            <div
                                class="flex flex-row items-start justify-between gap-4 border-b border-border/50 px-5 py-3"
                            >
                                <span
                                    class="w-44 shrink-0 text-xs whitespace-nowrap text-muted-foreground"
                                    >LTFRB Case Number</span
                                >
                                <span
                                    class="text-right font-mono text-sm font-medium text-foreground"
                                    >{{ profile.ltfrb_case_number }}</span
                                >
                            </div>

                            <div
                                class="col-span-2 border-b border-border bg-muted/20 px-5 pt-4 pb-2"
                            >
                                <p
                                    class="text-xs font-semibold tracking-wider text-muted-foreground uppercase"
                                >
                                    Address
                                </p>
                            </div>
                            <div
                                class="col-span-2 flex flex-row items-start justify-between gap-4 border-b border-border/50 px-5 py-3"
                            >
                                <span
                                    class="w-44 shrink-0 text-xs whitespace-nowrap text-muted-foreground"
                                    >Home Address</span
                                >
                                <span
                                    class="text-right text-sm font-medium text-foreground"
                                    >{{ profile.home_address }}</span
                                >
                            </div>
                            <div
                                class="flex flex-row items-start justify-between gap-4 border-b border-border/50 px-5 py-3"
                            >
                                <span
                                    class="w-44 shrink-0 text-xs whitespace-nowrap text-muted-foreground"
                                    >City</span
                                >
                                <span
                                    class="text-right text-sm font-medium text-foreground"
                                    >{{ profile.city }}</span
                                >
                            </div>
                            <div
                                class="flex flex-row items-start justify-between gap-4 border-b border-border/50 px-5 py-3"
                            >
                                <span
                                    class="w-44 shrink-0 text-xs whitespace-nowrap text-muted-foreground"
                                    >Province</span
                                >
                                <span
                                    class="text-right text-sm font-medium text-foreground"
                                    >{{ profile.province }}</span
                                >
                            </div>
                            <div
                                class="flex flex-row items-start justify-between gap-4 border-b border-border/50 px-5 py-3"
                            >
                                <span
                                    class="w-44 shrink-0 text-xs whitespace-nowrap text-muted-foreground"
                                    >ZIP Code</span
                                >
                                <span
                                    class="text-right font-mono text-sm font-medium text-foreground"
                                    >{{ profile.zip_code }}</span
                                >
                            </div>

                            <div
                                class="col-span-2 border-b border-border bg-muted/20 px-5 pt-4 pb-2"
                            >
                                <p
                                    class="text-xs font-semibold tracking-wider text-muted-foreground uppercase"
                                >
                                    Vehicle Information
                                </p>
                            </div>
                            <div
                                class="flex flex-row items-start justify-between gap-4 border-b border-border/50 px-5 py-3"
                            >
                                <span
                                    class="w-44 shrink-0 text-xs whitespace-nowrap text-muted-foreground"
                                    >Vehicle Type</span
                                >
                                <span
                                    class="text-right text-sm font-medium text-foreground capitalize"
                                    >{{ profile.vehicle_type }}</span
                                >
                            </div>
                            <div
                                class="flex flex-row items-start justify-between gap-4 border-b border-border/50 px-5 py-3"
                            >
                                <span
                                    class="w-44 shrink-0 text-xs whitespace-nowrap text-muted-foreground"
                                    >License Plate Number</span
                                >
                                <span
                                    class="text-right font-mono text-sm font-medium text-foreground"
                                    >{{ profile.license_plate_number }}</span
                                >
                            </div>
                            <div
                                class="flex flex-row items-start justify-between gap-4 border-b border-border/50 px-5 py-3"
                            >
                                <span
                                    class="w-44 shrink-0 text-xs whitespace-nowrap text-muted-foreground"
                                    >Vehicle Color</span
                                >
                                <span
                                    class="text-right text-sm font-medium text-foreground capitalize"
                                    >{{ profile.vehicle_color }}</span
                                >
                            </div>
                            <div
                                class="flex flex-row items-start justify-between gap-4 border-b border-border/50 px-5 py-3"
                            >
                                <span
                                    class="w-44 shrink-0 text-xs whitespace-nowrap text-muted-foreground"
                                    >Body Number</span
                                >
                                <span
                                    class="text-right font-mono text-sm font-medium text-foreground"
                                    >{{ profile.body_number }}</span
                                >
                            </div>
                            <div
                                class="col-span-2 flex flex-row items-start justify-between gap-4 border-b border-border/50 px-5 py-3"
                            >
                                <span
                                    class="w-44 shrink-0 text-xs whitespace-nowrap text-muted-foreground"
                                    >Vehicle Registration Date</span
                                >
                                <span
                                    class="text-right text-sm font-medium text-foreground"
                                    >{{
                                        formatDate(
                                            profile.vehicle_registration_date,
                                        )
                                    }}</span
                                >
                            </div>

                            <div
                                class="col-span-2 border-b border-border bg-muted/20 px-5 pt-4 pb-2"
                            >
                                <p
                                    class="text-xs font-semibold tracking-wider text-muted-foreground uppercase"
                                >
                                    Performance
                                </p>
                            </div>
                            <div
                                class="col-span-2 flex flex-row items-start justify-between gap-4 px-5 py-3"
                            >
                                <span
                                    class="w-44 shrink-0 text-xs whitespace-nowrap text-muted-foreground"
                                    >Driver Rating</span
                                >
                                <div class="flex flex-row items-center gap-1">
                                    <i
                                        class="pi pi-star-fill text-xs text-yellow-400"
                                    />
                                    <span
                                        class="text-sm font-semibold text-foreground"
                                        >{{
                                            profile.rating !== null &&
                                            profile.rating !== undefined
                                                ? Number(
                                                      profile.rating,
                                                  ).toFixed(2)
                                                : 'N/A'
                                        }}</span
                                    >
                                    <span class="text-xs text-muted-foreground"
                                        >/ 5.00</span
                                    >
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Documents / Attachments Grid -->
                    <div
                        class="overflow-hidden rounded-2xl border border-border bg-card shadow-sm"
                    >
                        <div
                            class="h-1 w-full bg-linear-to-r from-brand-red to-brand-blue"
                        />
                        <div
                            class="flex flex-row items-center gap-2 border-b border-border px-6 pt-5 pb-3"
                        >
                            <i class="pi pi-images text-brand-red" />
                            <p class="font-semibold text-foreground">
                                Supporting Documents
                            </p>
                            <span class="ml-auto text-xs text-muted-foreground"
                                >{{ uploadedCount }} of 6 uploaded</span
                            >
                        </div>

                        <div class="grid grid-cols-3 gap-4 p-5">
                            <!-- 1. Profile Picture -->
                            <div
                                class="group relative cursor-pointer overflow-hidden rounded-xl border-2 border-brand-blue/40 bg-muted/30 transition-all duration-200 hover:bg-muted/50 hover:shadow-md"
                            >
                                <div
                                    class="flex aspect-video flex-col items-center justify-center overflow-hidden bg-slate-100 dark:bg-slate-800/60"
                                >
                                    <Image
                                        v-if="profile.profile_picture_url"
                                        :src="profile.profile_picture_url"
                                        alt="Profile Picture"
                                        class="h-full w-full"
                                        image-class="w-full h-full object-cover"
                                        preview
                                        loading="lazy"
                                    />
                                    <template v-else>
                                        <i
                                            class="pi pi-image text-3xl text-muted-foreground opacity-60 transition-opacity group-hover:opacity-90"
                                        />
                                        <span
                                            class="text-xs text-muted-foreground opacity-60"
                                            >No preview</span
                                        >
                                    </template>
                                </div>
                                <div
                                    class="border-t border-border/50 px-3 py-2"
                                >
                                    <p
                                        class="truncate text-xs font-semibold text-foreground"
                                    >
                                        Profile Picture
                                    </p>
                                    <p
                                        class="mt-0.5 flex items-center gap-1 text-xs text-muted-foreground"
                                    >
                                        <i
                                            :class="[
                                                'pi',
                                                profile.profile_picture_url
                                                    ? 'pi-check-circle text-brand-green'
                                                    : 'pi-exclamation-circle text-yellow-500',
                                            ]"
                                            style="font-size: 0.65rem"
                                        />
                                        {{
                                            profile.profile_picture_url
                                                ? 'Uploaded'
                                                : 'Missing'
                                        }}
                                    </p>
                                </div>
                            </div>

                            <!-- 2. Driver License -->
                            <div
                                class="group relative cursor-pointer overflow-hidden rounded-xl border-2 border-brand-green/40 bg-muted/30 transition-all duration-200 hover:bg-muted/50 hover:shadow-md"
                            >
                                <div
                                    class="flex aspect-video flex-col items-center justify-center overflow-hidden bg-slate-100 dark:bg-slate-800/60"
                                >
                                    <Image
                                        v-if="profile.driver_license_url"
                                        :src="profile.driver_license_url"
                                        alt="Driver License"
                                        class="h-full w-full"
                                        image-class="w-full h-full object-cover"
                                        preview
                                        loading="lazy"
                                    />
                                    <template v-else>
                                        <i
                                            class="pi pi-image text-3xl text-muted-foreground opacity-60 transition-opacity group-hover:opacity-90"
                                        />
                                        <span
                                            class="text-xs text-muted-foreground opacity-60"
                                            >No preview</span
                                        >
                                    </template>
                                </div>
                                <div
                                    class="border-t border-border/50 px-3 py-2"
                                >
                                    <p
                                        class="truncate text-xs font-semibold text-foreground"
                                    >
                                        Driver License
                                    </p>
                                    <p
                                        class="mt-0.5 flex items-center gap-1 text-xs text-muted-foreground"
                                    >
                                        <i
                                            :class="[
                                                'pi',
                                                profile.driver_license_url
                                                    ? 'pi-check-circle text-brand-green'
                                                    : 'pi-exclamation-circle text-yellow-500',
                                            ]"
                                            style="font-size: 0.65rem"
                                        />
                                        {{
                                            profile.driver_license_url
                                                ? 'Uploaded'
                                                : 'Missing'
                                        }}
                                    </p>
                                </div>
                            </div>

                            <!-- 3. License Plate -->
                            <div
                                class="group relative cursor-pointer overflow-hidden rounded-xl border-2 border-brand-blue/40 bg-muted/30 transition-all duration-200 hover:bg-muted/50 hover:shadow-md"
                            >
                                <div
                                    class="flex aspect-video flex-col items-center justify-center overflow-hidden bg-slate-100 dark:bg-slate-800/60"
                                >
                                    <Image
                                        v-if="profile.license_plate_url"
                                        :src="profile.license_plate_url"
                                        alt="License Plate"
                                        class="h-full w-full"
                                        image-class="w-full h-full object-cover"
                                        preview
                                        loading="lazy"
                                    />
                                    <template v-else>
                                        <i
                                            class="pi pi-image text-3xl text-muted-foreground opacity-60 transition-opacity group-hover:opacity-90"
                                        />
                                        <span
                                            class="text-xs text-muted-foreground opacity-60"
                                            >No preview</span
                                        >
                                    </template>
                                </div>
                                <div
                                    class="border-t border-border/50 px-3 py-2"
                                >
                                    <p
                                        class="truncate text-xs font-semibold text-foreground"
                                    >
                                        License Plate
                                    </p>
                                    <p
                                        class="mt-0.5 flex items-center gap-1 text-xs text-muted-foreground"
                                    >
                                        <i
                                            :class="[
                                                'pi',
                                                profile.license_plate_url
                                                    ? 'pi-check-circle text-brand-green'
                                                    : 'pi-exclamation-circle text-yellow-500',
                                            ]"
                                            style="font-size: 0.65rem"
                                        />
                                        {{
                                            profile.license_plate_url
                                                ? 'Uploaded'
                                                : 'Missing'
                                        }}
                                    </p>
                                </div>
                            </div>

                            <!-- 4. Vehicle Photo -->
                            <div
                                class="group relative cursor-pointer overflow-hidden rounded-xl border-2 border-brand-green/40 bg-muted/30 transition-all duration-200 hover:bg-muted/50 hover:shadow-md"
                            >
                                <div
                                    class="flex aspect-video flex-col items-center justify-center overflow-hidden bg-slate-100 dark:bg-slate-800/60"
                                >
                                    <Image
                                        v-if="profile.vehicle_photo_url"
                                        :src="profile.vehicle_photo_url"
                                        alt="Vehicle Photo"
                                        class="h-full w-full"
                                        image-class="w-full h-full object-cover"
                                        preview
                                        loading="lazy"
                                    />
                                    <template v-else>
                                        <i
                                            class="pi pi-image text-3xl text-muted-foreground opacity-60 transition-opacity group-hover:opacity-90"
                                        />
                                        <span
                                            class="text-xs text-muted-foreground opacity-60"
                                            >No preview</span
                                        >
                                    </template>
                                </div>
                                <div
                                    class="border-t border-border/50 px-3 py-2"
                                >
                                    <p
                                        class="truncate text-xs font-semibold text-foreground"
                                    >
                                        Vehicle Photo
                                    </p>
                                    <p
                                        class="mt-0.5 flex items-center gap-1 text-xs text-muted-foreground"
                                    >
                                        <i
                                            :class="[
                                                'pi',
                                                profile.vehicle_photo_url
                                                    ? 'pi-check-circle text-brand-green'
                                                    : 'pi-exclamation-circle text-yellow-500',
                                            ]"
                                            style="font-size: 0.65rem"
                                        />
                                        {{
                                            profile.vehicle_photo_url
                                                ? 'Uploaded'
                                                : 'Missing'
                                        }}
                                    </p>
                                </div>
                            </div>

                            <!-- 5. LTFRB Franchise -->
                            <div
                                class="group relative cursor-pointer overflow-hidden rounded-xl border-2 border-brand-red/40 bg-muted/30 transition-all duration-200 hover:bg-muted/50 hover:shadow-md"
                            >
                                <div
                                    class="flex aspect-video flex-col items-center justify-center overflow-hidden bg-slate-100 dark:bg-slate-800/60"
                                >
                                    <Image
                                        v-if="profile.ltfrb_franchise_url"
                                        :src="profile.ltfrb_franchise_url"
                                        alt="LTFRB Franchise"
                                        class="h-full w-full"
                                        image-class="w-full h-full object-cover"
                                        preview
                                        loading="lazy"
                                    />
                                    <template v-else>
                                        <i
                                            class="pi pi-image text-3xl text-muted-foreground opacity-60 transition-opacity group-hover:opacity-90"
                                        />
                                        <span
                                            class="text-xs text-muted-foreground opacity-60"
                                            >No preview</span
                                        >
                                    </template>
                                </div>
                                <div
                                    class="border-t border-border/50 px-3 py-2"
                                >
                                    <p
                                        class="truncate text-xs font-semibold text-foreground"
                                    >
                                        LTFRB Franchise
                                    </p>
                                    <p
                                        class="mt-0.5 flex items-center gap-1 text-xs text-muted-foreground"
                                    >
                                        <i
                                            :class="[
                                                'pi',
                                                profile.ltfrb_franchise_url
                                                    ? 'pi-check-circle text-brand-green'
                                                    : 'pi-exclamation-circle text-yellow-500',
                                            ]"
                                            style="font-size: 0.65rem"
                                        />
                                        {{
                                            profile.ltfrb_franchise_url
                                                ? 'Uploaded'
                                                : 'Missing'
                                        }}
                                    </p>
                                </div>
                            </div>

                            <!-- 6. OR/CR -->
                            <div
                                class="group relative cursor-pointer overflow-hidden rounded-xl border-2 border-brand-red/40 bg-muted/30 transition-all duration-200 hover:bg-muted/50 hover:shadow-md"
                            >
                                <div
                                    class="flex aspect-video flex-col items-center justify-center overflow-hidden bg-slate-100 dark:bg-slate-800/60"
                                >
                                    <Image
                                        v-if="profile.orcr_url"
                                        :src="profile.orcr_url"
                                        alt="OR/CR"
                                        class="h-full w-full"
                                        image-class="w-full h-full object-cover"
                                        preview
                                        loading="lazy"
                                    />
                                    <template v-else>
                                        <i
                                            class="pi pi-image text-3xl text-muted-foreground opacity-60 transition-opacity group-hover:opacity-90"
                                        />
                                        <span
                                            class="text-xs text-muted-foreground opacity-60"
                                            >No preview</span
                                        >
                                    </template>
                                </div>
                                <div
                                    class="border-t border-border/50 px-3 py-2"
                                >
                                    <p
                                        class="truncate text-xs font-semibold text-foreground"
                                    >
                                        OR / CR
                                    </p>
                                    <p
                                        class="mt-0.5 flex items-center gap-1 text-xs text-muted-foreground"
                                    >
                                        <i
                                            :class="[
                                                'pi',
                                                profile.orcr_url
                                                    ? 'pi-check-circle text-brand-green'
                                                    : 'pi-exclamation-circle text-yellow-500',
                                            ]"
                                            style="font-size: 0.65rem"
                                        />
                                        {{
                                            profile.orcr_url
                                                ? 'Uploadßed'
                                                : 'Missing'
                                        }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Suspension & Incident History Section -->
            <SuspensionIncidentHistory
                :suspensionHistory="app.suspension_history"
                :reports="app.reports"
                :ratings="app.ratings"
            />

        <EditDetailsDialog
            v-model:visible="showEditDialog"
            :user="user"
            :profile="profile"
            :uid="app.uid"
        />

        <SuspendDialog
            v-model:visible="showSuspendDialog"
            :uid="app.uid"
        />

        <!-- Reject Application Dialog -->
        <Dialog
            v-model:visible="showRejectDialog"
            header="Reject Registration"
            :modal="true"
            :closable="true"
            class="w-full max-w-md"
            contentClass="p-6"
        >
            <div class="flex flex-col gap-4">
                <div class="flex items-center gap-3 rounded-lg border border-red-500/20 bg-red-500/5 p-3 text-red-600 dark:text-red-400">
                    <i class="pi pi-exclamation-triangle text-lg" />
                    <p class="text-xs font-semibold">
                        Rejecting this application will notify the driver. Please provide a clear, detailed reason.
                    </p>
                </div>

                <div class="flex flex-col gap-2">
                    <label for="rejection-reason" class="text-xs font-semibold text-foreground">
                        Reason for Rejection <span class="text-red-500">*</span>
                    </label>
                    <Textarea
                        id="rejection-reason"
                        v-model="rejectionReason"
                        placeholder="e.g. Blurred driver license upload, invalid plate number mismatch, etc."
                        rows="4"
                        class="w-full text-sm resize-none rounded-xl border border-border bg-card p-3 text-foreground focus:border-brand-red focus:outline-none"
                    />
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <Button
                        label="Cancel"
                        severity="secondary"
                        outlined
                        size="small"
                        @click="showRejectDialog = false"
                    />
                    <Button
                        label="Confirm Reject"
                        severity="danger"
                        size="small"
                        icon="pi pi-times"
                        :loading="isSubmittingReject"
                        :disabled="!rejectionReason.trim()"
                        @click="submitReject"
                    />
                </div>
            </div>
        </Dialog>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { router } from '@inertiajs/vue3';
import { Badge, Button, Image, Dialog, Textarea } from 'primevue';
import { computed, ref } from 'vue';
import { useDateFormatter } from '@/composables/useDateFormatter.js';
import { useStatusFormatter } from '@/composables/useStatusFormatter.js';
import AuthenticatedLayout from '@/layouts/AuthenticatedLayout.vue';
import SuspendDialog from './Components/SuspendDialog.vue';
import EditDetailsDialog from './Components/EditDetailsDialog.vue';
import SuspensionIncidentHistory from './Components/SuspensionIncidentHistory.vue';

const { formatDateTime } = useDateFormatter();
const { statusMap, severityMap } = useStatusFormatter();

const props = defineProps({
    driverApplication: {
        type: Object,
        required: true,
    },
});

const app = computed(() => props.driverApplication);
const user = computed(() => props.driverApplication.user);
const profile = computed(() => props.driverApplication.driver_profile);

const uploadedCount = computed(() => {
    if (!profile.value) {
        return 0;
    }

    const keys = [
        'profile_picture_url',
        'driver_license_url',
        'license_plate_url',
        'vehicle_photo_url',
        'ltfrb_franchise_url',
        'orcr_url',
    ];

    return keys.filter((key) => !!profile.value[key]).length;
});

const formatDate = (dateString) => {
    if (!dateString) {
        return 'N/A';
    }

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
    router.patch(
        route('admin.driver.registration.update-status', {
            uid: app.value.uid,
        }),
        {
            status: newStatus,
        },
        {
            preserveScroll: true,
        },
    );
};

// Dialog controls
const showEditDialog = ref(false);
const showSuspendDialog = ref(false);
const showRejectDialog = ref(false);
const rejectionReason = ref('');
const isSubmittingReject = ref(false);

const openEditDialog = () => {
    showEditDialog.value = true;
};

const openSuspendDialog = () => {
    showSuspendDialog.value = true;
};

const openRejectDialog = () => {
    rejectionReason.value = '';
    showRejectDialog.value = true;
};

const submitReject = () => {
    if (!rejectionReason.value.trim()) {
        return;
    }

    isSubmittingReject.value = true;
    router.patch(
        route('admin.driver.registration.update-status', {
            uid: app.value.uid,
        }),
        {
            status: 'rejected',
            rejected_reason: rejectionReason.value,
        },
        {
            preserveScroll: true,
            onFinish: () => {
                isSubmittingReject.value = false;
                showRejectDialog.value = false;
            },
        }
    );
};

const unsuspend = () => {
    router.post(
        route('admin.driver.registration.unsuspend', { uid: app.value.uid }),
        {},
        {
            preserveScroll: true,
        },
    );
};

const resolveAppeal = (action) => {
    router.post(
        route('admin.driver.registration.appeal.resolve', {
            uid: app.value.uid,
        }),
        { action },
        {
            preserveScroll: true,
        },
    );
};
</script>
