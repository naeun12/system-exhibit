<template>
    <Loader ref="loader" />
    <NotificationList ref="toastRef" />

    <div class="p-4 mt-2">
        <div class="bg-white p-4 rounded-4 shadow-sm mb-4 border border-light">
            <div class="row g-3 align-items-center">
                <div class="col-12 col-lg-4">
                    <div class="input-group shadow-none rounded-3 overflow-hidden" style="border:1.5px solid #4edce2;">
                        <span class="input-group-text bg-white border-0">
                            <i class="bi bi-search text-info"></i>
                        </span>
                        <input type="text" class="form-control border-0 shadow-none py-2"
                            placeholder="Search tenant name..." v-model="searchTerm" />
                    </div>
                </div>

                <div class="col-12 col-md-4 col-lg-2">
                    <select class="form-select border-0 bg-light shadow-none py-2 rounded-3" v-model="selectedDormId"
                        @change="filterDorms">
                        <option disabled value="">Dorm Location</option>
                        <option value="all">All Dorms</option>
                        <option v-for="dorm in dorms" :key="dorm.dormID" :value="dorm.dormID">
                            {{ dorm.dormName }}
                        </option>
                    </select>
                </div>

                <div class="col-12 col-md-4 col-lg-3">
                    <select class="form-select border-0 bg-light shadow-none py-2 rounded-3"
                        v-model="selectedroomNumber" @change="filterroomNumber">
                        <option disabled value="">Room Selection</option>
                        <option value="all">All Rooms</option>
                        <option v-for="room in uniqueRooms" :key="room.fkroomID" :value="room.room?.roomNumber">
                            Room {{ room.room?.roomNumber }}
                        </option>
                    </select>
                </div>

                <div class="col-12 col-md-4 col-lg-3">
                    <select class="form-select border-0 bg-light shadow-none py-2 rounded-3"
                        v-model="selectedapplicationStatus" @change="filterApplicationStatus">
                        <option disabled value="">Booking Status</option>
                        <option value="all">All Status</option>
                        <option value="pending">Pending</option>
                        <option value="confirmed">Confirmed</option>
                        <option value="approved">Approved</option>
                        <option value="paid">Paid</option>
                        <option value="rejected">Rejected</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
            </div>
        </div>

        <div v-if="!tenants.length" class="text-center py-5">
            <div class="bg-light d-inline-block p-4 rounded-circle mb-3">
                <i class="bi bi-calendar-x text-muted" style="font-size: 3rem;"></i>
            </div>
            <h5 class="text-secondary fw-bold">No Bookings Found</h5>
            <p class="text-muted">Adjust your filters or search criteria.</p>
        </div>

        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4">
            <div class="col" v-for="booking in tenants" :key="booking.bookingID">
                <div class="card h-100 border-0 shadow-sm rounded-4 hover-lift transition-all overflow-hidden">
                    <div
                        class="card-header border-0 bg-info bg-opacity-10 d-flex justify-content-between align-items-center px-4 py-3">
                        <div class="d-flex align-items-center">
                            <span class="badge bg-white text-info border border-info-subtle rounded-pill me-2">#{{
                                booking.bookingID }}</span>
                            <small class="text-muted fw-bold text-uppercase ls-1">Booking Ref</small>
                        </div>
                        <button class="btn btn-light btn-sm rounded-circle text-danger shadow-sm border"
                            @click="deleteBooking(booking.bookingID)" title="Remove Record">
                            <i class="bi bi-trash3"></i>
                        </button>
                    </div>

                    <div class="card-body p-4">
                        <div class="mb-3">
                            <statusMap :status="booking.status" />
                        </div>

                        <div class="d-flex align-items-center mb-4">
                            <div class="bg-light p-2 rounded-3 me-3">
                                <i class="bi bi-person text-info fs-4"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0 text-dark">{{ booking.firstname }} {{ booking.lastname }}</h6>
                                <small class="text-muted">{{ booking.contactEmail }}</small>
                            </div>
                        </div>

                        <div class="bg-light rounded-4 p-3 mb-3">
                            <div class="row g-2">
                                <div class="col-6">
                                    <small class="text-muted d-block">Dorm</small>
                                    <span class="fw-medium">{{ booking.room?.dorm?.dormName ?? 'N/A' }}</span>
                                </div>
                                <div class="col-6 border-start ps-3">
                                    <small class="text-muted d-block">Room No.</small>
                                    <span class="fw-medium">Room {{ booking.room?.roomNumber ?? 'N/A' }}</span>
                                </div>
                            </div>
                        </div>

                        <ul class="list-unstyled small text-secondary mb-0">
                            <li class="mb-2"><i class="bi bi-calendar-event me-2"></i><strong>Move-in:</strong> {{
                                formatDate(booking.moveInDate) }}</li>
                            <li>
                                <i class="bi bi-wallet2 me-2"></i><strong>Payment:</strong>
                                <span v-if="booking.payment.length" class="text-dark fw-medium">
                                    {{booking.payment.map(p => p.paymentType).join(', ')}}
                                </span>
                                <span v-else class="text-danger italic">Unpaid</span>
                            </li>
                        </ul>
                    </div>

                    <div class="card-footer bg-white border-0 p-4 pt-0">
                        <button class="btn btn-info w-100 text-white rounded-3 fw-bold shadow-sm"
                            @click="openTenant(booking.bookingID)">
                            Manage Application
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
                        <span class="page-link border-0 text-dark fw-bold px-4 py-2">{{ currentPage }} / {{ lastPage
                            }}</span>
                    </li>
                    <li :class="['page-item', { disabled: currentPage === lastPage }]">
                        <button class="page-link border-0 px-4 py-2"
                            @click="handlePagination(currentPage + 1)">Next</button>
                    </li>
                </ul>
            </nav>
        </div>

        <div v-if="VisibleModalApproval" class="modal fade show d-block"
            style="background: rgba(15, 23, 42, 0.85); backdrop-filter: blur(5px);" tabindex="-1">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="modal-header bg-info px-4 py-3 border-0">
                        <h5 class="modal-title text-white fw-bold d-flex align-items-center">
                            <i class="bi bi-person-badge-fill me-2"></i> Application Assessment
                        </h5>
                        <button type="button" class="btn-close btn-close-white shadow-none"
                            @click="VisibleModalApproval = false"></button>
                    </div>

                    <div class="modal-body p-4" style="max-height: 80vh; overflow-y: auto;">
                        <div class="row align-items-center mb-4">
                            <div class="col-md-auto text-center">
                                <img :src="selectedtenant.pictureID"
                                    class="rounded-circle shadow border border-4 border-white"
                                    style="width: 120px; height: 120px; object-fit: cover;" />
                            </div>
                            <div class="col">
                                <h4 class="fw-bold text-dark mb-1">{{ selectedtenant.firstname }} {{
                                    selectedtenant.lastname }}</h4>
                                <div class="d-flex gap-2">
                                    <statusMap :status="selectedtenant.status" />
                                    <span class="badge bg-light text-muted border">{{ selectedtenant.gender }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="row g-4 mb-4">
                            <div class="col-md-6">
                                <div class="p-3 bg-light rounded-4 border-start border-info border-4">
                                    <p class="mb-1 small text-muted text-uppercase">Contact Information</p>
                                    <div class="mb-2"><strong>Email:</strong> {{ selectedtenant.contactEmail }}</div>
                                    <div><strong>Phone:</strong> {{ selectedtenant.contactNumber }}</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 bg-light rounded-4 border-start border-primary border-4">
                                    <p class="mb-1 small text-muted text-uppercase">Accommodation Details</p>
                                    <div class="mb-2"><strong>Dorm:</strong> {{ selectedtenant.room?.dorm?.dormName }}
                                    </div>
                                    <div><strong>Room:</strong> #{{ selectedtenant.room?.roomNumber }}</div>
                                </div>
                            </div>
                        </div>

                        <div v-if="selectedtenant.status === 'paid' && selectedtenant.payment.length"
                            class="mb-4 text-center">
                            <h6 class="fw-bold mb-3 text-start"><i class="bi bi-receipt me-2"></i>Payment Verification
                            </h6>
                            <div
                                class="card border border-info border-opacity-25 bg-info bg-opacity-10 rounded-4 p-3 d-inline-block">
                                <p class="mb-2"><strong>Method:</strong> {{ selectedtenant.payment[0].paymentType }}</p>
                                <img :src="selectedtenant.payment[0].paymentImage"
                                    class="rounded-3 shadow-sm cursor-pointer img-hover-zoom"
                                    style="max-width: 250px; height: auto; object-fit: cover;"
                                    @click="showFullImage = true" />
                                <p class="small text-info mt-2 mb-0"><i class="bi bi-zoom-in me-1"></i>Click to expand
                                </p>
                            </div>
                        </div>

                        <hr class="my-4 opacity-50">

                        <div class="row align-items-end g-3">
                            <div class="col-md-7">
                                <label class="fw-bold mb-2">Update Application Status</label>
                                <select class="form-select border-info shadow-none py-2" v-model="status">
                                    <option value="" disabled>Select status...</option>
                                    <option value="pending"
                                        v-if="['cancelled', 'rejected'].includes(selectedtenant.status)">Pending
                                        Approval</option>
                                    <option value="confirmed"
                                        v-if="['cancelled', 'rejected', 'pending'].includes(selectedtenant.status)">
                                        Confirm - Wait for Payment</option>
                                    <option value="approved"
                                        v-if="['cancelled', 'rejected', 'paid'].includes(selectedtenant.status)">Approve
                                        - Finalize Booking</option>
                                    <option value="rejected">Reject Application</option>
                                </select>
                            </div>
                            <div class="col-md-5">
                                <BookingStatus :status="selectedtenant.status" role="landlord" />
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer bg-light border-0 px-4 py-3 justify-content-between">
                        <button class="btn btn-outline-info rounded-3" @click="messagePage(selectedtenant.fktenantID)">
                            <i class="bi bi-chat-dots-fill me-2"></i>Message Tenant
                        </button>
                        <button class="btn btn-success px-4 rounded-3 fw-bold"
                            @click="handleBookingAction(selectedtenant.bookingID)">
                            Submit Changes
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div v-if="showFullImage" class="modal fade show d-block" style="background: rgba(0,0,0,0.9);"
            @click.self="showFullImage = false">
            <div class="modal-dialog modal-dialog-centered modal-xl">
                <div class="modal-content bg-transparent border-0 text-end">
                    <button class="btn-close btn-close-white ms-auto mb-2" @click="showFullImage = false"></button>
                    <img :src="selectedtenant.payment[0].paymentImage" class="img-fluid rounded-4 mx-auto"
                        style="max-height: 85vh; object-fit: contain;" />
                </div>
            </div>
        </div>

        <Modalconfirmation ref="modal" />
        <Toastcomponents ref="toast" />
    </div>
</template>

<style scoped>
.hover-lift {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.hover-lift:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1) !important;
}

.transition-all {
    transition: all 0.3s ease;
}

.ls-1 {
    letter-spacing: 1px;
}

.img-hover-zoom {
    transition: transform 0.3s ease;
}

.img-hover-zoom:hover {
    transform: scale(1.02);
}

.pagination .page-link {
    color: #6c757d;
    background-color: white;
}

.pagination .page-item:not(.disabled) .page-link:hover {
    background-color: #f8f9fa;
    color: #4edce2;
}
</style>
<script>
import axios from 'axios';
import Toastcomponents from '@/components/Toastcomponents.vue';
import Loader from '@/components/loader.vue';
import Modalconfirmation from '@/components/modalconfirmation.vue';
import { debounce } from 'lodash';
import NotificationList from '@/components/notifications.vue';
import BookingStatus from '@/components/BookingStatusAlert.vue';
import statusMap from '@/components/statusmap.vue';

import { toHandlers } from 'vue';
export default {
    components: {
        Toastcomponents,
        Loader,
        Modalconfirmation,
        NotificationList,
        BookingStatus,
        statusMap
    },
    data() {
        return {
            landlord_id: null,
            VisibleModalApproval: false,
            tenants: [],
            filterMode: '',
            dorms: [],
            searchTerm: '',
            selectedDormId: '',
            selectedapplicationStatus: '',
            selectedroomNumber: '',
            selectedtenant: [],
            selectedBookingID: '',
            showFullImage: false,
            tenant: {},
            filteredTenants: [],
            currentPage: 1,
            lastPage: 1,
            notifications: [],
            receiverID: '',
            status: '',
            hasSubscribed: false,
        };
    },

    methods: {
        subscribeToNotifications() {
            if (this.hasSubscribed) return; // prevent multiple subscriptions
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
        async searchBooking(page = 1) {
            try {
                this.$refs.loader.loading = true;

                const response = await axios.get('/search-booking', {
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
                    this.tenants = response.data.booking.data;
                    this.lastPage = response.data.booking.last_page;
                } else {
                    this.$refs.toast.showToast(response.data.message, 'danger');
                }
            } catch (error) {
                console.error('Error searching bookings:', error);
                this.$refs.toast.showToast('Search failed.', 'danger');
            }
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
                this.bookingList();
                this.$refs.loader.loading = false;
                return;
            }

            axios.get(`/api/dorms/${this.selectedDormId}/tenants`, {
                params: { page }
            })
                .then(response => {
                    this.searchTerm = '';
                    this.selectedapplicationStatus = '';
                    this.selectedroomNumber = '';
                    this.tenants = response.data.data;
                    this.lastPage = response.data.last_page;
                })
                .catch(error => {
                    this.$refs.loader.loading = false;
                    console.error('Error fetching dorm tenants:', error);

                }).finally(() => {
                    this.$refs.loader.loading = false;
                });
        },

        filterApplicationStatus(page = 1) {
            this.$refs.loader.loading = true;

            if (this.selectedapplicationStatus === 'all') {
                this.bookingList();
                this.$refs.loader.loading = false;
                return;
            }

            axios.get('/api/applications/booking', {
                params: {
                    selectedapplicationStatus: this.selectedapplicationStatus,
                    page: page
                }
            })
                .then(response => {
                    this.$refs.loader.loading = false;
                    this.searchTerm = '';
                    this.selectedDormId = '';
                    this.selectedroomNumber = '';
                    this.tenants = response.data.data;
                    this.lastPage = response.data.last_page;

                })
                .catch(error => {
                    this.$refs.loader.loading = false;
                    console.error("Error filtering applications:", error);
                });
        },


        filterroomNumber(page = 1) {
            this.$refs.loader.loading = true;

            if (this.selectedroomNumber === 'all') {
                this.bookingList();
                this.$refs.loader.loading = false;
                return;
            }

            axios.get(`/api/roomnumber/booking`, {
                params: {
                    roomsNumber: this.selectedroomNumber,
                    page: page,
                }
            })
                .then(response => {
                    this.$refs.loader.loading = false;
                    this.searchTerm = '';
                    this.selectedDormId = '';
                    this.selectedapplicationStatus = '';
                    if (response.data.data) {
                        this.tenants = response.data.data;
                        this.lastPage = response.data.last_page;
                    } else {
                        this.tenants = response.data;
                    }

                })
                .catch(error => {
                    this.$refs.loader.loading = false;
                    console.error("Error fetching room data:", error);
                });
        },

        async bookingList(page = 1) {
            try {
                this.$refs.loader.loading = true;

                const response = await axios.get(`/booking-list?page=${this.currentPage}`);

                if (response.data.status === 'success') {
                    this.tenants = response.data.booking.data;
                    this.lastPage = response.data.booking.last_page;

                } else {
                    this.$refs.toast.showToast(response.data.message, 'danger');
                }
            } catch (error) {
                console.error('Error fetching bookings:', error);
                this.$refs.toast.showToast("Failed to fetch bookings", 'danger');
            }
            finally {
                this.$refs.loader.loading = false;

            }
        },
        async openTenant(booking_id) {
            this.selectedBookingID = booking_id;
            this.$refs.loader.loading = true;

            try {
                const response = await axios.get(`/booking-tenant-view/${this.selectedBookingID}`);
                this.selectedtenant = response.data.tenant;
                this.VisibleModalApproval = true;
                this.$refs.loader.loading = false;
            }
            catch (error) {
                console.error('Error fetching tenant data:', error);
            }
            finally {
                this.$refs.loader.loading = false;

            }
        },
        async handleBookingAction(booking_id) {
            try {
                const confirmed = await this.$refs.modal.show({
                    title: 'Update Booking',
                    message: `The tenant's status will be updated to '${this.status}' for this booking. Are you sure?`,
                    functionName: 'Update Booking',
                });

                if (!confirmed) {
                    return;
                }


                this.$refs.loader.loading = true;
                const formdata = new FormData();
                formdata.append('bookingID', booking_id);
                formdata.append('landlordID', this.landlord_id);
                formdata.append('status', this.status);
                
                const response = await axios.post('/handle-tenant-booking', formdata);
                if (response.data.status === 'success') {
                    this.$refs.toast.showToast(response.data.message, 'success');
                    this.selectedtenant = response.data.tenant;
                    this.errors = {};
                    this.VisibleModalApproval = false;
                    this.$refs.loader.loading = false;
                    this.bookingList();
                    return;
                }

            } catch (error) {
                this.$refs.loader.loading = false;

                if (error.response && error.response.status === 403) {

                    this.$refs.toast.showToast(error.response.data.message, 'danger'); // ✅ Show danger toast
                } else {
                    console.error('Error approving tenant:', error);
                    this.$refs.toast.showToast('Something went wrong while approving the tenant.', 'danger');
                }
            } finally {
                this.$refs.loader.loading = false;
                this.VisibleModalApproval = false;

            }
        },

        async deleteBooking(booking_id) {
            try {
                // Confirm user action
                const confirmed = await this.$refs.modal.show({
                    title: 'Delete Booking',
                    message: `Confirm delete to this Book’s information?`,
                    functionName: 'Delete Booking',
                });

                if (!confirmed) {
                    return;
                }

                // Show loader
                this.$refs.loader.loading = true;

                const response = await axios.delete(`/delete-booking/${booking_id}`);

                // ✅ Show success toast
                this.$refs.toast.showToast(response.data.message, 'success');

                // Optional: Refresh list or remove from UI
                this.bookingList();

            } catch (error) {
                const errorMsg = error.response?.data?.message || 'An error occurred while deleting.';
                this.$refs.toast.showToast(errorMsg, 'danger');
                console.error('Delete error:', error);
            } finally {
                this.$refs.loader.loading = false;
            }
        },

        handlePagination(page) {

            if (page < 1 || page > this.lastPage) return;
            this.currentPage = page;


            // 👇 Priority check (only one filter is expected at a time)
            if (this.selectedapplicationStatus && this.selectedapplicationStatus !== 'all') {
                this.filterApplicationStatus(page);
            } else if (this.selectedDormId && this.selectedDormId !== 'all') {
                this.filterDorms(page);
            } else if (this.selectedroomNumber && this.selectedroomNumber !== 'all') {
                this.filterroomNumber(page);
            } else if (this.searchTerm && this.searchTerm.trim() !== '') {
                this.searchBooking(page);
            } else {
                this.bookingList(page); // Default
            }
        },
        messagePage(fktenantID) {
            const url = `/api/select/landlord/conversations/${this.landlord_id}?tenant_id=${fktenantID}`;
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
        const el = document.getElementById('BookingManagement');
        if (el) {
            this.landlord_id = el.getAttribute('landlord-id');
        }
        this.subscribeToNotifications();
        this.bookingList();
        this.displaydorms();

    },
    computed:
    {
        uniqueRooms() {
            const seen = new Set();
            return this.tenants.filter(tenant => {
                if (seen.has(tenant.fkroomID)) return false;
                seen.add(tenant.fkroomID);
                return true;
            });
        }
    },

    watch: {
        searchTerm: {
            handler: debounce(function (newVal) {
                if (newVal.trim() !== '') {
                    this.searchBooking();
                } else {
                    this.bookingList();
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
        }
    }



};
</script>
