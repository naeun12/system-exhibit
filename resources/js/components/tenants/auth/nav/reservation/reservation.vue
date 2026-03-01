<template>
    <Loader ref="loader" />
    <Toastcomponents ref="toast" />
    <NotificationList ref="toastRef" />

    <div class="container py-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-dark d-flex justify-content-center align-items-center gap-3">
                <div class="icon-circle-sm bg-primary-soft">
                    <i class="bi bi-calendar-check text-primary"></i>
                </div>
                My Reservations
            </h2>
            <p class="text-muted">Manage your pending and confirmed room applications</p>
        </div>

        <div v-if="visibleReservation.length === 0"
            class="text-center p-5 bg-white rounded-5 shadow-sm border border-dashed">
            <div class="mb-4">
                <i class="bi bi-search text-muted display-1"></i>
            </div>
            <h4 class="fw-bold">No Reservations Found</h4>
            <p class="text-muted mb-4">You haven't made any reservations yet. Explore our dormitories to find your
                perfect home!</p>
            <button class="btn btn-primary rounded-pill px-4">Browse Dormitories</button>
        </div>

        <div class="reservation-list" v-else>
            <div v-for="(reservation, index) in visibleReservation" :key="index"
                class="card mb-4 border-0 shadow-sm overflow-hidden reservation-card">
                <div class="row g-0">
                    <div class="col-md-3 position-relative">
                        <img :src="reservation.pictureID" alt="Dorm" class="h-100 w-100 object-fit-cover"
                            style="min-height: 180px;" />
                        <div class="card-img-overlay-custom">
                            <StatusBadge :status="reservation.status" />
                        </div>
                    </div>

                    <div class="col-md-7 p-4">
                        <div class="row h-100 align-items-center">
                            <div class="col-sm-6">
                                <h5 class="fw-bold mb-1">{{ reservation.room?.dorm.dormName }}</h5>
                                <p class="text-muted small mb-3"><i class="bi bi-geo-alt me-1"></i> {{
                                    reservation.room?.dorm.address }}</p>

                                <div class="d-flex gap-3 mt-2">
                                    <div class="meta-item">
                                        <small class="d-block text-muted text-uppercase fw-bold"
                                            style="font-size: 0.65rem;">Room</small>
                                        <span class="fw-semibold">#{{ reservation.room?.roomNumber }}</span>
                                    </div>
                                    <div class="meta-item">
                                        <small class="d-block text-muted text-uppercase fw-bold"
                                            style="font-size: 0.65rem;">Rate</small>
                                        <span class="text-primary fw-bold">₱{{ reservation.room?.price }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 border-start-md">
                                <div class="ps-md-3">
                                    <p class="mb-1 fw-medium"><i class="bi bi-person me-2"></i>{{ reservation.firstname
                                        }} {{ reservation.lastname }}</p>
                                    <p class="mb-0 text-muted small"><i class="bi bi-clock me-2"></i>Requested: {{
                                        formatDate(reservation.created_at) }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-2 d-flex align-items-center justify-content-center bg-light-soft border-start">
                        <button @click="showReservationModal(reservation)"
                            class="btn btn-white shadow-sm rounded-pill px-4 hover-up">
                            <i class="bi bi-eye me-2"></i>Details
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-4" v-if="reservations.length > 3">
            <button class="btn btn-outline-primary rounded-pill px-5 fw-bold" @click="toggleView">
                {{ showAll ? 'Show Less' : 'See More' }}
            </button>
        </div>
    </div>

    <div v-if="showModal" class="modal fade show d-block" tabindex="-1"
        style="background: rgba(0,0,0,0.6); backdrop-filter: blur(4px);">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-body p-0">
                    <div class="row g-0">
                        <div class="col-lg-4 bg-light p-4 border-end">
                            <div class="d-flex justify-content-between mb-4 d-lg-none">
                                <h5 class="fw-bold">Details</h5>
                                <button type="button" class="btn-close" @click="showModal = false"></button>
                            </div>

                            <div class="text-center mb-4">
                                <img :src="reservationDetails.pictureID"
                                    class="rounded-4 shadow-sm mb-3 object-fit-cover"
                                    style="width: 150px; height: 150px; border: 4px solid #fff;" />
                                <h5 class="fw-bold mb-0">{{ reservationDetails.firstname }} {{
                                    reservationDetails.lastname }}</h5>
                                <StatusBadge :status="reservationDetails.status" class="mt-2" />
                            </div>

                            <div class="info-stack">
                                <div class="info-row">
                                    <span class="label">Contact</span>
                                    <span class="value">{{ reservationDetails.contactNumber }}</span>
                                </div>
                                <div class="info-row">
                                    <span class="label">Email</span>
                                    <span class="value text-truncate">{{ reservationDetails.contactEmail }}</span>
                                </div>
                                <div class="info-row">
                                    <span class="label">Gender/Age</span>
                                    <span class="value">{{ reservationDetails.gender }}, {{ reservationDetails.age
                                        }}</span>
                                </div>
                            </div>

                            <div v-if="['confirmed', 'pending'].includes(reservationDetails.status)" class="mt-5">
                                <button @click="cancelReservation(reservationDetails.reservationID)"
                                    class="btn btn-soft-danger w-100 rounded-pill">
                                    Cancel Application
                                </button>
                            </div>
                        </div>

                        <div class="col-lg-8 p-4">
                            <div class="d-flex justify-content-between align-items-start mb-4">
                                <div>
                                    <h4 class="fw-bold mb-1">{{ reservationDetails.room?.dorm.dormName }}</h4>
                                    <p class="text-muted"><i class="bi bi-geo-alt"></i> {{
                                        reservationDetails.room?.dorm.address }}</p>
                                </div>
                                <button type="button" class="btn-close d-none d-lg-block"
                                    @click="showModal = false"></button>
                            </div>

                            <div class="row g-3 mb-4">
                                <div class="col-6 col-md-3">
                                    <div class="p-3 border rounded-3 text-center">
                                        <small class="text-muted d-block">Room No.</small>
                                        <span class="fw-bold">#{{ reservationDetails.room?.roomNumber }}</span>
                                    </div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <div class="p-3 border rounded-3 text-center">
                                        <small class="text-muted d-block">Type</small>
                                        <span class="fw-bold">{{ reservationDetails.room?.roomType }}</span>
                                    </div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <div class="p-3 border rounded-3 text-center">
                                        <small class="text-muted d-block">Price</small>
                                        <span class="fw-bold text-primary">₱{{ reservationDetails.room?.price }}</span>
                                    </div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <div class="p-3 border rounded-3 text-center">
                                        <small class="text-muted d-block">Area</small>
                                        <span class="fw-bold">{{ reservationDetails.room?.areaSqm }} sqm</span>
                                    </div>
                                </div>
                            </div>

                            <div v-if="reservationDetails.status === 'confirmed'"
                                class="bg-primary-soft rounded-4 p-4 mt-4">
                                <h5 class="fw-bold mb-4 text-primary"><i class="bi bi-wallet2 me-2"></i>Complete your
                                    Payment</h5>

                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold small text-uppercase">1. Set Move-in
                                            Date</label>
                                        <input type="date" class="form-control border-0 shadow-sm rounded-3 p-3"
                                            v-model="moveInDate" :min="moveInDate" />

                                        <div class="mt-4 p-3 bg-white rounded-3 border">
                                            <small class="text-muted d-block mb-1 text-uppercase fw-bold"
                                                style="font-size: 0.7rem;">GCash Number (Receiver)</small>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <h5 class="m-0 fw-bold text-dark">{{
                                                    reservationDetails.room?.dorm.gcashNumber }}</h5>
                                                <i class="bi bi-qr-code text-primary fs-4"></i>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-bold small text-uppercase">2. Upload Proof</label>
                                        <div class="upload-area border-dashed" @click="triggerPaymentImage">
                                            <input ref="PaymentPicturesInput" type="file" class="d-none"
                                                @change="handlePaymentPicture" />

                                            <div v-if="!PaymentPicturePreview" class="text-center py-3">
                                                <i class="bi bi-cloud-arrow-up display-6 text-primary"></i>
                                                <p class="small text-muted mt-2">Click to upload screenshot</p>
                                            </div>
                                            <div v-else class="position-relative">
                                                <img :src="PaymentPicturePreview" class="img-fluid rounded-3"
                                                    style="max-height: 120px;" />
                                                <button @click.stop="removePaymentPicture"
                                                    class="btn btn-danger btn-sm rounded-circle position-absolute top-0 end-0 m-1">
                                                    <i class="bi bi-x"></i>
                                                </button>
                                            </div>
                                        </div>

                                        <button class="btn btn-primary w-100 py-3 mt-3 rounded-3 shadow fw-bold"
                                            @click="submitPayment(reservationDetails)">
                                            Submit Payment
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <ReservationStatusAlert v-else :status="reservationDetails.status" role="tenant"
                                class="mt-4" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <Modalconfirmation ref="modal" />
</template>

<style scoped>
/* Modern Color Palette */
.bg-primary-soft {
    background-color: #eef4ff;
}

.bg-light-soft {
    background-color: #f8fafc;
}

.btn-soft-danger {
    background-color: #fff1f1;
    color: #dc3545;
    border: none;
    transition: 0.3s;
}

.btn-soft-danger:hover {
    background-color: #dc3545;
    color: white;
}

/* Cards */
.reservation-card {
    transition: all 0.3s ease;
    border: 1px solid #f1f5f9 !important;
}

.reservation-card:hover {
    transform: translateY(-5px);
    shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
}

.icon-circle-sm {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Info Stack */
.info-stack {
    background: #fff;
    border-radius: 12px;
    padding: 10px;
}

.info-row {
    display: flex;
    justify-content: space-between;
    padding: 12px;
    border-bottom: 1px solid #f1f5f9;
}

.info-row:last-child {
    border-bottom: none;
}

.info-row .label {
    color: #64748b;
    font-size: 0.85rem;
}

.info-row .value {
    font-weight: 600;
    color: #1e293b;
    font-size: 0.85rem;
}

/* Upload Area */
.upload-area {
    border: 2px dashed #cbd5e1;
    border-radius: 12px;
    padding: 20px;
    transition: 0.3s;
    cursor: pointer;
    background: white;
}

.upload-area:hover {
    border-color: #3b82f6;
    background: #f8fafc;
}

/* Responsive adjustments */
@media (min-width: 768px) {
    .border-start-md {
        border-left: 1px solid #e2e8f0 !important;
    }
}

.card-img-overlay-custom {
    position: absolute;
    top: 12px;
    left: 12px;
}

.hover-up {
    transition: 0.2s;
}

.hover-up:hover {
    transform: translateY(-2px);
}
</style>

<script>
import axios from 'axios';
import Loader from '@/components/loader.vue';
import Toastcomponents from '@/components/Toastcomponents.vue';
import Modalconfirmation from '@/components/modalconfirmation.vue';
import StatusBadge from '@/components/statusmap.vue';
import ReservationStatusAlert from '@/components/ReservationStatusAlert.vue';
import NotificationList from '@/components/notifications.vue';

export default {
    components: {
        Toastcomponents,
        Loader,
        Modalconfirmation,
        StatusBadge,
        ReservationStatusAlert,
        NotificationList,
    },
    data() {
        return {
            reservations: [],
            tenantid: '',
            showModal: false,
            searchQuery: '',
            moveInDate: '',
            reservationDetails: [],
            viewReservationModal: false,
            showAll: '',
            paymentIcon: '/images/tenant/allimagesResouces/paymentIcon.jpg',
            id_picture: '/images/tenant/allimagesResouces/vector-id-card-icon.jpg',
            payment: {
                gcash: '/images/tenant/allimagesResouces/GCash-Logo.png',
            },
            errors: [],
            paymentIcon: '/images/tenant/allimagesResouces/paymentIcon.jpg',
            PaymentPicturePreview: '',
            PaymentPictureFile: null,
            isPaymentImage: true,
            payment_type: 'online',
            moveInDateLocal: '',
            moveOutDateLocal: '',
            notifications: [],
            receiverID: '',

        };
    },
    methods: {
        subscribeToNotifications() {
            if (this.hasSubscribed) return;
            this.hasSubscribed = true;

            this.receiverID = this.tenantid;
            Echo.private(`notifications.${this.tenantid}`)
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

        viewReservation(reservation) {
            window.location.href = `/view/reservation/details/${this.tenantid}/${reservation.reservationID}`;
        },
        async myreservation() {
            try {
                this.$refs.loader.loading = true;

                const response = await axios.get(`/tenant/my-reservation/${this.tenantid}`);
                this.reservations = response.data;
            } catch (error) {
                console.error("Error fetching reservation list:", error);
            }
            finally {
                this.$refs.loader.loading = false;

            }
        },

      


        toggleView() {
            this.showAll = !this.showAll;
        },
        closeModal() {
            this.PaymentPicturePreview = '';
            this.PaymentPictureFile = null;
            this.payment_type = '';
            this.showModal = false;
        },
        async showReservationModal(reservation) {
            try {
                this.$refs.loader.loading = true;

                const response = await axios.get(`/tenant/my-reservation/details/${reservation.reservationID}`);
                if (response.data.status === 'success') {
                    this.showModal = true;
                    this.reservationDetails = response.data.data;
                    this.moveInDate = this.reservationDetails.room?.current_tenant?.moveOutDate.split(' ')[0] || '';
                }

            } catch (error) {
                console.error(error);
            }
            finally {
                this.$refs.loader.loading = false;

            }


        },
        paymentTypeSelection(name) {
            this.payment_type = name;
        },
        handlePaymentPicture(event) {
            const file = event.target.files[0];
            if (file) {
                // Create object URL and revoke previous one if exists
                if (this.PaymentPicturePreview) {
                    URL.revokeObjectURL(this.PaymentPicturePreview);
                }
                this.PaymentPictureFile = file;
                this.isPaymentImage = false;

                this.PaymentPicturePreview = URL.createObjectURL(file);
            }
        },
        triggerPaymentImage() {
            if (this.$refs.PaymentPicturesInput) {
                this.$refs.PaymentPicturesInput.click();
            }
        },
        removePaymentPicture() {
            if (this.PaymentPicturePreview) {
                URL.revokeObjectURL(this.PaymentPicturePreview);
            }
            this.PaymentPicturePreview = null;
            // Add null check for safety
            if (this.$refs.PaymentPicturePreview) {
                this.$refs.PaymentPicturePreview.value = ''; // Reset file input
            }
            this.isPaymentImage = true;
        },
        async submitPayment(reservationDetails) {
            this.errors = {};
            const confirmed = await this.$refs.modal.show({
                title: `Confirm Payment`,
                message: `Are you sure you want to proceed with the payment for this room?`,
                functionName: 'Confirm Payment'
            });

            if (!confirmed) {
                return;
            }

            this.$refs.loader.loading = true;
            const formData = new FormData();
            formData.append('moveInDate', this.moveInDate);
            formData.append('tenant_id', this.tenantid);
            formData.append('paymentType', this.payment_type);
            formData.append('amount', reservationDetails.room?.price);
            if (this.PaymentPictureFile) {
                formData.append('paymentImage', this.PaymentPictureFile);
            }
            try {
                const response = await axios.post(`/tenant/pay/reservation/${reservationDetails.reservationID}`, formData, {
                    headers: {
                        'Content-Type': 'multipart/form-data',
                    },
                });


                this.$refs.loader.loading = false;
                this.isPaymentImage = true;
                this.myreservation();
                this.closeModal()
                this.$refs.toast.showToast(response.data.message, 'success');
            } catch (error) {
                if (error.response && error.response.status === 422) {
                    this.errors = error.response.data.errors || {};

                } else if (error.response && error.response.data.message) {
                    alert(error.response.data.message);
                } else {
                    alert('Something went wrong. Please try again.');
                }
            }
            finally {
                this.$refs.loader.loading = false;

            }

        },
        async cancelReservation(reservation_id) {

            const confirmed = await this.$refs.modal.show({
                title: `Cancelled Reservation`,
                message: `Are you sure you want to cancel this reservation?`,
                functionName: 'Confirm Cancellation'
            });

            if (!confirmed) {
                return;
            }
            this.$refs.loader.loading = true;

            try {
                const response = await axios.get(`/tenant/cancel/reservation/${reservation_id}`);
                this.myreservation();
                this.closeModal()
                this.$refs.toast.showToast(response.data.message, 'success');
                this.$refs.loader.loading = false;

            } catch (error) {
                console.error(error);
                alert('Failed to cancel reservation.');
            }
            finally {
                this.$refs.loader.loading = false;

            }
        },
        formatDate(date) {
            if (!date) return "N/A";
            return new Date(date).toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
        },
        nextDay(date) {
            if (!date) return null;
            let d = new Date(date);
            d.setDate(d.getDate() + 1);
            return d.toISOString().split('T')[0]; // format YYYY-MM-DD
        }


    },
    computed: {
        tenantDateRemaining() {
            const moveOut = this.reservationDetails.room?.current_tenant?.moveOutDate;
            if (!moveOut) return 'N/A';

            const today = new Date();
            const moveOutDate = new Date(moveOut);

            // Calculate difference in days
            const diffTime = moveOutDate - today;
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

            return diffDays > 0 ? `${diffDays} day(s) remaining` : 'Move-out date passed';
        },
        visibleReservation() {
            return this.showAll ? this.reservations : this.reservations.slice(0, 5);
        },
       
    },
    mounted() {
        const el = document.getElementById('myReservation');
        this.tenantid = el.getAttribute('tenant_id')?.trim();
        this.myreservation();
        this.subscribeToNotifications();




    },
    watch: {
       
    }
};
</script>

<style scoped>
.card {
    border-radius: 12px;
}
</style>
