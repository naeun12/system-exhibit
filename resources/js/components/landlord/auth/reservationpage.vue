<template>
    <Loader ref="loader" />
    <NotificationList ref="toastRef" />

    <div class="p-4 mt-2">
        <div class="bg-white p-3 rounded-4 shadow-sm mb-4 border border-light">
            <div class="row g-3 align-items-center">
                <div class="col-12 col-lg-4">
                    <div class="input-group shadow-none rounded-pill overflow-hidden"
                        style="border:1.5px solid #4edce2;">
                        <span class="input-group-text bg-white border-0">
                            <i class="bi bi-search text-info"></i>
                        </span>
                        <input type="text" class="form-control border-0 shadow-none py-2"
                            placeholder="Search tenant name..." v-model="searchTerm" />
                    </div>
                </div>

                <div class="col-12 col-lg-8">
                    <div class="d-flex flex-wrap gap-2">
                        <select class="form-select border-0 bg-light shadow-none py-2 rounded-3 flex-grow-1"
                            v-model="selectedDormId" @change="filterDorms">
                            <option value="" disabled>Select Dorm</option>
                            <option value="all">All Dorms</option>
                            <option v-for="dorm in dorms" :key="dorm.dormID" :value="dorm.dormID">
                                {{ dorm.dormName }}
                            </option>
                        </select>

                        <select class="form-select border-0 bg-light shadow-none py-2 rounded-3 flex-grow-1"
                            v-model="selectedroomNumber" @change="filterroomNumber">
                            <option value="" disabled>Select Room Number</option>
                            <option value="all">All Rooms</option>
                            <option v-for="room in uniqueRooms" :key="room.fkroomID" :value="room.room?.roomNumber">
                                Room {{ room.room?.roomNumber }}
                            </option>
                        </select>

                        <select class="form-select border-0 bg-light shadow-none py-2 rounded-3 flex-grow-1"
                            v-model="selectedapplicationStatus" @change="filterApplicationStatus">
                            <option value="" disabled>Application Status</option>
                            <option value="all">All Status</option>
                            <option value="pending">Pending</option>
                            <option value="confirmed">Confirmed</option>
                            <option value="rejected">Rejected</option>
                            <option value="paid">Paid</option>
                            <option value="approved">Approved</option>
                            <option value="cancelled">Cancelled</option>
                            <option value="expired">Expired</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div v-if="!reservations.length" class="text-center py-5">
            <div class="bg-light d-inline-block p-4 rounded-circle mb-3">
                <i class="bi bi-calendar-x text-muted" style="font-size: 3rem;"></i>
            </div>
            <h5 class="text-secondary fw-bold">No Reservations Found</h5>
            <p class="text-muted small">Try adjusting your filters or search keywords.</p>
        </div>

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            <div class="col" v-for="reservation in reservations" :key="reservation.reservationID">
                <div class="card h-100 border-0 shadow-sm rounded-4 hover-lift transition-all">
                    <div
                        class="card-header border-0 bg-info bg-opacity-10 d-flex justify-content-between align-items-center px-4 py-3 rounded-top-4">
                        <div>
                            <span class="badge bg-white text-info border border-info-subtle rounded-pill me-2">#{{
                                reservation.reservationID }}</span>
                            <small class="text-muted fw-bold text-uppercase">Reservation</small>
                        </div>
                        <button class="btn btn-light btn-sm rounded-circle text-danger shadow-sm border"
                            @click="deleteReservation(reservation.reservationID)" title="Delete">
                            <i class="bi bi-trash3"></i>
                        </button>
                    </div>

                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-4">
                            <div class="bg-info bg-opacity-10 p-2 rounded-3 me-3">
                                <i class="bi bi-person text-info fs-4"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0 text-dark">{{ reservation.firstname }} {{ reservation.lastname
                                    }}</h6>
                                <small class="text-muted">{{ reservation.contactEmail }}</small>
                            </div>
                        </div>

                        <div class="bg-light rounded-4 p-3 mb-3 border border-light-subtle">
                            <div class="row g-2 text-center">
                                <div class="col-6 border-end">
                                    <small class="text-muted d-block">Dorm</small>
                                    <span class="fw-bold small">{{ reservation.room?.dorm?.dormName ?? 'N/A' }}</span>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block">Room No.</small>
                                    <span class="fw-bold small">Room {{ reservation.room?.roomNumber ?? 'N/A' }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-0 mt-3">
                            <span class="small text-muted"><i class="bi bi-tag me-1"></i> Status</span>
                            <StatusBadge :status="reservation.status" />
                        </div>
                    </div>

                    <div class="card-footer bg-white border-0 p-4 pt-0">
                        <button class="btn btn-info w-100 text-white rounded-3 fw-bold shadow-sm"
                            @click="displayReservationInformation(reservation.reservationID)">
                            <i class="bi bi-eye-fill me-2"></i>View Details
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div v-if="lastPage > 1" class="d-flex justify-content-center mt-5">
            <nav class="shadow-sm rounded-pill overflow-hidden border">
                <ul class="pagination pagination-sm mb-0">
                    <li :class="['page-item', { disabled: currentPage === 1 }]">
                        <button class="page-link border-0 px-4 py-2"
                            @click="handlePagination(currentPage - 1)">Previous</button>
                    </li>
                    <li class="page-item disabled bg-light">
                        <span class="page-link border-0 text-dark fw-bold px-4 py-2">Page {{ currentPage }} / {{
                            lastPage }}</span>
                    </li>
                    <li :class="['page-item', { disabled: currentPage === lastPage }]">
                        <button class="page-link border-0 px-4 py-2"
                            @click="handlePagination(currentPage + 1)">Next</button>
                    </li>
                </ul>
            </nav>
        </div>

        <div v-if="VisibleModalApproval" class="modal fade show d-block"
            style="background: rgba(15, 23, 42, 0.85); backdrop-filter: blur(4px);" tabindex="-1">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="progress rounded-0" style="height: 4px;">
                        <div class="progress-bar bg-info" role="progressbar"
                            :style="{ width: selectedReservation.status === 'approved' ? '100%' : '50%' }"></div>
                    </div>

                    <div class="modal-header bg-white px-4 py-3 border-bottom">
                        <h5 class="modal-title fw-bold text-dark d-flex align-items-center">
                            <i class="bi bi-file-earmark-text text-info me-2"></i> Reservation Assessment
                        </h5>
                        <button type="button" class="btn-close shadow-none"
                            @click="VisibleModalApproval = false"></button>
                    </div>

                    <div class="modal-body p-4 position-relative" style="max-height: 75vh; overflow-y: auto;">
                        <div v-if="selectedReservation.status === 'expired'"
                            class="alert alert-danger rounded-3 d-flex align-items-center mb-4 border-0 shadow-sm">
                            <i class="bi bi-exclamation-octagon-fill fs-4 me-3"></i>
                            <span class="fw-bold">This reservation has expired and requires immediate review or
                                removal.</span>
                        </div>

                        <div class="row g-4">
                            <div class="col-md-4 text-center border-end border-light">
                                <img :src="selectedReservation.pictureID"
                                    class="rounded-circle shadow border border-4 border-white mb-3"
                                    style="width: 120px; height: 120px; object-fit: cover;" />
                                <h6 class="fw-bold text-dark mb-1">{{ selectedReservation.firstname }} {{
                                    selectedReservation.lastname }}</h6>
                                <StatusBadge :status="selectedReservation.status" />
                                <div class="mt-4 text-start small p-3 bg-light rounded-3">
                                    <p class="mb-1"><strong>Age:</strong> {{ selectedReservation.age }}</p>
                                    <p class="mb-1"><strong>Gender:</strong> {{ selectedReservation.gender }}</p>
                                    <p class="mb-0 text-truncate"><strong>Contact:</strong> {{
                                        selectedReservation.contactNumber }}</p>
                                </div>
                            </div>

                            <div class="col-md-8">
                                <h6 class="fw-bold border-bottom pb-2 mb-3">Accommodation Request</h6>
                                <div class="row g-3">
                                    <div class="col-6">
                                        <p class="mb-0 small text-muted">Dormitory</p>
                                        <p class="fw-bold">{{ selectedReservation.room?.dorm?.dormName || 'N/A' }}</p>
                                    </div>
                                    <div class="col-6">
                                        <p class="mb-0 small text-muted">Room Number</p>
                                        <p class="fw-bold">#{{ selectedReservation.room?.roomNumber }}</p>
                                    </div>
                                    <div class="col-12">
                                        <p class="mb-0 small text-muted">Full Address</p>
                                        <p class="fw-bold">{{ selectedReservation.room?.dorm?.address }}</p>
                                    </div>
                                    <div class="col-6">
                                        <p class="mb-0 small text-muted">Monthly Rate</p>
                                        <p class="text-info fw-bold">₱{{
                                            Number(selectedReservation.room?.price).toLocaleString(undefined, {
                                            minimumFractionDigits: 2 }) }}</p>
                                    </div>
                                    <div class="col-6">
                                        <p class="mb-0 small text-muted">Proposed Start</p>
                                        <p class="fw-bold text-success">{{ formatDate(selectedReservation.moveInDate) }}
                                        </p>
                                    </div>
                                </div>

                                <div v-if="selectedReservation.room?.current_tenant"
                                    class="mt-4 p-3 bg-warning bg-opacity-10 border border-warning border-opacity-25 rounded-3">
                                    <h6 class="small fw-bold text-warning-emphasis mb-2"><i
                                            class="bi bi-people-fill me-2"></i>Active Occupant Info</h6>
                                    <div class="row g-2 small">
                                        <div class="col-6"><strong>Name:</strong> {{
                                            selectedReservation.room.current_tenant.firstname }} {{
                                            selectedReservation.room.current_tenant.lastname }}</div>
                                        <div class="col-6 text-end"><strong>Lease Ends:</strong> {{
                                            formatDate(selectedReservation.room.current_tenant.moveOutDate) }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 p-4 rounded-4 border bg-light">
                            <label class="fw-bold mb-3 d-flex align-items-center">
                                <i class="bi bi-gear-fill text-secondary me-2"></i> Administrator Action
                            </label>
                            <select class="form-select border-info shadow-none mb-3" v-model="status">
                                <option value="" disabled selected>Select Action...</option>
                                <option value="pending"
                                    v-if="['cancelled', 'rejected'].includes(selectedReservation.status)">Pending -
                                    Awaiting Confirmation</option>
                                <option value="confirmed"
                                    v-if="['cancelled', 'rejected', 'pending'].includes(selectedReservation.status)">
                                    Confirmed - Tenant To Pay</option>
                                <option value="approved"
                                    v-if="['cancelled', 'rejected', 'paid'].includes(selectedReservation.status)">
                                    Approved - Finalize Booking</option>
                                <option value="rejected">Rejected - Deny Request</option>
                            </select>

                            <ReservationStatusAlert :status="selectedReservation.status" role="landlord" />

                            <div v-if="selectedReservation.status === 'paid' || selectedReservation.status === 'approved'"
                                class="text-center mt-3">
                                <p class="small fw-bold mb-2">Payment Evidence:</p>
                                <img :src="selectedReservation.payment?.paymentImage" alt="Payment Receipt"
                                    class="img-fluid rounded-3 border shadow-sm cursor-pointer hover-zoom"
                                    style="max-width: 250px; object-fit: contain;" @click="viewPaymentImage" />
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer bg-light border-0 px-4 py-3 d-flex justify-content-between">
                        <button class="btn btn-outline-primary rounded-3 px-4"
                            @click="messagePage(selectedReservation)">
                            <i class="bi bi-chat-dots me-2"></i>Contact Tenant
                        </button>
                        <button class="btn btn-success rounded-3 px-4 fw-bold shadow-sm"
                            @click="acceptReservation(selectedReservation)">
                            Apply Status Update
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div v-if="paymentImageModal" class="modal d-block"
            style="background-color: rgba(15, 23, 42, 0.95); z-index: 1060;">
            <div class="modal-dialog modal-fullscreen">
                <div class="modal-content bg-transparent border-0">
                    <div class="modal-header border-0 p-4">
                        <h5 class="modal-title text-white fw-bold">Transaction Receipt Preview</h5>
                        <button type="button" class="btn-close btn-close-white shadow-none"
                            @click="paymentImageModal = false"></button>
                    </div>
                    <div class="modal-body d-flex justify-content-center align-items-center p-4 overflow-hidden">
                        <img :src="selectedReservation.payment?.paymentImage"
                            class="img-fluid rounded-3 shadow-lg zoom-effect"
                            style="max-height: 85vh; object-fit: contain;" />
                    </div>
                </div>
            </div>
        </div>
    </div>

    <Modalconfirmation ref="modal" />
    <Toastcomponents ref="toast" />
</template>

<style scoped>
.hover-lift {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.hover-lift:hover {
    transform: translateY(-5px);
    box-shadow: 0 1rem 3rem rgba(0, 0, 0, 0.1) !important;
}

.transition-all {
    transition: all 0.3s ease;
}

.cursor-pointer {
    cursor: pointer;
}

.hover-zoom:hover {
    transform: scale(1.02);
    transition: transform 0.2s ease;
}

.zoom-effect:hover {
    transform: scale(1.2);
    cursor: zoom-in;
    transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.pagination .page-link {
    color: #0dcaf0;
    transition: 0.2s;
}

.pagination .page-item:not(.disabled) .page-link:hover {
    background-color: #0dcaf0;
    color: white;
}
</style>
<script>
import axios from 'axios';
import Toastcomponents from '@/components/Toastcomponents.vue';
import Loader from '@/components/loader.vue';
import Modalconfirmation from '@/components/modalconfirmation.vue';
import { debounce } from 'lodash';
import NotificationList from '@/components/notifications.vue';
import StatusBadge from '@/components/statusmap.vue';
import ReservationStatusAlert from '@/components/ReservationStatusAlert.vue';


export default {
    components: {
        Toastcomponents,
        Loader,
        Modalconfirmation,
        NotificationList,
        StatusBadge,
        ReservationStatusAlert,


    },
    props: {
        reservation: Object,
    },
    data() {
        return {
            allReservations: [],
            searchTerm: '',
            filterMode: '',
            dorms: [],
            reservations: [],
            selectedReservation: '',
            selectedDormId: '',
            selectedapplicationStatus: '',
            selectedroomNumber: '',
            VisibleModalApproval: false,
            currentPage: 1,
            lastPage: 1,
            notifications: [],
            receiverID: '',
            landlord_id: '',
            paymentImageModal: false,
            hasSubscribed: false,
            status: '',
        }
    },
    methods: {
        subscribeToNotifications() {
            if (this.hasSubscribed) return;
            this.hasSubscribed = true;

            this.receiverID = this.landlord_id;
            Echo.private(`notifications.${this.receiverID}`)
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
        async searcReservation(page = 1) {
            try {
                this.$refs.loader.loading = true;

                const response = await axios.get('/search-reservation', {
                    params: {
                        search: this.searchTerm,
                        page: page
                    }
                });

                if (response.data.status === 'success') {
                    this.$refs.loader.loading = false;
                    this.selectedDormId = '';
                    this.selectedapplicationStatus = '';
                    this.selectedroomNumber = '';
                    this.reservations = response.data.reservation.data;
                    this.lastPage = response.data.reservation.last_page;
                } else {
                    this.$refs.toast.showToast(response.data.message, 'danger');
                }
            } catch (error) {
                console.error('Error searching bookings:', error);
                this.$refs.toast.showToast('Search failed.', 'danger');
            }
        },
        async reservationList(page = 1) {
            try {
                this.$refs.loader.loading = true;

                const response = await axios.get(`/reservation-list?page=${this.currentPage}`);

                if (response.data.status === 'success') {
                    this.$refs.loader.loading = false;
                    this.reservations = response.data.reservation.data;
                    this.lastPage = response.data.reservation.last_page;

                } else {
                    console.warn('Error:', response.data.message);
                }
            } catch (error) {
                console.error('Fetch failed:', error);
            }
            finally {
                this.$refs.loader.loading = false;

            }
        },
        fetchallRooms() {
            axios.get('/get/allroomNumbers')
                .then(response => {
                    this.allReservations = response.data;
                })
                .catch(err => console.error('Error fetching all rooms:', err));
        },
        filterroomNumber() {
            this.$refs.loader.loading = true;
            if (this.selectedroomNumber === 'all') {
                this.reservationList();
                this.$refs.loader.loading = false;
                return;
            }

            axios.get(`/api/roomnumber/reservation`, {
                params: {
                    roomsNumber: this.selectedroomNumber,
                }
            })
                .then(response => {
                    this.$refs.loader.loading = false;
                    this.searchTerm = '';
                    this.selectedDormId = '';
                    this.selectedapplicationStatus = '';
                    if (response.data.data) {
                        this.reservations = response.data.data;
                        this.lastPage = response.data.last_page;
                    } else {
                        this.reservations = response.data;
                    }

                })
                .catch(error => {
                    this.$refs.loader.loading = false;
                    console.error("Error fetching room data:", error);
                });
        },
        displaydorms() {
            axios.get('/api/dorms')
                .then(response => {
                    this.dorms = response.data;
                });
        },
        dormId(dorm) {
            this.selectedDorm = dorm;
        },
        filterDorms(page = 1) {
            this.$refs.loader.loading = true;

            if (this.selectedDormId === 'all') {
                this.reservationList();
                this.$refs.loader.loading = false;
                return;
            }
            axios.get(`/api/dorms/${this.selectedDormId}/reservation`, {
                params: { page }
            })
                .then(response => {
                    this.$refs.loader.loading = false;
                    this.searchTerm = '';
                    this.selectedapplicationStatus = '';
                    this.selectedroomNumber = '';
                    this.reservations = response.data.data;
                    this.lastPage = response.data.last_page ?? 1;
                })
                .catch(error => {
                    this.$refs.loader.loading = false;
                    console.error('Error fetching dorm reservations:', error);
                });
        },
        filterApplicationStatus() {
            this.$refs.loader.loading = true;

            if (this.selectedapplicationStatus === 'all') {
                this.reservationList();
                this.$refs.loader.loading = false;
                return;
            }
            axios.get('/api/applications/reservation', {
                params: {
                    selectedapplicationStatus: this.selectedapplicationStatus,
                }
            })
                .then(response => {
                    this.$refs.loader.loading = false;
                    this.searchTerm = '';
                    this.selectedDormId = '';
                    this.selectedroomNumber = '';
                    this.reservations = response.data.data ?? response.data;
                    this.lastPage = response.data.last_page ?? 1;

                })
                .catch(error => {
                    this.$refs.loader.loading = false;
                    console.error("Error filtering applications:", error);
                });
        },
        async displayReservationInformation(reservationID) {
            this.$refs.loader.loading = true;
            try {

                const response = await axios.get(`/view-reservation/reservation/${reservationID}`);
                if (response.data.status === 'success') {
                    this.selectedReservation = response.data.reservation;
                    this.VisibleModalApproval = true;
                }

            } catch (error) {
                console.error('Error fetching reservation details:', error);
            }
            finally {
                this.$refs.loader.loading = false;

            }
        },

        async acceptReservation(selectedReservation) {
            const formData = new FormData();
            formData.append('reservationID', selectedReservation.reservationID);
            formData.append('email', selectedReservation.contactEmail);
            formData.append('roomNumber', selectedReservation.room?.roomNumber);
            formData.append('firstname', selectedReservation.firstname);
            formData.append('lastname', selectedReservation.lastname);
            formData.append('dorm', selectedReservation.room?.dorm?.dormName);
            formData.append('landlordID', this.landlord_id);
            formData.append('status', this.status);
            console.log(this.status);
            this.$refs.loader.loading = true;

            try {
                const response = await axios.post('/accept-reservation', formData);
                if (response.data.status === 'success') {
                    this.$refs.toast.showToast(response.data.message, 'success');
                    this.VisibleModalApproval = false; // Close modal

                    this.reservationList();
                    this.status = '';
                } else {
                    this.$refs.toast.showToast(response.data.message || 'Failed to accept.', 'danger');
                }
            } catch (error) {
                console.error('Accept reservation error:', error);
                this.$refs.toast.showToast('An error occurred.', 'danger');
            } finally {
                this.$refs.loader.loading = false;

            }
        },

        async deleteReservation(reservationID) {

            const confirmed = await this.$refs.modal.show({
                title: 'Delete reservation',
                message: `Confirm delete to this reservation information?`,
                functionName: 'Delete reservation',
            });
            if (!confirmed) {
                return;
            }
            this.$refs.loader.loading = true;

            try {
                const response = await axios.delete(`/delete-reservation/reservation/${reservationID}`);

                if (response.data.status === 'success') {
                    this.$refs.toast.showToast(response.data.message, 'success');
                    this.reservationList();
                } else {
                    alert('Error: ' + response.data.message);
                }
            } catch (error) {
                console.error('Delete error:', error);
                alert('Something went wrong while deleting.');
            }
            finally {
                this.$refs.loader.loading = false;

            }
        },
        viewPaymentImage() {
            this.paymentImageModal = true;
        },

        handlePagination(page) {

            if (page < 1 || page > this.lastPage) return;
            this.currentPage = page;
            if (this.selectedapplicationStatus && this.selectedapplicationStatus !== 'all') {
                this.filterApplicationStatus(page);
            } else if (this.selectedDormId && this.selectedDormId !== 'all') {
                this.filterDorms(page);
            } else if (this.selectedroomNumber && this.selectedroomNumber !== 'all') {
                this.filterroomNumber(page);
            } else if (this.searchTerm && this.searchTerm.trim() !== '') {
                this.searcReservation(page);
            } else {
                this.reservationList(page); // Default
            }
        },
        messagePage(selectedReservation) {
            const tenantID = selectedReservation.tenant?.tenantID;

            if (!tenantID) {
                alert('No tenant assigned to this reservation.');
                return;
            }

            const url = `/api/select/landlord/conversations/${this.landlord_id}?tenant_id=${tenantID}`;
            window.location.href = url;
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
        const el = document.getElementById('reservationPage');
        if (el) {
            this.landlord_id = el.getAttribute('data-landlord-id');
        }


        this.subscribeToNotifications();
        this.reservationList();
        this.displaydorms();
        this.fetchallRooms();      // ADD THIS to get all room numbers


    },
    computed:
    {
        uniqueRooms() {
            if (!Array.isArray(this.allReservations)) return [];

            const seen = new Set();
            return this.allReservations.filter(reservation => {
                const roomNumber = reservation.room?.roomNumber;
                if (!roomNumber || seen.has(roomNumber)) return false;
                seen.add(roomNumber);
                return true;
            });
        },


    },
    watch: {
        searchTerm: {
            handler: debounce(function (newVal) {
                if (newVal.trim() !== '') {
                    this.searcReservation();
                } else {
                    this.reservationList();
                }
            }, 300),
            immediate: false
        },
        selectedDormId(newVal) {
            if (newVal !== '') {
                this.selectedapplicationStatus = '';
                this.selectedroomNumber = '';
                this.searchTerm = '';
                this.filterMode = 'dorm';
                this.handlePagination(1);
            }
        },
        selectedapplicationStatus(newVal) {
            if (newVal !== '') {
                this.selectedDormId = '';
                this.selectedroomNumber = '';
                this.searchTerm = '';
                this.filterMode = 'status';
                this.handlePagination(1);
            }
        },
        selectedroomNumber(newVal) {
            if (newVal !== '') {
                this.selectedDormId = '';
                this.selectedapplicationStatus = '';
                this.searchTerm = '';
                this.filterMode = 'room';
                this.handlePagination(1);
            }
        },
      
    }
}
</script>
<style>
.overlay-message {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    /* dark semi-transparent overlay */
    color: #fff;
    font-size: 1.5rem;
    font-weight: bold;
    text-transform: uppercase;
    letter-spacing: 1px;
    z-index: 10;
    border-radius: 12px;
    /* kung gusto rounded ang modal body */
    text-align: center;
    pointer-events: none;
    /* para dili clickable ang ubos */
}

.overlay-message span {
    background: rgba(255, 0, 0, 0.8);
    padding: 10px 20px;
    border-radius: 8px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
}
</style>