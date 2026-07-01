<template>
    <div
        class="app-shell flex h-screen w-screen flex-row overflow-hidden font-sans"
    >
        <!-- ════════════════════════════════════
             SIDEBAR
        ════════════════════════════════════ -->
        <aside
            :class="[
                'sidebar',
                collapsed ? 'sidebar--collapsed' : 'sidebar--expanded',
            ]"
        >
            <!-- Decorative arc rings (mirrors login right panel) -->
            <div class="sidebar-arc sidebar-arc--teal" />
            <div class="sidebar-arc sidebar-arc--rose" />

            <!-- ── Logo ── -->
            <div class="sidebar-logo">
                <div class="sidebar-logo__icon">
                    <Image :src="appIcon" width="28" />
                </div>
                <Transition name="label-fade">
                    <span v-if="!collapsed" class="sidebar-logo__text">
                        <span class="c-blue">XI</span
                        ><span class="c-teal">CAR</span
                        ><span class="c-rose"> ADMIN</span>
                    </span>
                </Transition>
            </div>

            <!-- ── Nav Items ── -->
            <nav class="sidebar-nav">
                <template v-for="item in navItems" :key="item.label">
                    <!-- Section header -->
                    <Transition name="label-fade">
                        <p
                            v-if="!collapsed && item.section"
                            class="nav-section"
                        >
                            {{ item.section }}
                        </p>
                    </Transition>

                    <button
                        :class="[
                            'nav-item',
                            { 'nav-item--active': activeRoute === item.route },
                        ]"
                        @click="activeRoute = item.route"
                        :title="collapsed ? item.label : ''"
                    >
                        <span :class="['nav-item__icon', item.icon]" />
                        <Transition name="label-fade">
                            <span v-if="!collapsed" class="nav-item__label">{{
                                item.label
                            }}</span>
                        </Transition>
                        <Transition name="label-fade">
                            <span
                                v-if="!collapsed && item.badge"
                                class="nav-item__badge"
                                >{{ item.badge }}</span
                            >
                        </Transition>
                    </button>
                </template>
            </nav>

            <!-- ── Collapse toggle ── -->
            <button
                class="sidebar-collapse-btn"
                @click="collapsed = !collapsed"
                :title="collapsed ? 'Expand' : 'Collapse'"
            >
                <span
                    :class="[
                        'pi',
                        collapsed
                            ? 'pi-angle-double-right'
                            : 'pi-angle-double-left',
                    ]"
                />
            </button>

            <!-- ── User profile ── -->
            <div
                :class="[
                    'sidebar-profile',
                    { 'sidebar-profile--collapsed': collapsed },
                ]"
            >
                <div class="sidebar-profile__avatar">
                    <span class="pi pi-user" />
                </div>
                <Transition name="label-fade">
                    <div v-if="!collapsed" class="sidebar-profile__info">
                        <p class="sidebar-profile__name">Admin User</p>
                        <p class="sidebar-profile__role">Super Administrator</p>
                    </div>
                </Transition>
                <Transition name="label-fade">
                    <button
                        v-if="!collapsed"
                        class="sidebar-profile__logout"
                        title="Logout"
                    >
                        <span class="pi pi-sign-out" />
                    </button>
                </Transition>
            </div>
        </aside>

        <!-- ════════════════════════════════════
             MAIN AREA (header + content)
        ════════════════════════════════════ -->
        <div class="main-area flex flex-1 flex-col overflow-hidden">
            <!-- ── Top Header ── -->
            <header class="topbar">
                <!-- Page title -->
                <div class="topbar__title">
                    <h1 class="topbar__heading">{{ currentPageTitle }}</h1>
                    <p class="topbar__breadcrumb">
                        <span class="c-blue">XICAR</span>
                        <span class="topbar__sep">›</span>
                        {{ currentPageTitle }}
                    </p>
                </div>

                <div class="topbar__actions">
                    <!-- Search -->
                    <div class="topbar-search">
                        <span class="pi pi-search topbar-search__icon" />
                        <input
                            class="topbar-search__input"
                            type="text"
                            placeholder="Search anything..."
                        />
                    </div>

                    <!-- Notification bell -->
                    <button class="topbar-icon-btn" title="Notifications">
                        <span class="pi pi-bell" />
                        <span class="topbar-icon-btn__dot" />
                    </button>

                    <!-- Divider -->
                    <div class="topbar-divider" />

                    <!-- Avatar -->
                    <button class="topbar-avatar" title="Account">
                        <span class="pi pi-user" />
                    </button>
                </div>
            </header>

            <!-- ── Page Content ── -->
            <main class="page-content">
                <slot />
            </main>
        </div>
    </div>
</template>

<script setup>
import { Image } from 'primevue';
import { ref, computed } from 'vue';
import appIcon from '@/images/icons/app_icon.png';

const collapsed = ref(false);
const activeRoute = ref('dashboard');

const navItems = [
    {
        section: 'Overview',
        label: 'Dashboard',
        icon: 'pi pi-home',
        route: 'dashboard',
    },
    {
        section: null,
        label: 'Analytics',
        icon: 'pi pi-chart-bar',
        route: 'analytics',
    },

    {
        section: 'Manage',
        label: 'Rides',
        icon: 'pi pi-car',
        route: 'rides',
        badge: '12',
    },
    {
        section: null,
        label: 'Drivers',
        icon: 'pi pi-id-card',
        route: 'drivers',
    },
    {
        section: null,
        label: 'Customers',
        icon: 'pi pi-users',
        route: 'customers',
    },

    {
        section: 'System',
        label: 'Reports',
        icon: 'pi pi-file-export',
        route: 'reports',
    },
    { section: null, label: 'Settings', icon: 'pi pi-cog', route: 'settings' },
];

const currentPageTitle = computed(() => {
    const item = navItems.find((n) => n.route === activeRoute.value);

    return item ? item.label : 'Dashboard';
});
</script>

<style scoped>
/* ─── Design tokens ─── */
:root {
    --brand-blue: #0ea5e9;
    --brand-teal: #10b981;
    --brand-rose: #fb7185;
}

/* ─── Brand color helpers ─── */
.c-blue {
    color: #0ea5e9;
}
.c-teal {
    color: #10b981;
}
.c-rose {
    color: #fb7185;
}

/* ═══════════════════════════════════
   APP SHELL
═══════════════════════════════════ */
.app-shell {
    background: var(--color-background, #f5f5f5);
}

/* ═══════════════════════════════════
   SIDEBAR
═══════════════════════════════════ */
.sidebar {
    position: relative;
    display: flex;
    flex-direction: column;
    height: 100%;
    overflow: hidden;
    transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1);

    /* Dark navy – mirrors login right panel */
    background: linear-gradient(160deg, #0c1a2e 0%, #0f2540 60%, #0c1e35 100%);

    /* Subtle dot grid */
    background-image:
        radial-gradient(
            circle,
            rgba(255, 255, 255, 0.045) 1px,
            transparent 1px
        ),
        linear-gradient(160deg, #0c1a2e 0%, #0f2540 60%, #0c1e35 100%);
    background-size:
        24px 24px,
        100% 100%;
}

.sidebar--expanded {
    width: 240px;
    min-width: 240px;
}
.sidebar--collapsed {
    width: 68px;
    min-width: 68px;
}

/* Decorative arcs */
.sidebar-arc {
    position: absolute;
    border-radius: 50%;
    pointer-events: none;
}
.sidebar-arc--teal {
    top: -80px;
    left: -80px;
    width: 280px;
    height: 280px;
    border: 36px solid rgba(16, 185, 129, 0.18);
}
.sidebar-arc--rose {
    bottom: -100px;
    right: -100px;
    width: 300px;
    height: 300px;
    border: 36px solid rgba(251, 113, 133, 0.15);
}

/* ── Logo ── */
.sidebar-logo {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 20px 16px 18px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.07);
    white-space: nowrap;
    overflow: hidden;
}

.sidebar-logo__icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    min-width: 36px;
    border-radius: 10px;
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.12);
    backdrop-filter: blur(8px);
}

.sidebar-logo__text {
    font-weight: 800;
    font-size: 1rem;
    letter-spacing: 0.04em;
    display: block;
}

/* ── Nav ── */
.sidebar-nav {
    position: relative;
    z-index: 1;
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 2px;
    padding: 14px 8px;
    overflow-y: auto;
    overflow-x: hidden;
}

.sidebar-nav::-webkit-scrollbar {
    width: 3px;
}
.sidebar-nav::-webkit-scrollbar-track {
    background: transparent;
}
.sidebar-nav::-webkit-scrollbar-thumb {
    background: rgba(255, 255, 255, 0.12);
    border-radius: 99px;
}

.nav-section {
    font-size: 0.65rem;
    font-weight: 700;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: rgba(255, 255, 255, 0.3);
    padding: 10px 10px 4px;
    white-space: nowrap;
    overflow: hidden;
    margin-top: 4px;
}

.nav-item {
    position: relative;
    display: flex;
    align-items: center;
    gap: 10px;
    width: 100%;
    padding: 10px 10px;
    border-radius: 10px;
    border: none;
    background: transparent;
    color: rgba(255, 255, 255, 0.5);
    cursor: pointer;
    transition:
        background 0.2s,
        color 0.2s,
        transform 0.15s;
    white-space: nowrap;
    overflow: hidden;
    text-align: left;
}

.nav-item:hover:not(.nav-item--active) {
    background: rgba(255, 255, 255, 0.07);
    color: rgba(255, 255, 255, 0.85);
    transform: translateX(2px);
}

.nav-item--active {
    background: linear-gradient(
        90deg,
        rgba(14, 165, 233, 0.22),
        rgba(16, 185, 129, 0.12)
    );
    color: #ffffff;
    border: 1px solid rgba(14, 165, 233, 0.25);
}

/* Active left accent bar */
.nav-item--active::before {
    content: '';
    position: absolute;
    left: 0;
    top: 20%;
    bottom: 20%;
    width: 3px;
    border-radius: 99px;
    background: linear-gradient(180deg, #0ea5e9, #10b981);
}

.nav-item__icon {
    font-size: 0.95rem;
    min-width: 18px;
    text-align: center;
}

.nav-item__label {
    font-size: 0.85rem;
    font-weight: 500;
    flex: 1;
}

.nav-item__badge {
    font-size: 0.65rem;
    font-weight: 700;
    padding: 1px 6px;
    border-radius: 99px;
    background: linear-gradient(90deg, #0ea5e9, #fb7185);
    color: #fff;
    line-height: 1.6;
}

/* ── Collapse button ── */
.sidebar-collapse-btn {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 8px 8px;
    padding: 8px;
    border-radius: 10px;
    border: 1px solid rgba(255, 255, 255, 0.08);
    background: rgba(255, 255, 255, 0.05);
    color: rgba(255, 255, 255, 0.4);
    cursor: pointer;
    font-size: 0.75rem;
    transition:
        background 0.2s,
        color 0.2s;
}
.sidebar-collapse-btn:hover {
    background: rgba(255, 255, 255, 0.1);
    color: rgba(255, 255, 255, 0.8);
}

/* ── Profile ── */
.sidebar-profile {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 12px;
    margin: 0 8px 12px;
    border-radius: 12px;
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.09);
    overflow: hidden;
    white-space: nowrap;
    transition: padding 0.3s;
}

.sidebar-profile--collapsed {
    padding: 10px;
    justify-content: center;
}

.sidebar-profile__avatar {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 34px;
    height: 34px;
    min-width: 34px;
    border-radius: 50%;
    background: linear-gradient(135deg, #0ea5e9, #10b981);
    color: #fff;
    font-size: 0.85rem;
}

.sidebar-profile__info {
    flex: 1;
    overflow: hidden;
}

.sidebar-profile__name {
    font-size: 0.8rem;
    font-weight: 600;
    color: rgba(255, 255, 255, 0.9);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.sidebar-profile__role {
    font-size: 0.65rem;
    color: rgba(255, 255, 255, 0.35);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    margin-top: 1px;
}

.sidebar-profile__logout {
    background: none;
    border: none;
    color: rgba(255, 255, 255, 0.3);
    cursor: pointer;
    font-size: 0.8rem;
    padding: 4px;
    border-radius: 6px;
    transition:
        color 0.2s,
        background 0.2s;
    flex-shrink: 0;
}
.sidebar-profile__logout:hover {
    color: #fb7185;
    background: rgba(251, 113, 133, 0.1);
}

/* ═══════════════════════════════════
   TOP HEADER
═══════════════════════════════════ */
.topbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 28px;
    height: 68px;
    min-height: 68px;
    background: var(--color-background);
    border-bottom: 1px solid var(--color-border, rgba(0, 0, 0, 0.08));
    gap: 16px;
}

.topbar__title {
    display: flex;
    flex-direction: column;
    gap: 1px;
}

.topbar__heading {
    font-size: 1.1rem;
    font-weight: 700;
    color: var(--color-foreground);
    line-height: 1.2;
}

.topbar__breadcrumb {
    font-size: 0.72rem;
    color: var(--color-muted-foreground, #888);
}

.topbar__sep {
    margin: 0 4px;
    opacity: 0.4;
}

.topbar__actions {
    display: flex;
    align-items: center;
    gap: 10px;
}

/* Search bar */
.topbar-search {
    position: relative;
    display: flex;
    align-items: center;
}

.topbar-search__icon {
    position: absolute;
    left: 12px;
    font-size: 0.8rem;
    color: var(--color-muted-foreground, #aaa);
    pointer-events: none;
}

.topbar-search__input {
    padding: 8px 14px 8px 34px;
    border-radius: 10px;
    border: 1px solid var(--color-border, rgba(0, 0, 0, 0.1));
    background: var(--color-muted, rgba(0, 0, 0, 0.04));
    font-size: 0.8rem;
    color: var(--color-foreground);
    width: 220px;
    outline: none;
    transition:
        border-color 0.2s,
        box-shadow 0.2s,
        width 0.3s;
}

.topbar-search__input::placeholder {
    color: var(--color-muted-foreground, #bbb);
}

.topbar-search__input:focus {
    border-color: #0ea5e9;
    box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.12);
    width: 280px;
    background: var(--color-background);
}

/* Icon buttons */
.topbar-icon-btn {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 38px;
    height: 38px;
    border-radius: 10px;
    border: 1px solid var(--color-border, rgba(0, 0, 0, 0.1));
    background: var(--color-muted, rgba(0, 0, 0, 0.04));
    color: var(--color-muted-foreground, #666);
    cursor: pointer;
    font-size: 0.9rem;
    transition:
        background 0.2s,
        color 0.2s,
        border-color 0.2s;
}

.topbar-icon-btn:hover {
    background: var(--color-background);
    color: var(--color-foreground);
    border-color: #0ea5e9;
}

.topbar-icon-btn__dot {
    position: absolute;
    top: 8px;
    right: 9px;
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: linear-gradient(135deg, #0ea5e9, #fb7185);
    border: 1.5px solid var(--color-background, #fff);
}

.topbar-divider {
    width: 1px;
    height: 28px;
    background: var(--color-border, rgba(0, 0, 0, 0.1));
}

/* Avatar button */
.topbar-avatar {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 38px;
    height: 38px;
    border-radius: 50%;
    border: 2px solid transparent;
    background:
        linear-gradient(
                var(--color-background, #fff),
                var(--color-background, #fff)
            )
            padding-box,
        linear-gradient(135deg, #0ea5e9, #10b981) border-box;
    background-image: linear-gradient(135deg, #0ea5e9, #10b981);
    color: #fff;
    font-size: 0.85rem;
    cursor: pointer;
    transition:
        transform 0.2s,
        box-shadow 0.2s;
}

.topbar-avatar:hover {
    transform: scale(1.06);
    box-shadow: 0 4px 14px rgba(14, 165, 233, 0.35);
}

/* ═══════════════════════════════════
   PAGE CONTENT
═══════════════════════════════════ */
.page-content {
    flex: 1;
    overflow-y: auto;
    padding: 28px;
    background: var(--color-background);
}

.page-content::-webkit-scrollbar {
    width: 5px;
}
.page-content::-webkit-scrollbar-track {
    background: transparent;
}
.page-content::-webkit-scrollbar-thumb {
    background: var(--color-border, #ddd);
    border-radius: 99px;
}

.label-fade-enter-active,
.label-fade-leave-active {
    transition:
        opacity 0.2s ease,
        transform 0.2s ease;
}

.label-fade-enter-from,
.label-fade-leave-to {
    opacity: 0;
    transform: translateX(-6px);
}
</style>
