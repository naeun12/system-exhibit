<template>
    <div class="main-content w-100 bg-light-subtle">
        <div class="dashboard-content px-2 px-md-4 py-4">
            <NotificationList ref="toastRef" />
            <Loader ref="loader" />

            <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
                <div class="card-body p-4 bg-white">
                    <div class="row align-items-center">
                        <div class="col-12 col-lg-6 mb-3 mb-lg-0">
                            <h3 class="fw-bold text-dark d-flex align-items-center gap-2 mb-1">
                                <i class="bi bi-person-circle text-primary"></i>
                                {{ landlord.firstname }} {{ landlord.lastname }}
                            </h3>
                            <p class="text-muted small mb-0">Manage your dormitories and track occupancy performance.
                            </p>
                        </div>

                        <div class="col-12 col-lg-6">
                            <div class="d-flex flex-wrap gap-2 justify-content-lg-end align-items-center">
                                <div class="input-group input-group-sm w-auto shadow-sm">
                                    <span class="input-group-text bg-white border-end-0 text-muted"><i
                                            class="bi bi-calendar3"></i></span>
                                    <input type="date" class="form-control border-start-0 ps-0 fw-medium"
                                        v-model="newDate" :max="today" style="width: 140px;">
                                </div>

                                <div class="dropdown">
                                    <button class="btn btn-sm btn-white border shadow-sm dropdown-toggle fw-semibold"
                                        type="button" id="reportDropdown" data-bs-toggle="dropdown"
                                        aria-expanded="false">
                                        <i class="bi bi-building me-1"></i> {{ selectedDorm ? selectedDorm.dormName :
                                        'Choose Dorm' }}
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow border-0"
                                        aria-labelledby="reportDropdown">
                                        <li v-for="dorm in dorms" :key="dorm.dormID">
                                            <a class="dropdown-item small py-2" href="#"
                                                @click.prevent="selectDorm(dorm)">
                                                {{ dorm.dormName }}
                                            </a>
                                        </li>
                                    </ul>
                                </div>

                                <a :href="`/generate-full-report/${landlord_id}?date=${newDate}`" target="_blank"
                                    class="btn btn-sm btn-success shadow-sm d-flex align-items-center gap-2"
                                    :class="{ 'disabled': !newDate }">
                                    <i class="bi bi-file-earmark-arrow-down-fill"></i>
                                    <span>Full Report</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-12 col-md-6">
                    <a :href="`/all-tenants-index/${landlord_id}`" class="text-decoration-none">
                        <div
                            class="stat-card p-4 shadow-sm bg-white rounded-4 border-0 h-100 position-relative overflow-hidden">
                            <div class="d-flex align-items-center justify-content-between position-relative z-1">
                                <div>
                                    <h6 class="text-muted fw-bold text-uppercase small mb-2">Total Tenants</h6>
                                    <h2 class="display-5 fw-bold text-primary mb-0">{{ totalTenants }}</h2>
                                </div>
                                <div class="icon-circle bg-primary-subtle text-primary">
                                    <i class="bi bi-people-fill"></i>
                                </div>
                            </div>
                            <div class="card-bg-decoration"></div>
                        </div>
                    </a>
                </div>

                <div class="col-12 col-md-6">
                    <a :href="`/landlordRoomManagement/${landlord_id}`" class="text-decoration-none">
                        <div
                            class="stat-card p-4 shadow-sm bg-white rounded-4 border-0 h-100 position-relative overflow-hidden">
                            <div class="d-flex align-items-center justify-content-between position-relative z-1">
                                <div>
                                    <h6 class="text-muted fw-bold text-uppercase small mb-2">Vacant Beds</h6>
                                    <h2 class="display-5 fw-bold text-success mb-0">{{ availableBeds }}</h2>
                                </div>
                                <div class="icon-circle bg-success-subtle text-success">
                                    <i class="bi bi-door-open-fill"></i>
                                </div>
                            </div>
                            <div class="card-bg-decoration"></div>
                        </div>
                    </a>
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-12 col-xl-7">
                    <div class="chart-card p-4 bg-white rounded-4 shadow-sm border-0 h-100">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h6 class="fw-bold mb-0 text-dark">📈 Highest Rooms Profits</h6>
                            <i class="bi bi-three-dots text-muted"></i>
                        </div>
                        <LineChart v-if="chartData" :chart-data="chartData" :chart-options="chartOptions"
                            style="max-height: 300px;" />
                    </div>
                </div>

                <div class="col-12 col-xl-5">
                    <div class="chart-card p-4 bg-white rounded-4 shadow-sm border-0 h-100">
                        <h6 class="fw-bold mb-4 text-dark"><i
                                class="bi bi-person-lines-fill me-2 text-primary"></i>Occupants by Gender</h6>
                        <DoughnutChart v-if="bookingChartData" :chart-data="bookingChartData"
                            :chart-options="bookingChartOptions" />

                        <div class="mt-4 pt-2 border-top" v-if="bookingChartData?.labels?.length">
                            <div class="row g-2">
                                <div class="col-6" v-for="(label, index) in bookingChartData.labels" :key="index">
                                    <div
                                        class="p-2 border rounded-3 bg-light-subtle d-flex align-items-center justify-content-between">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="dot"
                                                :style="{ backgroundColor: bookingChartData.datasets[0].backgroundColor[index] }"></span>
                                            <span class="extra-small fw-semibold">{{ label }}</span>
                                        </div>
                                        <span class="extra-small fw-bold">
                                            {{ calculatePercentage(bookingChartData.datasets[0].data[index],
                                            bookingChartData.datasets[0].data) }}%
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-12 col-lg-6">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div
                            class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                            <h6 class="fw-bold mb-0 text-dark"><i
                                    class="bi bi-calendar-check-fill text-info me-2"></i>Recent Bookings</h6>
                            <a :href="`/booking-index/${landlord_id}`" class="text-decoration-none small fw-bold">View
                                All</a>
                        </div>
                        <div class="table-responsive px-3 pb-3">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr class="extra-small text-uppercase text-muted">
                                        <th>Name</th>
                                        <th>Move-In</th>
                                        <th class="text-end">Room</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="booking in bookings.slice(0, 3)" :key="booking.bookingID">
                                        <td>
                                            <div class="fw-bold text-dark">{{ booking.firstname }} {{ booking.lastname
                                                }}</div>
                                        </td>
                                        <td class="text-muted small">{{ booking.moveInDate }}</td>
                                        <td class="text-end">
                                            <span
                                                class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1">
                                                Room {{ booking.room?.roomNumber ?? 'N/A' }}
                                            </span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-6">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div
                            class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                            <h6 class="fw-bold mb-0 text-dark"><i
                                    class="bi bi-person-plus-fill text-warning me-2"></i>Recent Reservations</h6>
                            <a :href="`/reservation-index/${landlord_id}`"
                                class="text-decoration-none small fw-bold">View All</a>
                        </div>
                        <div class="table-responsive px-3 pb-3">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr class="extra-small text-uppercase text-muted">
                                        <th>Name</th>
                                        <th class="text-end">Room</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="tenant in reservations.slice(0, 3)" :key="tenant.reservationID">
                                        <td>
                                            <div class="fw-bold text-dark">{{ tenant.firstname }} {{ tenant.lastname }}
                                            </div>
                                        </td>
                                        <td class="text-end">
                                            <span
                                                class="badge bg-info-subtle text-info border border-info-subtle px-2 py-1">
                                                Room {{ tenant.room?.roomNumber ?? 'N/A' }}
                                            </span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import axios from 'axios';
import LineChart from './chart/LineChart.vue';
import DoughnutChart from './chart/DoughnuChart.vue';
import Loader from '@/components/loader.vue';
import NotificationList from '@/components/notifications.vue';
import { Title } from 'chart.js';
import { get } from 'lodash';



export default
    {
        components: {
            LineChart,
            DoughnutChart,
            Loader,
            NotificationList

        },
        data() {
            return {
                receiverID: '',
                hasSubscribed: false,
                landlord_id: '',
                landlord: [],
                reservations: [],
                notifications: [],
                rooms: [],
                dorms: [],
                selectedDorm: null,
                bookings: [],
                newDate: '',
                today: '',
                totalTenants: 0,
                availableBeds: 0,
                totalRoomProfit: 0,
                chartData: null,
                chartOptions: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                },
                bookingChartData: null,
                bookingChartOptions: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            }
        },

        mounted() {
            const element = document.getElementById('dashboard');
            this.landlord_id = element.dataset.landlordId;
            this.receiverID = this.landlord_id;  // set receiverID here, early
            this.subscribeToNotifications();
            this.today = this.getTodayDate();
            this.newDate = this.today; // default value to today
            this.getLandlord();

        },
        methods:
        {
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
            async getLandlord() {
                try {
                    this.$refs.loader.loading = true;

                    const response = await axios.get(`/get/landlord/${this.landlord_id}`);

                    this.landlord = response.data.landlord;
                    await Promise.all([
                        this.getTotalTenants(),
                        this.getAvailableBeds(),
                        this.getReservationList(),
                        this.getBookingList(),
                        this.getRoomProfits(),
                        this.getGenderDistribution(),
                        this.getDormID()
                    ]);

                }
                catch (error) {
                    console.log(error);
                }
                finally {
                    this.$refs.loader.loading = false;

                }

            },
            selectDorm(dorm) {
                this.selectedDorm = dorm;
                // Call your function to fetch room profits for this dorm
                this.getRoomProfits(dorm.dormID);
                this.getGenderDistribution(dorm.dormID);
                this.getTotalTenants(dorm.dormID);
                this.getAvailableBeds(dorm.dormID);
                this.getReservationList(dorm.dormID);
                this.getBookingList(dorm.dormID);
            },
            async getTotalTenants(dorm_id = null) {
                try {
                    // Build params object
                    const params = { date: this.newDate };
                    if (dorm_id) {
                        params.dorm_id = dorm_id;
                    }

                    const response = await axios.get(`/get/total-tenants/${this.landlord_id}`, { params });
                    this.totalTenants = response.data.total_tenants;
                } catch (error) {
                    console.error('Failed to fetch total tenants:', error);
                    this.totalTenants = 0;
                }
            },

            async getAvailableBeds(dorm_id = null) {
                try {
                    // Build params object
                    const params = { date: this.newDate };
                    if (dorm_id) {
                        params.dorm_id = dorm_id;
                    }

                    const response = await axios.get(`/get/available-beds/${this.landlord_id}`, { params });
                    this.availableBeds = response.data.available_beds;
                } catch (error) {
                    console.error('Failed to fetch available beds:', error);
                }
            },
            async getReservationList(dorm_id = null) {
                try {
                    const response = await axios.get(`/get/reservation-list/${this.landlord_id}`, {
                        params: { date: this.newDate, dorm_id }
                    });
                    this.reservations = response.data.reservations;
                } catch (error) {
                    console.error('Failed to fetch tenant list:', error);
                }
            },
            async getBookingList(dorm_id = null) {
                try {
                    const response = await axios.get(`/get/booking-list/${this.landlord_id}`, {
                        params: { date: this.newDate, dorm_id }
                    });
                    this.bookings = response.data.bookings;
                } catch (error) {
                    console.error('Failed to fetch booking list:', error);
                }
            },
            async getDormID() {
                try {
                    const response = await axios.get(`/get/dorm-id/${this.landlord_id}`);
                    this.dorms = response.data.dorms;
                } catch (error) {
                    console.error('Failed to fetch dorm IDs:', error);
                }
            },

            async getRoomProfits(dorm_id = null) {
                try {
                    const params = { date: this.newDate };
                    if (dorm_id) params.dorm_id = dorm_id;

                    const response = await axios.get(`/get/room-profits/${this.landlord_id}`, { params });
                    const rooms = response.data.data;

                    this.chartData = {
                        labels: rooms.map(r => r.roomNumber), // ← roomNumber, dili roomName
                        datasets: [
                            {
                                label: 'Room Profits',
                                data: rooms.map(r => r.profit), // ← profit field
                                borderColor: '#2196f3',
                                tension: 0.4,
                                fill: false
                            }
                        ]
                    };

                    this.totalRoomProfit = response.data.total_profit;
                } catch (error) {
                    console.error('Error fetching room profits:', error);
                }
            },
            async getGenderDistribution(dorm_id = null) {
                try {
                    this.$refs.loader.loading = true;

                    const response = await axios.get(`/get/gender-distribution/${this.landlord_id}`, {
                        params: {
                            date: this.newDate,
                            dorm_id: dorm_id
                         }
                    });

                    const genders = Array.isArray(response.data?.data) ? response.data.data : [];

                    if (genders.length === 0) {
                        this.bookingChartData = {
                            labels: ["No Data"],
                            datasets: [
                                {
                                    label: "Gender Distribution",
                                    data: [1],
                                    backgroundColor: ["#e0e0e0"],
                                    hoverOffset: 4
                                }
                            ]
                        };
                        return;
                    }

                    const labels = genders.map(item => item.gender || "Unknown");
                    const data = genders.map(item => item.count || 0);

                    const backgroundColors = ["#2196f3", "#e91e63", "#ff9800", "#4caf50", "#9c27b0"];

                    this.bookingChartData = {
                        labels,
                        datasets: [
                            {
                                label: "Gender Distribution",
                                data,
                                backgroundColor: backgroundColors.slice(0, data.length),
                                hoverOffset: 4
                            }
                        ]
                    };

                } catch (error) {
                    console.error("❌ Failed to fetch gender distribution:", error);
                    this.bookingChartData = { labels: [], datasets: [] };
                } finally {
                    this.$refs.loader.loading = false;
                }
            },

            calculatePercentage(value, dataArray) {
                const total = dataArray.reduce((sum, val) => sum + val, 0);
                if (total === 0) return 0;
                return ((value / total) * 100).toFixed(1);
            },
            getTodayDate() {
                const today = new Date();
                const yyyy = today.getFullYear();
                const mm = String(today.getMonth() + 1).padStart(2, '0');
                const dd = String(today.getDate()).padStart(2, '0');
                return `${yyyy}-${mm}-${dd}`;
            },
            formatDate(dateString) {
                if (!dateString) return '';
                const date = new Date(dateString);
                return date.toLocaleString();
            }


        },
        watch: {
            newDate(newVal) {
                if (newVal) {
                    this.getLandlord();
                }
            },
            landlord_id(newVal) {
                if (newVal) {
                    this.subscribeToNotifications();
                }
            }
        }

    }

</script>
