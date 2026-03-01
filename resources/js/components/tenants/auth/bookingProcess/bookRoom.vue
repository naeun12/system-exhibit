<template>
    <Toastcomponents ref="toast" />
    <Modalconfirmation ref="modal" />
    <Loader ref="loader" />
    <NotificationList ref="toastRef" />

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-xl-7">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">

                    <div class="p-4 text-center text-white"
                        style="background: linear-gradient(135deg, #4edce2 0%, #3bbcc1 100%);">
                        <h2 class="fw-bold mb-0">✨ Book Your Room Now</h2>
                        <p class="mb-0 opacity-75">Please review your details before confirming your stay</p>
                    </div>

                    <div class="card-body p-4 p-md-5 bg-white">

                        <div class="d-flex align-items-center mb-4">
                            <hr class="flex-grow-1">
                            <span class="px-3 fw-bold text-muted small text-uppercase tracking-wider">Guest
                                Information</span>
                            <hr class="flex-grow-1">
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-secondary small">First Name</label>
                                <div class="info-box">
                                    <i class="bi bi-person text-info me-2"></i>
                                    {{ firstname || 'N/A' }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-secondary small">Last Name</label>
                                <div class="info-box">
                                    <i class="bi bi-person-vcard text-info me-2"></i>
                                    {{ lastname || 'N/A' }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-secondary small">Contact Number</label>
                                <div class="info-box">
                                    <i class="bi bi-telephone text-info me-2"></i>
                                    {{ contactInfo || 'N/A' }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-secondary small">Email Address</label>
                                <div class="info-box text-truncate">
                                    <i class="bi bi-envelope text-info me-2"></i>
                                    {{ email || 'N/A' }}
                                </div>
                            </div>
                        </div>

                        <div class="d-flex align-items-center my-4 pt-2">
                            <hr class="flex-grow-1">
                            <span class="px-3 fw-bold text-muted small text-uppercase tracking-wider">Room
                                Summary</span>
                            <hr class="flex-grow-1">
                        </div>

                        <div class="row g-3">
                            <div class="col-12">
                                <div class="room-detail-card d-flex align-items-center p-3 rounded-3 border">
                                    <div class="icon-circle bg-info bg-opacity-10 text-info me-3">
                                        <i class="bi bi-house-door fs-4"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="fw-bold text-dark">Room #{{ roomsDetail?.roomNumber || 'N/A' }}
                                        </div>
                                        <div class="text-muted small">{{ roomsDetail?.roomType || 'Standard Room' }}
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <div class="fw-bold text-success fs-5">₱{{
                                            Number(roomsDetail?.price).toLocaleString() }}</div>
                                        <div class="text-muted small">Per Month</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4 g-3">
                            <div class="col-md-6">
                                <label for="move_in_date" class="form-label fw-bold text-dark">
                                    <i class="bi bi-calendar2-check me-2 text-primary"></i>Move-in Date
                                </label>
                                <input type="date" class="form-control custom-input" v-model="moveInDate"
                                    @change="setMoveOutDate" id="move_in_date" :min="today" />
                                <div v-if="errors.moveInDate" class="text-danger x-small mt-1">
                                    <i class="bi bi-exclamation-circle me-1"></i>{{ errors.moveInDate[0] }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="move_out_date" class="form-label fw-bold text-dark">
                                    <i class="bi bi-calendar2-x me-2 text-primary"></i>Move-out Date
                                </label>
                                <input type="date" class="form-control custom-input bg-light" v-model="moveOutDate"
                                    id="move_out_date" disabled />
                                <small class="text-muted d-block mt-1">Calculated based on lease terms.</small>
                            </div>
                        </div>

                        <div class="mt-5">
                            <button type="submit" class="btn btn-booking w-100 py-3 rounded-pill" @click="bookRoom">
                                <span>Complete My Booking</span>
                                <i class="bi bi-arrow-right ms-2"></i>
                            </button>
                            <p class="text-center text-muted x-small mt-3">
                                <i class="bi bi-shield-check me-1"></i> Your booking request will be reviewed by the
                                administrator.
                            </p>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
/* Custom Refined Styles */
.info-box {
    background-color: #f8f9fa;
    border: 1px solid #e9ecef;
    padding: 0.75rem 1rem;
    border-radius: 0.5rem;
    color: #333;
    font-weight: 500;
}

.custom-input {
    border: 2px solid #e9ecef;
    padding: 0.75rem;
    border-radius: 0.5rem;
    transition: all 0.2s ease;
}

.custom-input:focus {
    border-color: #4edce2;
    box-shadow: 0 0 0 0.25rem rgba(78, 220, 226, 0.15);
}

.room-detail-card {
    background-color: #fcfdfe;
    transition: transform 0.2s ease;
}

.icon-circle {
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
}

.btn-booking {
    background: #28a745;
    color: white;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    border: none;
    box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
    transition: all 0.3s ease;
}

.btn-booking:hover {
    background: #218838;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(40, 167, 69, 0.4);
}

.tracking-wider {
    letter-spacing: 0.05em;
}

.x-small {
    font-size: 0.75rem;
}

@media (max-width: 576px) {
    .btn-booking {
        font-size: 0.9rem;
    }
}
</style>

<script>
import axios from 'axios'
import Toastcomponents from '@/components/Toastcomponents.vue';
import Loader from '@/components/loader.vue';
import Modalconfirmation from '@/components/modalconfirmation.vue';
import NotificationList from '@/components/notifications.vue';
export default {
    components: {
        Toastcomponents,
        Loader,
        Modalconfirmation,
        NotificationList,

    },
    data() {
        return {
            firstname: '',
            lastname: '',
            email: '',
            contactInfo: '',
            age: '',
            sex: '',
            tenant_id: '',
            room_id: '',
            dormitory_id: '',
            isPaymentImage: true,
            idPicturePreview: '',
            selectedRoomId: '',
            roomsDetail: {},
            errors: {},
            moveInDate: this.getTodayLocal(),
            moveOutDate: '',
            today: this.getTodayLocal(),
            paymentIcon: '/images/tenant/allimagesResouces/paymentIcon.jpg',
            id_picture: '/images/tenant/allimagesResouces/vector-id-card-icon.jpg',
            openPaymentModel: false,
            imageUrl: '',
            notifications: [],
            receiverID: '',
        }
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
        async getRoomDetails() {
            try {
                const response = await axios.get(`/get-room-details/${this.room_id}`);
                this.roomsDetail = response.data.room;
            } catch (error) {

            }
        },
        tenantData() {
            this.room_id = '';
            this.tenant_id = '';
            this.firstname = '';
            this.lastname = '';
            this.contactInfo = '';
            this.email = '';
            this.age = '';
            this.sex = '';
            this.imageUrl = '';
            this.moveInDate = '';
            this.moveOutDate = '';
        },


        async bookRoom() {
            try {
                const confirmed = await this.$refs.modal.show({
                    title: `Confirm Booking`,
                    message: `Are you sure you want to book Room ${this.roomsDetail?.roomNumber || 'N/A'} (${this.roomsDetail?.roomType || 'Room'})?`,
                    functionName: 'Confirm Room Booking'
                });


                if (!confirmed) {
                    return;
                }
                
                const formdata = new FormData();
                formdata.append('room_id', this.room_id);
                formdata.append('tenant_id', this.tenant_id);
                formdata.append('firstname', this.firstname);
                formdata.append('lastname', this.lastname);
                formdata.append('contact_number', this.contactInfo);
                formdata.append('email', this.email);
                formdata.append('age', this.age);
                formdata.append('gender', this.sex);
                formdata.append('studentpicture_id', this.imageUrl);
                formdata.append('moveInDate', this.moveInDate);
                formdata.append('moveOutDate', this.moveOutDate);
                const response = await axios.post('/book-room', formdata);
                if (response.data.status === 'success') {
                    this.$refs.toast.showToast(response.data.message, 'success');
                    this.tenantData();
                    this.tenant_id = window.tenant_id;
                    window.location.href = `/view/booking/${this.tenant_id}`;

                }
            } catch (error) {
                if (error.response && error.response.status === 422) {
                    const validationErrors = error.response.data.errors;
                    this.errors = validationErrors;
                } else {
                    this.$refs.toast.showToast('Something went wrong. Please try again.', 'danger');
                }
            }


        },
        setMoveOutDate() {
            if (this.moveInDate) {
                // Parse YYYY-MM-DD manually
                const [year, month, day] = this.moveInDate.split('-').map(Number);
                const date = new Date(year, month - 1, day); // Local date

                // Add 1 month
                date.setMonth(date.getMonth() + 1);

                // Format back to YYYY-MM-DD
                const outYear = date.getFullYear();
                const outMonth = String(date.getMonth() + 1).padStart(2, '0');
                const outDay = String(date.getDate()).padStart(2, '0');

                this.moveOutDate = `${outYear}-${outMonth}-${outDay}`;
            } else {
                this.moveOutDate = '';
            }
        },

        getTodayLocal() {
            const now = new Date();
            const year = now.getFullYear();
            const month = String(now.getMonth() + 1).padStart(2, '0');
            const day = String(now.getDate()).padStart(2, '0');
            return `${year}-${month}-${day}`; // YYYY-MM-DD
        },
    },
    mounted() {
        const data = localStorage.getItem('tenantInfo');
        if (data) {
            const parsed = JSON.parse(data);
            this.firstname = parsed.firstname;
            this.lastname = parsed.lastname;
            this.email = parsed.email;
            this.contactInfo = parsed.contactInfo;
            this.age = parsed.age;
            this.sex = parsed.sex;
            this.idPicturePreview = parsed.idPicturePreview;
            this.imageUrl = parsed.imageUrl;
        }
        const element = document.getElementById('roomBook');
        this.dormitory_id = element.dataset.dormId;
        this.room_id = element.dataset.roomId;
        this.tenant_id = element.dataset.tenantId;
        this.getRoomDetails();
        this.subscribeToNotifications();

    }
}
</script>