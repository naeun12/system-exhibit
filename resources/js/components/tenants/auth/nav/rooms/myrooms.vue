<template>
    <Loader ref="loader" />
    <NotificationList ref="toastRef" />

    <div class="container-fluid mt-5 px-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold text-dark m-0">My Accommodation</h2>
            <button class="btn btn-primary-gradient shadow-sm px-4 py-2 rounded-pill" @click="viewPayment">
                <i class="bi bi-clock-history me-2"></i>Payment History
            </button>
        </div>

        <div v-if="rooms.length === 0" class="empty-state text-center p-5 rounded-5 shadow-sm border">
            <div class="icon-circle mb-4 mx-auto">
                <i class="bi bi-house-door text-primary fs-1"></i>
            </div>
            <h4 class="fw-bold">No Room Found</h4>
            <p class="text-muted mx-auto" style="max-width: 400px;">
                You haven't made any reservations yet. Explore our dormitories to find your perfect home!
            </p>
            <button class="btn btn-outline-primary rounded-pill mt-2">Explore Now</button>
        </div>

        <div class="dashboard-wrapper" v-for="tenant in rooms.slice(currentIndex, currentIndex + 1)"
            :key="tenant.roomID">
            <div class="row g-4">

                <div class="col-lg-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 profile-card">
                        <div class="card-body p-4 text-center">
                            <div class="position-relative d-inline-block mb-3">
                                <img :src="tenant.pictureID" class="rounded-circle profile-img shadow" alt="User" />
                                <div class="status-dot" :class="tenant.status"></div>
                            </div>
                            <h4 class="fw-bold mb-1">{{ tenant.firstname }} {{ tenant.lastname }}</h4>
                            <div class="mb-4">
                                <span class="badge-custom" :class="tenant.status">
                                    {{ tenant.status?.replace('_', ' ') }}
                                </span>
                            </div>

                            <div class="info-grid text-start mt-4">
                                <div class="info-item">
                                    <div class="icon-box bg-blue-soft text-primary"><i class="bi bi-person"></i></div>
                                    <div><small class="text-muted d-block">Age & Gender</small><strong>{{ tenant.age }},
                                            {{ tenant.gender }}</strong></div>
                                </div>
                                <div class="info-item">
                                    <div class="icon-box bg-red-soft text-danger"><i class="bi bi-envelope"></i></div>
                                    <div class="text-truncate"><small class="text-muted d-block">Email
                                            Address</small><strong>{{ tenant.contactEmail }}</strong></div>
                                </div>
                                <div class="info-item">
                                    <div class="icon-box bg-green-soft text-success"><i class="bi bi-telephone"></i>
                                    </div>
                                    <div><small class="text-muted d-block">Contact Number</small><strong>{{
                                            tenant.contactNumber }}</strong></div>
                                </div>
                            </div>

                            <button v-if="tenant.status === 'pending'" class="btn btn-light w-100 mt-4 rounded-3 border"
                                @click="viewReceipt(tenant.approvedID)">
                                <i class="bi bi-file-earmark-pdf me-2"></i>View Receipt
                            </button>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="room-image-container">
                            <img :src="tenant.room?.roomImages" class="room-img" alt="Room" />
                            <div class="room-badge">Room #{{ tenant.room?.roomNumber }}</div>
                        </div>
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="fw-bold m-0">{{ tenant.room?.roomType }}</h5>
                                <span class="text-primary fw-bold fs-5">₱{{ tenant.room?.price }}<small
                                        class="text-muted fw-normal">/mo</small></span>
                            </div>

                            <div class="specs-pill-container mb-4">
                                <span class="spec-pill"><i class="bi bi-rulers me-1"></i> {{ tenant.room?.areaSqm
                                    }}sqm</span>
                                <span class="spec-pill"><i class="bi bi-lamp me-1"></i> {{
                                    tenant.room?.furnishing_status }}</span>
                            </div>

                            <hr class="opacity-10">

                            <div v-if="getDaysStayed(tenant.moveInDate) >= 2 && tenant.status === 'active'"
                                class="rating-section text-center p-3 bg-light rounded-4">
                                <h6 class="fw-bold mb-3">Rate your experience</h6>
                                <div v-if="alreadyReviewed === tenant.has_rated" class="stars mb-2">
                                    <i v-for="star in 5" :key="star" class="bi star-icon"
                                        :class="star <= currentRating ? 'bi-star-fill text-warning' : 'bi-star'"
                                        @click="setRating(star)"></i>
                                    <textarea class="form-control mt-3 form-control-sm border-0 shadow-sm"
                                        v-model="currentReview" placeholder="Tell us more..."></textarea>
                                    <button class="btn btn-primary btn-sm w-100 mt-3 rounded-pill"
                                        :disabled="currentRating === 0" @click="reviewandrating(tenant)">Submit</button>
                                </div>
                                <div v-else class="text-success small fw-bold">
                                    <i class="bi bi-check-circle-fill me-1"></i>Review Submitted
                                </div>
                            </div>

                            <button v-if="tenant.status != 'pending'"
                                class="btn btn-outline-secondary w-100 rounded-pill mt-3" @click="messageMaintenance()">
                                <i class="bi bi-tools me-2"></i>Report Maintenance
                            </button>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 lease-card">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-4 d-flex align-items-center">
                                <span class="icon-box bg-purple-soft text-purple me-2"><i
                                        class="bi bi-file-earmark-text"></i></span>
                                Lease Summary
                            </h5>

                            <div class="lease-timeline">
                                <div class="timeline-item">
                                    <small class="text-muted d-block">Lease Start</small>
                                    <strong>{{ formatDate(tenant.moveInDate) }}</strong>
                                </div>
                                <div class="timeline-item">
                                    <small class="text-muted d-block">Lease End</small>
                                    <strong>{{ formatDate(tenant.moveOutDate) }}</strong>
                                </div>
                            </div>

                            <div class="remaining-box text-center p-3 rounded-4 mt-4 mb-4">
                                <h2 class="fw-bold text-primary m-0">{{ getRemainingLeaseDays(tenant.moveInDate,
                                    tenant.moveOutDate) }}</h2>
                                <small class="text-uppercase fw-bold text-muted letter-spacing-1">Days Remaining</small>
                            </div>

                            <div v-if="tenant.notifyRent == 1" class="alert-extension p-3 rounded-4 mb-3">
                                <p class="small fw-bold mb-3 text-center">Your lease is expiring soon. Extend?</p>
                                <div class="d-flex gap-2">
                                    <button class="btn btn-success flex-fill rounded-pill btn-sm"
                                        @click="updateRentStatus(tenant, 'extend')">Extend</button>
                                    <button class="btn btn-danger flex-fill rounded-pill btn-sm"
                                        @click="updateRentStatus(tenant, 'not_extending')">End</button>
                                </div>
                            </div>

                            <div v-if="tenant.extension_decision === 'extend'"
                                class="bg-blue-soft p-3 rounded-4 text-center border-blue-soft">
                                <i class="bi bi-info-circle text-primary mb-2 d-block fs-4"></i>
                                <p class="small m-0">Extension requested. Please complete your <strong>₱{{
                                        tenant.room.price }}</strong> payment.</p>
                                <button class="btn btn-primary w-100 mt-2 rounded-pill shadow-sm"
                                    @click="extendrentModal(tenant)">Pay Now</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-center align-items-center gap-4 mt-5">
                <button class="nav-btn" @click="prevCard(tenant.approvedID)" :disabled="currentIndex === 0">
                    <i class="bi bi-arrow-left"></i>
                </button>
                <span class="fw-bold text-muted">{{ currentIndex + 1 }} of {{ rooms.length }}</span>
                <button class="nav-btn" @click="nextCard(tenant.approvedID)"
                    :disabled="currentIndex >= rooms.length - 1">
                    <i class="bi bi-arrow-right"></i>
                </button>
            </div>
        </div>
    </div>
</template>

<style scoped>
/* Color Palette & Variables */
.bg-blue-soft {
    background: #eef4ff;
}

.bg-red-soft {
    background: #fff1f1;
}

.bg-green-soft {
    background: #f0fdf4;
}

.bg-purple-soft {
    background: #f5f3ff;
}

.text-purple {
    color: #7c3aed;
}

/* Dashboard Design */
.empty-state {
    background: #ffffff;
    border: 2px dashed #e2e8f0 !important;
}

.icon-circle {
    width: 80px;
    height: 80px;
    background: #f8fafc;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.profile-img {
    width: 110px;
    height: 110px;
    object-fit: cover;
    border: 4px solid #fff;
}

.status-dot {
    width: 15px;
    height: 15px;
    background: #cbd5e1;
    border: 3px solid #fff;
    border-radius: 50%;
    position: absolute;
    bottom: 5px;
    right: 5px;
}

.status-dot.active {
    background: #22c55e;
    box-shadow: 0 0 10px rgba(34, 197, 94, 0.5);
}

.badge-custom {
    padding: 6px 16px;
    border-radius: 50px;
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.badge-custom.active {
    background: #dcfce7;
    color: #166534;
}

.badge-custom.pending {
    background: #fef9c3;
    color: #854d0e;
}

/* Info Grid */
.info-item {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 16px;
}

.icon-box {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.1rem;
    flex-shrink: 0;
}

/* Room Card */
.room-image-container {
    height: 200px;
    position: relative;
}

.room-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.room-badge {
    position: absolute;
    bottom: 12px;
    left: 12px;
    background: rgba(0, 0, 0, 0.6);
    backdrop-filter: blur(4px);
    color: #fff;
    padding: 4px 12px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 0.85rem;
}

.spec-pill {
    background: #f1f5f9;
    padding: 4px 12px;
    border-radius: 50px;
    font-size: 0.8rem;
    color: #475569;
    font-weight: 600;
}

/* Timeline UI */
.lease-timeline {
    border-left: 2px solid #e2e8f0;
    padding-left: 20px;
    margin-left: 10px;
}

.timeline-item {
    position: relative;
    margin-bottom: 20px;
}

.timeline-item::before {
    content: '';
    position: absolute;
    width: 12px;
    height: 12px;
    background: #3b82f6;
    border: 3px solid #fff;
    border-radius: 50%;
    left: -27px;
    top: 5px;
}

.remaining-box {
    background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
    border: 1px solid #bfdbfe;
}

/* Buttons & Nav */
.btn-primary-gradient {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    color: white;
    border: none;
    transition: transform 0.2s;
}

.btn-primary-gradient:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
}

.nav-btn {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    border: 1px solid #e2e8f0;
    background: #fff;
    transition: all 0.2s;
}

.nav-btn:hover:not(:disabled) {
    background: #3b82f6;
    color: #fff;
    border-color: #3b82f6;
}

.nav-btn:disabled {
    opacity: 0.4;
    cursor: not-allowed;
}

.star-icon {
    font-size: 1.5rem;
    cursor: pointer;
    margin: 0 4px;
    transition: color 0.2s;
}
</style>
<script>
import axios from 'axios';
import { nextTick } from 'vue';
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
            tenantid: '',
            rooms: [],
            extendRateModal: false,
            messageModal: false,
            selectedIssue: "",
            comments: '',
            issues: {
                water_leak: "💧 Water Leak",
                broken_light: "💡 Broken Light",
                wifi_problem: "📶 Wi‑Fi Problem",
                appliance_damage: "🔌 Appliance Damage",
                other: "🛠 Other"
            },
            currentIndex: 0,
            errors: {},
            payment_type: 'online',
            payment: '',
            animate: false,
            isPaymentImage: true,
            currentRating: 0,
            currentReview: '',
            reviews: [],
            alreadyReviewed: 0,
            payment: {
                gcash: '/images/tenant/allimagesResouces/GCash-Logo.png',

            },
            paymentIcon: '/images/tenant/allimagesResouces/paymentIcon.jpg',
            PaymentPicturePreview: '',
            PaymentPictureFile: null,
            notifications: [],
            receiverID: '',
            approvedID: '',
            payment_option: '',

        }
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

        async roomsList() {
            this.$refs.loader.loading = true;

            try {
                const response = await axios.get(`/tenant/room-list/${this.tenantid}`);
                this.rooms = response.data.rooms;
            } catch (error) {
                console.error('Failed to fetch room list:', error);
            }
            finally {
                this.$refs.loader.loading = false;

            }
        },
        getRemainingLeaseDays(moveIn, moveOut) {
            if (!moveIn || !moveOut) return 'Incomplete dates';

            // Parse properly
            const today = new Date();
            const moveOutDate = new Date(moveOut);

            // Zero out time to avoid timezone issues
            today.setHours(0, 0, 0, 0);
            moveOutDate.setHours(0, 0, 0, 0);

            // Calculate the difference in milliseconds then convert to days
            const diffInMs = moveOutDate - today;
            const remainingDays = Math.ceil(diffInMs / (1000 * 60 * 60 * 24));

            if (remainingDays < 0) return 'Lease ended';
            return `${remainingDays} day(s) remaining`;
        },

        nextCard(approvedID) {
            this.approvedID = approvedID;
            if (this.currentIndex < this.rooms.length - 1) {
                this.currentIndex++;
                this.triggerAnimation();
            }
        },
        prevCard(approvedID) {
            this.approvedID = approvedID;

            if (this.currentIndex > 0) {
                this.currentIndex--;
                this.triggerAnimation();
            }
        },
        triggerAnimation() {
            this.animate = false;
            this.$nextTick(() => {
                this.animate = true;
            });
        },
        viewPayment() {
            window.location.href = `/view/payment/${this.tenantid}`;

        },
        viewReceipt(id) {
            window.open(`/tenant/${id}/receipt`, '_blank');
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
        paymentTypeSelection(name) {
            this.payment_type = name;
        },
        triggerPaymentImage() {
            if (this.$refs.PaymentPicturesInput) {
                this.$refs.PaymentPicturesInput[0].click();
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
        selectIssue(label) {
            this.selectedIssue = label;
        },
        messageMaintenance() {
            this.messageModal = true;
        },
        sendIssue(tenant) {
            // Example: redirect to chat with pre-filled message
            const message =
                `Hello, I would like to report this issue: ${this.selectedIssue}`;
            const trimmedMessage = message.trim();

            if (!trimmedMessage) return;
            this.$refs.loader.loading = true;

            axios.post('/send/issue', {
                message: trimmedMessage,
                senderID: this.tenantid,
                receiverID: tenant.room?.dorm?.fklandlordID,
                senderRole: 'tenant',
            })
                .then(() => {
                    window.location.href = `/tenant-message-nav/${this.tenantid}`;
                    this.message = '';
                    this.selectedIssue = '';
                    this.$refs.loader.loading = false;

                })
                .catch(err => {
                    console.error("❌ Failed to send message:", err);
                    alert("Failed to send message. Please try again.");
                    this.$refs.loader.loading = false;
                });


            // Close modal
            this.showIssueModal = false;
        },
        setRating(star) {
            this.currentRating = star;
        },
        getDaysStayed(moveInDate) {
            if (!moveInDate) return 0;
            const today = new Date();
            const start = new Date(moveInDate);

            // Zero out time values para dili maapektuhan sa timezone
            today.setHours(0, 0, 0, 0);
            start.setHours(0, 0, 0, 0);
            const diffInMs = today - start;
            return Math.floor(diffInMs / (1000 * 60 * 60 * 24)); // convert to days
        },
        extendrentModal(tenant) {
            this.extendRateModal = true
        },
        async submitRent(tenant) {
            const confirmed = await this.$refs.modal.show({
                title: `Extension Payment`,
                message: `Are you sure you want to proceed with this extension payment?`,
                functionName: 'Confirm Extension Payment'
            });

            if (!confirmed) {
                return;
            }
            const formdata = new FormData();
            formdata.append('paymentType', this.payment_type);
            formdata.append('approveID', tenant.approvedID);
            formdata.append('amount', tenant.room?.price);
            formdata.append('paymentImage', this.PaymentPictureFile);
            formdata.append('paymentOption',this.payment_option);
            try {
                const response = await axios.post('/extend-rent', formdata,
                    {
                        headers: { 'Content-Type': 'multipart/form-data' }

                    }
                );
                if (response.data.status === 'success') {
                    this.extendRateModal = false;
                    this.PaymentPictureFile = null;
                    this.PaymentPicturePreview = null;
                    this.isPaymentImage = true;
                    this.roomsList();
                    this.$refs.toast.showToast(response.data.message, 'success');
                }
            }
            catch (error) {
                if (error.response && error.response.status === 422) {
                    this.errors = error.response.data.errors;
                    this.$refs.toast.showToast('Double Check your Payment', 'danger');

                }
            }
            finally {

            }
        },
        async reviewandrating(tenant) {

            const formdata = new FormData();
            formdata.append('roomID', tenant.room?.roomID);
            formdata.append('approvedID', tenant.approvedID);
            formdata.append('rating', this.currentRating);
            formdata.append('review', this.currentReview);

            try {
                this.$refs.loader.loading = true;

                let res = await axios.post('/reviewandrating', formdata);

                if (res.data.success) {
                    this.$refs.loader.loading = false;
                    this.$refs.toast.showToast(res.data.message, 'success');
                    this.roomsList();
                    this.currentRating = 0;
                    this.currentReview = '';
                }
            } catch (err) {
                if (err.response?.status === 409) {
                    this.$refs.toast.showToast('You have already reviewed this dorm.', 'warning');
                } else {
                    console.error(err);
                    this.$refs.toast.showToast('Error submitting review', 'error');
                }
            } finally {
                this.$refs.loader.loading = false;
            }
        },
        async updateRentStatus(tenant, decision) {
            try {
                let actionText = '';
                if (decision === 'extend') {
                    actionText = 'approve this extension request';
                } else if (decision === 'not_extending') {
                    actionText = 'reject this extension request';
                } else {
                    actionText = 'set as pending';
                }

                const confirmed = await this.$refs.modal.show({
                    title: `Confirm Action`,
                    message: `Are you sure you want to ${actionText}?`,
                    functionName: 'Confirm'
                });

                if (!confirmed) {
                    return;
                }
                this.$refs.loader.loading = true;

                const formdata = new FormData();
                formdata.append('approveID', tenant.approvedID);
                formdata.append('decision', decision);

                const response = await axios.post('/update/rentstatus', formdata);

                if (response.data.status === 'success') {
                    this.$refs.toast.showToast(
                        `The request has been successfully ${decision}.`,
                        'success'
                    );
                    this.roomsList();
                    
                } else {
                    this.$refs.toast.showToast('Something went wrong.', 'error');
                }
            }
            catch (error) {
                console.error(error);
                this.$refs.toast.showToast('Server error, please try again later.', 'error');
            }
            finally {
                this.$refs.loader.loading = false;
            }
        },
        paymentOption(payment_option)
        {
            this.payment_option = payment_option;
        },
        formatDate(date) {
            if (!date) return "N/A";
            return new Date(date).toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
        },


    },
    mounted() {
        nextTick(() => {
            const el = document.getElementById('myRooms');
            if (el) {
                this.tenantid = el.getAttribute('tenant_id')?.trim();
                this.roomsList();
                this.subscribeToNotifications();

            } else {
                console.warn('nextPayment div not found');
            }
        });
    }

}
</script>
<style>
.rating i:hover {
    transform: scale(1.2);
    transition: transform 0.2s;
}

.card-slide {
    animation: slideIn 0.3s ease-in-out;
}

@keyframes slideIn {
    0% {
        transform: translateX(30px);
        opacity: 0;
    }

    100% {
        transform: translateX(0);
        opacity: 1;
    }
}
</style>
