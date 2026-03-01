<template>
    <NotificationList ref="toastRef" />

    <div class="container-fluid py-4 px-lg-5">
        <div class="row g-4">

            <div class="col-lg-8">
                <div class="card shadow-sm border-0 rounded-4 overflow-hidden h-100">
                    <div class="p-4 bg-white border-bottom d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="fw-bold text-dark mb-0">📜 Payment History</h5>
                            <small class="text-muted">Track your recent room-related transactions</small>
                        </div>
                        <i class="bi bi-clock-history fs-4 text-info"></i>
                    </div>

                    <div class="card-body p-0" style="background: #fdfefe;">
                        <div class="px-4 py-3" style="max-height: 650px; overflow-y: auto;">

                            <div class="payment-item d-flex align-items-center p-3 mb-3 bg-white border rounded-4 shadow-sm transition-all"
                                v-for="(history, index) in allHistory" :key="index">

                                <div class="icon-box me-3 flex-shrink-0"
                                    :class="history.type === 'Booking' ? 'bg-primary-subtle text-primary' : 'bg-info-subtle text-info'">
                                    <i
                                        :class="history.type === 'Booking' ? 'bi bi-house-check' : 'bi bi-credit-card'"></i>
                                </div>

                                <div class="flex-grow-1">
                                    <h6 class="mb-1 fw-bold text-dark">
                                        <span v-if="history.type === 'Booking'">Booking Fee</span>
                                        <span v-else-if="history.type === 'Reservation'">Reservation Deposit</span>
                                        <span v-else-if="history.type === 'Extension Payment'">Monthly Extension</span>
                                        <span v-else>{{ history.type }}</span>
                                        <small class="text-muted ms-1 fw-normal text-uppercase"
                                            style="font-size: 0.7rem;">
                                            #{{ history.reservation?.room?.roomID || history.booking?.room?.roomID ||
                                            'N/A' }}
                                        </small>
                                    </h6>
                                    <p class="mb-0 text-muted small d-flex align-items-center">
                                        <i class="bi bi-calendar-event me-1"></i> {{ formatDate(history.created_at) }}
                                        <span class="mx-2">|</span>
                                        <i class="bi bi-person-circle me-1"></i> {{ history.firstname }}
                                    </p>
                                </div>

                                <div class="text-end ms-3">
                                    <div class="fw-bold text-success fs-5 mb-1" v-if="history.amount">
                                        +₱{{ formatAmount(history.amount) }}
                                    </div>
                                    <span class="badge rounded-pill fw-medium"
                                        :class="history.paymentType === 'online' ? 'bg-success-subtle text-success' : 'bg-primary-subtle text-primary'">
                                        <i
                                            :class="history.paymentType === 'online' ? 'bi bi-globe' : 'bi bi-geo-alt'"></i>
                                        {{ history.paymentType || 'N/A' }}
                                    </span>
                                </div>
                            </div>

                            <div v-if="allHistory.length === 0" class="text-center py-5">
                                <i class="bi bi-receipt text-muted display-4"></i>
                                <p class="text-muted mt-2">No transaction records found.</p>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow-sm border-0 rounded-4 overflow-hidden position-sticky" style="top: 20px;">

                    <div class="p-4 text-white text-center"
                        style="background: linear-gradient(135deg, #4edce2 0%, #2cb5b8 100%);">
                        <h6 class="mb-1 opacity-75 text-uppercase fw-bold small tracking-wider">Account Summary</h6>
                        <h2 class="fw-bold mb-0">₱{{ formatAmount(totalAmount) }}</h2>
                        <small>Total paid this month</small>
                    </div>

                    <div class="card-body p-4 bg-white">
                        <div class="mb-4">
                            <label class="form-label fw-bold small text-muted">FILTER BY DATE</label>
                            <div class="input-group border rounded-3 overflow-hidden shadow-sm">
                                <span class="input-group-text bg-white border-0"><i class="bi bi-calendar3"></i></span>
                                <input type="date" v-model="chooseDate" @change="paymentHistory()"
                                    class="form-control border-0 ps-0">
                            </div>
                        </div>

                        <div class="mb-4 pt-2 border-top">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="fw-bold small text-muted">BILLING PROGRESS</span>
                                <span class="badge bg-dark rounded-pill">{{ Math.round(percent) }}%</span>
                            </div>
                            <div class="progress rounded-pill bg-light" style="height: 12px;">
                                <div class="progress-bar progress-bar-striped progress-bar-animated bg-info"
                                    role="progressbar" :style="{ width: percent + '%' }">
                                </div>
                            </div>
                            <p class="text-muted x-small mt-2">Current month usage compared to previous cycle.</p>
                        </div>

                        <div class="pt-3 border-top">
                            <label class="form-label fw-bold small text-muted mb-3">DISPLAY METHOD</label>

                            <div class="method-selector">
                                <input type="radio" class="btn-check" name="payMethod" id="online"
                                    v-model="paymentMethod" value="online" @change="paymentHistory()">
                                <label
                                    class="btn btn-outline-info w-100 mb-2 rounded-3 text-start d-flex justify-content-between"
                                    for="online">
                                    <span>🌐 Online (GCash)</span>
                                    <i class="bi bi-check-circle-fill check-icon"></i>
                                </label>

                                <input type="radio" class="btn-check" name="payMethod" id="onsite"
                                    v-model="paymentMethod" value="onsite" @change="paymentHistory()">
                                <label
                                    class="btn btn-outline-info w-100 mb-0 rounded-3 text-start d-flex justify-content-between"
                                    for="onsite">
                                    <span>🏢 Onsite (Cash)</span>
                                    <i class="bi bi-check-circle-fill check-icon"></i>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</template>

<style scoped>
.transition-all {
    transition: all 0.3s ease;
}

/* Custom Transaction Cards */
.payment-item {
    border-color: #f0f5f6 !important;
}

.payment-item:hover {
    transform: translateX(5px);
    border-color: #4edce2 !important;
    background-color: #f4fdff !important;
}

.icon-box {
    width: 45px;
    height: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    font-size: 1.25rem;
}

/* Sidebar Customizations */
.tracking-wider {
    letter-spacing: 1px;
}

.x-small {
    font-size: 0.75rem;
}

/* Custom Radio Buttons */
.method-selector .btn-outline-info {
    border: 1px solid #e9ecef;
    color: #495057;
    padding: 0.75rem 1rem;
}

.method-selector .btn-outline-info:hover {
    border-color: #4edce2;
    background-color: #f8fdfe;
}

.method-selector .btn-check:checked+.btn-outline-info {
    background-color: #f0fdfd;
    border-color: #4edce2;
    color: #0c5460;
    font-weight: bold;
}

.check-icon {
    display: none;
}

.method-selector .btn-check:checked+.btn-outline-info .check-icon {
    display: block;
    color: #4edce2;
}

/* Smooth Scrollbar */
::-webkit-scrollbar {
    width: 6px;
}

::-webkit-scrollbar-track {
    background: #f1f1f1;
}

::-webkit-scrollbar-thumb {
    background: #4edce2;
    border-radius: 10px;
}

::-webkit-scrollbar-thumb:hover {
    background: #2cb5b8;
}
</style>
<script>
import axios from 'axios';
import Loader from '@/components/loader.vue';
import NotificationList from '@/components/notifications.vue';
export default {
    components: {
        Loader,
        NotificationList,
    },
    data() {
        return {
            tenant_id: '',
            reservationHistory: [],
            bookingHistory: [],
            paymentModal: false,
            approveHistory: [],
            roomHistory: [],
            allHistory: [],
            totalAmount: 0.0,
            bookingpaid: 0,
            reservationpaid: 0,
            approvepaid: 0,
            percent: 0,
            paymentMethod: '',
            chooseDate: this.todayDate,
            todayDate: new Date().toISOString().split('T')[0],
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

        async paymentHistory() {
            try {
                console.log(this.paymentMethod);
                const response = await axios.get(`/tenant/payment/history/list/${this.tenant_id}`, {
                    params: {
                        chooseDate: this.chooseDate,
                        paymentMethod: this.paymentMethod
                    }
                });
                // Tag each with its source type
                this.approveHistory = (response.data.approve_bill || []).map(item => ({
                    ...item,
                    type: 'Extension Payment'
                }));
                this.reservationHistory = (response.data.reservation_bills || []).map(item => ({
                    ...item,
                    type: 'Reservation'
                }));

                this.bookingHistory = (response.data.booking_bills || []).map(item => ({
                    ...item,
                    type: 'Booking'
                }));
                // Combine all and sort by date
                this.allHistory = [
                    ...this.approveHistory,
                    ...this.reservationHistory,
                    ...this.bookingHistory,
                ].sort((a, b) => {
                    const dateA = new Date(a.payment?.created_at || a.created_at || 0);
                    const dateB = new Date(b.payment?.created_at || b.created_at || 0);
                    return dateB - dateA;
                });
                this.getTotalAmount();


            } catch (error) {
                console.error("Error fetching payment history:", error);

            } finally {

            }
        },
        getTotalAmount() {
            axios.get(`/api/total-amount/${this.tenant_id}`, {
                params: {
                    chooseDate: this.chooseDate,
                    method: this.paymentMethod
                }
            }).then(response => {
                this.bookingpaid = response.data.bookingTotal;
                this.reservationpaid = response.data.reservationTotal;
                this.approvepaid = response.data.reservationTotal;
                this.totalAmount = response.data.totalAmount;
                this.percent = Math.min((response.data.totalAmount / 10000) * 100, 100);
            });
        },
        formatDate(date) {
            if (!date) return 'N/A';
            const d = new Date(date);
            return d.toLocaleDateString('en-PH', { year: 'numeric', month: 'long', day: 'numeric' });
        },
        formatAmount(amount) {
            if (!amount) return '0.00';
            return parseFloat(amount).toFixed(2);
        },

    },
    mounted() {
        this.tenant_id = window.tenant_id;
        this.paymentHistory();
        this.subscribeToNotifications();
    },
    watch: {
        paymentMethod(newVal) {
            console.log("Selected method:", newVal);
        }
    }
}
</script>
