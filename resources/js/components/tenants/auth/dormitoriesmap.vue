<template>
    <Loader ref="loader" />
    <Toastcomponents ref="toast" />
    <NotificationList ref="toastRef" />

    <div class="container-fluid px-4 py-4">
        <div class="row mb-4 animate__animated animate__fadeIn">
            <div class="col-12 text-center">
                <h1 class="display-6 fw-bold text-dark mb-2">Explore <span class="text-info">Dorm Locations</span></h1>
                <p class="text-muted lead mx-auto" style="max-width: 600px;">
                    Discover the perfect stay in Lapu-Lapu and Mandaue. Drag the marker to find options near you.
                </p>
            </div>
        </div>

        <div class="row mb-4 justify-content-center">
            <div class="col-lg-8">
                <div
                    class="d-flex align-items-center gap-3 p-3 bg-info-subtle border border-info-secondary rounded-4 shadow-sm">
                    <div class="bg-white rounded-circle p-2 shadow-sm d-flex align-items-center justify-content-center"
                        style="width: 50px; height: 50px;">
                        <img :src="logoImage" alt="Pin Logo" width="30" height="30" />
                    </div>
                    <div>
                        <h6 class="mb-0 fw-bold text-dark">How to use the Locator</h6>
                        <p class="mb-0 text-muted small">
                            Drag the <strong>DormHub Pin</strong> on the map and drop it on your current or target
                            location. We'll automatically find the closest dormitories for you.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-lg overflow-hidden rounded-4"
                    style="height: 760px; border: 1px solid rgba(0,0,0,0.05) !important;">
                    <div id="map" style="width: 100%; height: 100%;"></div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-lg rounded-4 h-100 d-flex flex-column"
                    style="height: 760px !important; background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(10px);">

                    <div class="p-4 border-bottom bg-white rounded-top-4">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <i class="bi bi-geo-fill text-info fs-4"></i>
                            <h5 class="fw-bold mb-0 text-dark">Nearby Dormitories</h5>
                        </div>
                        <p class="text-muted small mb-0">{{ nearbyDorms.length }} dorms found in this radius</p>
                    </div>

                    <div class="overflow-auto p-3 custom-scrollbar" style="flex-grow: 1;">

                        <div v-if="nearbyDorms.length === 0" class="text-center py-5">
                            <div class="mb-3 opacity-25">
                                <i class="bi bi-building-dash" style="font-size: 4rem;"></i>
                            </div>
                            <h6 class="text-muted fw-normal">No dormitories found nearby.</h6>
                            <p class="small text-muted px-4">Try moving the pin to a more central area or different
                                neighborhood.</p>
                        </div>

                        <div v-else class="d-flex flex-column gap-3">
                            <div v-for="dorm in nearbyDorms" :key="dorm.id"
                                class="dorm-card bg-white border rounded-4 p-2 shadow-sm transition-all"
                                @click="viewDormsDetails(dorm.dormID)">

                                <div class="position-relative">
                                    <img :src="dorm.images?.mainImage || dorm.mainImage || '/images/default-dorm.webp'"
                                        alt="Dorm Image" class="rounded-3 w-100 object-fit-cover"
                                        style="height: 160px;" />

                                    <div class="position-absolute top-0 end-0 m-2">
                                        <span class="badge bg-white text-dark shadow-sm rounded-pill py-2 px-3">
                                            ₱{{ dorm.price ? dorm.price.toLocaleString() : '0' }}
                                        </span>
                                    </div>
                                </div>

                                <div class="p-3">
                                    <div class="d-flex justify-content-between align-items-start mb-1">
                                        <h6 class="fw-bold text-dark text-truncate mb-0" style="max-width: 70%;">{{
                                            dorm.dormName }}</h6>
                                        <span class="badge bg-info-subtle text-info rounded-pill small">
                                            {{ parseFloat(dorm.distance_km).toFixed(2) }} km
                                        </span>
                                    </div>

                                    <p class="text-muted small mb-2 d-flex align-items-center gap-1">
                                        <i class="bi bi-geo-alt"></i> {{ dorm.address }}
                                    </p>

                                    <div class="d-flex align-items-center justify-content-between pt-2 border-top mt-2">
                                        <span class="text-secondary smaller fw-medium"><i
                                                class="bi bi-people-fill me-1"></i> {{ dorm.occupancyType }}</span>
                                        <button
                                            class="btn btn-sm btn-info text-white rounded-pill px-3 fw-bold shadow-sm">
                                            Details
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
/* Smooth Scrollbar for Sidebar */
.custom-scrollbar::-webkit-scrollbar {
    width: 6px;
}

.custom-scrollbar::-webkit-scrollbar-track {
    background: transparent;
}

.custom-scrollbar::-webkit-scrollbar-thumb {
    background: #e0e0e0;
    border-radius: 10px;
}

.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background: #0dcaf0;
}

/* Card Hover Effects */
.dorm-card {
    cursor: pointer;
    border: 1px solid rgba(0, 0, 0, 0.08) !important;
    transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
}

.dorm-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1) !important;
    border-color: #0dcaf0 !important;
}

.smaller {
    font-size: 0.75rem;
}

.transition-all {
    transition: all 0.3s ease;
}

/* Responsive adjustements */
@media (max-width: 991px) {

    #map,
    .card {
        height: 500px !important;
    }
}
</style>
<script>
import axios from 'axios'
import Toastcomponents from '@/components/Toastcomponents.vue';
import Loader from '@/components/loader.vue';
import NotificationList from '@/components/notifications.vue';

export default {
    components: {
        Toastcomponents,
        Loader,
        NotificationList,
    },
    data() {
        return {
            logoImage: 'https://capstonedormhubdeploy1-production.up.railway.app/images/Logo/logo.png',
            map: null,
            draggableMarker: null,
            nearbyDorms: [],
            markers: [],
            allDorms: '',
            selectedPriceRange: '',
            selectedGenderType: '',
            isPrice: false,
            notifications: [],
            receiverID: '',
            tenant_id: '',
        }
    },
    name: "DormMap",
    mounted() {

        // Load Google Maps script dynamically
        if (!window.google || !window.google.maps) {
            const script = document.createElement("script");
            script.src =
                "https://maps.googleapis.com/maps/api/js?key=AIzaSyCbVSKsv35IGFWYg9C96B5swf6UaVj9IGQ&callback=initMap";
            script.async = true;
            window.initMap = () => this.initMap(); // 👈 Fix here

            document.head.appendChild(script);

        } else {
            this.initMap();

        }
        this.tenant_id = window.tenant_id;

        this.subscribeToNotifications();

    },
    methods: {
        subscribeToNotifications() {
            if (this.hasSubscribed) return;
            this.hasSubscribed = true;

            this.receiverID = this.tenant_id;
            Echo.private(`notifications.${this.tenant_id}`)
                .subscribed(() => {
                    console.log('✔ Subscribed!');
                })
                .listen('.NewNotificationEvent', (e) => {
                    this.notifications.unshift(e); // save for list
                    this.$refs.toastRef.pushNotification({
                        title: e.title || 'New Notification',
                        message: e.message,
                        color: 'success',
                    });
                });
        },

        viewDormsDetails(dormitoryId) {
            this.tenant_id = window.tenant_id;
            window.location.href = `/room-details/${dormitoryId}/${this.tenant_id}`;
        },

        initMap() {
            const mandaue = { lat: 10.3283, lng: 123.9385 };   // Approximate center of Mandaue
            const lapuLapu = { lat: 10.3090, lng: 123.9494 };  // Lapu-Lapu center
            const centerBetween = {
                lat: (mandaue.lat + lapuLapu.lat) / 2,
                lng: (mandaue.lng + lapuLapu.lng) / 2
            };
            this.map = new google.maps.Map(document.getElementById("map"), {
                zoom: 15,
                center: centerBetween,
                draggable: true,
                zoomControl: true,
                scrollwheel: true,
                disableDoubleClickZoom: false
            });
            this.fetchNearbyDorms(centerBetween.lat, centerBetween.lng);
            this.draggableMarker = new google.maps.Marker({
                position: centerBetween,
                map: this.map,
                draggable: true,
                animation: google.maps.Animation.DROP,
                title: "Drag me!",
                icon: {
                    url: "http://maps.google.com/mapfiles/ms/icons/red-dot.png",
                    scaledSize: new google.maps.Size(50, 50)
                },
            });

            this.draggableMarker.addListener('dragstart', () => {
                this.draggableMarker.setAnimation(google.maps.Animation.BOUNCE);
            });

            this.draggableMarker.addListener('dragend', (e) => {
                const lat = e.latLng.lat();
                const lng = e.latLng.lng();
                this.fetchNearbyDorms(lat, lng);
            });
        },
        async fetchNearbyDorms(lat, lng) {
            try {
                this.$refs.loader.loading = true;
                const response = await axios.get(`nearby-dorms`, {
                    params: { lat, lng }
                });
                this.clearMarkers();

                if (response.data.status === "success") {
                    this.allDorms = response.data.data;
                    this.selectedPriceRange = '';
                    this.selectedGenderType = '';
                    this.isPrice = false;
                    this.nearbyDorms = this.allDorms.filter(dorm => parseFloat(dorm.distance_km) <= 2);

                    const bounds = this.map.getBounds(); // Get current visible map area
                    this.nearbyDorms.forEach(dorm => {
                        const lat = parseFloat(dorm.latitude);
                        const lng = parseFloat(dorm.longitude);
                        const km = parseFloat(dorm.distance_km);
                        if (km > 2) return;

                        const latLng = new google.maps.LatLng(lat, lng);
                        if (bounds && !bounds.contains(latLng)) return;

                        // Check if the dorm is within the map bounds
                        const marker = new google.maps.Marker({
                            position: { lat, lng },
                            map: this.map,
                            icon: {
                                url: 'http://maps.google.com/mapfiles/ms/icons/blue-dot.png', // Default red pin
                                scaledSize: new google.maps.Size(40, 40)
                            },
                            title: `${dorm.dormName} (${dorm.distance_km} km)`
                        });


                        const infoWindow = new google.maps.InfoWindow({
                            content: `
                            <div style="max-width: 250px;">
                                <h6>${dorm.dormName}</h6>
                                <p style="margin:0;">${dorm.address}</p>
                                <small><b>Distance:</b> ${dorm.distance_km} km</small>
                            </div>`
                        });

                        marker.addListener("click", () => {
                            infoWindow.open(this.map, marker);
                        });

                        this.markers.push(marker);


                    });
                    this.$refs.loader.loading = false;
                }
            } catch (error) {
                console.error('Error fetching dorms:', error);
                this.nearbyDorms = [];
                this.allDorms = null;
                this.clearMarkers();
                this.$refs.loader.loading = false;

            }
        },
        clearMarkers() {
            if (this.markers && this.markers.length > 0) {
                this.markers.forEach(marker => {
                    if (marker && typeof marker.setMap === 'function') {
                        marker.setMap(null); // removes marker from map
                    }
                });
            }
            this.markers = []; // Clear tracking

        },

        onDragStart(event) {
            this.offsetX = event.offsetX;
            this.offsetY = event.offsetY;
        },
        onDragEnd(event) {
            const containerRect = event.target.closest('.row').getBoundingClientRect();
            this.pinX = event.pageX - containerRect.left - this.offsetX;
            this.pinY = event.pageY - containerRect.top - this.offsetY;
        },
    }
}
</script>
<style></style>