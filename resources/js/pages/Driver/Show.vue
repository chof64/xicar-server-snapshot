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
                                    @click="updateStatus('rejected')"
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
            <div
                class="mt-5 overflow-hidden rounded-2xl border border-border bg-card shadow-sm"
            >
                <div
                    class="h-1 w-full bg-linear-to-r from-yellow-500 via-red-500 to-brand-blue"
                />
                <div
                    class="flex flex-row items-center gap-2 border-b border-border px-6 pt-5 pb-3"
                >
                    <i class="pi pi-history text-red-500" />
                    <p class="font-semibold text-foreground">
                        Suspension & Incident History
                    </p>
                </div>

                <div class="p-6">
                    <Tabs value="0">
                        <TabList>
                            <Tab value="0" class="flex items-center gap-2">
                                <i class="pi pi-ban" />
                                <span
                                    >Suspension History ({{
                                        app.suspension_history?.length ?? 0
                                    }})</span
                                >
                            </Tab>
                            <Tab value="1" class="flex items-center gap-2">
                                <i class="pi pi-exclamation-triangle" />
                                <span
                                    >Customer Reports ({{
                                        app.reports?.length ?? 0
                                    }})</span
                                >
                            </Tab>
                            <Tab value="2" class="flex items-center gap-2">
                                <i class="pi pi-star" />
                                <span
                                    >Ratings & Reviews ({{
                                        app.ratings?.length ?? 0
                                    }})</span
                                >
                            </Tab>
                        </TabList>

                        <TabPanels>
                            <!-- Tab 1: Suspension Log -->
                            <TabPanel value="0">
                                <div
                                    v-if="
                                        app.suspension_history &&
                                        app.suspension_history.length > 0
                                    "
                                    class="flex flex-col gap-4"
                                >
                                    <div
                                        v-for="item in app.suspension_history"
                                        :key="item.id"
                                        class="rounded-xl border border-border bg-muted/20 p-4"
                                    >
                                        <div
                                            class="mb-2 flex items-center justify-between"
                                        >
                                            <span
                                                class="flex items-center gap-1.5 text-sm font-semibold text-red-500"
                                            >
                                                <i class="pi pi-ban" />
                                                Suspended for
                                                {{ item.duration_days }} Days
                                            </span>
                                            <span
                                                class="text-xs text-muted-foreground"
                                                >{{
                                                    formatDateTime(
                                                        item.created_at,
                                                    )
                                                }}</span
                                            >
                                        </div>
                                        <p
                                            class="mb-1 text-sm font-medium text-foreground"
                                        >
                                            Admin Reason:
                                        </p>
                                        <p
                                            class="rounded border border-border/50 bg-background p-2.5 text-xs text-muted-foreground"
                                        >
                                            {{ item.reason }}
                                        </p>
                                        <div
                                            class="mt-2 text-[10px] text-muted-foreground"
                                        >
                                            Suspended until:
                                            {{
                                                formatDateTime(
                                                    item.suspended_until,
                                                )
                                            }}
                                        </div>
                                    </div>
                                </div>
                                <div
                                    v-else
                                    class="py-8 text-center text-sm text-muted-foreground"
                                >
                                    <i
                                        class="pi pi-check-circle mb-2 block text-2xl text-green-500"
                                    />
                                    No suspension history found for this driver.
                                </div>
                            </TabPanel>

                            <!-- Tab 2: Customer Reports -->
                            <TabPanel value="1">
                                <div
                                    v-if="app.reports && app.reports.length > 0"
                                    class="flex flex-col gap-4"
                                >
                                    <div
                                        v-for="report in app.reports"
                                        :key="report.id"
                                        class="rounded-xl border border-border bg-muted/20 p-4"
                                    >
                                        <div
                                            class="mb-2 flex items-center justify-between"
                                        >
                                            <span
                                                class="flex items-center gap-1.5 text-sm font-semibold text-foreground"
                                            >
                                                <i class="pi pi-user" />
                                                {{ report.reporter_name }}
                                            </span>
                                            <span
                                                class="text-xs text-muted-foreground"
                                                >{{
                                                    formatDateTime(
                                                        report.created_at,
                                                    )
                                                }}</span
                                            >
                                        </div>
                                        <div
                                            class="mb-2 flex items-center gap-2"
                                        >
                                            <Badge
                                                :severity="
                                                    report.status === 'pending'
                                                        ? 'warn'
                                                        : 'success'
                                                "
                                                size="small"
                                            >
                                                {{
                                                    report.status.toUpperCase()
                                                }}
                                            </Badge>
                                            <span
                                                class="rounded border border-border/50 bg-background px-1.5 py-0.5 font-mono text-xs text-muted-foreground"
                                            >
                                                Type: {{ report.report_type }}
                                            </span>
                                        </div>
                                        <p
                                            class="rounded border border-border/50 bg-background p-2.5 text-xs text-muted-foreground"
                                        >
                                            {{ report.description }}
                                        </p>
                                    </div>
                                </div>
                                <div
                                    v-else
                                    class="py-8 text-center text-sm text-muted-foreground"
                                >
                                    <i
                                        class="pi pi-thumbs-up mb-2 block text-2xl text-green-500"
                                    />
                                    No customer reports filed against this
                                    driver.
                                </div>
                            </TabPanel>

                            <!-- Tab 3: Ratings & Reviews -->
                            <TabPanel value="2">
                                <div
                                    v-if="app.ratings && app.ratings.length > 0"
                                    class="flex flex-col gap-4"
                                >
                                    <div
                                        v-for="rating in app.ratings"
                                        :key="rating.id"
                                        class="rounded-xl border border-border bg-muted/20 p-4"
                                    >
                                        <div
                                            class="mb-2 flex items-center justify-between"
                                        >
                                            <span
                                                class="flex items-center gap-1.5 text-sm font-semibold text-foreground"
                                            >
                                                <i class="pi pi-user" />
                                                {{ rating.customer_name }}
                                            </span>
                                            <span
                                                class="text-xs text-muted-foreground"
                                                >{{
                                                    formatDateTime(
                                                        rating.created_at,
                                                    )
                                                }}</span
                                            >
                                        </div>
                                        <div
                                            class="mb-2 flex items-center gap-1"
                                        >
                                            <i
                                                v-for="n in 5"
                                                :key="n"
                                                :class="[
                                                    'pi',
                                                    n <= rating.rating
                                                        ? 'pi-star-fill text-yellow-400'
                                                        : 'pi-star text-slate-300',
                                                ]"
                                                class="text-xs"
                                            />
                                            <span
                                                class="ml-1 text-xs font-semibold text-foreground"
                                                >{{ rating.rating }}.0 /
                                                5.0</span
                                            >
                                        </div>
                                        <p
                                            class="rounded border border-border/50 bg-background p-2.5 text-xs text-muted-foreground"
                                        >
                                            {{
                                                rating.review ||
                                                'No review message provided.'
                                            }}
                                        </p>
                                    </div>
                                </div>
                                <div
                                    v-else
                                    class="py-8 text-center text-sm text-muted-foreground"
                                >
                                    <i
                                        class="pi pi-star mb-2 block text-2xl text-muted-foreground"
                                    />
                                    No reviews left for this driver yet.
                                </div>
                            </TabPanel>
                        </TabPanels>
                    </Tabs>
                </div>
            </div>
        </div>

        <!-- Edit Driver Details Dialog -->
        <Dialog
            v-model:visible="showEditDialog"
            modal
            header="Edit Driver Details"
            :style="{ width: '50vw' }"
            class="p-fluid"
        >
            <div class="grid grid-cols-2 gap-4">
                <h3
                    class="col-span-2 border-b pb-1 text-sm font-bold text-muted-foreground uppercase"
                >
                    Personal Details
                </h3>
                <div class="flex flex-col gap-1">
                    <label
                        for="first_name"
                        class="text-xs font-semibold text-muted-foreground"
                        >First Name</label
                    >
                    <InputText
                        id="first_name"
                        v-model="editForm.first_name"
                        class="w-full"
                    />
                </div>
                <div class="flex flex-col gap-1">
                    <label
                        for="middle_name"
                        class="text-xs font-semibold text-muted-foreground"
                        >Middle Name</label
                    >
                    <InputText
                        id="middle_name"
                        v-model="editForm.middle_name"
                        class="w-full"
                    />
                </div>
                <div class="flex flex-col gap-1">
                    <label
                        for="last_name"
                        class="text-xs font-semibold text-muted-foreground"
                        >Last Name</label
                    >
                    <InputText
                        id="last_name"
                        v-model="editForm.last_name"
                        class="w-full"
                    />
                </div>
                <div class="flex flex-col gap-1">
                    <label
                        for="phone_number"
                        class="text-xs font-semibold text-muted-foreground"
                        >Phone Number</label
                    >
                    <InputText
                        id="phone_number"
                        v-model="editForm.phone_number"
                        class="w-full"
                    />
                </div>

                <h3
                    class="col-span-2 mt-2 border-b pb-1 text-sm font-bold text-muted-foreground uppercase"
                >
                    Driver License & LTFRB
                </h3>
                <div class="flex flex-col gap-1">
                    <label
                        for="driver_license_number"
                        class="text-xs font-semibold text-muted-foreground"
                        >Driver License Number</label
                    >
                    <InputText
                        id="driver_license_number"
                        v-model="editForm.driver_license_number"
                        class="w-full"
                    />
                </div>
                <div class="flex flex-col gap-1">
                    <label
                        for="ltfrb_case_number"
                        class="text-xs font-semibold text-muted-foreground"
                        >LTFRB Case Number</label
                    >
                    <InputText
                        id="ltfrb_case_number"
                        v-model="editForm.ltfrb_case_number"
                        class="w-full"
                    />
                </div>

                <h3
                    class="col-span-2 mt-2 border-b pb-1 text-sm font-bold text-muted-foreground uppercase"
                >
                    Address
                </h3>
                <div class="col-span-2 flex flex-col gap-1">
                    <label
                        for="home_address"
                        class="text-xs font-semibold text-muted-foreground"
                        >Home Address</label
                    >
                    <InputText
                        id="home_address"
                        v-model="editForm.home_address"
                        class="w-full"
                    />
                </div>
                <div class="flex flex-col gap-1">
                    <label
                        for="city"
                        class="text-xs font-semibold text-muted-foreground"
                        >City</label
                    >
                    <InputText
                        id="city"
                        v-model="editForm.city"
                        class="w-full"
                    />
                </div>
                <div class="flex flex-col gap-1">
                    <label
                        for="province"
                        class="text-xs font-semibold text-muted-foreground"
                        >Province</label
                    >
                    <InputText
                        id="province"
                        v-model="editForm.province"
                        class="w-full"
                    />
                </div>
                <div class="flex flex-col gap-1">
                    <label
                        for="zip_code"
                        class="text-xs font-semibold text-muted-foreground"
                        >ZIP Code</label
                    >
                    <InputNumber
                        id="zip_code"
                        v-model="editForm.zip_code"
                        class="w-full"
                        :useGrouping="false"
                    />
                </div>

                <h3
                    class="col-span-2 mt-2 border-b pb-1 text-sm font-bold text-muted-foreground uppercase"
                >
                    Vehicle Details
                </h3>
                <div class="flex flex-col gap-1">
                    <label
                        for="vehicle_type"
                        class="text-xs font-semibold text-muted-foreground"
                        >Vehicle Type</label
                    >
                    <InputText
                        id="vehicle_type"
                        v-model="editForm.vehicle_type"
                        class="w-full"
                    />
                </div>
                <div class="flex flex-col gap-1">
                    <label
                        for="license_plate_number"
                        class="text-xs font-semibold text-muted-foreground"
                        >License Plate Number</label
                    >
                    <InputText
                        id="license_plate_number"
                        v-model="editForm.license_plate_number"
                        class="w-full"
                    />
                </div>
                <div class="flex flex-col gap-1">
                    <label
                        for="vehicle_color"
                        class="text-xs font-semibold text-muted-foreground"
                        >Vehicle Color</label
                    >
                    <InputText
                        id="vehicle_color"
                        v-model="editForm.vehicle_color"
                        class="w-full"
                    />
                </div>
                <div class="flex flex-col gap-1">
                    <label
                        for="body_number"
                        class="text-xs font-semibold text-muted-foreground"
                        >Body Number</label
                    >
                    <InputNumber
                        id="body_number"
                        v-model="editForm.body_number"
                        class="w-full"
                        :useGrouping="false"
                    />
                </div>
                <div class="col-span-2 flex flex-col gap-1">
                    <label
                        for="vehicle_registration_date"
                        class="text-xs font-semibold text-muted-foreground"
                        >Vehicle Registration Date</label
                    >
                    <input
                        type="date"
                        id="vehicle_registration_date"
                        v-model="editForm.vehicle_registration_date"
                        class="w-full rounded-md border border-border bg-background p-2 text-sm text-foreground"
                    />
                </div>
            </div>
            <template #footer>
                <Button
                    label="Cancel"
                    icon="pi pi-times"
                    text
                    severity="secondary"
                    @click="showEditDialog = false"
                />
                <Button
                    label="Save Changes"
                    icon="pi pi-check"
                    @click="saveDetails"
                />
            </template>
        </Dialog>

        <!-- Suspend Driver Account Dialog -->
        <Dialog
            v-model:visible="showSuspendDialog"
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
                        <label for="suspend_3" class="text-sm text-foreground"
                            >3 Days</label
                        >
                    </div>
                    <div class="flex items-center gap-2">
                        <input
                            type="radio"
                            id="suspend_5"
                            value="5"
                            v-model="suspendDaysOption"
                        />
                        <label for="suspend_5" class="text-sm text-foreground"
                            >5 Days</label
                        >
                    </div>
                    <div class="flex items-center gap-2">
                        <input
                            type="radio"
                            id="suspend_7"
                            value="7"
                            v-model="suspendDaysOption"
                        />
                        <label for="suspend_7" class="text-sm text-foreground"
                            >7 Days</label
                        >
                    </div>
                    <div class="flex items-center gap-2">
                        <input
                            type="radio"
                            id="suspend_custom"
                            value="custom"
                            v-model="suspendDaysOption"
                        />
                        <label
                            for="suspend_custom"
                            class="text-sm text-foreground"
                            >Custom Duration</label
                        >
                    </div>
                </div>

                <div
                    v-if="suspendDaysOption === 'custom'"
                    class="mt-2 flex flex-col gap-1"
                >
                    <label
                        for="custom_days"
                        class="text-xs font-semibold text-muted-foreground"
                        >Custom Days</label
                    >
                    <InputNumber
                        id="custom_days"
                        v-model="customSuspendDays"
                        :min="1"
                        suffix=" days"
                        fluid
                    />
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
                    @click="showSuspendDialog = false"
                />
                <Button
                    label="Suspend"
                    icon="pi pi-ban"
                    severity="danger"
                    @click="confirmSuspend"
                />
            </template>
        </Dialog>
    </AuthenticatedLayout>
</template>

<script setup>
import { router } from '@inertiajs/vue3';
import {
    Badge,
    Button,
    Image,
    Dialog,
    InputText,
    InputNumber,
    Tabs,
    TabList,
    Tab,
    TabPanels,
    TabPanel,
    Textarea,
} from 'primevue';
import { computed, ref } from 'vue';
import { useDateFormatter } from '@/composables/useDateFormatter.js';
import { useStatusFormatter } from '@/composables/useStatusFormatter.js';
import AuthenticatedLayout from '@/layouts/AuthenticatedLayout.vue';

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

// Edit details
const showEditDialog = ref(false);
const editForm = ref({
    first_name: '',
    middle_name: '',
    last_name: '',
    phone_number: '',
    driver_license_number: '',
    ltfrb_case_number: '',
    home_address: '',
    city: '',
    province: '',
    zip_code: null,
    vehicle_type: '',
    license_plate_number: '',
    vehicle_color: '',
    body_number: null,
    vehicle_registration_date: '',
});

const openEditDialog = () => {
    editForm.value = {
        first_name: user.value.first_name || '',
        middle_name: user.value.middle_name || '',
        last_name: user.value.last_name || '',
        phone_number: user.value.phone_number || '',
        driver_license_number: profile.value.driver_license_number || '',
        ltfrb_case_number: profile.value.ltfrb_case_number || '',
        home_address: profile.value.home_address || '',
        city: profile.value.city || '',
        province: profile.value.province || '',
        zip_code: profile.value.zip_code || null,
        vehicle_type: profile.value.vehicle_type || '',
        license_plate_number: profile.value.license_plate_number || '',
        vehicle_color: profile.value.vehicle_color || '',
        body_number: profile.value.body_number || null,
        vehicle_registration_date:
            profile.value.vehicle_registration_date || '',
    };
    showEditDialog.value = true;
};

const saveDetails = () => {
    router.patch(
        route('admin.driver.registration.update-details', {
            uid: app.value.uid,
        }),
        editForm.value,
        {
            onSuccess: () => {
                showEditDialog.value = false;
            },
            preserveScroll: true,
        },
    );
};

// Suspend
const showSuspendDialog = ref(false);
const suspendDaysOption = ref('3');
const customSuspendDays = ref(1);
const suspendReason = ref('');

const finalSuspendDays = computed(() => {
    if (suspendDaysOption.value === 'custom') {
        return customSuspendDays.value;
    }

    return parseInt(suspendDaysOption.value);
});

const openSuspendDialog = () => {
    suspendDaysOption.value = '3';
    customSuspendDays.value = 1;
    suspendReason.value = '';
    showSuspendDialog.value = true;
};

const confirmSuspend = () => {
    router.post(
        route('admin.driver.registration.suspend', { uid: app.value.uid }),
        {
            days: finalSuspendDays.value,
            reason: suspendReason.value,
        },
        {
            onSuccess: () => {
                showSuspendDialog.value = false;
            },
            preserveScroll: true,
        },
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
