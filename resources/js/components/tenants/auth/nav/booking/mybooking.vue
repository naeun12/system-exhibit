<template>
    <Loader ref="loader" />
    <NotificationList ref="toastRef" />

    <div class="container-fluid py-5">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-5 gap-3">
            <div>
                <h2 class="fw-bold text-dark mb-1">My Bookings</h2>
                <p class="text-muted mb-0">Manage your room reservations and stay history</p>
            </div>
            <button @click="viewPayments" class="btn btn-payment px-4 py-2 rounded-pill shadow-sm transition-all">
                <i class="bi bi-wallet2 me-2"></i>View Payments
            </button>
        </div>

        <div v-if="bookings.length === 0"
            class="text-center p-5 bg-white rounded-4 shadow-sm border border-light-subtle">
            <div class="display-1 text-info opacity-25 mb-3">
                <i class="bi bi-calendar-x"></i>
            </div>
            <h4 class="fw-bold text-dark">No bookings found</h4>
            <p class="text-muted mx-auto mb-4" style="max-width: 400px;">
                You haven't made any bookings yet. Explore our top-rated dormitories to find your new home!
            </p>
            <button class="btn btn-outline-info rounded-pill px-4">Browse Rooms</button>
        </div>

        <div class="row g-4">
            <div class="col-12" v-for="(booking, index) in bookings.slice(0, showCount)" :key="index">
                <div class="booking-card border-0 shadow-sm rounded-4 overflow-hidden hover-lift bg-white">
                    <div class="row g-0">

                        <div class="col-md-3 col-lg-2 position-relative">
                            <img :src="booking.pictureID" alt="Dorm" class="booking-img" />
                            <div class="status-overlay px-2 py-1">
                                <statusMap :status="booking.status" role="tenant" />
                            </div>
                        </div>

                        <div class="col-md-9 col-lg-10 p-4">
                            <div class="d-flex flex-column h-100">

                                <div class="row g-3">
                                    <div class="col-lg-5">
                                        <h5 class="fw-bold text-dark mb-1">
                                            {{ booking.room?.dorm.dormName || 'Dormitory Name' }}
                                        </h5>
                                        <p class="text-muted small mb-3">
                                            <i class="bi bi-geo-alt-fill text-danger me-1"></i>
                                            {{ booking.room?.dorm.address }}
                                        </p>
                                        <div class="d-flex gap-2">
                                            <span class="badge bg-light text-dark border px-3 py-2 rounded-3">
                                                <i class="bi bi-door-closed text-primary me-1"></i> Room {{
                                                booking.room?.roomNumber }}
                                            </span>
                                            <span class="badge bg-light text-dark border px-3 py-2 rounded-3">
                                                <i class="bi bi-calendar3 text-primary me-1"></i> {{ booking.moveOutDate
                                                }}
                                            </span>
                                        </div>
                                    </div>

                                    <div class="col-lg-4 border-start-md ps-lg-4">
                                        <div class="mb-2">
                                            <label class="text-muted x-small text-uppercase fw-bold">Guest</label>
                                            <div class="fw-semibold">{{ booking.firstname }} {{ booking.lastname }}
                                            </div>
                                        </div>
                                        <div class="row g-2">
                                            <div class="col-6">
                                                <label class="text-muted x-small text-uppercase fw-bold">Age</label>
                                                <div class="fw-semibold">{{ booking.age }}</div>
                                            </div>
                                            <div class="col-6">
                                                <label class="text-muted x-small text-uppercase fw-bold">Gender</label>
                                                <div class="fw-semibold">{{ booking.gender }}</div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-3 d-flex align-items-center justify-content-lg-end mt-3 mt-lg-0">
                                        <button @click="viewBooking(booking)"
                                            class="btn btn-outline-primary px-4 py-2 rounded-pill fw-bold w-100 w-lg-auto transition-all">
                                            View Details <i class="bi bi-arrow-right ms-2"></i>
                                        </button>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-5" v-if="bookings.length > 3">
            <button class="btn btn-secondary px-5 py-2 rounded-pill shadow-sm" @click="toggleShow">
                {{ showAll ? 'Show Less' : 'View More Bookings' }}
                <i :class="['bi ms-2', showAll ? 'bi-chevron-up' : 'bi-chevron-down']"></i>
            </button>
        </div>
    </div>
</template>

<style scoped>
/* Page Layout */
.container {
    max-width: 1000px;
}

/* Button Customization */
.btn-payment {
    background: #4edce2;
    color: white;
    border: none;
    font-weight: bold;
}

.btn-payment:hover {
    background: #3bbcc1;
    color: white;
    transform: translateY(-1px);
}

/* Card Enhancements */
.booking-card {
    border: 1px solid rgba(0, 0, 0, 0.05);
    transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
}

.hover-lift:hover {
    transform: translateY(-5px);
    box-shadow: 0 1rem 3rem rgba(0, 0, 0, 0.08) !important;
}

/* Image styling */
.booking-img {
    height: 100%;
    min-height: 160px;
    width: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.booking-card:hover .booking-img {
    transform: scale(1.05);
}

.status-overlay {
    position: absolute;
    top: 10px;
    left: 10px;
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(4px);
    border-radius: 8px;
    font-size: 0.75rem;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

/* Details styling */
.border-start-md {
    border-left: 1px solid #eee;
}

.x-small {
    font-size: 0.7rem;
    letter-spacing: 0.5px;
}

.transition-all {
    transition: all 0.2s ease-in-out;
}

/* Responsive adjustments */
@media (max-width: 991px) {
    .border-start-md {
        border-left: none;
        border-top: 1px solid #eee;
        padding-top: 1rem;
    }
}
</style>

<script>
import axios from 'axios';
import Loader from '@/components/loader.vue';
import BookingStatus from '@/components/BookingStatusAlert.vue';
import statusMap from '@/components/statusmap.vue';
import NotificationList from '@/components/notifications.vue';

export default {
    components: {
        Loader,
        BookingStatus,
        statusMap,
        NotificationList,

    },
    data() {
        return {
            bookings: [],
            tenantid: '',
            showAll: false, // default is false
            showCount: 3,   // show 3 items by default
            viewBookingModal: false,
            notifications: [],
            receiverID: '',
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
        viewPayments() {
            window.location.href = `/view/payment/${this.tenantid}`;
        },
        viewBooking(booking) {
            window.location.href = `/view/booking/details/${this.tenantid}/${booking.bookingID}`;
        },
        async myBookingList() {
            try {
                this.$refs.loader.loading = true;

                const response = await axios.get(`/tenant/my-bookings/${this.tenantid}`);
                this.bookings = response.data;
            } catch (error) {
                console.error("Error fetching booking list:", error);
            }
            finally {
                this.$refs.loader.loading = false;

            }
        },
        toggleShow() {
            if (this.showAll) {
                this.showCount = 3;
            } else {
                this.showCount = this.bookings.length;
            }
            this.showAll = !this.showAll;
        }
    },
    mounted() {
        const el = document.getElementById('viewBooking');
        this.tenantid = el.getAttribute('tenant_id')?.trim();
        this.myBookingList();
        this.subscribeToNotifications();




    },
};
</script>

<style scoped>
.card {
    border-radius: 12px;
}
</style>
