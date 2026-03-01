<template>
    <div v-if="this.is_deactivated === 0">
        <Loader ref="loader" />
        <Toastcomponents ref="toast" />
        <NotificationList ref="toastRef" />

        <div class="container-fluid py-4 bg-light" v-if="dorm">
            <div class="row mb-4 align-items-center bg-white shadow-sm border rounded-4 px-4 py-3 mx-1">
                <div class="col-12 col-md-8">
                    <nav aria-label="breadcrumb" class="mb-1">
                        <ol class="breadcrumb mb-0 small text-uppercase fw-bold letter-spacing-1">
                            <li class="breadcrumb-item text-primary">Dormitory Listing</li>
                            <li class="breadcrumb-item active">{{ dorm.dorm.buildingType }}</li>
                        </ol>
                    </nav>
                    <h2 class="fw-bold text-dark mb-1">{{ this.landlordname }}</h2>
                    <p class="text-muted mb-0 small">
                        <i class="bi bi-calendar-event me-1"></i> Listed on {{ formatDate(dorm.dorm.created_at) }}
                    </p>
                </div>
                <div class="col-12 col-md-4 d-flex flex-wrap gap-2 justify-content-md-end mt-3 mt-md-0">
                    <button class="btn btn-primary px-4 py-2 rounded-pill shadow-sm fw-bold d-flex align-items-center"
                        @click="askAI">
                        <i class="bi bi-stars me-2"></i> Smart Guide
                    </button>
                    <button class="btn btn-outline-dark px-4 py-2 rounded-pill fw-bold d-flex align-items-center"
                        @click="messagePage">
                        <i class="bi bi-chat-dots-fill me-2"></i> Message
                    </button>
                </div>
            </div>

            <div class="row g-4 mx-1">
                <div class="col-12 col-lg-4">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                        <div class="position-relative">
                            <img :src="mainImage" alt="Main Image" class="w-100"
                                style="height: 320px; object-fit: cover;" />
                            <div class="position-absolute top-0 end-0 m-3">
                                <span class="badge bg-white text-dark shadow-sm px-3 py-2 rounded-pill fw-bold">
                                    <i class="bi bi-camera me-1"></i> {{ images.length }} Photos
                                </span>
                            </div>
                        </div>
                        <div class="card-body bg-white p-2">
                            <div class="d-flex gap-2 overflow-auto pb-2 custom-scrollbar">
                                <div v-for="(img, index) in images" :key="index" class="flex-shrink-0">
                                    <img :src="img" class="rounded-3 border-2 clickable-thumbnail"
                                        :class="{ 'border-primary': mainImage === img, 'border-transparent': mainImage !== img }"
                                        @click="changeMainImage(img)"
                                        style="width: 80px; height: 65px; object-fit: cover; cursor: pointer; transition: 0.3s;" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="card-header bg-white py-3">
                            <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-geo-alt text-danger me-2"></i>Location
                            </h6>
                        </div>
                        <div id="map" style="width: 100%; height: 220px;"></div>
                    </div>
                </div>

                <div class="col-12 col-lg-5">
                    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <h4 class="fw-bold text-dark mb-0">{{ dorm.dorm.dormName }}</h4>
                            <span
                                :class="['badge rounded-pill px-3 py-2', dorm.dorm.availability === 'Available' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger']">
                                <i
                                    :class="['bi me-1', dorm.dorm.availability === 'Available' ? 'bi-check-circle-fill' : 'bi-x-circle-fill']"></i>
                                {{ dorm.dorm.availability }}
                            </span>
                        </div>
                        <p class="text-muted"><i class="bi bi-geo-alt-fill me-1"></i> {{ dorm.dorm.address.replace('at the back of ', '') }}</p>

                        <div class="row g-3 mb-4">
                            <div class="col-6">
                                <div class="p-3 bg-light rounded-3 h-100">
                                    <small class="text-muted d-block mb-1 text-uppercase fw-bold"
                                        style="font-size: 0.7rem;">Occupancy</small>
                                    <span class="fw-bold text-dark">{{ dorm.dorm.occupancyType }}</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-3 bg-light rounded-3 h-100">
                                    <small class="text-muted d-block mb-1 text-uppercase fw-bold"
                                        style="font-size: 0.7rem;">Available Rooms</small>
                                    <span class="fw-bold text-dark">{{ dorm.dorm.totalRooms > 0 ? dorm.dorm.totalRooms :
                                        'Full' }}</span>
                                </div>
                            </div>
                        </div>

                        <h6 class="fw-bold text-dark mb-2">Description</h6>
                        <p class="text-muted small mb-0" style="line-height: 1.6;">{{ dorm.dorm.description }}</p>
                    </div>

                    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
                        <h6 class="fw-bold text-dark mb-3"><i class="bi bi-tag-fill text-primary me-2"></i>Available
                            Room Options</h6>
                        <div v-if="rooms.length === 0" class="text-muted fst-italic py-3">No room types currently
                            available.</div>
                        <div v-else class="row g-3">
                            <div v-for="room in rooms" :key="room.roomID" class="col-12 col-sm-6">
                                <div class="p-3 rounded-4 border border-light bg-light hover-shadow transition"
                                    style="cursor: pointer;" @click="roomDetails(room.roomID)">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="fw-bold mb-0">{{ room.roomType }}</h6>
                                            <span class="text-primary fw-bold">₱{{ room.price.toLocaleString() }}<small
                                                    class="text-muted fw-normal">/mo</small></span>
                                        </div>
                                        <i class="bi bi-chevron-right text-muted"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
                                <h6 class="fw-bold text-dark mb-3 small text-uppercase">Amenities</h6>
                                <ul class="list-unstyled mb-0">
                                    <li v-for="aminity in displayedAmenities" :key="aminity.id" class="mb-2 small">
                                        <i class="bi bi-check2-circle text-primary me-2"></i> {{ aminity.aminityName }}
                                    </li>
                                </ul>
                                <button v-if="amenities.length > 3"
                                    class="btn btn-link btn-sm text-decoration-none p-0 mt-2 fw-bold"
                                    @click="amenitiesShowMore = !amenitiesShowMore">
                                    {{ amenitiesShowMore ? 'Show Less' : 'Show More' }}
                                </button>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
                                <h6 class="fw-bold text-dark mb-3 small text-uppercase">House Rules</h6>
                                <ul class="list-unstyled mb-0 text-muted">
                                    <li v-for="rule in displayedRulesAndPolicy" :key="rule.id"
                                        class="mb-2 small d-flex align-items-start">
                                        <i class="bi bi-info-circle text-warning me-2 mt-1"></i> {{ rule.rulesName }}
                                    </li>
                                </ul>
                                <button v-if="rulesAndPolicy.length > 3"
                                    class="btn btn-link btn-sm text-decoration-none p-0 mt-2 fw-bold"
                                    @click="rulesAndPolicyShowMore = !rulesAndPolicyShowMore">
                                    {{ rulesAndPolicyShowMore ? 'Show Less' : 'Show More' }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-3">
                    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 text-center bg-white">
                        <h6 class="fw-bold text-dark mb-2">Overall Rating</h6>
                        <div class="text-warning fs-3 mb-1">
                            <i v-for="n in 5" :key="n" :class="getStarClass(n)"></i>
                        </div>
                        <h3 class="fw-bold mb-0">{{ averagePercentage }}%</h3>
                        <p class="text-muted small mb-3">from {{ totalReviewers }} reviewers</p>
                        <button class="btn btn-warning w-100 rounded-pill fw-bold text-white shadow-sm"
                            @click="clickRatingandReview()">
                            Read Reviews
                        </button>
                    </div>

                    <div class="card border-0 shadow-lg rounded-4 p-4 sticky-top" style="top: 20px; z-index: 10;">
                        <h5 class="fw-bold text-dark mb-4 text-center">Inquire Now</h5>
                        <form>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Full Name</label>
                                <div class="row g-2">
                                    <div class="col-6">
                                        <input type="text" v-model="firstname"
                                            class="form-control form-control-sm border-0 bg-light p-2"
                                            placeholder="First" />
                                        <span v-if="errors.firstname" class="text-danger smaller">{{ errors.firstname[0]
                                            }}</span>
                                    </div>
                                    <div class="col-6">
                                        <input type="text" v-model="lastname"
                                            class="form-control form-control-sm border-0 bg-light p-2"
                                            placeholder="Last" />
                                        <span v-if="errors.lastname" class="text-danger smaller">{{ errors.lastname[0]
                                            }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold">Contact Info</label>
                                <input type="text" v-model="contactInfo"
                                    class="form-control form-control-sm border-0 bg-light p-2 mb-2"
                                    placeholder="Phone Number" />
                                <input type="email" v-model="email"
                                    class="form-control form-control-sm border-0 bg-light p-2"
                                    placeholder="Email Address" />
                            </div>

                            <div class="row g-2 mb-4">
                                <div class="col-6">
                                    <label class="form-label small fw-bold">Age</label>
                                    <input type="number" v-model.number="age"
                                        class="form-control form-control-sm border-0 bg-light p-2" />
                                </div>
                                <div class="col-6">
                                    <label class="form-label small fw-bold">Sex</label>
                                    <select v-model="sex" class="form-select form-select-sm border-0 bg-light p-2">
                                        <option value="" disabled>Select</option>
                                        <option>Male</option>
                                        <option>Female</option>
                                    </select>
                                </div>
                            </div>

                            <button type="button" @click="submitTenantInformation"
                                class="btn btn-primary w-100 rounded-pill py-2 fw-bold shadow">
                                Submit Interest
                            </button>
                            <p class="text-center text-muted smaller mt-3 mb-0">Our team will contact you within 24hrs.
                            </p>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div v-if="VisibleImagePostModal" class="modal fade show d-block" tabindex="-1"
            style="background: rgba(15, 23, 42, 0.85); backdrop-filter: blur(5px);">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 rounded-4 overflow-hidden shadow-lg">
                    <div class="modal-header border-0 pb-0">
                        <button type="button" class="btn-close shadow-none" @click="closeImageModal"></button>
                    </div>
                    <div class="modal-body p-4 text-center">
                        <h4 class="fw-bold mb-2 text-dark">Identity Verification</h4>
                        <p class="text-muted mb-4 small">To proceed with booking, please upload a clear image of your
                            valid ID.</p>

                        <div v-if="!idPicturePreview" @click="triggeridPictureImage"
                            class="upload-zone rounded-4 border-2 border-dashed p-5 d-flex flex-column align-items-center"
                            style="cursor: pointer; background: #f8fafc; border-color: #cbd5e1; transition: 0.3s;">
                            <input ref="idPicturesInput" class="d-none" type="file" accept="image/*"
                                @change="handleidPictre" />
                            <i class="bi bi-cloud-arrow-up fs-1 text-primary mb-2"></i>
                            <span class="fw-bold text-dark">Click to Browse</span>
                            <span class="text-muted smaller">JPG, PNG up to 5MB</span>
                        </div>

                        <div v-if="idPicturePreview" class="mt-2 position-relative">
                            <img :src="idPicturePreview" class="img-fluid rounded-4 shadow-sm border"
                                style="max-height: 250px;" />
                            <button type="button" @click="removeidPicture"
                                class="btn btn-danger btn-sm rounded-pill position-absolute top-0 end-0 m-2">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>

                        <button type="button" class="btn btn-primary w-100 py-2 mt-4 rounded-pill fw-bold shadow-sm"
                            :disabled="!idPicturePreview" @click="tenantIdpicture">
                            Next: Select a Room
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div v-if="roomDetailsModal" class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.7);">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">
                    <div class="row g-0">
                        <div class="col-md-5">
                            <div v-if="selectedRoomDetails.roomImages" class="h-100">
                                <img :src="selectedRoomDetails.roomImages" class="w-100 h-100 object-fit-cover"
                                    style="min-height: 300px;">
                            </div>
                            <div v-else
                                class="h-100 d-flex align-items-center justify-content-center bg-light text-muted">
                                <i class="bi bi-image fs-1"></i>
                            </div>
                        </div>
                        <div class="col-md-7">
                            <div class="modal-header border-0 pb-0">
                                <h5 class="fw-bold text-dark mb-0">{{ selectedRoomDetails.roomType }}</h5>
                                <button type="button" class="btn-close shadow-none"
                                    @click="roomDetailsModal = false"></button>
                            </div>
                            <div class="modal-body p-4">
                                <div class="d-flex align-items-center gap-3 mb-4">
                                    <span class="fs-3 fw-bold text-success">₱{{
                                        selectedRoomDetails.price?.toLocaleString() }}</span>
                                    <span
                                        :class="['badge rounded-pill', selectedRoomDetails.availability ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger']">
                                        {{ selectedRoomDetails.availability ? 'Ready to Book' : 'Occupied' }}
                                    </span>
                                </div>
                                <div class="row g-3 mb-4">
                                    <div class="col-6">
                                        <small class="text-muted d-block fw-bold mb-1">Floor Area</small>
                                        <p class="mb-0"><i class="bi bi-aspect-ratio me-2 text-primary"></i>{{
                                            selectedRoomDetails.areaSqm }} sqm</p>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted d-block fw-bold mb-1">Status</small>
                                        <p class="mb-0"><i class="bi bi-house-check me-2 text-primary"></i>{{
                                            selectedRoomDetails.furnishing_status || 'Standard' }}</p>
                                    </div>
                                </div>
                                <h6 class="fw-bold text-dark small text-uppercase mb-3">Room Inclusions</h6>
                                <div class="d-flex flex-wrap gap-2 mb-4">
                                    <span v-for="feature in selectedRoomDetails.features" :key="feature.id"
                                        class="badge bg-light text-dark border rounded-pill px-3 py-2 fw-medium">
                                        <i class="bi bi-star-fill text-warning me-1 small"></i> {{ feature.featureName
                                        }}
                                    </span>
                                </div>
                                <button type="button" class="btn btn-dark w-100 py-2 rounded-pill fw-bold"
                                    @click="roomDetailsModal = false">Continue</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div v-if="askAIModal" class="modal fade show d-block" tabindex="-1"
            style="background: rgba(13, 110, 253, 0.15); backdrop-filter: blur(8px);">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 rounded-4 shadow-lg">
                    <div class="modal-header text-white border-0"
                        style="background: linear-gradient(135deg, #0d6efd 0%, #6610f2 100%);">
                        <h5 class="modal-title d-flex align-items-center fw-bold">
                            <i class="bi bi-stars me-2"></i> Smart Guide Assistant
                        </h5>
                        <button type="button" class="btn-close btn-close-white" @click="askAIModal = false"></button>
                    </div>
                    <div class="modal-body p-4 bg-light">
                        <div v-if="aiResponse" class="mb-4 animate__animated animate__fadeIn">
                            <div class="d-flex align-items-start gap-2">
                                <div class="bg-primary text-white rounded-circle p-2 d-flex shadow-sm">
                                    <i class="bi bi-robot"></i>
                                </div>
                                <div class="bg-white p-3 rounded-4 shadow-sm border border-primary-subtle text-dark"
                                    style="font-size: 0.95rem; line-height: 1.6;">
                                    {{ aiResponse }}
                                </div>
                            </div>
                        </div>
                        <div class="bg-white rounded-4 p-3 shadow-sm border">
                            <label class="form-label fw-bold text-dark small mb-2">Ask a question about {{
                                selectedDormAI.dormName }}</label>
                            <textarea v-model="aiQuestion"
                                class="form-control border-0 bg-light rounded-3 p-3 shadow-none" rows="3"
                                placeholder="Is there a curfew? Are utilities included?"></textarea>
                            <div class="d-flex justify-content-end gap-2 mt-3">
                                <button type="button" class="btn btn-link text-decoration-none text-muted fw-bold small"
                                    @click="askAIModal = false">Close</button>
                                <button type="button" class="btn btn-primary px-4 rounded-pill fw-bold shadow-sm"
                                    @click="sendToAI" :disabled="!aiQuestion.trim()">
                                    <i class="bi bi-send-fill me-2"></i> Ask
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <Modalconfirmation ref="modal" />
    </div>

    <div v-else>
        <div class="d-flex justify-content-center align-items-center vh-100 bg-white">
            <div class="text-center p-5" style="max-width: 450px;">
                <div class="mb-4 text-danger opacity-25">
                    <i class="bi bi-shield-lock-fill" style="font-size: 6rem;"></i>
                </div>
                <h3 class="fw-bold text-dark mb-3">Notice: Temporarily Offline</h3>
                <p class="text-muted mb-4">This listing is currently being reviewed or has been deactivated by the
                    landlord. Please check back later or explore other listings.</p>
                <a href="/" class="btn btn-outline-primary rounded-pill px-5 fw-bold">Return to Search</a>
            </div>
        </div>
    </div>
</template>

<style scoped>
.letter-spacing-1 {
    letter-spacing: 1px;
}

.smaller {
    font-size: 0.75rem;
}

.transition {
    transition: all 0.2s ease-in-out;
}

.hover-shadow:hover {
    transform: translateY(-3px);
    border-color: #0d6efd !important;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
}

.custom-scrollbar::-webkit-scrollbar {
    height: 4px;
}

.custom-scrollbar::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 10px;
}

.clickable-thumbnail:hover {
    opacity: 0.8;
    transform: scale(1.05);
}

.border-transparent {
    border-color: transparent !important;
}

.upload-zone:hover {
    background: #f1f5f9 !important;
    border-color: #0d6efd !important;
    color: #0d6efd !important;
}
</style>


<script>
import axios from 'axios';
import Toastcomponents from '@/components/Toastcomponents.vue';
import Loader from '@/components/loader.vue';
import Modalconfirmation from '@/components/modalconfirmation.vue';
import NotificationList from '@/components/notifications.vue';
import { nextTick } from 'vue';
export default {
    components: {
        Toastcomponents,
        Loader,
        NotificationList,
        Modalconfirmation
    },
    data() {
        return {
            notifications: [],
            receiverID: '',
            landlordname: [],
            landlordImage: null,
            tenant_id: '',
            mainImage: '',
            paymentIcon: '/images/tenant/allimagesResouces/paymentIcon.jpg',
            id_picture: '/images/tenant/allimagesResouces/vector-id-card-icon.jpg',
            payment: {
                gcash: '/images/tenant/allimagesResouces/GCash-Logo.png',
                maya: '/images/tenant/allimagesResouces/maya.png',
                bank_transer: '/images/tenant/allimagesResouces/bank-transfer-logo.png',

            },
            images: [],
            rooms: [],
            filluptenant: [],
            lng: '',
            lat: '',
            roomsDetail: null,
            amenities: [],
            rulesAndPolicy: [],
            visibleRooms: 2,
            landlord_id: '',
            room_id: '',
            selectedRoomId: '',
            firstname: '',
            lastname: '',
            contactInfo: '',
            VisibleImagePostModal: false,
            age: 20,
            sex: '',
            email: '',
            student_picture: "",
            dormitory_id: '',
            dorm: null,
            idPicturePreview: '',
            idPictureFile: null,
            openPaymentModel: false,
            openRoomModal: false,
            openRoomDetailsModal: false,
            errors: {},
            payment_type: '',
            totalCapacity: 0,
            PaymentPicturePreview: '',
            PaymentPictureFile: '',
            amenitiesShowMore: false,
            rulesAndPolicyShowMore: false,
            isImage: true,
            totalReviewers: 0,
            averagePercentage: 0,
            askAIModal: false,
            aiQuestion: '',
            aiResponse: '',
            selectedDormAI: [],
            roomDetailsModal: false,
            selectedRoomDetails: '',
            is_deactivated: 0,
        };
    },
    mounted() {
        nextTick(() => {
            const element = document.getElementById('RoomDetails');
            if (element) {
                this.dormitory_id = element.dataset.dormId;
                this.tenant_id = element.dataset.tenantId;
                this.displayDorms();
                this.dormLocation();
                this.subscribeToNotifications();
                this.fetchStats();
                this.fillupTenant();

            } else {
                console.error("RoomDetails element not found!");
            }
        });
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
        changeMainImage(imgSrc) {
            this.mainImage = imgSrc;
        },
        loadImagesFromData(data) {
            // Collect images from data.dorm.images object, ignoring null or empty strings
            const imgs = [];
            let dormImages = data.dorm.images;

            if (dormImages.mainImage) imgs.push(dormImages.mainImage);
            if (dormImages.secondaryImage) imgs.push(dormImages.secondaryImage);
            if (dormImages.thirdImage) imgs.push(dormImages.thirdImage);

            this.images = imgs;
            this.mainImage = imgs.length > 0 ? imgs[0] : '';
        },

        async displayDorms() {
            try {
                const res = await axios.get('/dorm-details', { params: { dormitory_id: this.dormitory_id } });
                this.loadImagesFromData(res.data);
                this.dorm = res.data;
                this.lat = res.data.dorm.latitude || '';
                this.lng = res.data.dorm.longitude || '';
                this.rooms = res.data.dorm.rooms || [];
                this.amenities = res.data.dorm.amenities || [];
                this.rulesAndPolicy = res.data.dorm.rules_and_policy || [];
                this.landlordname = res.data.landlord?.firstname + ' ' + res.data.landlord?.lastname;
                this.landlord_id = res.data.landlord?.landlordID;
                this.is_deactivated = res.data.landlord?.is_deactivated;
                this.totalCapacity = res.data.totalcapacity;

            } catch (error) {
                console.error("Error fetching dormitory:", error);
            }

        },
        formatDate(dateStr) {
            if (!dateStr) return '';
            const options = { year: 'numeric', month: 'long', day: 'numeric' };
            return new Date(dateStr).toLocaleDateString('en-US', options);
        },

        fillForm() {
            this.firstname = '';
            this.lastname = '';
            this.email = '';
            this.contactInfo = '';
            this.age = '';
            this.sex = '';
            this.idPicturePreview = '';
            this.idPictureFile = '';
            this.selectedRoomId = '';

        },
        getInformationData() {
            const data = {
                firstname: this.firstname,
                lastname: this.lastname,
                email: this.email,
                contactInfo: this.contactInfo,
                age: this.age,
                sex: this.sex,
                idPicturePreview: this.idPicturePreview,
                idPictureFile: this.idPictureFile,
            };
            localStorage.setItem('tenantInfo', JSON.stringify(data)); // ✅ Store it

        },
        async submitTenantInformation() {
            this.$refs.loader.loading = true;
            const formData = new FormData();
            formData.append('firstname', this.firstname);
            formData.append('lastname', this.lastname);
            formData.append('contactInfo', this.contactInfo);
            formData.append('age', this.age);
            formData.append('sex', this.sex);
            formData.append('email', this.email);
            try {
                const response = await axios.post('/tenant-information', formData, {
                    withCredentials: true,
                    headers:
                    {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });
                if (response.data.status === 'success') {
                    this.$refs.loader.loading = false;
                    this.errors = {};
                    this.VisibleImagePostModal = true;

                }
            } catch (error) {
                this.$refs.loader.loading = false;
                if (error.response && error.response.status === 422) {
                    this.errors = error.response.data.errors || {};
                }
            }
        },
        async tenantIdpicture() {
            this.$refs.loader.loading = true;

            const formData = new FormData();
            formData.append('tenant_picture', this.idPictureFile);

            try {
                const response = await axios.post('/tenant-idPicture', formData, {
                    withCredentials: true,
                    headers:
                    {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });
                if (response.data.status === 'success') {
                    const imageUrl = response.data.image_url;

                    const data = {
                        firstname: this.firstname,
                        lastname: this.lastname,
                        email: this.email,
                        contactInfo: this.contactInfo,
                        age: this.age,
                        sex: this.sex,
                        idPicturePreview: this.idPicturePreview,
                        imageUrl: imageUrl,

                    };
                    localStorage.setItem('tenantInfo', JSON.stringify(data));
                    this.$refs.loader.loading = false;
                    this.VisibleImagePostModal = false;
                    window.location.href = `/room-selection/${this.dormitory_id}/${this.tenant_id}`;

                }
            } catch (error) {
                this.$refs.loader.loading = false;
                if (error.response && error.response.status === 422) {
                    const errorMessages = Object.values(error.response.data.errors).flat().join(' ');
                    this.$refs.toast.showToast(errorMessages, 'danger');
                }


            }

        },
        closeImageModal() {
            this.VisibleImagePostModal = false;
            this.idPicturePreview = '';
            this.idPictureFile = '';
            this.isImage = true;
        },

        handleidPictre(event) {
            const file = event.target.files[0];
            if (file) {
                if (this.idPicturePreview) {
                    URL.revokeObjectURL(this.idPicturePreview); // Clear old preview
                }

                this.idPictureFile = file;
                this.isImage = false;
                this.idPicturePreview = URL.createObjectURL(file);
            }
        },

        triggeridPictureImage() {
            if (this.$refs.idPicturesInput) {
                this.$refs.idPicturesInput.click();
            }

        },

        removeidPicture() {
            if (this.idPicturePreview) {
                URL.revokeObjectURL(this.idPicturePreview);
            }
            this.idPicturePreview = null;
            this.isImage = true;
            // Add null check for safety
            if (this.$refs.idPicturePreview) {
                this.$refs.idPicturePreview.value = ''; // Reset file input
            }
        },

        messagePage() {
            const url = `/tenant-message/${this.tenant_id}?landlord_id=${this.landlord_id}`;
            window.location.href = url;
        },

        initMap() {
            const mapDiv = document.getElementById("map");
            const dormMap = { lat: this.lat, lng: this.lng };
            const customStyle = [
                {
                    featureType: "poi",
                    elementType: "labels",
                    stylers: [{ visibility: "off" }]
                }
            ];

            // Initialize the map first
            const mapLapu = new google.maps.Map(mapDiv, {
                zoom: 15,
                center: dormMap,
                draggable: false,
                styles: customStyle
            });

            // Now place the marker
            new google.maps.Marker({
                position: dormMap,
                map: mapLapu,
                title: this.dorm.dorm.dorm_name || "Dorm Location",
                icon: {
                    url: 'http://maps.google.com/mapfiles/ms/icons/red-dot.png',
                    scaledSize: new google.maps.Size(40, 40),
                    origin: new google.maps.Point(0, 0),
                    anchor: new google.maps.Point(20, 40)
                }
            });
        },
        dormLocation() {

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

        },
        async fetchStats() {
            try {
                const res = await axios.get(`/dorms/${this.dormitory_id}/review-stats`);
                this.totalReviewers = res.data.total_reviewers;
                this.averagePercentage = res.data.average_percentage;
            } catch (err) {
                console.error(err);
            }
        },
        getStarClass(starNumber) {
            const rating = this.averagePercentage / 20; // convert % to 5-star scale
            if (starNumber <= Math.floor(rating)) {
                return "bi bi-star-fill";
            } else if (starNumber - rating <= 0.5) {
                return "bi bi-star-half";
            } else {
                return "bi bi-star";
            }
        },
        clickRatingandReview() {
            window.location.href = `/rating/reviews/${this.dormitory_id}/${this.tenant_id}`;

        },
        async askAI() {
            try {
                this.$refs.loader.loading = true;

                const res = await axios.get(`/get/dorm/askai/${this.dormitory_id}`)
                if (res.data.status === 'success') {
                    this.askAIModal = true;
                    this.selectedDormAI = res.data.data;
                    this.$refs.loader.loading = false;

                    console.log(this.selectedDormAI);
                }

            } catch (error) {

            }
            finally {

            }
        },
        async sendToAI() {
            this.$refs.loader.loading = true;

            if (this.aiQuestion.trim() === "") {
                this.$refs.loader.loading = false;

                this.aiResponse = "⚠️ Please enter a question before asking AI.";
            } else {
                try {
                    const formdata = new FormData();
                    formdata.append('question', this.aiQuestion);
                    formdata.append('dormID', this.dormitory_id);

                    const res = await axios.post('/send/ai', formdata);

                    if (res.data.success) {   // ✅ 'success' instead of 'status'
                        this.aiResponse = res.data.answer;
                    } else {
                        this.aiResponse = "⚠️ AI could not process your request.";
                    }
                } catch (error) {
                    console.error(error);
                    this.aiResponse = "❌ Something went wrong while contacting AI.";
                }
                finally {
                    this.$refs.loader.loading = false;

                }
            }
        },
        async roomDetails(id) {
            try {
                this.$refs.loader.loading = true;

                const response = await axios.get(`/roomDetail/${id}`);
                if (response.data.success) {
                    this.selectedRoomDetails = response.data.roomDetail;
                    this.roomDetailsModal = true;
                }
            } catch (error) {
                console.error(error);
            }
            finally { 
                this.$refs.loader.loading = false;

            }
        },
        async fillupTenant() {
            try {
              
                const res = await axios.get('/fillup/tenant', { params: { tenant_id: this.tenant_id } });
                this.filluptenant = res.data.tenant;
                this.firstname = this.filluptenant.firstname;
                this.lastname = this.filluptenant.lastname;
                this.contactInfo = this.filluptenant.phoneNumber;
                this.email = this.filluptenant.email;
                this.age = 20;
                this.sex = this.filluptenant.gender;
            } catch (error) {
                console.error("Error fetching tenant fill-up data:", error);
            }
        }



    },
    watch: {
        dorm(newVal) {
            if (newVal && newVal.dorm && newVal.dorm.latitude && newVal.dorm.longitude) {
                this.lat = parseFloat(newVal.dorm.latitude);
                this.lng = parseFloat(newVal.dorm.longitude);

                this.$nextTick(() => {
                    this.dormLocation(); // or this.initMap() if already loaded
                });
            }
        }
    },
    computed: {
        displayedAmenities() {
            return this.amenitiesShowMore ? this.amenities : this.amenities.slice(0, 3);
        },
        displayedRulesAndPolicy() {
            return this.rulesAndPolicyShowMore ? this.rulesAndPolicy : this.rulesAndPolicy.slice(0, 3);
        },
        displayedRooms() {
            return this.rooms.slice(0, this.visibleRooms);
        },
    }
};
</script>

<style scoped>
/* Header styles */
</style>
