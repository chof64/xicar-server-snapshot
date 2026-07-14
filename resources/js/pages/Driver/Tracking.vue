<template>
    <AuthenticatedLayout>
        <div class="flex flex-col gap-6">
            <!-- Header Section -->
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <h1 class="text-2xl font-extrabold tracking-tight text-foreground">
                        Driver Live Tracking
                    </h1>
                    <p class="mt-1 text-sm text-muted-foreground">
                        Real-time visualization of all online and active drivers on the network.
                    </p>
                </div>
                <!-- Status counters -->
                <div class="flex items-center gap-4">
                    <div class="rounded-xl border border-border bg-card px-4 py-2.5 text-center shadow-xs">
                        <div class="text-[10px] font-bold uppercase tracking-wider text-muted-foreground">Online</div>
                        <div class="text-lg font-black text-foreground">{{ stats.total }}</div>
                    </div>
                    <div class="rounded-xl border border-border bg-card px-4 py-2.5 text-center shadow-xs">
                        <div class="text-[10px] font-bold uppercase tracking-wider text-emerald-500">Available</div>
                        <div class="text-lg font-black text-emerald-500">{{ stats.available }}</div>
                    </div>
                    <div class="rounded-xl border border-border bg-card px-4 py-2.5 text-center shadow-xs">
                        <div class="text-[10px] font-bold uppercase tracking-wider text-amber-500">Occupied</div>
                        <div class="text-lg font-black text-amber-500">{{ stats.occupied }}</div>
                    </div>
                </div>
            </div>

            <!-- Map Area -->
            <div class="relative overflow-hidden rounded-2xl border border-border bg-card p-2 shadow-sm">
                <!-- Leaflet container -->
                <div 
                    id="map" 
                    style="height: 600px; min-height: 600px; width: 100%;"
                    class="rounded-xl"
                    :class="{ 'opacity-80': !leafletLoaded }"
                ></div>


                <!-- Loading overlay -->
                <div 
                    v-if="!leafletLoaded" 
                    class="absolute inset-0 z-50 flex flex-col items-center justify-center bg-card/75 backdrop-blur-xs"
                >
                    <i class="pi pi-spin pi-spinner text-3xl text-brand-blue mb-2"></i>
                    <span class="text-xs font-semibold text-muted-foreground">Loading Map Feed...</span>
                </div>

                <!-- Recenter Button -->
                <button
                    v-if="leafletLoaded"
                    @click="recenterMap"
                    style="z-index: 9999;"
                    class="absolute bottom-6 right-6 flex h-10 w-10 cursor-pointer items-center justify-center rounded-full border border-border bg-background/95 shadow-md hover:bg-muted text-foreground transition-all duration-200"
                    title="Recenter to Iloilo City"
                >
                    <i class="pi pi-compass text-base"></i>
                </button>

                <!-- Map Info Banner overlay -->
                <div 
                    v-if="leafletLoaded"
                    class="absolute bottom-6 left-6 z-40 rounded-xl border border-border bg-background/95 backdrop-blur-md p-3 shadow-lg pointer-events-none text-[11px] font-semibold text-muted-foreground flex flex-col gap-1.5"
                >
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full border-2 border-emerald-500 bg-emerald-500/10"></span>
                        <span>Available (Ready for bookings)</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full border-2 border-amber-500 bg-amber-500/10"></span>
                        <span>Occupied (On active trip)</span>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
<script setup>
import { ref, onMounted, onUnmounted, computed, nextTick } from 'vue';
import axios from 'axios';
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';
import AuthenticatedLayout from '@/layouts/AuthenticatedLayout.vue';

const leafletLoaded = ref(true);
const driversList = ref([]);
let map = null;
let markers = {};
let pollInterval = null;

const recenterMap = () => {
    if (map) {
        map.setView([10.7202, 122.5621], 13, {
            animate: true,
            duration: 1.0
        });
    }
};


// Statistics derived from active list
const stats = computed(() => {
    const total = driversList.value.length;
    const available = driversList.value.filter(d => d.status === 'available').length;
    const occupied = driversList.value.filter(d => d.status === 'occupied').length;
    return { total, available, occupied };
});

const createDriverIcon = (driver) => {
    const borderColor = driver.status === 'available' ? 'border-emerald-500' : 'border-amber-500';
    const markerHtml = `
        <div class="relative flex items-center justify-center w-10 h-10 rounded-full border-2 ${borderColor} bg-card shadow-md overflow-hidden transition-all duration-300">
            <img src="${driver.profile_picture}" class="w-full h-full object-cover" onerror="this.src='https://ui-avatars.com/api/?name=${encodeURIComponent(driver.name)}&background=0D8ABC&color=fff'" />
        </div>
    `;
    return L.divIcon({
        html: markerHtml,
        className: 'custom-driver-marker',
        iconSize: [40, 40],
        iconAnchor: [20, 20],
        popupAnchor: [0, -20]
    });
};

const createTooltipContent = (driver) => {
    return `
        <div class="p-2.5 text-xs flex flex-col gap-1.5 font-semibold text-slate-900 bg-white dark:bg-slate-900 border-0">
            <div class="flex items-center gap-2 border-b border-slate-100 dark:border-slate-800 pb-1.5 mb-1">
                <img src="${driver.profile_picture}" class="w-7 h-7 rounded-full object-cover border border-slate-100" onerror="this.src='https://ui-avatars.com/api/?name=${encodeURIComponent(driver.name)}&background=0D8ABC&color=fff'" />
                <div class="flex flex-col">
                    <span class="font-bold text-slate-800 dark:text-slate-100">${driver.name}</span>
                    <span class="text-[9px] text-slate-400">Plate: ${driver.plate}</span>
                </div>
            </div>
            <div class="flex flex-col gap-1 text-[10px]">
                <div class="flex justify-between items-center gap-4">
                    <span class="text-slate-400">Status:</span>
                    <span class="uppercase font-bold ${driver.status === 'available' ? 'text-emerald-600' : 'text-amber-600'}">${driver.status}</span>
                </div>
                <div class="flex justify-between items-center gap-4">
                    <span class="text-slate-400">Rating:</span>
                    <span class="text-amber-500 font-bold">★ ${driver.rating}</span>
                </div>
                <div class="flex justify-between items-center gap-4">
                    <span class="text-slate-400">Vehicle:</span>
                    <span class="text-slate-700 dark:text-slate-300 font-bold">${driver.vehicle_type}</span>
                </div>
                ${(driver.status === 'occupied' || driver.customer_name) ? `
                <div class="flex justify-between items-center gap-4 border-t border-slate-100 dark:border-slate-800 pt-1 mt-0.5">
                    <span class="text-slate-400">Customer:</span>
                    <span class="text-slate-800 dark:text-slate-200 font-bold">${driver.customer_name || 'Active Passenger'}</span>
                </div>` : ''}
            </div>
        </div>
    `;
};

const updateMarkers = () => {
    if (!L || !map) return;

    const currentIds = new Set(driversList.value.map(d => d.id));

    // Remove offline driver markers
    Object.keys(markers).forEach(id => {
        if (!currentIds.has(id)) {
            map.removeLayer(markers[id]);
            delete markers[id];
        }
    });

    // Create or update online driver markers
    driversList.value.forEach(driver => {
        const latLng = [driver.latitude, driver.longitude];
        
        if (markers[driver.id]) {
            // Update position and icon/tooltip content dynamically
            const marker = markers[driver.id];
            marker.setLatLng(latLng);
            marker.setIcon(createDriverIcon(driver));
            
            // Update tooltip content in-place if it exists, to avoid closing open tooltips
            if (marker.getTooltip()) {
                marker.setTooltipContent(createTooltipContent(driver));
            } else {
                marker.bindTooltip(createTooltipContent(driver), {
                    direction: 'top',
                    opacity: 0.98,
                    className: 'driver-tooltip-card border border-slate-200 shadow-md rounded-xl p-0 overflow-hidden'
                });
            }
        } else {
            // Create new marker
            const marker = L.marker(latLng, {
                icon: createDriverIcon(driver)
            }).addTo(map);

            marker.bindTooltip(createTooltipContent(driver), {
                direction: 'top',
                opacity: 0.98,
                className: 'driver-tooltip-card border border-slate-200 shadow-md rounded-xl p-0 overflow-hidden'
            });

            markers[driver.id] = marker;
        }
    });
};

const fetchDrivers = async () => {
    try {
        const response = await axios.get(route('admin.driver.tracking.data'));
        driversList.value = response.data;
        updateMarkers();

        // On first fetch if markers exist, fit map bounds to view all active drivers
        if (Object.keys(markers).length > 0 && map && !map._initialBoundsFit) {
            const group = new L.featureGroup(Object.values(markers));
            map.fitBounds(group.getBounds().pad(0.15));
            map._initialBoundsFit = true;
        }
    } catch (error) {
        console.error('Failed to load active tracking data:', error);
    }
};

onMounted(async () => {
    await nextTick();

    // Centered around Iloilo City (Philippines)
    map = L.map('map', {
        zoomControl: true,
        maxZoom: 18,
        minZoom: 4
    }).setView([10.7202, 122.5621], 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);

    // Initial fetch
    await fetchDrivers();

    // Poll location feeds every 5 seconds
    pollInterval = setInterval(fetchDrivers, 5000);
});

onUnmounted(() => {
    if (pollInterval) clearInterval(pollInterval);
    if (map) {
        map.remove();
        map = null;
    }
});
</script>

<style>
/* Leaflet custom tooltip card resetting default styles */
.leaflet-tooltip.driver-tooltip-card {
    background-color: white !important;
    border: 1px solid rgb(226, 232, 240) !important;
    border-radius: 0.75rem !important;
    box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1) !important;
    padding: 0 !important;
}

/* Dark mode adjustment for Leaflet tooltips */
.dark .leaflet-tooltip.driver-tooltip-card {
    background-color: rgb(15, 23, 42) !important;
    border-color: rgb(30, 41, 59) !important;
}

.leaflet-tooltip-top.driver-tooltip-card::before {
    border-top-color: white !important;
}

.dark .leaflet-tooltip-top.driver-tooltip-card::before {
    border-top-color: rgb(15, 23, 42) !important;
}
</style>
