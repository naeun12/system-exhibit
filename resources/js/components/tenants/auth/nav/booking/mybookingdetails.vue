<template>
    <Loader ref="loader" />
    <Toastcomponents ref="toast" />
    <Modalconfirmation ref="modal" />
    <NotificationList ref="toastRef" />

    <div class="container py-4">
        <div class="row g-0 shadow-lg rounded-4 overflow-hidden border-0">

            <div class="col-lg-4 text-white p-4" style="background: linear-gradient(180deg, #4edce2 0%, #3bbcc1 100%);">
                <div class="text-center mb-4">
                    <div class="profile-img-wrapper mx-auto mb-3 shadow">
                        <img v-if="booking.pictureID" :src="booking.pictureID" alt="Guest" class="img-fluid rounded-3">
                        <div v-else
                            class="h-100 d-flex align-items-center justify-content-center bg-white bg-opacity-25 rounded-3">
                            <i class="bi bi-person-bounding-box fs-1"></i>
                        </div>
                    </div>
                    <statusMap :status="this.ispayment" role="tenant" class="d-inline-block mb-3" />
                </div>

                <div class="profile-info-list mt-2">
                    <h5 class="fw-bold mb-3 border-bottom border-white border-opacity-25 pb-2">Guest Details</h5>
                    <div class="info-item mb-2">
                        <small class="d-block opacity-75">Full Name</small>
                        <span class="fw-semibold">{{ booking.firstname }} {{ booking.lastname }}</span>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <small class="d-block opacity-75">Age</small>
                            <span class="fw-semibold">{{ booking.age }} yrs old</span>
                        </div>
                        <div class="col-6">
                            <small class="d-block opacity-75">Gender</small>
                            <span class="fw-semibold">{{ booking.gender }}</span>
                        </div>
                    </div>
                    <div class="info-item mb-2 text-truncate">
                        <small class="d-block opacity-75">Email Address</small>
                        <span class="fw-semibold">{{ booking.contactEmail }}</span>
                    </div>
                    <div class="info-item mb-4">
                        <small class="d-block opacity-75">Contact Number</small>
                        <span class="fw-semibold">{{ booking.contactNumber }}</span>
                    </div>

                    <div class="date-card bg-white bg-opacity-10 p-3 rounded-3 border border-white border-opacity-25">
                        <div class="d-flex justify-content-between mb-2">
                            <span><i class="bi bi-box-arrow-in-right me-2"></i>In:</span>
                            <span class="fw-bold">{{ booking.moveInDate }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span><i class="bi bi-box-arrow-left me-2"></i>Out:</span>
                            <span class="fw-bold">{{ booking.moveOutDate }}</span>
                        </div>
                    </div>
                </div>

                <div v-if="['confirmed', 'pending'].includes(booking.status)" class="mt-4 pt-3 text-center">
                    <button class="btn btn-link text-white text-decoration-none opacity-75 hover-opacity-100 small"
                        @click="cancelBooking(booking.bookingID)">
                        <i class="bi bi-x-circle me-1"></i> Cancel this booking
                    </button>
                </div>
            </div>

            <div class="col-lg-8 bg-white p-4 p-md-5">
                <div class="room-hero rounded-4 overflow-hidden mb-4 shadow-sm position-relative">
                    <img :src="booking.room?.roomImages" class="w-100 h-100 object-fit-cover"
                        v-if="booking.room?.roomImages" />
                    <div v-else
                        class="w-100 h-100 d-flex align-items-center justify-content-center bg-light text-muted">No
                        Image Available</div>
                    <div class="position-absolute bottom-0 start-0 p-3 w-100 bg-gradient-dark text-white">
                        <h4 class="mb-0 fw-bold">{{ booking.room?.dorm.dormName }}</h4>
                        <small><i class="bi bi-geo-alt-fill me-1 text-info"></i>{{ booking.room?.dorm.address }}</small>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-4" v-for="item in [
                        { label: 'Room Number', val: booking.room?.roomNumber, icon: 'bi-hash' },
                        { label: 'Monthly Rate', val: '₱' + booking.room?.price, icon: 'bi-cash-coin', color: 'text-success' },
                        { label: 'Room Type', val: booking.room?.roomType, icon: 'bi-door-open' }
                    ]">
                        <div class="spec-box p-3 rounded-3 border bg-light shadow-sm h-100">
                            <small class="text-muted d-block text-uppercase fw-bold x-small">{{ item.label }}</small>
                            <span :class="['fw-bold', item.color || 'text-dark']"><i :class="[item.icon, 'me-1']"></i>
                                {{ item.val }}</span>
                        </div>
                    </div>
                </div>

                <hr class="my-4 opacity-50">

                <div v-if="ispayment === 'confirmed'">
                    <h5 class="fw-bold text-dark mb-4">Finalize Payment</h5>

                    <div class="payment-method-card p-4 rounded-4 border-dashed mb-4 text-center">
                        <div class="d-flex align-items-center justify-content-center mb-3">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/59/GCash_logo.svg/1024px-GCash_logo.svg.png"
                                alt="GCash" style="height: 25px;">
                        </div>
                        <div class="mb-3">
                            <small class="text-muted d-block">Dorm Manager's GCash Number</small>
                            <h3 class="fw-bold text-primary tracking-wide">{{ booking.room?.dorm.gcashNumber }}</h3>
                        </div>
                        <p class="text-muted small px-lg-5">Please transfer the monthly rate to the number above and
                            upload your transaction receipt below.</p>
                    </div>

                    <div v-if="!PaymentPicturePreview" @click="triggerPaymentImage"
                        class="upload-zone p-5 rounded-4 border-2 border-dashed d-flex flex-column align-items-center mb-4 transition-all">
                        <input ref="PaymentPicturesInput" class="d-none" type="file" accept="image/*"
                            @change="handlePaymentPicture" />
                        <div class="upload-icon-circle mb-3">
                            <i class="bi bi-cloud-arrow-up fs-2 text-info"></i>
                        </div>
                        <h6 class="fw-bold">Upload GCash Receipt</h6>
                        <small class="text-muted">JPG, PNG supported</small>
                    </div>

                    <div v-else class="text-center mb-4">
                        <div class="position-relative d-inline-block">
                            <img :src="PaymentPicturePreview" class="img-fluid rounded-4 shadow"
                                style="max-height: 300px;">
                            <button @click="removePaymentPicture"
                                class="btn btn-danger btn-sm position-absolute top-0 end-0 m-2 rounded-circle">
                                <i class="bi bi-x"></i>
                            </button>
                        </div>
                    </div>

                    <div v-if="errors.payment_image" class="alert alert-danger py-2 small mb-3">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ errors.payment_image[0] }}
                    </div>

                    <button @click="submitPayment"
                        class="btn btn-success w-100 py-3 rounded-pill fw-bold shadow transition-all">
                        Confirm Payment Submission <i class="bi bi-check2-circle ms-2"></i>
                    </button>
                </div>

                <div v-else class="text-center py-4">
                    <BookingStatus :status="this.ispayment" role="tenant" />
                    <p class="text-muted small mt-3">Payment options will become available once the manager reviews your
                        booking.</p>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
/* Profile Wrapper */
.profile-img-wrapper {
    width: 140px;
    height: 140px;
    border: 4px solid rgba(255, 255, 255, 0.3);
    border-radius: 1.5rem;
    overflow: hidden;
}

.profile-img-wrapper img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* Hero Section */
.room-hero {
    height: 220px;
}

.bg-gradient-dark {
    background: linear-gradient(0deg, rgba(0, 0, 0, 0.8) 0%, rgba(0, 0, 0, 0) 100%);
}

/* UI Elements */
.x-small {
    font-size: 0.7rem;
}

.tracking-wide {
    letter-spacing: 2px;
}

.border-dashed {
    border: 2px dashed #e9ecef;
}

.upload-zone {
    cursor: pointer;
    background-color: #f8fdfe;
    border-color: #4edce2;
}

.upload-zone:hover {
    background-color: #e8fafa;
    transform: translateY(-2px);
}

.upload-icon-circle {
    width: 60px;
    height: 60px;
    background: white;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
}

.hover-opacity-100:hover {
    opacity: 1 !important;
}

.transition-all {
    transition: all 0.3s ease;
}

@media (max-width: 991px) {
    .room-hero {
        height: 180px;
    }
}
</style>

<script>
import axios from 'axios';
import Toastcomponents from '@/components/Toastcomponents.vue';
import Loader from '@/components/loader.vue';
import Modalconfirmation from '@/components/modalconfirmation.vue';
import BookingStatus from '@/components/BookingStatusAlert.vue';
import statusMap from '@/components/statusmap.vue';
import NotificationList from '@/components/notifications.vue';

export default {
    components: {
        Toastcomponents,
        Loader,
        Modalconfirmation,
        BookingStatus,
        statusMap,
        NotificationList,
    },
    data() {
        return {
            booking: [],
            ispayment: '',
            paymentIcon: '/images/tenant/allimagesResouces/paymentIcon.jpg',
            id_picture: '/images/tenant/allimagesResouces/vector-id-card-icon.jpg',
            errors: [],
            paymentIcon: '/images/tenant/allimagesResouces/paymentIcon.jpg',
            PaymentPicturePreview: '',
            PaymentPictureFile: null,
            isPaymentImage: true,
            bookingID: '',
            notifications: [],
            receiverID: '',
            payment_type: 'online',
            tenantid: '',

        };
    },
    methods: {
        getBookingDetails() {
            this.$refs.loader.loading = true;

            axios.get(`/my-bookings/details/${this.bookingID}`)
                .then(response => {
                    if (response.data.length > 0) {
                        this.booking = response.data[0];
                        this.ispayment = this.booking.status;
                        this.$refs.loader.loading = false;

                    }
                })
                .catch(error => {
                    console.error('Error fetching booking details:', error);
                    this.$refs.loader.loading = false;

                });
        },
        async cancelBooking(bookingID) {
            try {
                const confirmed = await this.$refs.modal.show({
                    title: `Cancel Booking`,
                    message: `Are you sure you want to Cancelled this booking?`,
                    functionName: 'Confirm Cancelled Booking'
                });

                if (!confirmed) {
                    return;
                }
                const response = await axios.get(`/cancel/booking/${bookingID}`);
                this.$refs.toast.showToast(response.data.message, 'success');

                this.getBookingDetails();
            } catch (error) {
                console.error(error);
                alert('Failed to cancel reservation.');
            }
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
        async submitPayment() {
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
            formData.append('fkbookingID', this.bookingID);
            formData.append('paymentType', this.payment_type);
            formData.append('amount', this.booking.room?.price || 0);
            if (this.PaymentPictureFile) {
                formData.append('paymentImage', this.PaymentPictureFile);
            }
            try {
                const response = await axios.post('/tenant/pay-room', formData, {
                    headers: {
                        'Content-Type': 'multipart/form-data'
                    }
                });
                this.PaymentPicturePreview = '';
                this.PaymentPictureFile = null;
                this.payment_type = '';
                this.$refs.loader.loading = false;
                this.isPaymentImage = true;
                this.$refs.toast.showToast(response.data.message, 'success');
                this.getBookingDetails();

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

    },

    mounted() {
        const el = document.getElementById('viewBookingDetails');
        this.bookingID = el.getAttribute('booking_id')?.trim();
        this.tenantid = el.getAttribute('tenant_id')?.trim();

        this.getBookingDetails();
        this.subscribeToNotifications();

    },
};
</script>

<style scoped>
.border {
    border: 1px solid #dee2e6 !important;
}
</style>
