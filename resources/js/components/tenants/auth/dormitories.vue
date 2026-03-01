<template>
    <Loader ref="loader" />
    <NotificationList ref="toastRef" />

    <div class="container-fluid py-4 bg-light min-vh-100 px-lg-4">
        <div class="row g-4">

            <aside class="col-lg-4 col-xl-3">
                <div class="sticky-top" style="top: 100px; z-index: 10;">
                    <div class="card border-0 shadow-lg rounded-4 overflow-hidden bg-white">
                        <div class="card-header bg-primary p-4 text-white border-0">
                            <h5 class="mb-1 fw-bold d-flex align-items-center gap-2">
                                <i class="bi bi-robot fs-4"></i> AI Dorm Assistant
                            </h5>
                            <p class="small opacity-75 mb-0">Ask me anything about rooms or dorms!</p>
                        </div>

                        <div class="card-body p-4 d-flex flex-column" style="max-height: calc(100vh - 250px);">
                            <div class="search-ai-container mb-4">
                                <div class="input-group shadow-sm rounded-pill overflow-hidden border">
                                    <input v-model="question" type="text" class="form-control border-0 py-2 ps-3"
                                        placeholder="e.g. 'Dorms near Mactan...'" @keyup.enter="aiQuestion" />
                                    <button @click="aiQuestion" class="btn btn-primary px-3">
                                        <i class="bi bi-send-fill"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="ai-chat-bubble p-3 rounded-4 mb-4 bg-light-subtle border border-info-secondary">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <span class="badge bg-info-subtle text-info rounded-pill">Response</span>
                                </div>
                                <p class="small text-dark mb-0 ls-tight"
                                    style="white-space: pre-wrap; line-height: 1.6;">
                                    {{ chatresponse || 'Hello! Tell me what kind of room you are looking for, and I will find the best match.' }}
                                </p>
                            </div>

                            <h6 class="fw-bold text-muted mb-3 smaller text-uppercase tracking-wider">Top AI Matches
                            </h6>
                            <div class="flex-grow-1 overflow-auto custom-scrollbar pe-1">
                                <div v-if="dormReccomend.length > 0">
                                    <div v-for="(dorm, idx) in dormReccomend" :key="idx"
                                        class="suggestion-item p-3 rounded-4 mb-3 border bg-white shadow-sm transition-all"
                                        @click="viewDormsDetails(dorm?.dormID)">
                                        <h6 class="fw-bold text-primary mb-1">{{ dorm.dormName }}</h6>
                                        <div class="d-flex flex-wrap gap-2 mb-2">
                                            <span class="smaller text-muted"><i class="bi bi-person me-1"></i>{{
                                                dorm.occupancyType }}</span>
                                            <span class="smaller text-muted"><i class="bi bi-geo-alt me-1"></i>{{
                                                dorm.address.split(',')[0] }}</span>
                                        </div>
                                        <div class="d-flex flex-wrap gap-1">
                                            <span v-for="(feature, index) in dorm.rooms?.[0]?.features?.slice(0, 2)"
                                                :key="index" class="badge bg-light text-dark fw-normal rounded-pill"
                                                style="font-size: 0.65rem;">
                                                {{ feature }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div v-else class="text-center py-4 opacity-50">
                                    <i class="bi bi-search fs-1"></i>
                                    <p class="small mt-2">Ask a question to see specific suggestions</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </aside>

            <main class="col-lg-8 col-xl-9">

                <div class="text-center mb-5 py-2">
                    <h2 class="display-6 fw-bold text-dark mb-2">Find Your <span class="text-primary">Ideal Space</span>
                    </h2>
                    <p class="text-muted lead">Explore curated dormitories in Mandaue and Lapu-Lapu City</p>
                </div>

                <section class="mb-5">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h5 class="fw-bold text-dark mb-0"><i class="bi bi-fire text-danger me-2"></i>Most Watched</h5>
                        <span class="text-primary small fw-bold">Swipe for more <i class="bi bi-arrow-right"></i></span>
                    </div>
                    <div class="d-flex gap-4 overflow-auto pb-4 custom-scrollbar"
                        style="scroll-snap-type: x mandatory;">
                        <div v-for="(dorm, index) in mostwatchdorm" :key="index"
                            class="trending-card flex-shrink-0 bg-white rounded-4 shadow-sm overflow-hidden border-0"
                            style="width: 280px; scroll-snap-align: start;">
                            <div class="position-relative">
                                <img :src="dorm?.images?.mainImage || dorm?.mainImage || 'https://via.placeholder.com/320x200'"
                                    class="w-100" style="height: 160px; object-fit: cover;" />
                                <div class="position-absolute top-0 end-0 m-2">
                                    <span class="badge bg-white bg-opacity-75 text-dark rounded-pill blur-bg px-3">
                                        <i class="bi bi-eye-fill me-1"></i> {{ dorm.views || 0 }}
                                    </span>
                                </div>
                            </div>
                            <div class="p-3">
                                <h6 class="fw-bold text-truncate mb-1">{{ dorm.dormName }}</h6>
                                <p class="smaller text-muted text-truncate mb-3"><i class="bi bi-geo-alt"></i> {{
                                    dorm.address }}</p>
                                <button class="btn btn-sm btn-outline-primary w-100 rounded-pill"
                                    @click="viewDormsDetails(dorm.dormID)">
                                    View Details
                                </button>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="mb-4">
                    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
                        <div class="row g-3 align-items-center">
                            <div class="col-md-6">
                                <div class="input-group rounded-pill overflow-hidden border-0 bg-light px-3">
                                    <span class="input-group-text bg-transparent border-0"><i
                                            class="bi bi-search text-muted"></i></span>
                                    <input type="text" class="form-control border-0 bg-transparent py-2 shadow-none"
                                        placeholder="Search by street, area, or name..." v-model="searchQuery"
                                        @input="debouncedSearch" />
                                </div>
                            </div>
                            <div class="col-md-6 d-flex justify-content-md-end gap-2">
                                <button class="btn rounded-pill px-4"
                                    :class="selectedButtons === 'Lapu-Lapu' ? 'btn-primary' : 'btn-light'"
                                    @click="btnCityFilter('Lapu-Lapu')">Lapu-Lapu</button>
                                <button class="btn rounded-pill px-4"
                                    :class="selectedButtons === 'Mandaue' ? 'btn-primary' : 'btn-light'"
                                    @click="btnCityFilter('Mandaue')">Mandaue</button>
                            </div>
                        </div>

                        <hr class="my-4 opacity-50">

                        <div class="row g-2">
                            <div class="col-6 col-md-3">
                                <select class="form-select border-0 bg-light rounded-pill px-3"
                                    v-model="selectedPriceRange" @change="dropdownPriceRecommendations">
                                    <option value="">Price Range</option>
                                    <option value="all">All Prices</option>
                                    <option value="0-500">₱0 - ₱500</option>
                                    <option value="501-1000">₱501 - ₱1000</option>
                                </select>
                            </div>
                            <div class="col-6 col-md-3">
                                <select class="form-select border-0 bg-light rounded-pill px-3"
                                    v-model="selectedOccupancyType" @change="dropdownGenderRecommdations">
                                    <option value="">Occupancy</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="Mixed">Mixed</option>
                                </select>
                            </div>
                            <div class="col-6 col-md-3">
                                <select class="form-select border-0 bg-light rounded-pill px-3"
                                    v-model="selectedAvailability" @change="getAvailability">
                                    <option value="">Availability</option>
                                    <option value="Available">Available</option>
                                    <option value="Not Available">Full</option>
                                </select>
                            </div>
                            <div class="col-6 col-md-3">
                                <select class="form-select border-0 bg-light rounded-pill px-3" v-model="sortBy"
                                    @change="sortDateDropDown">
                                    <option value="">Sort By</option>
                                    <option value="new-old">Newest</option>
                                    <option value="old-new">Oldest</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </section>

                <div class="row g-4 mb-5">
                    <div class="col-sm-6 col-xl-4" v-for="(dorm, dormID) in dormitories" :key="dormID">
                        <div
                            class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden dorm-main-card transition-all">
                            <div class="position-relative">
                                <img :src="dorm?.images?.mainImage || dorm?.mainImage" class="w-100"
                                    style="height: 200px; object-fit: cover;" />
                                <div class="position-absolute top-0 start-0 m-3">
                                    <span :class="dorm.availability === 'Available' ? 'bg-success' : 'bg-secondary'"
                                        class="badge rounded-pill px-3 shadow-sm border border-white">
                                        {{ dorm.availability }}
                                    </span>
                                </div>
                                <div v-if="boolrate" class="position-absolute bottom-0 end-0 m-2">
                                    <span class="badge bg-dark bg-opacity-75 blur-bg rounded-pill px-3"><i
                                            class="bi bi-star-fill text-warning me-1"></i> {{ dorm.rating_percentage
                                        }}%</span>
                                </div>
                            </div>

                            <div class="card-body p-4">
                                <h5 class="fw-bold text-dark mb-1">{{ dorm.dormName }}</h5>
                                <p class="text-muted smaller mb-3"><i class="bi bi-geo-alt me-1"></i> {{ dorm.address }}
                                </p>

                                <div class="row g-2 mb-3">
                                    <div class="col-6 d-flex align-items-center gap-2">
                                        <div class="bg-light rounded p-2"><i class="bi bi-person text-primary"></i>
                                        </div>
                                        <span class="smaller fw-bold text-dark">{{ dorm.occupancyType }}</span>
                                    </div>
                                    <div class="col-6 d-flex align-items-center gap-2">
                                        <div class="bg-light rounded p-2"><i
                                                class="bi bi-currency-dollar text-success"></i></div>
                                        <span class="smaller fw-bold text-dark">₱{{ dorm.price || '---' }}</span>
                                    </div>
                                </div>

                                <button class="btn btn-primary w-100 rounded-pill fw-bold shadow-sm"
                                    @click="viewDormsDetails(dorm.dormID)">
                                    View Details
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <nav aria-label="Page navigation">
                    <ul class="pagination justify-content-center gap-2">
                        <li class="page-item" :class="{ disabled: currentPage === 1 }">
                            <button class="btn btn-light rounded-circle p-2" @click="goToPage(currentPage - 1)"><i
                                    class="bi bi-chevron-left"></i></button>
                        </li>
                        <li class="page-item" v-for="page in totalPages" :key="page">
                            <button class="btn rounded-circle p-2"
                                :class="currentPage === page ? 'btn-primary px-3 shadow' : 'btn-light px-3'"
                                @click="goToPage(page)">{{ page }}</button>
                        </li>
                        <li class="page-item" :class="{ disabled: currentPage === totalPages }">
                            <button class="btn btn-light rounded-circle p-2" @click="goToPage(currentPage + 1)"><i
                                    class="bi bi-chevron-right"></i></button>
                        </li>
                    </ul>
                </nav>

            </main>
        </div>
    </div>
</template>

<style scoped>
.smaller {
    font-size: 0.8rem;
}

.ls-tight {
    letter-spacing: -0.01em;
}

.tracking-wider {
    letter-spacing: 0.05em;
}

.blur-bg {
    backdrop-filter: blur(8px);
}

.transition-all {
    transition: all 0.3s ease;
}

.custom-scrollbar::-webkit-scrollbar {
    width: 5px;
    height: 5px;
}

.custom-scrollbar::-webkit-scrollbar-thumb {
    background: #cbd5e0;
    border-radius: 10px;
}

.suggestion-item {
    cursor: pointer;
    border: 1px solid rgba(0, 0, 0, 0.05) !important;
}

.suggestion-item:hover {
    border-color: #0d6efd !important;
    transform: translateX(5px);
    background-color: #f8f9ff !important;
}

.dorm-main-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1) !important;
}

.trending-card {
    cursor: pointer;
    transition: 0.3s;
}

.trending-card:hover {
    transform: scale(1.02);
}

.ai-chat-bubble {
    background: rgba(13, 202, 240, 0.05);
}

@media (max-width: 991.98px) {
    .sticky-top {
        position: relative !important;
        top: 0 !important;
    }
}
</style>

<script>
import axios from 'axios';
import _ from 'lodash';
import debounce from 'lodash/debounce';
import Loader from '@/components/loader.vue';
import NotificationList from '@/components/notifications.vue';

export default {
    components: {
        Loader,
        NotificationList,

    },
    name: 'ProductGrid',
    data() {
        return {
            dormitories: [],
            filteredDorms: [],
            searchQuery: '',
            selectedPriceRange: '',
            selectedOccupancyType: '',
            recommendations: [],
            recommendloading: false,
            isGenderBased: false,
            recommend: '',
            dorms: [],
            dormReccomend: [],
            question: '',
            chatresponse: '',
            mostwatchdorm: [],
            tenant_id: '',
            notifications: [],
            receiverID: '',
            //new filters
            lapulapu_dorms: [],
            rooms: [],
            numberdorms: [],
            currentFilter: null, // e.g. 'all', 'city', 'price', etc.
            currentFilterParams: {},
            mandaue_dorms: [],
            selectedAmenity: '',
            selectedRating: '',
            sortBy: '',
            selectedAvailability: '',
            currentPage: 1,
            totalPages: 1,
            itemsPerPage: 12,
            selectedButtons: '',
            amenitiesList: [],
            amenitieslength: false,
            boolrate: false,
        };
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
        //filter
        async btnAllFilter() {
            this.selectedAmenity = '';
            this.selectedRating = '';
            this.sortBy = '';
            this.selectedAvailability = '';
            this.selectedOccupancyType = '';
            this.selectedPriceRange = '';
            this.rooms = [];
            this.boolrate = false;
            this.amenitieslength = false;
            this.dormListingfetch();
        },
        async btnCityFilter(city, page = 1) {
            this.selectedButtons = city;
         
            this.currentFilter = 'city';
            this.currentFilterParams = { city };
            this.selectedAmenity = '';
            this.selectedRating = '';
            this.sortBy = '';
            this.selectedAvailability = '';
            this.selectedOccupancyType = '';
            this.selectedPriceRange = '';
            this.rooms = [];
            this.boolrate = false;
            this.amenitieslength = false;
            this.$refs.loader.loading = true;
            const response = await axios.get('/select-cities', {
                params: { city: this.selectedButtons, page: page, per_page: this.itemsPerPage }
 
            });
            this.currentPage = response.data.dorms.current_page;
            this.totalPages = response.data.dorms.last_page;
            this.dormitories = response.data.dorms.data;
            this.$refs.loader.loading = false;
        },

        async dropdownPriceRecommendations(page = 1) {
            this.selectedButtons = '';
            this.selectedAmenity = '';
            this.currentFilter = 'price';
            this.selectedRating = '';
            this.sortBy = '';
            this.selectedAvailability = '';
            this.selectedOccupancyType = '';
            this.$refs.loader.loading = true;
            this.rooms = [];
            this.boolrate = false;
            this.amenitieslength = false;

            const [min, max] = this.getPriceRange(this.selectedPriceRange);

            try {
                const response = await fetch('/pricerecommendations', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    },
                    body: JSON.stringify({
                        min_price: Number(min),
                        max_price: Number(max),
                        page: page,
                        per_page: this.itemsPerPage
                    })
                });

                const result = await response.json();

                if (result.status === 'success') {
                    this.dormitories = result.data.data;       // current page dorms
                    this.currentPage = result.data.current_page;
                    this.totalPages = result.data.last_page;
                    this.rooms = result.data.data;
                    console.log(this.rooms);
                }

            } catch (error) {
                console.error(error);
            } finally {
                this.$refs.loader.loading = false;
            }
        },

        getPriceRange(range) {
            switch (range) {
                case '0-500': return [0, 500];
                case '501-1000': return [501, 1000];
                case '1001-1500': return [1001, 1500];
                case '1501+': return [1501, 999999];
                default: return [0, 999999]; // fallback
            }
        },
        async dropdownGenderRecommdations(page = 1) {
            try {
                this.$refs.loader.loading = true;
                this.selectedButtons = '';
                this.currentFilter = 'gender';
                
                this.selectedPriceRange = '';
                this.selectedAmenity = '';
                this.selectedRating = '';
                this.sortBy = '';
                this.selectedAvailability = '';
                this.rooms = [];
                this.boolrate = false;
                this.amenitieslength = false;
                this.$refs.loader.loading = true;

                const response = await fetch('gender-recommendations', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    },
                    body: JSON.stringify({
                        occupancy_type: this.selectedOccupancyType.toLowerCase(),
                        page: page,
                        per_page: this.itemsPerPage
                    }),
                  
                });
                const result = await response.json();

                if (result.status === 'success') {
                    this.dormitories = result.recommendations.data; // only items
                    this.currentPage = result.recommendations.current_page;
                    this.totalPages = result.recommendations.last_page;
                }

            }
            catch (error) {
                this.$refs.loader.loading = false;
            }
            finally {
                this.$refs.loader.loading = false;

            }
        }, 
        async dropdownAmenities(page = 1) {
            try {
                this.$refs.loader.loading = true;
                this.selectedButtons = '';
                this.selectedRating = '';
                this.currentFilter = 'amenity';
                this.sortBy = '';
                this.selectedAvailability = '';
                this.selectedOccupancyType = '';
                this.selectedPriceRange = '';
                this.rooms = [];
                this.boolrate = false;
                this.$refs.loader.loading = true;
                const response = await axios.post('/get/amenities', {
                    amenities: Array.isArray(this.selectedAmenity) ? this.selectedAmenity : [this.selectedAmenity],
                    params: { page: page, per_page: this.itemsPerPage }
                });

                // Update dorms list and count
                this.dormitories = response.data.dorms.data;
                this.currentPage = response.data.dorms.current_page;
                this.totalPages = response.data.dorms.last_page;
                this.amenitieslength = true;

            } catch (error) {
                console.error("Error fetching amenities:", error);
            } finally {
                this.$refs.loader.loading = false;
            }
        },
        async dropdownRate(page = 1) { 
            try {
                this.$refs.loader.loading = true;
                this.selectedButtons = '';
                this.selectedAmenity = '';
                this.sortBy = '';
                this.selectedAvailability = '';
                this.selectedOccupancyType = '';
                this.selectedPriceRange = '';
                this.rooms = [];
                this.amenitieslength = false;
                this.$refs.loader.loading = true;
                const response = await axios.get('/get/rate', {
                    params: { rating: this.selectedRating, page: page, per_page: this.itemsPerPage }
                });
                this.boolrate = true;
                this.dormitories = response.data.dorms.data;
                this.currentPage = response.data.dorms.current_page;
                this.totalPages = response.data.dorms.last_page;
            } catch (error) {
                console.error("Error fetching by rate:", error);
            } finally {
                this.$refs.loader.loading = false;
            }
        },
        async sortDateDropDown(page = 1) { 
            try {
                this.$refs.loader.loading = true;
                this.currentFilter = 'sort';
                this.selectedButtons = '';
                this.selectedAmenity = '';
                this.selectedRating = '';
                this.selectedAvailability = '';
                this.selectedOccupancyType = '';
                this.selectedPriceRange = '';
                this.rooms = [];
                this.amenitieslength = false;
                this.boolrate = false;
                this.$refs.loader.loading = true;
                const response = await axios.get('/get/sortByDate', {
                    params: { sortBy: this.sortBy, page: page, per_page: this.itemsPerPage }
                });

                this.dormitories = response.data.dorms.data;
                this.currentPage = response.data.dorms.current_page;
                this.totalPages = response.data.dorms.last_page;

            } catch (error) {
                console.error("Error sorting by date:", error);
            } finally {
                this.$refs.loader.loading = false;
            }
        },
        async getAvailability(page = 1) { 
            try {
                this.$refs.loader.loading = true;
                this.selectedButtons = '';
                this.currentFilter = 'availability';
                this.selectedAmenity = '';
                this.selectedRating = '';
                this.sortBy = '';
                this.selectedOccupancyType = '';
                this.selectedPriceRange = '';
                this.rooms = [];
                this.amenitieslength = false;
                this.boolrate = false;
                this.$refs.loader.loading = true;
                const response = await axios.get('/get/availability', {
                    params: { availability: this.selectedAvailability, page: page, per_page: this.itemsPerPage },

                });

                this.dormitories = response.data.dorms.data;
                this.currentPage = response.data.dorms.current_page;
                this.totalPages = response.data.dorms.last_page;

            } catch (error) {
                console.error("Error fetching by availability:", error);
            } finally {
                this.$refs.loader.loading = false;
            }
        },

        async dormListingfetch(page = 1) {
            try {
                this.selectedButtons = 'All';
                this.$refs.loader.loading = true;
                const response = await axios.get('/list-dorms', {
                    params: { page: page, per_page: this.itemsPerPage },
                });
                this.currentPage = response.data.dorms.current_page;
                this.totalPages = response.data.dorms.last_page;
                this.dormitories = response.data.dorms.data;
                this.numberdorms = response.data.total_dorms;
                this.lapulapu_dorms = response.data.lapulapu_dorms;
                this.mandaue_dorms = response.data.mandaue_dorms;
                this.rooms = [];
                this.$refs.loader.loading = false;


            } catch (error) {
                console.error("Error fetching dorms:", error);
                this.$refs.loader.loading = false;

            }
        },
        viewDormsDetails(dormitoryId) {
            this.tenant_id = window.tenant_id;
            window.location.href = `/room-details/${dormitoryId}/${this.tenant_id}`;
        },
       

        async goToPage(page) {
            if (page < 1 || page > this.totalPages) return;

            // Always call the right filter function based on currentFilter
            switch (this.currentFilter) {
                case 'city':
                    await this.btnCityFilter(this.currentFilterParams.city, page);
                    break;
                case 'price':
                    await this.dropdownPriceRecommendations(page);
                    break;
                case 'gender':
                    await this.dropdownGenderRecommdations(page);
                    break;
                case 'amenity':
                    await this.dropdownAmenities(page);
                    break;
                case 'rating':
                    await this.dropdownRate(page);
                    break;
                case 'sort':
                    await this.sortDateDropDown(page);
                    break;
                case 'availability':
                    await this.getAvailability(page);
                    break;
                case 'search':
                    await this.searchLocations(page);
                    break;
                default:
                    await this.dormListingfetch(page);
            }

            this.currentPage = page; // Update currentPage for UI
        },
        async searchLocations(page = 1) {
            try {
                this.$refs.loader.loading = true;
                this.selectedButtons = '';
                this.currentFilter = 'search';
                this.selectedAmenity = '';
                this.selectedRating = '';
                this.sortBy = '';
                this.selectedAvailability = '';
                this.selectedOccupancyType = '';
                this.selectedPriceRange = '';
                this.rooms = [];
                this.amenitieslength = false;
                this.boolrate = false;

                this.$refs.loader.loading = true;
                if (!this.searchQuery.trim()) {

                    await this.dormListingfetch();  // re-fetch all dorms
                    return;
                }

                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                const response = await fetch('/search-locations', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({
                        location: this.searchQuery,
                        page: page,
                        per_page: this.itemsPerPage
                    }),
                });

                const result = await response.json();
                if (result.status === "success") {
                    this.dormitories = result.recommendations.data;
                    this.currentPage = result.recommendations.current_page; // must access from recommendations
                    this.totalPages = result.recommendations.last_page;    // also from recommendations
                    this.$refs.loader.loading = false;


                } else {
                    console.error('Server responded with error:', result.message);
                    this.dormitories = [];
                    this.$refs.loader.loading = false;


                }
            } catch (err) {
                console.error('Search failed:', err);
                this.filteredDorms = [];
                this.$refs.loader.loading = false;

            }
        },
        async aiQuestion() {
            try {
                this.$refs.loader.loading = true;

                // Send the user question to Laravel AI route
                const response = await axios.post('ai/question/reccomendations', { question: this.question });

                // AI text response
                this.chatresponse = response.data.message || 'Walay tubag gikan sa AI';

                // AI recommendations (dorms or rooms)
                const recs = response.data.recommendations || [];

                this.dormReccomend = (recs || []).map(d => ({
                    dormID: d.dormID || 0,
                    dormName: d.dormName || 'Unnamed Dorm',
                    address: d.address || 'No address provided',
                    occupancyType: d.occupancyType || 'Mixed',
                    amenities: d.amenities || '',
                    rules: d.rules || [],
                    rooms: (d.rooms || []).map(r => ({
                        roomNumber: r.roomNumber || 'N/A',
                        type: r.type || r.roomType || 'Standard',
                        price: r.price || 'Contact landlord',
                        availability: r.availability || 'Unknown',
                        features: r.features
                            ? (Array.isArray(r.features)
                                ? r.features
                                : r.features.split(',').map(f => f.trim()))
                            : []
                    }))
                }));

                console.log('AI Recommendations:', this.dormReccomend);
        console.log('AI Response:', this.chatresponse);

            } catch (error) {
                console.error('Error sending AI question:', error);
                this.chatresponse = 'Naa’y error sa pagkuha og recommendations.';
                this.dormReccomend = [];
            } finally {
                this.$refs.loader.loading = false;
            }
        },




        
        async mostWatchDorm() {
            try {
                this.tenant_id = window.tenant_id;  // siguro naa ni sa global js
                const response = await axios.get(`/most/watched/dorm/${this.tenant_id}`);
                this.mostwatchdorm = response.data.dorm;
                // I-update imong UI with this.mostwatchdorm
                console.log('Most watched dorm:', this.mostwatchdorm);
            } catch (error) {
                console.error('Error fetching most watched dorm:', error);
            }
        }


    },
    created() {
        this.debouncedSearch = debounce(this.searchLocations, 500);
    },
    mounted() {
        this.dormListingfetch();
        this.mostWatchDorm();
        this.tenant_id = window.tenant_id;
        this.subscribeToNotifications();
        axios.get('/fetch-amenities').then(response => {
            this.amenitiesList = response.data.amenities;
        });
    },
};


</script>