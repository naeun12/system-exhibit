<template>
    <NotificationList ref="toastRef" />

    <div class="offcanvas offcanvas-start rounded-end-4 border-0 shadow-lg" data-bs-backdrop="static" tabindex="-1"
        id="staticBackdrop" aria-labelledby="staticBackdropLabel">
        <div class="offcanvas-header bg-gradient-info text-white shadow-sm py-4">
            <h5 class="offcanvas-title fw-bold d-flex align-items-center" id="staticBackdropLabel">
                <div class="icon-box bg-white text-info rounded-circle me-3 shadow-sm">
                    <i class="bi bi-stars"></i>
                </div>
                Recommended for You
            </h5>
            <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="offcanvas"
                aria-label="Close"></button>
        </div>

        <div class="offcanvas-body p-3 bg-light-subtle">
            <div v-if="loading" class="d-flex flex-column justify-content-center align-items-center"
                style="height: 300px;">
                <div class="spinner-grow text-info mb-3" role="status"></div>
                <span class="text-muted fw-medium">Curating your best matches...</span>
            </div>

            <div v-else class="d-flex flex-column gap-4 pb-5">
                <div v-for="(dorm, index) in genderPersonalized" :key="index"
                    class="card dorm-card-modern shadow-sm border-0 rounded-4 overflow-hidden bg-white">

                    <div class="position-relative">
                        <img :src="dorm?.images?.mainImage || dorm?.mainImage || 'https://via.placeholder.com/320x200'"
                            class="card-img-top object-fit-cover" style="height: 200px;">
                        <div class="price-tag-floating">
                            ₱ {{dorm?.rooms?.length ? Math.min(...dorm.rooms.map(r => r.price)) : 'N/A'}}
                        </div>
                    </div>

                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h6 class="fw-bold text-dark mb-0 text-truncate" style="max-width: 70%;">{{ dorm.dormName }}
                            </h6>
                            <span class="badge rounded-pill shadow-sm" :class="{
                                'bg-soft-primary text-primary': dorm.occupancyType.includes('Male'),
                                'bg-soft-pink text-pink': dorm.occupancyType.includes('Female'),
                                'bg-soft-warning text-dark': dorm.occupancyType.includes('Mixed')
                            }">
                                {{ dorm.occupancyType || 'Unspecified' }}
                            </span>
                        </div>

                        <p class="text-muted small mb-3">
                            <i class="bi bi-geo-alt-fill text-danger me-1"></i>{{ dorm.address || 'No address available.' }}
                        </p>

                        <div class="mb-3">
                            <div class="d-flex flex-wrap gap-1 mt-1">
                                <template v-if="dorm.amenities && dorm.amenities.length > 0">
                                    <span v-for="amenity in dorm.amenities" :key="amenity.id" class="badge-custom-sm"
                                        :class="tenant.preferred_amenities.includes(amenity.id) ? 'matched' : 'standard'">
                                        {{ amenity.aminityName }}
                                    </span>
                                </template>
                            </div>
                        </div>

                        <button class="btn btn-info w-100 rounded-pill text-white fw-bold shadow-sm py-2 mt-2"
                            @click="viewDorms(dorm.dormID)">
                            View Details <i class="bi bi-arrow-right-short ms-1"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div v-if="afterpersonalized" class="custom-overlay">
        <div v-if="showafterWelcome"
            class="welcome-card-modern text-center p-5 shadow-lg animate__animated animate__zoomIn">
            <div class="success-check-circle mb-4 mx-auto">
                <i class="bi bi-check-lg"></i>
            </div>
            <h2 class="fw-bold text-dark mb-2">Preferences Updated!</h2>
            <p class="text-muted mb-4">Finding perfect dorms in <span class="text-primary fw-bold">{{ preferredLocation
                    }}</span> within <span class="text-success fw-bold">₱{{ preferredPrice }}</span>.</p>
            <div class="spinner-border spinner-border-sm text-info me-2"></div>
            <span class="small text-uppercase tracking-widest fw-bold">Refreshing results</span>
        </div>
    </div>

    <div v-if="!isPersonalized">
        <div v-if="showWelcome" class="hero-welcome-overlay">
            <div class="text-center text-white animate__animated animate__fadeInUp">
                <h1 class="display-3 fw-bold mb-0">Welcome to <span class="text-info">DormHub</span></h1>
                <p class="fs-4 fw-light opacity-75">Your journey to a better living starts here.</p>
                <div class="sequential-text-container mt-4">
                    <span v-if="showText[0]"
                        class="badge bg-white text-dark rounded-pill px-4 py-2 mx-2 shadow animate__animated animate__fadeIn">Find
                        Your Dorm</span>
                    <span v-if="showText[1]"
                        class="badge bg-info text-white rounded-pill px-4 py-2 mx-2 shadow animate__animated animate__fadeIn">Book
                        Now</span>
                </div>
            </div>
        </div>

        <div v-if="showModal" class="modal fade show d-block" tabindex="-1"
            style="background: rgba(0,0,0,0.8); backdrop-filter: blur(8px);">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content rounded-5 border-0 shadow-2xl overflow-hidden">
                    <div class="modal-header border-0 p-4 pb-0">
                        <h4 class="fw-bold mb-0 text-dark">Tailor Your Experience</h4>
                    </div>
                    <div class="modal-body p-4">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted text-uppercase">Monthly Budget</label>
                                <div class="input-group-custom">
                                    <i class="bi bi-wallet2"></i>
                                    <input type="number" v-model.number="preferredPrice" placeholder="Maximum ₱">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted text-uppercase">Preferred Area</label>
                                <div class="input-group-custom">
                                    <i class="bi bi-geo-alt"></i>
                                    <select v-model="preferredLocation">
                                        <option value="" disabled>Select Location</option>
                                        <option value="Mandaue">Mandaue City</option>
                                        <option value="Lapu-Lapu">Lapu-Lapu City</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12 mt-4">
                                <label class="form-label fw-bold small text-muted text-uppercase d-block mb-3">Preferred
                                    Amenities</label>
                                <div class="tag-cloud border rounded-4 p-3 bg-light">
                                    <button v-for="amenity in aminitiesList" :key="amenity.id" class="tag-btn"
                                        :class="{ 'active': preferredAmenities.includes(amenity.id) }"
                                        @click="toggleAmenity(amenity.id)">
                                        {{ amenity.aminityName }}
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="text-center mt-5">
                            <button @click="updateSubmitPersonalized"
                                class="btn btn-info btn-lg rounded-pill px-5 text-white fw-bold shadow">
                                Let's Find My Dorm
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <nav class="sticky-top mx-3 my-3">
        <div class="glass-nav py-2 px-4 shadow-sm border-0">
            <ul class="nav justify-content-center gap-2">
                <li class="nav-item" v-for="(item, idx) in [
                    { label: 'Bookings', icon: 'calendar-check', action: viewBooking },
                    { label: 'Payment', icon: 'cash-coin', action: viewPayment },
                    { label: 'My Rooms', icon: 'house-door', action: viewMyrooms },
                    { label: 'Reservations', icon: 'journal-text', action: viewReservation },
                    { label: 'Notifications', icon: 'bell', action: viewnotifications },
                ]" :key="idx">
                    <a href="#" @click.prevent="item.action" class="nav-pill-link">
                        <i :class="'bi bi-' + item.icon"></i>
                        <span>{{ item.label }}</span>
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="container-fluid px-4">
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="map-wrapper shadow-sm rounded-5 overflow-hidden border">
                    <div class="map-header p-3 bg-white border-bottom d-flex justify-content-between">
                        <span class="fw-bold">Mandaue City Map</span>
                        <span class="badge bg-info-subtle text-info">Explore Area</span>
                    </div>
                    <div id="map-mandaue" style="height: 400px;"></div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="map-wrapper shadow-sm rounded-5 overflow-hidden border">
                    <div class="map-header p-3 bg-white border-bottom d-flex justify-content-between">
                        <span class="fw-bold">Lapu-Lapu City Map</span>
                        <span class="badge bg-info-subtle text-info">Explore Area</span>
                    </div>
                    <div id="map" style="height: 400px;"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid px-4 py-5 mt-4">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="fw-bold text-dark mb-1">Top Rated Dormitories</h2>
                <p class="text-muted mb-0">The highest customer satisfaction scores in the city.</p>
            </div>
            <i class="bi bi-trophy text-warning fs-1 opacity-25"></i>
        </div>

        <div class="row g-4">
            <div class="col-xl-6" v-if="topDorms.length > 0">
                <div class="featured-dorm-card h-100 shadow-lg rounded-5 overflow-hidden position-relative"
                    @click="viewDorms(topDorms[0].dorm.dormID)">
                    <img :src="topDorms[0].dorm.images?.mainImage || '/default-image.jpg'" class="featured-img">
                    <div class="featured-overlay p-4 d-flex flex-column justify-content-end">
                        <div class="rating-badge"><i class="bi bi-star-fill text-warning me-1"></i> {{
                            Number(topDorms[0].avg_rating).toFixed(1) }}</div>
                        <h3 class="fw-bold text-white mb-1">{{ topDorms[0].dorm.dormName }}</h3>
                        <p class="text-white-50 small mb-3"><i class="bi bi-geo-alt me-1"></i> {{
                            topDorms[0].dorm.address
                            }}</p>
                        <button class="btn btn-light rounded-pill btn-sm fw-bold px-4"
                            style="width: fit-content;">Explore
                            Now</button>
                    </div>
                </div>
            </div>

            <div class="col-xl-6">
                <div class="row g-4">
                    <div class="col-12" v-if="topDorms.length > 1">
                        <div class="card secondary-dorm-card border-0 shadow-sm rounded-4 overflow-hidden"
                            @click="viewDorms(topDorms[1].dorm.dormID)">
                            <div class="row g-0">
                                <div class="col-4">
                                    <img :src="topDorms[1].dorm.images?.mainImage"
                                        class="img-fluid h-100 object-fit-cover">
                                </div>
                                <div class="col-8 p-3">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <h5 class="fw-bold text-dark mb-0">{{ topDorms[1].dorm.dormName }}</h5>
                                        <span class="text-warning fw-bold small">⭐ {{
                                            Number(topDorms[1].avg_rating).toFixed(1) }}</span>
                                    </div>
                                    <p class="text-muted small mb-2 text-truncate">{{ topDorms[1].dorm.address }}</p>
                                    <button class="btn btn-outline-info btn-sm rounded-pill">Details</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6" v-for="dorm in topDorms.slice(2, 4)" :key="dorm.fkdormID">
                        <div class="card tertiary-dorm-card border-0 shadow-sm rounded-4 overflow-hidden h-100"
                            @click="viewDorms(dorm.dorm.dormID)">
                            <img :src="dorm.dorm.images?.mainImage" class="card-img-top"
                                style="height: 120px; object-fit: cover;">
                            <div class="p-3">
                                <h6 class="fw-bold text-dark text-truncate mb-1">{{ dorm.dorm.dormName }}</h6>
                                <div class="d-flex justify-content-between align-items-center mt-2">
                                    <span class="small text-warning">⭐ {{ Number(dorm.avg_rating).toFixed(1) }}</span>
                                    <button
                                        class="btn btn-link btn-sm p-0 text-info text-decoration-none fw-bold">View</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="fab-container">
        <button type="button" class="btn-fab main-fab" data-bs-toggle="offcanvas" data-bs-target="#staticBackdrop">
            <i class="bi bi-magic"></i>
            <span class="fab-label">Matches</span>
        </button>

        <button v-if="isPersonalized" @click="openPreferences" class="btn-fab settings-fab mt-2">
            <i class="bi bi-sliders"></i>
            <span class="fab-label">Filters</span>
        </button>
    </div>
</template>

<style scoped>
/* Glassmorphism Navigation */
.glass-nav {
    background: rgba(255, 255, 255, 0.85);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    border: 1px solid rgba(255, 255, 255, 0.3);
}

.nav-pill-link {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 8px 16px;
    color: #6c757d;
    text-decoration: none;
    font-size: 0.75rem;
    font-weight: 600;
    transition: 0.3s;
    border-radius: 12px;
}

.nav-pill-link:hover {
    background: #0dcaf015;
    color: #0dcaf0;
}

.nav-pill-link i {
    font-size: 1.4rem;
    margin-bottom: 2px;
}

/* FAB Styles */
.fab-container {
    position: fixed;
    bottom: 30px;
    right: 30px;
    display: flex;
    flex-direction: column;
    z-index: 2000;
}

.btn-fab {
    width: 60px;
    height: 60px;
    border-radius: 30px;
    border: none;
    color: white;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    position: relative;
}

.main-fab {
    background: linear-gradient(135deg, #0dcaf0, #0aa2c0);
}

.settings-fab {
    background: #198754;
    width: 50px;
    height: 50px;
    margin-left: 5px;
}

.fab-label {
    position: absolute;
    right: 70px;
    background: #333;
    padding: 4px 12px;
    border-radius: 8px;
    font-size: 0.8rem;
    opacity: 0;
    pointer-events: none;
    transition: 0.3s;
}

.btn-fab:hover .fab-label {
    opacity: 1;
    right: 80px;
}

.btn-fab:hover {
    transform: scale(1.1);
}

/* Custom Badge Styles */
.badge-custom-sm {
    font-size: 0.7rem;
    padding: 4px 10px;
    border-radius: 20px;
    font-weight: 600;
}

.badge-custom-sm.matched {
    background: #198754;
    color: white;
}

.badge-custom-sm.standard {
    background: #e9ecef;
    color: #6c757d;
}

/* Input Custom */
.input-group-custom {
    display: flex;
    align-items: center;
    background: #f8f9fa;
    border: 2px solid #eee;
    padding: 12px 18px;
    border-radius: 15px;
    transition: 0.3s;
}

.input-group-custom:focus-within {
    border-color: #0dcaf0;
    background: white;
}

.input-group-custom i {
    color: #0dcaf0;
    margin-right: 12px;
}

.input-group-custom input,
.input-group-custom select {
    border: none;
    background: transparent;
    width: 100%;
    outline: none;
    font-weight: 500;
}

/* Featured Card Hover */
.featured-dorm-card {
    cursor: pointer;
    transition: 0.4s;
}

.featured-dorm-card:hover {
    transform: translateY(-10px);
}

.featured-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: 0.6s;
}

.featured-dorm-card:hover .featured-img {
    transform: scale(1.1);
}

.featured-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(transparent, rgba(0, 0, 0, 0.8));
}

/* Tag Cloud */
.tag-btn {
    border: 1px solid #dee2e6;
    background: white;
    padding: 6px 15px;
    border-radius: 20px;
    font-size: 0.85rem;
    margin: 4px;
    transition: 0.3s;
}

.tag-btn.active {
    background: #198754;
    color: white;
    border-color: #198754;
}

/* Colors */
.bg-soft-primary {
    background: #e7f5ff;
}

.bg-soft-pink {
    background: #fff0f6;
}

.bg-soft-warning {
    background: #fff9db;
}

.text-pink {
    color: #d63384;
}

/* Custom Success Overlay */
.custom-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(5px);
    z-index: 3000;
    display: flex;
    align-items: center;
    justify-content: center;
}

.success-check-circle {
    width: 80px;
    height: 80px;
    background: #198754;
    color: white;
    font-size: 3rem;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}
</style>
<script>
import axios from 'axios';
import Loader from '@/components/loader.vue';
import NotificationList from '@/components/notifications.vue';
import { get } from 'lodash';

export default {
    components: {
        Loader,
        NotificationList,
    },
    data() {
        return {
            rooms: [],
            tenant_id: '',
            tenant: {
                preferred_amenities: [],
                preferred_features: [],
                preferred_rules: []
            },
            notifications: [],
            receiverID: '',
            topDorms: [],
            genderPersonalized: [],
            preferredPrice: null,
            preferredLocation: "",
            showModal: false,
            showWelcome: true,
            showafterWelcome: false,
            showText: [false, false], 
            isPersonalized: true,
            afterpersonalized: false,
            aminitiesList: {},
            featuresList: {},
            amenitiesList: {},
            preferredAmenities: [], 
            preferredRules: [],
            preferredFeature: [],
            loading: false,

        };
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

        viewDorms(dormID) {
            this.tenant_id = window.tenant_id;            
            window.location.href = `/room-details/${dormID}/${this.tenant_id}`;
        },
        viewBooking() {
            this.tenant_id = window.tenant_id;
            window.location.href = `/view/booking/${this.tenant_id}`;

        },
        viewPayment() {
            this.tenant_id = window.tenant_id;
            window.location.href = `/view/payment/${this.tenant_id}`;

        },
        viewMyrooms() {
            this.tenant_id = window.tenant_id;
            window.location.href = `/view/myrooms/${this.tenant_id}`;

        },
        viewReservation() {
            this.tenant_id = window.tenant_id;
            window.location.href = `/view/reservation/${this.tenant_id}`;

        },
        viewnotifications() {
            this.tenant_id = window.tenant_id;
            window.location.href = `/view/notifications/${this.tenant_id}`;
        },
        async genderPreferencePersonalize() {
            try {

                const response = await axios.get(`/gender-preference-dorms/${this.tenant_id}`);
                this.genderPersonalized = response.data.dorms;
                console.log(this.genderPersonalized);
            } catch (error) {
                console.error(error);
            }
        },
        initMap() {
            this.tenant_id = window.tenant_id;

            const lapuLapu = { lat: 10.3090, lng: 123.9494 };
            const mandaue = { lat: 10.3339, lng: 123.9222 };

            const customStyle = [
                {
                    featureType: "poi",
                    elementType: "labels",
                    stylers: [{ visibility: "off" }]
                }
            ];

            const mapLapu = new google.maps.Map(document.getElementById("map"), {
                zoom: 13,
                center: lapuLapu,
                draggable: false,
                disableDoubleClickZoom: true,
                mapTypeControl: false,
                fullscreenControl: false,
                mapTypeId: 'terrain',
                styles: customStyle
            });

            const mapMandaue = new google.maps.Map(document.getElementById("map-mandaue"), {
                zoom: 14,
                center: mandaue,
                draggable: false,
                disableDoubleClickZoom: true,
                mapTypeControl: false,
                fullscreenControl: false,
                mapTypeId: 'terrain',
                styles: customStyle
            });

            const infoWindow = new google.maps.InfoWindow();

            // Fetch Lapu-Lapu Dorms
            axios.get('/tenant/dorms/lapu-lapu')
                .then(response => {
                    response.data.forEach(dorm => {
                        const marker = new google.maps.Marker({
                            position: {
                                lat: parseFloat(dorm.latitude),
                                lng: parseFloat(dorm.longitude)
                            },
                            map: mapLapu,
                            title: dorm.dorm_name, // Shown on hover
                            icon: {
                                url: '/images/tenant/allimagesResouces/dormmap.webp',
                                scaledSize: new google.maps.Size(40, 40)
                            }
                        });

                        const content = `
    <div style="
        width: 250px;
        height: 250px;
        border-radius: 12px;
        overflow: hidden;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        transition: transform 0.3s ease;
        background: #fefefe;
        display: flex;
        flex-direction: column;">
        
        <img src="${dorm.images.mainImage}" alt="Dorm Image"
            style="width: 100%; height: 150px; object-fit: cover; border-bottom: 1px solid #ddd;">
        
        <div class="mb-3" style=" flex: 1;">
            <div style="font-size: 17px; font-weight: 600; color: #2c3e50;">
                🏠 ${dorm.dormName}
            </div>
            <div class="mt-2">
                <a href="/room-details/${dorm.dormID}/${this.tenant_id}" class="btn btn-primary w-100" style="font-size: 14px;">View Details</a>
            </div>
        </div>
    </div>
`;


                        marker.addListener("click", () => {
                            infoWindow.setContent(content);
                            infoWindow.open(mapLapu, marker);
                        });
                    });
                })
                .catch(error => {
                    console.error('Error fetching Lapu-Lapu dorms:', error);
                });

            // Fetch Mandaue Dorms
            axios.get('/tenant/dorms/mandaue')
                .then(response => {
                    response.data.forEach(dorm => {
                        const marker = new google.maps.Marker({
                            position: {
                                lat: parseFloat(dorm.latitude),
                                lng: parseFloat(dorm.longitude)
                            },
                            map: mapMandaue,
                            title: dorm.dorm_name, // Shown on hover
                            icon: {
                                url: '/images/tenant/allimagesResouces/dormmap.webp',
                                scaledSize: new google.maps.Size(40, 40)
                            }
                        });

                        const content = `
                      <div style="
        width: 250px;
        height: 250px;
        border-radius: 12px;
        overflow: hidden;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        transition: transform 0.3s ease;
        background: #fefefe;
        display: flex;
        flex-direction: column;">

        <img src="${dorm.images.mainImage}" alt="Dorm Image"
            style="width: 100%; height: 150px; object-fit: cover; border-bottom: 1px solid #ddd;">
        
        <div class="mb-3" style=" flex: 1;">
            <div style="font-size: 17px; font-weight: 600; color: #2c3e50;">
                🏠 ${dorm.dormName}
            </div>
            <div class="mt-2">
                <a href="/room-details/${dorm.dormID}/${this.tenant_id}" class="btn btn-primary w-100" style="font-size: 14px;">View Details</a>
            </div>
        </div>
    </div>
`;

                        marker.addListener("click", () => {
                            infoWindow.setContent(content);
                            infoWindow.open(mapMandaue, marker);
                        });
                    });
                })
                .catch(error => {
                    console.error('Error fetching Mandaue dorms:', error);
                });
        },
        async fetchTopRatedDorms() {
            try {
                const response = await axios.get('/api/top-rated-dorms');
                // Convert avg_rating to number
                this.topDorms = response.data.map(dorm => ({
                    ...dorm,
                    avg_rating: Number(dorm.avg_rating)
                }));
            } catch (error) {
                console.error(error);
            }
        },
        async getTenant() { 
            try {
                const response = await axios.get('/get/preferred-tenants');
                this.isPersonalized = response.data.tenant.isPersonalized;
                this.preferredLocation = response.data.tenant.preferred_location;
                this.preferredPrice = response.data.tenant.preferred_room_price;
               
            }
            catch (error) {

            }
        },
        async updateSubmitPersonalized() {
            try {
                const payload = {
                    preferredAmenities: this.preferredAmenities,
                    preferredFeature: this.preferredFeature,
                    preferredRules: this.preferredRules,
                    preferredPrice: this.preferredPrice,
                    preferredLocation: this.preferredLocation
                };

                const response = await axios.post('/update/submit-personalized', payload);
                this.showModal = false;
                this.afterpersonalized = true;
                this.showafterWelcome = true;
                this.genderPreferencePersonalize();


                setTimeout(() => {
                    if (this.$refs.loader) {
                        this.$refs.loader.loading = false;
                    }
                    this.showafterWelcome = false;
                    this.afterpersonalized = false;
                }, 3000); // 3 seconds
            } catch (error) {
                console.error('Error saving preferences:', error);
            }
        },

       async welcomeLoader() { 
           await this.getTenant();
            this.showWelcome = true;
            // Simulate delay
            setTimeout(() => {
                this.showWelcome = false;
                this.showModal = true;
            }, 3000); // 3 seconds
        },
      
    

        startSequence() {
            // Show "Find Your Dorm" after 1 second
            setTimeout(() => {
                this.showText[0] = true;
            }, 1000);

            // Show "Book Now" after 2.5 seconds
            setTimeout(() => {
                this.showText[1] = true;
            }, 1000);
        },
        openPreferences() {
            this.showModal = true;
            this.showWelcome = false;
            this.isPersonalized = false;

        },
        async getPreferences() {
            try {
                this.loading = true;
                const response = await axios.get('/get/room-and-dorm-personalized');
                // Direct assignment (no map)
                this.rulesList = response.data.rulesarray || [];
                this.featuresList = response.data.featureArray || [];
                this.aminitiesList = response.data.amenitiesArray || [];
                this.loading = false;

            } catch (error) {
                console.error('Error fetching preferences:', error);
            }
            finally {
                this.loading = false;
            }
        },
        toggleAmenity(id) {
            const index = this.preferredAmenities.indexOf(id);
            if (index === -1) {
                this.preferredAmenities.push(id);
            } else {
                this.preferredAmenities.splice(index, 1);
            }
        },
        toggleFeature(id) {
            const index = this.preferredFeature.indexOf(id);
            if (index === -1) {
                this.preferredFeature.push(id);
            } else {
                this.preferredFeature.splice(index, 1);
            }
        },
        toggleRule(id) {
            const index = this.preferredRules.indexOf(id);
            if (index === -1) {
                this.preferredRules.push(id);
            } else {
                this.preferredRules.splice(index, 1);
            }
        },

    },
    mounted() {
        // Load Google Maps script dynamically
        const script = document.createElement("script");
        script.src = "https://maps.googleapis.com/maps/api/js?key=AIzaSyCbVSKsv35IGFWYg9C96B5swf6UaVj9IGQ&callback=initMap";
        script.async = true;
        script.defer = true;
        document.head.appendChild(script);

        // Attach initMap function globally
        window.initMap = this.initMap;
        this.tenant_id = window.tenant_id;
        this.getPreferences();
        this.subscribeToNotifications();
        this.genderPreferencePersonalize();
        this.fetchTopRatedDorms();
        this.welcomeLoader();
        this.startSequence();


    },
}
</script>
<style scoped>
.welcome-section {
    background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(11, 166, 177, 0.5));
}


.sequential-text span {
    opacity: 0;
    transform: translateY(-10px);
    animation: textFadeIn 0.5s forwards;
}

.sequential-text span:nth-child(1) {
    animation-delay: 0.3s;
}

.sequential-text span:nth-child(2) {
    animation-delay: 0.6s;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: scale(0.95);
    }

    to {
        opacity: 1;
        transform: scale(1);
    }
}

@keyframes textFadeIn {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}


/* Header animation */
.animated-header {
    opacity: 0;
    transform: translateY(-20px);
    animation: fadeSlideIn 0.6s ease forwards;
}

/* Text sequential fade-in */
.animated-text {
    opacity: 0;
    transform: translateY(10px);
    animation: textFadeIn 0.6s forwards;
}

/* Keyframes */
@keyframes fadeSlideIn {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes textFadeIn {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Sequential animation using delay */
.animated-text:nth-child(1) {
    animation-delay: 0.2s;
}

.animated-text:nth-child(2) {
    animation-delay: 0.5s;
}

.animated-text:nth-child(3) {
    animation-delay: 0.8s;
}
.hover-shadow:hover {
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25) !important;
    transform: translateY(-2px);
    transition: all 0.2s ease;
}

.card-body .badge {
    font-size: 0.75rem;
    max-width: 100%;
}
</style>
