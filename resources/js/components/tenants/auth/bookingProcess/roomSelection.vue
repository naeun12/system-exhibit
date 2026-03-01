<template>
    <Loader ref="loader" />
    <Toastcomponents ref="toast" />
    <Modalconfirmation ref="modal" />
    <NotificationList ref="toastRef" />

    <div class="container-fluid py-4 px-3 bg-light-subtle">
        <div class="d-flex flex-column flex-sm-row justify-content-center gap-3 my-4">
            <button :class="['btn px-4 py-2 rounded-pill transition-all shadow-sm', isAvailable, 'fw-bold']"
                @click="ClickavailableRooms()">
                <i class="bi bi-check-circle-fill me-2"></i>Available Rooms
            </button>

            <button :class="['btn px-4 py-2 rounded-pill transition-all shadow-sm', isOccupied, 'fw-bold']"
                @click="ClickoccupiedRooms()">
                <i class="bi bi-person-fill-lock me-2"></i>Occupied Rooms
            </button>
        </div>

        <div class="row g-3 justify-content-center mb-5">
            <div class="col-12 col-sm-auto">
                <div class="input-group shadow-sm rounded">
                    <span class="input-group-text bg-white border-info-subtle text-info"><i
                            class="bi bi-tag"></i></span>
                    <select class="form-select border-info-subtle border-start-0" v-model="selectPriceRange"
                        @change="filterByPriceRange($event)">
                        <option value="" disabled>Select Price Range</option>
                        <option value="all">All Price</option>
                        <option value="0-100">₱0 - ₱100</option>
                        <option value="101-300">₱101 - ₱300</option>
                        <option value="301-99999">₱300+</option>
                    </select>
                </div>
            </div>
            <div class="col-12 col-sm-auto">
                <div class="input-group shadow-sm rounded">
                    <span class="input-group-text bg-white border-info-subtle text-info"><i
                            class="bi bi-gender-ambiguous"></i></span>
                    <select class="form-select border-info-subtle border-start-0" v-model="selectedGender"
                        @change="filterByGender($event)">
                        <option value="" disabled>Select Gender Preferences</option>
                        <option value="all">All Gender</option>
                        <option value="Male Only">Male Only</option>
                        <option value="Female Only">Female Only</option>
                    </select>
                </div>
            </div>
        </div>

        <div v-if="!rooms.length" class="text-center p-5 bg-white border rounded-4 shadow-sm my-5">
            <div class="display-1 text-body-tertiary mb-3"><i class="bi bi-door-closed"></i></div>
            <h4 class="fw-bold">No Rooms Found</h4>
            <p class="text-muted mx-auto" style="max-width: 400px;">We couldn't find any rooms matching your current
                filters. Try adjusting your preferences.</p>
        </div>

        <div class="row row-cols-1 g-4">
            <div class="col" v-for="(room, index) in visibleRooms" :key="room.room_id">
                <div class="card h-100 border-0 shadow-sm hover-lift rounded-4 overflow-hidden bg-white p-0">
                    <div class="row g-0">
                        <div class="col-md-4 position-relative">
                            <img :src="room.roomImages" :alt="`Image of ${room.dorm?.dorm_name || 'Dorm'}`"
                                class="img-fluid h-100 w-100" style="object-fit: cover; min-height: 220px;" />
                            <div class="position-absolute top-0 start-0 m-3">
                                <span class="badge bg-dark bg-opacity-75 backdrop-blur px-3 py-2 rounded-pill">
                                    {{ room.listingType || 'Dorm' }}
                                </span>
                            </div>
                        </div>

                        <div class="col-md-8 p-4 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <h5 class="card-title fw-bold mb-0 text-dark">
                                    <i class="bi bi-house-door-fill text-primary me-2"></i>
                                    Room #{{ room.roomNumber || 'N/A' }}
                                </h5>
                                <div class="text-success fw-bold fs-4">
                                    ₱{{ Number(room.price).toLocaleString() }} <small
                                        class="fs-6 text-muted fw-normal">/ mo</small>
                                </div>
                            </div>

                            <div class="d-flex flex-wrap gap-2 mb-4">
                                <span class="badge border text-secondary bg-light px-2 py-1">
                                    <i class="bi bi-aspect-ratio me-1"></i>{{ room.areaSqm || '0' }} sqm
                                </span>
                                <span class="badge border text-secondary bg-light px-2 py-1">
                                    <i class="bi bi-people me-1"></i>{{ room.genderPreference }}
                                </span>
                                <span class="badge border text-secondary bg-light px-2 py-1">
                                    <i class="bi bi-lamp me-1"></i>{{ room.furnishing_status }}
                                </span>
                            </div>

                            <div
                                class="mt-auto d-flex flex-column flex-sm-row justify-content-between align-items-center border-top pt-3 gap-3">
                                <a @click="openRoomDetails(room.roomID)"
                                    class="btn btn-link text-primary text-decoration-none fw-bold p-0">
                                    <i class="bi bi-info-circle me-1"></i> View Full Details
                                </a>

                                <div class="d-flex gap-2 w-100 w-sm-auto">
                                    <button v-if="chooseStatus === 'Occupied'"
                                        class="btn btn-outline-info flex-grow-1 px-4"
                                        @click="openReservationModal(room)">
                                        <i class="bi bi-calendar-plus me-1"></i> Reserve
                                    </button>
                                    <button v-if="chooseStatus === 'Available'"
                                        class="btn btn-primary flex-grow-1 px-4 shadow-sm" @click="bookRoom(room)">
                                        <i class="bi bi-lightning-charge-fill me-1"></i> Book Now
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center my-5" v-if="rooms.length > 3">
            <button class="btn btn-outline-secondary rounded-pill px-5 fw-bold" @click.prevent="toggleShowMore">
                {{ showAll ? 'Show Less' : 'Explore More Rooms' }}
                <i :class="['bi ms-2', showAll ? 'bi-chevron-up' : 'bi-chevron-down']"></i>
            </button>
        </div>

        <div v-if="openRoomDetailsModal" class="modal fade show d-block" tabindex="-1"
            style="background: rgba(0,0,0,0.6); backdrop-filter: blur(4px);">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="modal-header border-0 bg-info text-white py-3">
                        <h5 class="modal-title fw-bold ms-2">Room Specification</h5>
                        <button type="button" class="btn-close btn-close-white" @click="CloseRoomDetails()"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="rounded-4 overflow-hidden mb-4 shadow-sm border">
                            <img :src="roomsDetail?.roomImages" class="img-fluid w-100"
                                style="max-height: 350px; object-fit: cover;" />
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6" v-for="info in [
                                { label: 'Room Number', value: roomsDetail?.roomNumber, icon: 'bi-hash' },
                                { label: 'Room Type', value: roomsDetail?.roomType, icon: 'bi-door-open' },
                                { label: 'Monthly Rate', value: '₱' + Number(roomsDetail?.price).toLocaleString(), icon: 'bi-cash-stack' }
                            ]">
                                <div class="p-3 rounded-3 bg-light border-start border-primary border-4 shadow-sm">
                                    <small class="text-muted d-block mb-1 fw-bold">{{ info.label }}</small>
                                    <span class="h6 mb-0 fw-bold">{{ info.value || 'N/A' }}</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 rounded-3 bg-light border-start border-info border-4 shadow-sm h-100">
                                    <small class="text-muted d-block mb-1 fw-bold">Current Status</small>
                                    <span
                                        :class="['badge rounded-pill', roomsDetail?.availability === 'Available' ? 'bg-success' : 'bg-danger']">
                                        {{ roomsDetail?.availability }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pb-4 justify-content-center">
                        <button type="button" class="btn btn-secondary px-5 rounded-pill shadow-sm"
                            @click="CloseRoomDetails()">Close Window</button>
                    </div>
                </div>
            </div>
        </div>

        <div v-if="reservationDetailsModal" class="modal fade show d-block" tabindex="-1"
            style="background: rgba(0,0,0,0.6);">
            <div class="modal-dialog modal-md modal-dialog-centered">
                <div class="modal-content border-0 rounded-4 shadow-lg">
                    <div class="modal-header border-0 pt-4 px-4">
                        <h5 class="fw-bold">Confirm Reservation</h5>
                        <button type="button" class="btn-close" @click="reservationDetailsModal = false"></button>
                    </div>
                    <div class="modal-body px-4">
                        <div
                            class="d-flex align-items-center p-3 bg-info bg-opacity-10 rounded-3 mb-3 border border-info border-opacity-25">
                            <i class="bi bi-person-check-fill fs-3 text-info me-3"></i>
                            <div>
                                <div class="fw-bold">{{ firstname }} {{ lastname }}</div>
                                <small class="text-muted">{{ email }}</small>
                            </div>
                        </div>
                        <p class="text-muted small">By proceeding, you are requesting to reserve this room. A manager
                            will review your profile shortly.</p>
                    </div>
                    <div class="modal-footer border-0 pb-4 px-4 gap-2">
                        <button type="button" class="btn btn-light flex-grow-1"
                            @click="reservationDetailsModal = false">Cancel</button>
                        <button type="button" class="btn btn-primary flex-grow-1 shadow-sm" @click="reserveRoom()">
                            <i class="bi bi-check-circle me-1"></i> Submit Request
                        </button>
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

.hover-lift:hover {
    transform: translateY(-5px);
    box-shadow: 0 1rem 3rem rgba(0, 0, 0, .1) !important;
}

.backdrop-blur {
    backdrop-filter: blur(8px);
}

.button-costumize {
    /* keeping your original class name if used elsewhere */
    background: #4edce2;
    border: none;
    padding: 10px 20px;
    border-radius: 50px;
    color: white;
    font-weight: bold;
    transition: 0.3s;
}

.button-costumize:hover {
    background: #3bbcc1;
}
</style>
<script>
import axios from 'axios'
import Toastcomponents from '@/components/Toastcomponents.vue';
import Loader from '@/components/loader.vue';
import Modalconfirmation from '@/components/modalconfirmation.vue';
import NotificationList from '@/components/notifications.vue';

import { toHandlers } from 'vue';
import { parse } from 'vue/compiler-sfc';
export default {
    components: {
        Toastcomponents,
        Loader,
        Modalconfirmation,
        NotificationList,
    },
    data() {
        return {
            isAvailable: 'btn-outline-primary',
            chooseStatus: '',
            isOccupied: 'btn-outline-danger',
            selectPriceRange: '',
            selectedGender: '',
            isGender: '',
            dormitory_id: '',
            rooms: [],
            showAll: false,
            roomsToShow: 3,
            room_id: '',
            tenant_id: '',
            openRoomDetailsModal: false,
            reservationDetailsModal: false,
            roomsDetail: '',
            selectedRoomId: '',
            firstname: '',
            lastname: '',
            email: '',
            contactInfo: '',
            age: '',
            sex: '',
            roomNu: '',
            roomType: '',
            price: '',
            idPicturePreview: '',
            imageUrl: null,
            selectedRoomId: '',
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
        getInformationData() {
            const data = {
                firstname: this.firstname,
                lastname: this.lastname,
                email: this.email,
                contactInfo: this.contactInfo,
                age: this.age,
                sex: this.sex,
                idPicturePreview: this.idPicturePreview,
                imageUrl: this.imageUrl,
                selectedRoomId: this.selectedRoomId,
            };
            localStorage.setItem('tenantInfo', JSON.stringify(data));

        },
        async availableRooms() {
            try {
                this.$refs.loader.loading = true;
                this.selectPriceRange = '';
                const response = await axios.get(`/available-room/${this.dormitory_id}`);
                this.rooms = response.data.rooms;
                this.isAvailable = 'btn-primary';
                this.isOccupied = 'btn-outline-danger';
                this.chooseStatus = 'Available';
                this.selectedGender = '';

            }
            catch (error) {

            }
            finally {
                this.$refs.loader.loading = false;

            }
        },
        async ClickavailableRooms() {
            this.availableRooms();
        },

        async ClickoccupiedRooms() {
            try {
                this.$refs.loader.loading = true;

                this.selectPriceRange = '';
                const response = await axios.get(`/occupied-room/${this.dormitory_id}`);
                this.rooms = response.data.rooms;
                this.isAvailable = 'btn-outline-primary';
                this.isOccupied = 'btn-danger';
                this.chooseStatus = 'Occupied';
            }
            catch (error) {
                this.$refs.loader.loading = false;

            }
            finally {
                this.$refs.loader.loading = false;

            }
        },
        async filterByPriceRange(event) {
            this.$refs.loader.loading = true;

            const range = event.target.value;
            if (range === 'all') {
                if (this.chooseStatus === 'Available') {
                    this.availableRooms();

                }
                else if (this.chooseStatus === 'Occupied') {
                    this.ClickoccupiedRooms();

                }
                return;
            }

            const [min, max] = range.split('-');

            try {
                const response = await axios.get(`/filter-price-range/${this.dormitory_id}?min=${min}&max=${max}&chooseStatus=${this.chooseStatus}`);
                this.rooms = response.data.rooms;
                this.selectedGender = '';

            } catch (error) {
                console.error('Error fetching price-filtered rooms', error);
            }
            finally {
                this.$refs.loader.loading = false;

            }
        },
        async filterByGender(event) {
            this.$refs.loader.loading = true;

            const gender = event.target.value;

            // If "Any Gender" is selected, reload all rooms by availability
            if (gender === 'all') {
                if (this.chooseStatus === 'Available') {
                    await this.availableRooms();
                } else if (this.chooseStatus === 'Occupied') {
                    await this.ClickoccupiedRooms();
                }
                return;
            }

            // Else fetch rooms filtered by gender and status
            try {
                const response = await axios.get(
                    `/filter-gender/${this.dormitory_id}?gender=${gender}&chooseStatus=${this.chooseStatus}`
                );
                this.rooms = response.data.rooms;
                this.selectPriceRange = '';

            } catch (error) {
                console.error('Error filtering by gender:', error);
            }
            finally {
                this.$refs.loader.loading = false;

            }
        },

        async openRoomDetails(roomId) {
            this.selectedRoomId = roomId;
            try {
                const response = await axios.get(`/view-room-details/${this.selectedRoomId}`);
                if (response.data.status === 'success') {
                    this.roomsDetail = response.data.room;
                    this.openRoomDetailsModal = true;
                    console.log(this.roomsDetail);

                }
            }
            catch (error) {

            }
        },
        openReservationModal(room) {
            this.room_id = room.roomID;
            this.roomNu = room.roomNumber;
            this.roomsex = room.genderPreference;
            this.dormsec = room.dorm?.occupancyType;
            this.reservationDetailsModal = true;
        },
        async reserveRoom() {
            try {

                const tenantSex = this.sex.toLowerCase(); // "male" / "female"

                // Normalize room preference
                let roomPref = this.roomsex?.toLowerCase();
                if (roomPref === "male only") roomPref = "male";
                if (roomPref === "female only") roomPref = "female";
                if (roomPref === "any gender") roomPref = "any";

                // Normalize occupancy type
                let occupancyType = this.dormsec?.toLowerCase();
                if (occupancyType === "male only") occupancyType = "male";
                if (occupancyType === "female only") occupancyType = "female";
                if (occupancyType === "any gender") occupancyType = "any";

                // ✅ Gender restriction check
                const genderAllowed =
                    roomPref === "any" || tenantSex === roomPref;

                // ✅ Occupancy restriction check
                const occupancyAllowed =
                    !occupancyType || occupancyType === "any" || tenantSex === occupancyType;

                if (!genderAllowed || !occupancyAllowed) {
                    this.$refs.toast.showToast('You are not eligible to reserve this room.', 'warning');
                    this.reservationDetails = false;
                    return;
                }

                // Confirm reservation
                const confirmed = await this.$refs.modal.show({
                    title: `Are you sure you want to reserve Room #${this.roomNu || this.room_id}?`,
                    message: `This will reserve Room #${this.roomNu || this.room_id} for you.`,
                    functionName: 'Confirm Reservation'
                });

                if (!confirmed) return;

                this.$refs.loader.loading = true;

                const formdata = new FormData();
                formdata.append('dormitory_id', this.dormitory_id);
                formdata.append('room_id', this.room_id);
                formdata.append('tenant_id', this.tenant_id);
                formdata.append('firstname', this.firstname);
                formdata.append('lastname', this.lastname);
                formdata.append('contact_number', this.contactInfo);
                formdata.append('email', this.email);
                formdata.append('age', this.age);
                formdata.append('gender', this.sex);
                formdata.append('studentpicture_id', this.imageUrl);
                const response = await axios.post('/reserved-room', formdata);

                if (response.data.status === 'success') {
                    this.$refs.toast.showToast(response.data.message, 'success');
                    this.reservationDetailsModal = false;
                    window.location.href = `/view/reservation/${this.tenant_id}`;

                } else if (response.data.status === 'error') {
                    this.$refs.toast.showToast(response.data.message, 'danger');
                    this.reservationDetailsModal = false;
                }

            } catch (error) {
                console.error('Reservation error:', error);

                this.$refs.toast.showToast(
                    error.response?.data?.message || 'Reservation failed. Please try again later.',
                    'error'
                );
            } finally {
                this.$refs.loader.loading = false;
                this.openRoomDetailsModal = false;

            }
        },


        CloseRoomDetails() {
            this.selectedRoomId = '';
            this.openRoomDetailsModal = false;

        },
        async bookRoom(room) {

            const tenantSex = this.sex.toLowerCase(); // "male" / "female"
            // Convert room values to simpler form
            let roomPref = room.genderPreference?.toLowerCase(); // "male only", "female only", "any gender"
            if (roomPref === "male only") roomPref = "male";
            if (roomPref === "female only") roomPref = "female";
            if (roomPref === "any gender") roomPref = "any";

            let occupancyType = room.dorm?.occupancyType?.toLowerCase();
            if (occupancyType === "male only") occupancyType = "male";
            if (occupancyType === "female only") occupancyType = "female";
            if (occupancyType === "any gender") occupancyType = "any";

            // ✅ Gender eligibility
            const genderAllowed =
                roomPref === "any" || tenantSex === roomPref;

            // ✅ Occupancy eligibility
            const occupancyAllowed =
                !occupancyType || occupancyType === "any" || tenantSex === occupancyType;

            if (genderAllowed && occupancyAllowed) {
                const confirmed = await this.$refs.modal.show({
                    title: `Are you sure you want to choose Room #${room.roomNumber || room.roomID}?`,
                    message: `This will book Room #${room.roomNumber || room.roomID} for you.`,
                    functionName: 'Confirm Room Selection'
                });

                if (!confirmed) return;

                this.room_id = room.roomID;
                this.getInformationData();
                window.location.href = `/booking-process/${this.room_id}/${this.tenant_id}`;
            } else {
                this.$refs.toast.showToast('You are not eligible to book this room.', 'warning');
            }
        },
        toggleShowMore() {
            this.showAll = !this.showAll;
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
        const element = document.getElementById('roomSelection');
        this.dormitory_id = element.dataset.dormId;
        this.tenant_id = element.dataset.tenantId;
        this.availableRooms();
        this.subscribeToNotifications();

    },
    computed: {
        visibleRooms() {
            return this.showAll ? this.rooms : this.rooms.slice(0, this.roomsToShow);
        },
    }
}
</script>