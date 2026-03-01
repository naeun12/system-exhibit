<template>
    <Loader ref="loader" />
    <NotificationList ref="toastRef" />

    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold text-dark mb-0">Dormitory Listings</h4>
            <div class="d-flex gap-2 flex-wrap">
                <button
                    class="btn btn-white border shadow-sm px-4 rounded-3 d-flex align-items-center gap-2 transition-base"
                    @click="ViewRoomsPage">
                    <i class="bi bi-door-open text-secondary"></i>
                    <span class="fw-semibold small">View Rooms</span>
                </button>

                <button class="btn btn-primary shadow-sm px-4 rounded-3 d-flex align-items-center gap-2 transition-base"
                    @click="VisibleAddModal = true" :disabled="!isVerified" :title="isVerified
                        ? 'Add Dormitory'
                        : 'Your account is not verified. Please verify your account to add dormitories.'">
                    <i class="bi bi-plus-lg"></i>
                    <span class="fw-semibold small">Add Dorm</span>
                </button>
            </div>
        </div>

        <div v-if="!isVerified"
            class="alert bg-white border-start border-warning border-4 shadow-sm rounded-4 p-3 mb-4 d-flex align-items-center gap-3">
            <div class="icon-box bg-warning-subtle rounded-circle p-2">
                <i class="bi bi-shield-lock-fill fs-4 text-warning"></i>
            </div>
            <div class="flex-grow-1">
                <h6 class="fw-bold text-dark mb-0 small">Account Verification Required</h6>
                <p class="mb-0 extra-small text-muted">
                    Adding dormitories is currently disabled. Please complete verification to unlock this feature.
                </p>
            </div>
            <button class="btn btn-warning btn-sm fw-bold rounded-3 px-3 shadow-none" @click="goToVerificationPage">
                Verify Now
            </button>
        </div>

        <div class="card border-0 shadow-sm rounded-4 p-3 mb-4 bg-white">
            <div class="row g-3">
                <div class="col-12 col-lg-5">
                    <div class="input-group input-group-merge">
                        <span class="input-group-text bg-light border-0 pe-0">
                            <i class="bi bi-search text-muted small"></i>
                        </span>
                        <input type="text" class="form-control bg-light border-0 py-2 ps-3 small shadow-none"
                            placeholder="Search by dormitory name..." v-model="searchTerm" />
                    </div>
                </div>

                <div class="col-12 col-md-6 col-lg-3">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted small"><i
                                class="bi bi-geo-alt"></i></span>
                        <select class="form-select border-start-0 ps-0 small shadow-none fw-medium"
                            v-model="selectedLocation" @change="dropdownLocation">
                            <option disabled value="">Select Locations</option>
                            <option value="all">All Locations</option>
                            <option value="mandaue">Mandaue City</option>
                            <option value="lapu-lapu">Lapu-Lapu</option>
                        </select>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-lg-4">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted small"><i
                                class="bi bi-check-circle"></i></span>
                        <select class="form-select border-start-0 ps-0 small shadow-none fw-medium"
                            v-model="selectedAvailability" @change="dropdownAvailability">
                            <option disabled value="">Select Availability</option>
                            <option value="all">All Availability</option>
                            <option value="Available">Available</option>
                            <option value="Not Available">Not Available</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
        <!-- Search Bar -->

        <div v-if="dorms.length === 0" class="text-center text-muted">
            No dormitories found matching your search criteria.
        </div>
        <!-- Table -->
        <div class="container bg-white rounded shadow-sm p-3"
            style=" border-radius: 0.5rem; max-height: 700px; overflow-y: auto;">

            <table class="table bg-info table-bordered table-hover mb-0"
                style="border-collapse: separate; border-spacing: 0;">
                <!-- Table Header -->
                <thead class="bg-info text-white">
                    <tr class="text-center align-middle">
                        <th scope="col">#</th>
                        <th scope="col">Dormitory Name</th>
                        <th scope="col">Address</th>
                        <th scope="col">Contact Email</th>
                        <th scope="col">Contact Phone</th>
                        <th scope="col">Rooms</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>


                <!-- Table Body -->
                <tbody>
                    <tr v-for="(dorm, index) in dorms" :key="dorm.dormID" class="text-center align-middle bg-info">

                        <td class="fw-semibold">{{ dorm.dormID }}</td>
                        <td>{{ dorm.dormName }}</td>
                        <td class="text-truncate" style="max-width: 150px;">{{ dorm.address }}</td>
                        <td class="text-truncate" style="max-width: 150px;">{{ dorm.contactEmail }}</td>
                        <td>{{ dorm.contactPhone }}</td>
                        <td class="fw-bold">{{ dorm.totalRooms }}</td>
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                <button class="btn btn-sm btn-success" @click="viewDorm(dorm.dormID)" title="View Dorm">
                                    <i class="bi bi-eye-fill"></i>
                                </button>
                                <button class="btn btn-sm btn-primary" @click="editDorm(dorm.dormID)" title="Edit Dorm">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button class="btn btn-sm btn-danger" @click="deleteDorm(dorm.dormID)"
                                    title="Delete Dorm">
                                    <i class="bi bi-trash-fill"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>


        <!-- Pagination with Bootstrap 5 -->
        <div class="d-flex justify-content-center align-items-center my-3">
            <nav aria-label="Page navigation">
                <ul class="pagination mb-0">
                    <li :class="['page-item', { disabled: currentPage === 1 }]">
                        <button class="page-link" :disabled="currentPage === 1"
                            @click="handlePagination(currentPage - 1)" aria-label="Previous">
                            <span aria-hidden="true">&laquo; Prev</span>
                        </button>
                    </li>

                    <li class="page-item disabled">
                        <span class="page-link">
                            Page {{ currentPage }} of {{ lastPage }}
                        </span>
                    </li>

                    <li :class="['page-item', { disabled: currentPage === lastPage }]">
                        <button class="page-link" :disabled="currentPage === lastPage"
                            @click="handlePagination(currentPage + 1)" aria-label="Next">
                            <span aria-hidden="true">Next &raquo;</span>
                        </button>
                    </li>
                </ul>
            </nav>
        </div>
        <!-- Modal Add Dorm -->
        <div v-if="VisibleAddModal" class="modal fade show d-block" tabindex="-1"
            style="background-color: rgba(15, 23, 42, 0.65); backdrop-filter: blur(4px);">
            <div class="modal-dialog modal-xl modal-dialog-centered">
                <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">

                    <div class="modal-header border-0 bg-white pt-4 px-4 pb-2">
                        <div class="d-flex align-items-center gap-3">
                            <div class="icon-circle bg-primary-subtle text-primary"
                                style="width: 45px; height: 45px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-house-add-fill fs-5"></i>
                            </div>
                            <div>
                                <h5 class="modal-title fw-bold text-dark mb-0">Add New Dormitory</h5>
                                <small class="text-muted">Register your property on the DormHub network</small>
                            </div>
                        </div>
                        <button type="button" class="btn-close shadow-none" @click="CloseAddModal"></button>
                    </div>

                    <div class="modal-body px-4 pb-4 bg-white">
                        <div class="p-3 mb-4 d-flex align-items-center bg-light rounded-3 border-0 shadow-sm">
                            <img :src="getAssetPath('images/Logo/logo.png')" alt="Logo" width="40"
                                class="me-3 rounded-2" />
                            <div class="flex-grow-1">
                                <div class="d-flex flex-wrap gap-3">
                                    <small class="text-muted d-flex align-items-center gap-1">
                                        <i class="bi bi-geo-alt-fill text-primary"></i>
                                        Click <strong>Select address</strong> to pin location.
                                    </small>
                                    <small class="text-muted d-flex align-items-center gap-1">
                                        <i class="bi bi-check-circle-fill text-success"></i>
                                        Complete all fields for better visibility.
                                    </small>
                                </div>
                            </div>
                        </div>

                        <div class="row g-4">
                            <div class="col-12 col-lg-6">
                                <div
                                    class="section-label mb-3 fw-bold text-uppercase small text-muted letter-spacing-1">
                                    Basic Details</div>

                                <div class="form-floating mb-1">
                                    <input type="text" class="form-control rounded-3 border-light-subtle shadow-none"
                                        id="dormName" v-model="dorm_name" placeholder="Dorm Name" />
                                    <label for="dormName">Dormitory Name</label>
                                </div>
                                <div class="mb-3 text-danger extra-small fw-semibold" v-if="errors.dorm_name">
                                    <i class="bi bi-exclamation-circle-fill me-1"></i> {{ errors.dorm_name[0] }}
                                </div>

                                <div class="input-group mb-1">
                                    <div class="form-floating flex-grow-1">
                                        <input type="text"
                                            class="form-control rounded-start-3 border-light-subtle bg-light shadow-none"
                                            id="address" v-model="address" placeholder="Address" readonly />
                                        <label for="address">Property Address</label>
                                    </div>
                                    <button class="btn btn-primary px-3 rounded-end-3" type="button"
                                        @click="VisibleMap = true">
                                        <i class="bi bi-map-fill"></i>
                                    </button>
                                </div>
                                <div class="mb-3 text-danger extra-small fw-semibold" v-if="errors.address">
                                    <i class="bi bi-exclamation-circle-fill me-1"></i> {{ errors.address[0] }}
                                </div>

                                <div class="form-floating mb-1">
                                    <textarea class="form-control rounded-3 border-light-subtle shadow-none"
                                        id="description" v-model="description" placeholder="Description"
                                        style="height: 120px"></textarea>
                                    <label for="description">Dormitory Description</label>
                                </div>
                                <div class="mb-3 text-danger extra-small fw-semibold" v-if="errors.description">
                                    <i class="bi bi-exclamation-circle-fill me-1"></i> {{ errors.description[0] }}
                                </div>

                                <div class="p-3 bg-light rounded-3 border border-light-subtle mt-2">
                                    <label class="fw-bold small text-dark mb-2 d-block">Number of Available
                                        Rooms</label>
                                    <div class="d-flex align-items-center gap-3">
                                        <button class="btn btn-white border shadow-sm rounded-circle p-0"
                                            @click="decreamnentRooms()" style="width: 35px; height: 35px">
                                            <i class="bi bi-dash-lg"></i>
                                        </button>
                                        <input type="text"
                                            class="form-control bg-transparent border-0 text-center fw-bold fs-5 p-0 shadow-none"
                                            v-model="total_rooms" readonly style="width: 60px">
                                        <button class="btn btn-white border shadow-sm rounded-circle p-0"
                                            @click="increamentRooms()" style="width: 35px; height: 35px">
                                            <i class="bi bi-plus-lg"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-lg-6">
                                <div
                                    class="section-label mb-3 fw-bold text-uppercase small text-muted letter-spacing-1">
                                    Contact & Rules</div>

                                <div class="row g-2">
                                    <div class="col-md-6">
                                        <div class="form-floating mb-1">
                                            <input type="email"
                                                class="form-control rounded-3 border-light-subtle shadow-none"
                                                id="contact_email" placeholder="Email" v-model="contact_email" />
                                            <label for="contact_email">Business Email</label>
                                        </div>
                                        <div class="mb-3 text-danger extra-small fw-semibold"
                                            v-if="errors.contact_email">
                                            {{ errors.contact_email[0] }}
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating mb-1">
                                            <input type="tel"
                                                class="form-control rounded-3 border-light-subtle shadow-none"
                                                id="contact_phone" placeholder="Phone" v-model="contact_phone" />
                                            <label for="contact_phone">Contact Phone</label>
                                        </div>
                                        <div class="mb-3 text-danger extra-small fw-semibold"
                                            v-if="errors.contact_phone">
                                            {{ errors.contact_phone[0] }}
                                        </div>
                                    </div>
                                </div>

                                <div class="form-floating mb-1">
                                    <input type="tel"
                                        class="form-control rounded-3 border-light-subtle shadow-none fw-bold text-primary"
                                        id="gcash" placeholder="Gcash" v-model="gcashNumber" />
                                    <label for="gcash">GCash Number (For Payments)</label>
                                </div>
                                <div class="mb-3 text-danger extra-small fw-semibold" v-if="errors.gcashNumber">
                                    {{ errors.gcashNumber[0] }}
                                </div>

                                <div class="row g-2">
                                    <div class="col-md-6">
                                        <div class="form-floating mb-1">
                                            <input type="text"
                                                class="form-control rounded-3 border-light-subtle shadow-none"
                                                id="building_type" placeholder="Type" v-model="building_type" />
                                            <label for="building_type">Building Type</label>
                                        </div>
                                        <div class="mb-3 text-danger extra-small fw-semibold"
                                            v-if="errors.building_type">
                                            {{ errors.building_type[0] }}
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating mb-3">
                                            <select class="form-select rounded-3 border-light-subtle shadow-none"
                                                id="availability" v-model="availability">
                                                <option disabled value="">Choose...</option>
                                                <option value="Available">Available</option>
                                                <option value="Not Available">Not Available</option>
                                            </select>
                                            <label for="availability">Availability</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-floating mb-1">
                                    <select class="form-select rounded-3 border-light-subtle shadow-none"
                                        id="occupancy_type" v-model="occupancy_type">
                                        <option disabled value="">Select Type</option>
                                        <option value="Male only">Male only</option>
                                        <option value="Female only">Female only</option>
                                        <option value="Mixed (Male & Female – separate floors)">Mixed (Separate Floors)
                                        </option>
                                        <option value="Mixed (Unspecified)">Mixed (Unspecified)</option>
                                    </select>
                                    <label for="occupancy_type">Occupancy Policy</label>
                                </div>
                                <div class="mb-4 text-danger extra-small fw-semibold" v-if="errors.occupancy_type">
                                    {{ errors.occupancy_type[0] }}
                                </div>

                                <div class="d-grid">
                                    <button type="submit" @click="DisplayModalImages"
                                        class="btn btn-dark btn-lg rounded-3 py-3 shadow-sm d-flex align-items-center justify-content-center gap-2">
                                        <i class="bi bi-images"></i>
                                        <span class="fs-6 fw-bold">Proceed to Image Upload</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <Toastcomponents ref="toast" />
        </div>
        <!-- MAP MODAL -->
        <div v-if="VisibleMap" class="modal fade show d-block w-100" tabindex="-1"
            style="background-color: rgba(15, 23, 42, 0.7); backdrop-filter: blur(8px);"
            @click.self="VisibleMap = false">

            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">

                    <div class="modal-header border-0 bg-white pt-4 px-4 pb-2">
                        <div class="d-flex align-items-center gap-2">
                            <div class="bg-primary-subtle p-2 rounded-3 text-primary">
                                <i class="bi bi-geo-fill fs-5"></i>
                            </div>
                            <div>
                                <h5 class="modal-title fw-bold text-dark mb-0">Dorm Location</h5>
                                <small class="text-muted">Pinpoint the exact location of your property</small>
                            </div>
                        </div>
                        <button type="button" class="btn-close shadow-none" @click="VisibleMap = false"
                            aria-label="Close"></button>
                    </div>

                    <div class="modal-body p-4 position-relative bg-white">

                        <div
                            class="alert alert-info border-0 bg-light-subtle rounded-3 py-2 px-3 mb-3 d-flex align-items-center gap-2">
                            <i class="bi bi-info-circle-fill text-info"></i>
                            <span class="small fw-medium text-dark">
                                Drag the pin or click on the map to set the dormitory location.
                            </span>
                        </div>

                        <div class="position-relative">
                            <div id="AddMap" class="rounded-3 border shadow-inner"
                                style="height: 450px; width: 100%; border: 1px solid #e2e8f0 !important;">
                            </div>

                            <div class="position-absolute bottom-0 start-0 m-3 z-3">
                                <span class="badge bg-dark bg-opacity-75 backdrop-blur px-3 py-2 rounded-pill small">
                                    <i class="bi bi-crosshair me-1"></i> Interactive Map
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer border-0 bg-light py-3 px-4">
                        <button type="button" class="btn btn-white border shadow-sm fw-semibold rounded-3 px-4"
                            @click="VisibleMap = false">
                            <i class="bi bi-arrow-left me-2"></i> Confirm & Back to Inputs
                        </button>
                    </div>

                </div>
            </div>
        </div>
        <!-- Amenities Modal -->
        <div class="modal fade show d-block w-100" v-if="amenitiesModal" tabindex="-1"
            style="background-color: rgba(15, 23, 42, 0.7); backdrop-filter: blur(8px);"
            @click.self="closeaminitiemodal">
            <div class="modal-dialog modal-md modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="modal-header border-0 pt-4 px-4 pb-2 bg-white">
                        <h5 class="modal-title fw-bold text-dark d-flex align-items-center gap-2">
                            <div class="bg-primary-subtle p-2 rounded-3 text-primary">
                                <i class="bi bi-stars"></i>
                            </div>
                            Add Amenities
                        </h5>
                        <button type="button" class="btn-close shadow-none" @click="closeaminitiemodal"></button>
                    </div>

                    <div class="modal-body px-4 pb-4 bg-white">
                        <p class="text-muted small mb-4">List up to 4 key features (e.g., Free Wi-Fi, Aircon, Gym).</p>
                        <Toastcomponents ref="toast" />

                        <div v-for="(amenity, index) in amenities" :key="index"
                            class="position-relative mb-3 animate-in">
                            <div class="form-floating d-flex align-items-center gap-2">
                                <input type="text"
                                    class="form-control rounded-3 border-light-subtle shadow-none flex-grow-1"
                                    v-model="amenities[index]" :id="'amenity' + index" placeholder="Enter amenity" />
                                <label :for="'amenity' + index">Amenity #{{ index + 1 }}</label>

                                <i v-if="index > 0" class="bi bi-x-circle text-muted opacity-50 pe-2"></i>
                            </div>
                            <span class="text-danger extra-small mt-1 d-block fw-semibold" v-if="errors.amenities">
                                <i class="bi bi-exclamation-circle me-1"></i>{{ errors.amenities[0] }}
                            </span>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                            <span class="small fw-medium" :class="amenities.length >= 4 ? 'text-danger' : 'text-muted'">
                                {{ amenities.length }} of 4 added
                            </span>
                            <button
                                class="btn btn-primary rounded-3 px-4 shadow-sm fw-bold d-flex align-items-center gap-2"
                                @click="addAmenity" :disabled="amenities.length >= 4">
                                <i class="bi bi-plus-lg"></i> Add New
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade show d-block w-100" v-if="rulesandpoliciesModal" tabindex="-1"
            style="background-color: rgba(15, 23, 42, 0.7); backdrop-filter: blur(8px);"
            @click.self="rulesandpoliciesModal = false">
            <div class="modal-dialog modal-md modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="modal-header border-0 pt-4 px-4 pb-2 bg-white">
                        <h5 class="modal-title fw-bold text-dark d-flex align-items-center gap-2">
                            <div class="bg-warning-subtle p-2 rounded-3 text-warning">
                                <i class="bi bi-shield-exclamation"></i>
                            </div>
                            Rules & Policies
                        </h5>
                        <button type="button" class="btn-close shadow-none"
                            @click="rulesandpoliciesModal = false"></button>
                    </div>

                    <div class="modal-body px-4 pb-4 bg-white">
                        <p class="text-muted small mb-4">Set clear expectations for your tenants (max 4).</p>
                        <Toastcomponents ref="toast" />

                        <div v-for="(rule, index) in rules" :key="index" class="mb-3">
                            <div class="form-floating">
                                <input type="text" class="form-control rounded-3 border-light-subtle shadow-none"
                                    v-model="rules[index]" :id="'rule' + index" placeholder="Enter rule" />
                                <label :for="'rule' + index">Rule #{{ index + 1 }}</label>
                            </div>
                            <span class="text-danger extra-small mt-1 d-block fw-semibold" v-if="errors.rules">
                                <i class="bi bi-exclamation-circle me-1"></i>{{ errors.rules[0] }}
                            </span>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                            <span class="small fw-medium" :class="rules.length >= 4 ? 'text-danger' : 'text-muted'">
                                {{ rules.length }} of 4 added
                            </span>
                            <button
                                class="btn btn-primary rounded-3 px-4 shadow-sm fw-bold d-flex align-items-center gap-2"
                                @click="addRulesAndpolicy" :disabled="rules.length >= 4">
                                <i class="bi bi-plus-lg"></i> Add New
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Update Modal -->
        <div v-if="VisibleUpdateModal" class="modal fade show d-block w-100" tabindex="-1"
            style="background-color: rgba(15, 23, 42, 0.7); backdrop-filter: blur(8px);">
            <div class="modal-dialog modal-xl modal-dialog-centered">
                <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">

                    <div class="modal-header bg-white border-0 pt-4 px-4 pb-0">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-primary-subtle p-2 rounded-3 text-primary">
                                <i class="fa-solid fa-pen-to-square fs-4"></i>
                            </div>
                            <div>
                                <h5 class="modal-title fw-bold text-dark mb-0">Update Dormitory Details</h5>
                                <p class="text-muted small mb-0">Modify your property listings and policies</p>
                            </div>
                        </div>
                        <button type="button" class="btn-close shadow-none"
                            @click="VisibleUpdateModal = false"></button>
                    </div>

                    <Toastcomponents ref="toast" />

                    <form @submit.prevent="updateDorm">
                        <div class="modal-body bg-white p-4">

                            <div
                                class="d-flex align-items-center justify-content-between p-3 rounded-4 bg-light border-0 mb-4 shadow-sm">
                                <div class="d-flex align-items-center gap-3">
                                    <img :src="getAssetPath('images/Logo/logo.png')" alt="Logo" width="45"
                                        class="rounded-circle border bg-white">
                                    <div>
                                        <span class="fw-bold text-primary d-block">DormHub Editor</span>
                                        <span class="text-muted extra-small">📍 Ensure your location is accurate for
                                            tenants.</span>
                                    </div>
                                </div>
                                <div class="d-none d-md-block text-end">
                                    <span class="badge bg-white text-dark border rounded-pill px-3 py-2">
                                        <i class="fa-solid fa-circle-check text-success me-1"></i> Auto-validating
                                        fields
                                    </span>
                                </div>
                            </div>

                            <div class="row g-4">
                                <div class="col-md-4">
                                    <h6 class="fw-bold mb-3 text-dark d-flex align-items-center gap-2">
                                        <i class="fa-solid fa-info-circle text-primary"></i> Basic Info
                                    </h6>

                                    <div class="form-floating mb-3">
                                        <input type="text"
                                            class="form-control rounded-3 border-light-subtle shadow-none" id="dormName"
                                            v-model="editDormData.dormName" placeholder="Dorm Name">
                                        <label for="dormName">Dorm Name</label>
                                        <div class="text-danger extra-small fw-bold mt-1"
                                            v-if="errors.editDormData?.dormName">
                                            <i class="fa-solid fa-circle-exclamation me-1"></i> {{
                                            errors.editDormData.dormName[0] }}
                                        </div>
                                    </div>

                                    <div class="input-group mb-2">
                                        <div class="form-floating flex-grow-1">
                                            <input type="text"
                                                class="form-control rounded-start-3 border-light-subtle shadow-none bg-light"
                                                id="address" v-model="editDormData.address" placeholder="Address"
                                                readonly>
                                            <label for="address">Property Address</label>
                                        </div>
                                        <button class="btn btn-primary px-3" type="button"
                                            @click="UpdateVisibleMap = true">
                                            <i class="fa-solid fa-map-location-dot"></i>
                                        </button>
                                    </div>
                                    <div class="text-danger extra-small fw-bold mb-3"
                                        v-if="errors.editDormData?.address">
                                        <i class="fa-solid fa-circle-exclamation me-1"></i> {{
                                        errors.editDormData.address[0] }}
                                    </div>

                                    <div class="form-floating mb-3">
                                        <textarea class="form-control rounded-3 border-light-subtle shadow-none"
                                            id="description" v-model="editDormData.description"
                                            placeholder="Description" style="height: 120px;"></textarea>
                                        <label for="description">Property Description</label>
                                        <div class="text-danger extra-small fw-bold mt-1"
                                            v-if="errors.editDormData?.description">
                                            <i class="fa-solid fa-circle-exclamation me-1"></i> {{
                                            errors.editDormData.description[0] }}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <h6 class="fw-bold mb-3 text-dark d-flex align-items-center gap-2">
                                        <i class="fa-solid fa-address-book text-primary"></i> Contact & Capacity
                                    </h6>

                                    <div class="form-floating mb-3">
                                        <input type="email"
                                            class="form-control rounded-3 border-light-subtle shadow-none"
                                            id="contact_email" v-model="editDormData.contactEmail" placeholder="Email">
                                        <label for="contact_email">Contact Email</label>
                                    </div>

                                    <div class="row g-2">
                                        <div class="col-6">
                                            <div class="form-floating mb-3">
                                                <input type="tel"
                                                    class="form-control rounded-3 border-light-subtle shadow-none"
                                                    id="contact_phone" v-model="editDormData.contactPhone"
                                                    placeholder="Phone">
                                                <label for="contact_phone">Phone</label>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-floating mb-3">
                                                <input type="tel"
                                                    class="form-control rounded-3 border-light-subtle shadow-none"
                                                    id="gcash" v-model="editDormData.gcashNumber" placeholder="GCash">
                                                <label for="gcash">GCash No.</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-floating mb-3">
                                        <select class="form-select rounded-3 border-light-subtle shadow-none"
                                            id="occupancy_type" v-model="editDormData.occupancyType">
                                            <option value="Male only">Male only</option>
                                            <option value="Female only">Female only</option>
                                            <option value="Mixed (Male & Female – separate floors)">Mixed (Separate
                                                Floors)</option>
                                            <option value="Mixed (Unspecified)">Mixed (Unspecified)</option>
                                        </select>
                                        <label for="occupancy_type">Occupancy Policy</label>
                                    </div>

                                    <div class="p-3 border rounded-4 bg-light text-center mb-3 shadow-sm">
                                        <label
                                            class="fw-bold small text-muted mb-2 d-block text-uppercase letter-spacing-1">Available
                                            Rooms</label>
                                        <div class="d-flex align-items-center justify-content-center gap-3">
                                            <button type="button"
                                                class="btn btn-white border rounded-circle shadow-sm icon-btn"
                                                @click="updatedecreamnentRooms()">
                                                <i class="fa-solid fa-minus text-danger"></i>
                                            </button>
                                            <span class="fs-4 fw-bold text-dark mx-2">{{ editDormData.totalRooms
                                                }}</span>
                                            <button type="button"
                                                class="btn btn-white border rounded-circle shadow-sm icon-btn"
                                                @click="updateincreamentRooms()">
                                                <i class="fa-solid fa-plus text-success"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <h6 class="fw-bold mb-3 text-dark d-flex align-items-center gap-2">
                                        <i class="fa-solid fa-list-check text-primary"></i> Features & Rules
                                    </h6>

                                    <div class="accordion" id="dynamicLists">
                                        <div class="card border rounded-4 mb-3 shadow-sm overflow-hidden">
                                            <div
                                                class="card-header bg-white border-0 py-3 px-3 d-flex justify-content-between align-items-center">
                                                <span class="fw-bold small text-dark"><i
                                                        class="fa-solid fa-wifi me-2"></i>Amenities</span>
                                                <button type="button"
                                                    class="btn btn-sm btn-primary-subtle rounded-pill px-3 py-1"
                                                    @click="addnewAmenity()">
                                                    <i class="fa-solid fa-plus me-1"></i> Add
                                                </button>
                                            </div>
                                            <div class="card-body p-2 pt-0 max-height-list">
                                                <div v-for="amenity in editDormData.amenities" :key="amenity.id"
                                                    class="d-flex align-items-center justify-content-between p-2 mb-2 bg-light rounded-3 animate-in">
                                                    <span class="small fw-medium text-secondary truncate-text px-2">{{
                                                        amenity.aminityName }}</span>
                                                    <button class="btn btn-link text-danger p-0 px-2"
                                                        @click.prevent="deleteAmenity(amenity.pivot.id)">
                                                        <i class="fa-solid fa-trash-can small"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="card border rounded-4 shadow-sm overflow-hidden">
                                            <div
                                                class="card-header bg-white border-0 py-3 px-3 d-flex justify-content-between align-items-center">
                                                <span class="fw-bold small text-dark"><i
                                                        class="fa-solid fa-gavel me-2"></i>Rules</span>
                                                <button type="button"
                                                    class="btn btn-sm btn-primary-subtle rounded-pill px-3 py-1"
                                                    @click="addNewRule()">
                                                    <i class="fa-solid fa-plus me-1"></i> Add
                                                </button>
                                            </div>
                                            <div class="card-body p-2 pt-0 max-height-list">
                                                <div v-for="rule in editDormData.rules_and_policy" :key="rule.id"
                                                    class="d-flex align-items-center justify-content-between p-2 mb-2 bg-light rounded-3 animate-in">
                                                    <span class="small fw-medium text-secondary truncate-text px-2">{{
                                                        rule.rulesName }}</span>
                                                    <button class="btn btn-link text-danger p-0 px-2"
                                                        @click.prevent="deleteRulesAndPolicies(rule.pivot.id)">
                                                        <i class="fa-solid fa-trash-can small"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div
                            class="modal-footer border-0 bg-light p-4 d-flex justify-content-between align-items-center">
                            <button type="button" @click="updateImages()"
                                class="btn btn-dark rounded-3 px-4 shadow-sm fw-bold">
                                <i class="bi bi-images me-2"></i> Manage Photos
                            </button>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-white border px-4 rounded-3 fw-bold shadow-sm"
                                    @click="VisibleUpdateModal = false">Cancel</button>
                                <button type="submit" class="btn btn-primary px-5 rounded-3 fw-bold shadow-sm">Save
                                    Changes</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Update Map View -->
        <div v-if="UpdateVisibleMap" class="modal fade show d-block w-100" tabindex="-1"
            style="background-color: rgba(15, 23, 42, 0.8); backdrop-filter: blur(6px);"
            @click.self="UpdateVisibleMap = false">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">

                    <div class="modal-header border-0 bg-white pt-4 px-4 pb-2">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-success-subtle p-2 rounded-3 text-success">
                                <i class="fa-solid fa-map-location-dot fs-4"></i>
                            </div>
                            <div>
                                <h5 class="modal-title fw-bold text-dark mb-0">Pin Dorm Location</h5>
                                <p class="text-muted small mb-0">Drag the marker or click to set the exact coordinates
                                </p>
                            </div>
                        </div>
                        <button type="button" class="btn-close shadow-none" @click="UpdateVisibleMap = false"
                            aria-label="Close"></button>
                    </div>

                    <div class="modal-body p-4 bg-white">
                        <div class="position-relative">
                            <div id="map" class="shadow-sm border border-light-subtle"
                                style="height: 450px; width: 100%; border-radius: 16px; z-index: 1;">
                            </div>

                            <div class="position-absolute top-0 start-0 m-3" style="z-index: 1000;">
                                <span
                                    class="badge bg-white text-dark shadow-sm border py-2 px-3 rounded-pill fw-medium">
                                    <i class="fa-solid fa-crosshairs text-primary me-1"></i> Precise Location Mode
                                </span>
                            </div>
                        </div>

                        <div class="mt-4 d-flex justify-content-between align-items-center">
                            <div class="text-muted small">
                                <i class="fa-solid fa-circle-info me-1"></i> This will automatically update the address
                                text field.
                            </div>
                            <button type="button" class="btn btn-primary rounded-3 px-5 fw-bold shadow-sm"
                                @click="UpdateVisibleMap = false">
                                Confirm Location
                            </button>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <!-- Display Data Modal -->
        <div v-if="VisibleDisplayDataModal" class="modal fade show d-block w-100" tabindex="-1"
            style="background-color: rgba(15, 23, 42, 0.8); backdrop-filter: blur(8px);"
            @click.self="VisibleDisplayDataModal = false">
            <div class="modal-dialog modal-xl modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">

                    <div class="modal-header border-0 bg-white pt-4 px-4 pb-0">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-info-subtle p-2 rounded-3 text-info">
                                <i class="fa-solid fa-circle-info fs-4"></i>
                            </div>
                            <div>
                                <h5 class="modal-title fw-bold text-dark mb-0" id="tenantModalLabel">Dormitory Profile
                                </h5>
                                <p class="text-muted small mb-0">Detailed overview of property assets and feedback</p>
                            </div>
                        </div>
                        <button type="button" class="btn-close shadow-none"
                            @click="VisibleDisplayDataModal = false"></button>
                    </div>

                    <div class="modal-body p-4" style="max-height: 80vh; overflow-y: auto;">
                        <div class="container-fluid">

                            <div class="row g-4 mb-5">
                                <div class="col-lg-7">
                                    <div class="position-relative rounded-4 overflow-hidden shadow-sm bg-light"
                                        style="height: 400px;">
                                        <img :src="currentMainImage" class="w-100 h-100" style="object-fit: cover;"
                                            alt="Main View">
                                        <div
                                            class="position-absolute bottom-0 start-0 w-100 p-3 bg-gradient-dark text-white">
                                            <h4 class="fw-bold mb-0">{{ selectedDorm?.dormName }}</h4>
                                            <small class="opacity-75"><i class="fa-solid fa-location-dot me-1"></i> {{
                                                selectedDorm?.address }}</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-5">
                                    <div class="d-flex flex-column h-100 gap-3">
                                        <h6 class="fw-bold text-uppercase small text-muted ls-wide">Gallery Preview</h6>
                                        <div class="row g-2">
                                            <div v-if="selectedDorm?.images?.mainImage" class="col-4">
                                                <img :src="selectedDorm.images.mainImage"
                                                    @click="changeMainImage(selectedDorm.images.mainImage)"
                                                    class="img-fluid rounded-3 cursor-pointer hover-opacity border shadow-sm"
                                                    style="height: 80px; width: 100%; object-fit: cover;">
                                            </div>
                                            <div v-if="selectedDorm?.images?.secondaryImage" class="col-4">
                                                <img :src="selectedDorm.images.secondaryImage"
                                                    @click="changeMainImage(selectedDorm.images.secondaryImage)"
                                                    class="img-fluid rounded-3 cursor-pointer hover-opacity border shadow-sm"
                                                    style="height: 80px; width: 100%; object-fit: cover;">
                                            </div>
                                            <div v-if="selectedDorm?.images?.thirdImage" class="col-4">
                                                <img :src="selectedDorm.images.thirdImage"
                                                    @click="changeMainImage(selectedDorm.images.thirdImage)"
                                                    class="img-fluid rounded-3 cursor-pointer hover-opacity border shadow-sm"
                                                    style="height: 80px; width: 100%; object-fit: cover;">
                                            </div>
                                        </div>

                                        <div class="card border-0 bg-light rounded-4 p-3 mt-auto">
                                            <div class="row text-center">
                                                <div class="col-6 border-end">
                                                    <p class="text-muted small mb-1">Total Rooms</p>
                                                    <h5 class="fw-bold mb-0 text-primary">{{ selectedDorm?.totalRooms }}
                                                    </h5>
                                                </div>
                                                <div class="col-6">
                                                    <p class="text-muted small mb-1">Reviews</p>
                                                    <h5 class="fw-bold mb-0 text-primary">{{ totalReviews }}</h5>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="card border-0 shadow-sm rounded-4 h-100">
                                        <div class="card-body p-4">
                                            <h6 class="fw-bold mb-4 border-bottom pb-2 text-primary">Essential Details
                                            </h6>

                                            <div class="mb-4">
                                                <label class="text-muted small d-block mb-1">Description</label>
                                                <p class="text-dark">{{ selectedDorm?.description || 'No description provided.' }}</p>
                                            </div>

                                            <div class="row g-3">
                                                <div class="col-6">
                                                    <label class="text-muted small d-block mb-1">Occupancy</label>
                                                    <span
                                                        class="badge bg-secondary-subtle text-secondary px-3 py-2 rounded-pill">{{
                                                        selectedDorm?.occupancyType }}</span>
                                                </div>
                                                <div class="col-6">
                                                    <label class="text-muted small d-block mb-1">Building</label>
                                                    <span
                                                        class="badge bg-secondary-subtle text-secondary px-3 py-2 rounded-pill">{{
                                                        selectedDorm?.buildingType }}</span>
                                                </div>
                                            </div>

                                            <div class="mt-4">
                                                <label class="text-muted small d-block mb-2">Amenities</label>
                                                <div class="d-flex flex-wrap gap-2">
                                                    <span v-for="amenity in selectedDorm?.amenities" :key="amenity.id"
                                                        class="badge bg-white border text-dark fw-normal px-3 py-2 rounded-3 shadow-sm">
                                                        <i class="fa-solid fa-check text-success me-1"></i> {{
                                                        amenity.aminityName }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                                        <div class="card-body p-4">
                                            <h6 class="fw-bold mb-4 border-bottom pb-2 text-primary">Contact & Payment
                                            </h6>

                                            <div class="d-flex align-items-center mb-3">
                                                <div class="bg-primary-subtle p-2 rounded-3 text-primary me-3">
                                                    <i class="fa-solid fa-envelope"></i>
                                                </div>
                                                <div>
                                                    <small class="text-muted d-block">Email Address</small>
                                                    <span class="fw-medium text-dark">{{ selectedDorm?.contactEmail
                                                        }}</span>
                                                </div>
                                            </div>

                                            <div class="d-flex align-items-center mb-3">
                                                <div class="bg-primary-subtle p-2 rounded-3 text-primary me-3">
                                                    <i class="fa-solid fa-phone"></i>
                                                </div>
                                                <div>
                                                    <small class="text-muted d-block">Phone Number</small>
                                                    <span class="fw-medium text-dark">{{ selectedDorm?.contactPhone
                                                        }}</span>
                                                </div>
                                            </div>

                                            <div
                                                class="bg-light rounded-4 p-3 d-flex align-items-center justify-content-between">
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-primary p-2 rounded-3 text-white me-3">
                                                        <i class="fa-solid fa-wallet"></i>
                                                    </div>
                                                    <h6 class="fw-bold mb-0">GCash Number</h6>
                                                </div>
                                                <span class="fs-5 fw-bold text-primary">{{ selectedDorm?.gcashNumber
                                                    }}</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="card border-0 shadow-sm rounded-4">
                                        <div class="card-body p-4">
                                            <h6 class="fw-bold mb-3 text-primary">Rules & Policies</h6>
                                            <ul class="list-unstyled mb-0">
                                                <li v-for="rule in selectedDorm?.rules_and_policy" :key="rule.id"
                                                    class="mb-2 d-flex align-items-start">
                                                    <i class="fa-solid fa-circle-info text-warning mt-1 me-2"></i>
                                                    <span class="text-secondary">{{ rule.rulesName }}</span>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-5">
                                <div class="d-flex align-items-center justify-content-between mb-4 border-bottom pb-3"
                                    @click="showReviews = !showReviews" style="cursor:pointer;">
                                    <h5 class="fw-bold mb-0">
                                        <i class="fa-solid fa-star text-warning me-2"></i> Tenant Reviews
                                        <span class="badge bg-light text-primary ms-2">{{ totalReviews }}</span>
                                    </h5>
                                    <i class="fa-solid" :class="showReviews ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
                                </div>

                                <div v-if="showReviews" class="row g-3 fade-in">
                                    <div v-for="review in reviews" :key="review.id" class="col-12">
                                        <div class="card border-0 bg-light-subtle rounded-4 p-4 shadow-sm">
                                            <div class="d-flex gap-3">
                                                <img v-if="review.profileImage" :src="review.profileImage"
                                                    class="rounded-circle shadow-sm"
                                                    style="width:55px; height:55px; object-fit:cover; border: 3px solid white;">
                                                <div class="flex-grow-1">
                                                    <div class="d-flex justify-content-between align-items-start">
                                                        <div>
                                                            <h6 class="fw-bold mb-0">{{ review.firstname }} {{
                                                                review.lastname }}</h6>
                                                            <div class="text-warning small my-1">
                                                                <i class="fa-solid fa-star" v-for="n in 5" :key="n"
                                                                    :class="n <= review.stars ? 'text-warning' : 'text-muted opacity-25'"></i>
                                                            </div>
                                                        </div>
                                                        <small class="text-muted">{{ review.created_at }}</small>
                                                    </div>
                                                    <p class="text-secondary mt-2 mb-0 italic">"{{ review.comment }}"
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div v-if="VisibleImagePostModal" class="modal fade show d-block w-100" tabindex="-1"
            style="background-color: rgba(15, 23, 42, 0.8); backdrop-filter: blur(8px);">
            <div class="modal-dialog modal-xl modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">

                    <div class="modal-header border-0 bg-white pt-4 px-4 pb-0">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-primary-subtle p-2 rounded-3 text-primary">
                                <i class="fa-solid fa-images fs-4"></i>
                            </div>
                            <div>
                                <h5 class="modal-title fw-bold text-dark mb-0">Upload Dormitory Gallery</h5>
                                <p class="text-muted small mb-0">Step {{ currentStep + 1 }} of {{ steps.length }}</p>
                            </div>
                        </div>
                        <button type="button" class="btn-close shadow-none"
                            @click="VisibleImagePostModal = false"></button>
                    </div>

                    <div class="modal-body bg-white p-4">
                        <div class="container mx-auto">

                            <div class="nav-pills w-100 mb-4">
                                <ul class="nav justify-content-center gap-2">
                                    <li v-for="(step, index) in steps" :key="index">
                                        <button class="btn px-4 py-2 rounded-pill fw-medium transition-all"
                                            :class="currentStep === index ? 'btn-primary shadow' : 'btn-light text-muted border'"
                                            :disabled="index > currentStep">
                                            <span class="me-2 opacity-75">{{ index + 1 }}.</span> {{ step }}
                                        </button>
                                    </li>
                                </ul>
                            </div>

                            <div v-if="currentStep === 0" class="fade-in">
                                <div class="border-2 border-dashed border-secondary-subtle rounded-4 p-5 mb-3 text-center bg-light-subtle shadow-sm"
                                    style="cursor: pointer; transition: transform 0.2s;"
                                    onmouseover="this.style.transform='translateY(-2px)'"
                                    onmouseout="this.style.transform='translateY(0)'" @click="triggerRoomImage1">

                                    <input ref="RoomsImages1Input" class="d-none" type="file" accept="image/*"
                                        @change="handleroomImage1" />

                                    <div class="py-3">
                                        <div class="mb-3 text-primary opacity-50">
                                            <i class="fa-solid fa-cloud-arrow-up fa-3x"></i>
                                        </div>
                                        <h5 class="fw-bold text-dark mb-1">Upload Main Dorm Image</h5>
                                        <p class="text-muted small">JPG, PNG or GIF – Max 5MB</p>
                                    </div>
                                </div>
                                <p v-if="errors.roomImage1File" class="text-danger text-center small fw-bold">{{
                                    errors.roomImage1File[0] }}</p>

                                <div v-if="roomImage1Preview"
                                    class="card border-0 shadow-sm rounded-4 overflow-hidden mx-auto mb-3"
                                    style="max-width: 500px;">
                                    <img :src="roomImage1Preview" class="card-img-top"
                                        style="max-height: 300px; object-fit: cover;" />
                                    <div class="card-body bg-white text-center">
                                        <button type="button" @click="removeRoomImages1"
                                            class="btn btn-outline-danger btn-sm rounded-pill px-4">
                                            <i class="fa-solid fa-trash-can me-1"></i> Remove Image
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div v-if="currentStep === 1" class="fade-in">
                                <div class="border-2 border-dashed border-secondary-subtle rounded-4 p-5 mb-3 text-center bg-light-subtle shadow-sm"
                                    style="cursor: pointer;" @click="triggerRoomImage2">

                                    <input ref="RoomsImages2Input" class="d-none" type="file" accept="image/*"
                                        @change="handleroomImage2" />

                                    <div class="py-3">
                                        <div class="mb-3 text-primary opacity-50">
                                            <i class="fa-solid fa-camera-retro fa-3x"></i>
                                        </div>
                                        <h5 class="fw-bold text-dark mb-1">Upload Room Image 2</h5>
                                        <p class="text-muted small">Showcase the living space or amenities</p>
                                    </div>
                                </div>
                                <p v-if="errors.roomImage2File" class="text-danger text-center small fw-bold">{{
                                    errors.roomImage2File[0] }}</p>

                                <div v-if="roomImage2Preview"
                                    class="card border-0 shadow-sm rounded-4 overflow-hidden mx-auto mb-3"
                                    style="max-width: 500px;">
                                    <img :src="roomImage2Preview" class="card-img-top"
                                        style="max-height: 300px; object-fit: cover;" />
                                    <div class="card-body bg-white text-center">
                                        <button type="button" @click="removeRoomImages2"
                                            class="btn btn-outline-danger btn-sm rounded-pill px-4">
                                            <i class="fa-solid fa-trash-can me-1"></i> Remove Image
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div v-if="currentStep === 2" class="fade-in">
                                <div class="border-2 border-dashed border-secondary-subtle rounded-4 p-5 mb-3 text-center bg-light-subtle shadow-sm"
                                    style="cursor: pointer;" @click="triggerRoomImage3">

                                    <input ref="RoomsImages3Input" class="d-none" type="file" accept="image/*"
                                        @change="handleroomImage3" />

                                    <div class="py-3">
                                        <div class="mb-3 text-primary opacity-50">
                                            <i class="fa-solid fa-expand fa-3x"></i>
                                        </div>
                                        <h5 class="fw-bold text-dark mb-1">Upload Room Image 3</h5>
                                        <p class="text-muted small">Add a final view of the dormitory</p>
                                    </div>
                                </div>
                                <p v-if="errors.roomImage3File" class="text-danger text-center small fw-bold">{{
                                    errors.roomImage3File[0] }}</p>

                                <div v-if="roomImage3Preview"
                                    class="card border-0 shadow-sm rounded-4 overflow-hidden mx-auto mb-3"
                                    style="max-width: 500px;">
                                    <img :src="roomImage3Preview" class="card-img-top"
                                        style="max-height: 300px; object-fit: cover;" />
                                    <div class="card-body bg-white text-center">
                                        <button type="button" @click="removeRoomImages3"
                                            class="btn btn-outline-danger btn-sm rounded-pill px-4">
                                            <i class="fa-solid fa-trash-can me-1"></i> Remove Image
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mt-5 pt-3 border-top">
                                <button type="button" class="btn btn-light fw-bold text-muted px-4" @click="prevStep"
                                    :disabled="currentStep === 0">
                                    <i class="fa-solid fa-chevron-left me-2"></i> Previous
                                </button>

                                <div v-if="currentStep === steps.length - 1" class="text-center">
                                    <button class="btn btn-success px-5 fw-bold shadow-sm rounded-3"
                                        @click="AddnewDorm">
                                        Submit All Details <i class="fa-solid fa-check-circle ms-2"></i>
                                    </button>
                                </div>

                                <button v-else type="button" class="btn btn-primary px-5 fw-bold shadow-sm rounded-3"
                                    @click="nextStep" :disabled="currentStep === steps.length - 1">
                                    Next <i class="fa-solid fa-chevron-right ms-2"></i>
                                </button>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--Update Images-->
        <div v-if="VisibleUpdateImagePostModal" class="modal fade show d-block w-100" tabindex="-1"
            style="background-color: rgba(15, 23, 42, 0.8); backdrop-filter: blur(8px);">
            <div class="modal-dialog modal-xl modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">

                    <div class="modal-header border-0 bg-white pt-4 px-4 pb-0">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-warning-subtle p-2 rounded-3 text-warning">
                                <i class="fa-solid fa-pen-to-square fs-4"></i>
                            </div>
                            <div>
                                <h5 class="modal-title fw-bold text-dark mb-0">Update Dormitory Photos</h5>
                                <p class="text-muted small mb-0">Modifying step {{ editcurrentStep + 1 }} of {{
                                    steps.length }}</p>
                            </div>
                        </div>
                        <button type="button" class="btn-close shadow-none"
                            @click="VisibleUpdateImagePostModal = false"></button>
                    </div>

                    <div class="modal-body bg-white p-4">
                        <div class="container mx-auto">

                            <div class="nav-pills w-100 mb-4">
                                <ul class="nav justify-content-center gap-2">
                                    <li v-for="(step, index) in steps" :key="index">
                                        <button class="btn px-4 py-2 rounded-pill fw-medium transition-all"
                                            :class="editcurrentStep === index ? 'btn-primary shadow' : 'btn-light text-muted border'"
                                            :disabled="index > editcurrentStep">
                                            <span class="me-1 opacity-75">{{ index + 1 }}.</span> {{ step }}
                                        </button>
                                    </li>
                                </ul>
                            </div>

                            <div v-if="editcurrentStep === 0" class="fade-in">
                                <div class="border-2 border-dashed border-secondary-subtle rounded-4 p-5 mb-4 text-center bg-light-subtle shadow-sm-hover"
                                    style="cursor: pointer; transition: all 0.2s;" @click="edittriggerRoomImage1">

                                    <input ref="editRoomsImages1Input" class="d-none" type="file" accept="image/*"
                                        @change="edithandleroomImage1" />

                                    <div class="py-2">
                                        <i class="fa-solid fa-cloud-arrow-up fa-3x text-primary opacity-50 mb-3"></i>
                                        <h5 class="fw-bold text-dark mb-1">Update Main Room Image</h5>
                                        <p class="text-muted small mb-0">Click to browse or drag and drop a new file</p>
                                    </div>
                                </div>

                                <div v-if="editDormData.roomImage1Preview || editDormData.roomImage1"
                                    class="text-center">
                                    <div
                                        class="position-relative d-inline-block rounded-4 shadow-sm overflow-hidden border">
                                        <img :src="editDormData.roomImage1Preview || editDormData.roomImage1"
                                            alt="Room Image 1" class="img-fluid"
                                            style="max-height: 300px; width: auto;" />
                                        <div class="p-2 bg-light border-top">
                                            <button type="button" @click="editremoveRoomImages1"
                                                class="btn btn-link text-danger fw-bold text-decoration-none small">
                                                <i class="fa-solid fa-trash-can me-1"></i> Remove Current Image
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div v-if="editcurrentStep === 1" class="fade-in">
                                <div class="border-2 border-dashed border-secondary-subtle rounded-4 p-5 mb-4 text-center bg-light-subtle shadow-sm-hover"
                                    style="cursor: pointer;" @click="edittriggerRoomImage2">

                                    <input ref="editRoomsImages2Input" class="d-none" type="file" accept="image/*"
                                        @change="edithandleroomImage2" />

                                    <div class="py-2">
                                        <i class="fa-solid fa-camera-retro fa-3x text-primary opacity-50 mb-3"></i>
                                        <h5 class="fw-bold text-dark mb-1">Update Secondary Room Image</h5>
                                        <p class="text-muted small mb-0">Provide a second angle of the room</p>
                                    </div>
                                </div>

                                <div v-if="editDormData.roomImage2Preview || editDormData.roomImage2"
                                    class="text-center">
                                    <div
                                        class="position-relative d-inline-block rounded-4 shadow-sm overflow-hidden border">
                                        <img :src="editDormData.roomImage2Preview || editDormData.roomImage2"
                                            alt="Room Image 2" class="img-fluid" style="max-height: 300px;" />
                                        <div class="p-2 bg-light border-top">
                                            <button type="button" @click="editremoveRoomImages2"
                                                class="btn btn-link text-danger fw-bold text-decoration-none small">
                                                <i class="fa-solid fa-trash-can me-1"></i> Remove Current Image
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div v-if="editcurrentStep === 2" class="fade-in">
                                <div class="border-2 border-dashed border-secondary-subtle rounded-4 p-5 mb-4 text-center bg-light-subtle shadow-sm-hover"
                                    style="cursor: pointer;" @click="edittriggerRoomImage3">

                                    <input ref="editRoomsImages3Input" class="d-none" type="file" accept="image/*"
                                        @change="edithandleroomImage3" />

                                    <div class="py-2">
                                        <i class="fa-solid fa-images fa-3x text-primary opacity-50 mb-3"></i>
                                        <h5 class="fw-bold text-dark mb-1">Update Third Room Image</h5>
                                        <p class="text-muted small mb-0">A final high-quality shot of the facilities</p>
                                    </div>
                                </div>

                                <div v-if="editDormData.roomImage3Preview || editDormData.roomImage3"
                                    class="text-center">
                                    <div
                                        class="position-relative d-inline-block rounded-4 shadow-sm overflow-hidden border">
                                        <img :src="editDormData.roomImage3Preview || editDormData.roomImage3"
                                            alt="Room Image 3" class="img-fluid" style="max-height: 300px;" />
                                        <div class="p-2 bg-light border-top">
                                            <button type="button" @click="editremoveRoomImages3"
                                                class="btn btn-link text-danger fw-bold text-decoration-none small">
                                                <i class="fa-solid fa-trash-can me-1"></i> Remove Current Image
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mt-5 pt-3 border-top">
                                <button type="button" class="btn btn-light fw-bold text-muted px-4 rounded-3"
                                    @click="updateprevStep" :disabled="editcurrentStep === 0">
                                    <i class="fa-solid fa-arrow-left me-2"></i> Previous
                                </button>

                                <div v-if="editcurrentStep === steps.length - 1">
                                    <button class="btn btn-success px-5 fw-bold shadow-sm rounded-3 py-2"
                                        @click="editImages">
                                        Save Changes <i class="fa-solid fa-floppy-disk ms-2"></i>
                                    </button>
                                </div>

                                <button v-else type="button"
                                    class="btn btn-primary px-5 fw-bold shadow-sm rounded-3 py-2"
                                    @click="updatenextStep" :disabled="editcurrentStep === steps.length - 1">
                                    Continue <i class="fa-solid fa-arrow-right ms-2"></i>
                                </button>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <Modalconfirmation ref="modal" />
    <Toastcomponents ref="toast" />


    <!-- Modal Footer -->

</template>

<script>
import axios from 'axios';
import Toastcomponents from '@/components/Toastcomponents.vue';
import Loader from '@/components/loader.vue';
import Modalconfirmation from '@/components/modalconfirmation.vue';
import NotificationList from '@/components/notifications.vue';
import { debounce } from 'lodash';


export default {
    components: {
        Toastcomponents,
        Loader,
        Modalconfirmation,
        NotificationList
    },
    name: "MapView",
    data() {
        return {
            landlord_id: '',
            searchTerm: '',

            debouncedSearchTerm: '',
            selectedLocation: '',
            selectedAvailability: '',
            VisibleAddModal: false,
            VisibleMap: false,
            UpdateVisibleMap: false,
            VisibleDeleteModal: false,
            VisibleUpdateModal: false,
            VisibleDisplayDataModal: false,
            VisibleImagePostModal: false,
            VisibleUpdateImagePostModal: false,
            amenitiesModal: false,
            steps: ["Upload Images 1 ", "Upload Images 2", "Upload Images 3"],
            rulesandpoliciesModal: false,
            currentStep: 0,
            roomImage1Preview: "",
            roomImage1File: "",
            roomImage2Preview: "",
            roomImage2File: "",
            roomImage3Preview: "",
            roomImage3File: "",
            dorm_name: "",
            address: "",
            description: "",
            total_rooms: 1,
            contact_email: "",
            contact_phone: "",
            contact_phone: "",
            availability: "",
            occupancy_type: "",
            building_type: "",
            longitude: "",
            latitude: "",
            amenities: [''],
            inputamenities: '',
            gcashNumber: '',
            rules: [''],
            inputrules: '',
            errors: {},
            errorsEdit: {},
            dorms: [],
            dormId: '',
            selectedDorm: null,
            currentDormId: null,
            currntamenitiesId: null,
            editDormData: {
                dorm_id: null,
                dormName: "",
                address: "",
                description: "",
                totalRooms: "",
                contactEmail: "",
                contactPhone: "",
                availability: "",
                occupancyType: "",
                buildingType: "",
                latitude: "",
                longitude: "",
                newAmenities: '',
                roomImage1: '',
                roomImage1Preview: "",
                roomImage1File: "",
                roomImage2: '',
                roomImage2Preview: "",
                roomImage2File: "",
                roomImage3: '',
                roomImage3Preview: "",
                roomImage3File: "",
                gcashNumber: '',
                image_id: "",
                images: {
                    main_image: null,
                    secondary_image: null,
                    third_image: null,
                    image_id: null,
                }
            },
            editcurrentStep: 0,
            lastPage: 1,
            currentPage: 1,
            newAmenity: '',
            newrules: "",
            notifications: [],
            currentMainImage: null,
            isVerified: false,
            firstname: '',
            lastname: '',
            profilePic: '',
            averageRating: 0,
            average_rating: 0,
            average_stars: '',
            reviews: [],       // load from API
            totalReviews: 0,
            showReviews: false,


        };
    },
    methods: {
        async getlandlordVerifiedStatus() {
            const res = await axios.get('/getlandlordVerifiedStatus');
            if (res.data.status === 'success') {
                this.isVerified = res.data.isVerified;
            } else {
                console.error('Failed to fetch landlord verified status');
                this.isVerified = false;
            }
        },
        goToVerificationPage() {
            window.location.href = '/paymentLandlord/' + this.landlord_id;
        },
        modalconfirmation() {
            this.$refs.modal.visible = true;

        },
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
        handlePagination(page) {
            this.currentPage = page;

            if (this.filterMode === 'search') {
                this.fetchDorms(page, this.searchTerm.toLowerCase());
            } else if (this.filterMode === 'location') {
                this.dropdownLocation(page);
            } else if (this.filterMode === 'availability') {
                this.dropdownAvailability(page);
            }
            else {
                // default fallback
                this.fetchDorms(page);
            }
        },

        //list of dormitories and search
        async fetchDorms(page = 1, term = '') {
            this.$refs.loader.loading = true;
            try {
                const response = await axios.get('/SearchDorms', {
                    params: { page, search: term },
                    headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') }
                });

                if (response.data.status === "success") {
                    this.dorms = response.data.dorms.data;
                    this.currentPage = response.data.dorms.current_page;
                    this.lastPage = response.data.dorms.last_page;
                    this.$refs.loader.loading = false;
                    this.selectedAvailability = '';
                    this.selectedLocation = '';

                } else {
                    console.error("Failed to fetch dorms:", response.data.message);
                }
            } catch (error) {
                console.error("Error fetching dorms:", error);
            } finally {
                this.$refs.loader.loading = false;
                ;
            }
        },

        async dropdownLocation(page = 1) {
            this.$refs.loader.loading = true;
            try {
                const response = await axios.get('/filter-locations', {
                    params: { page: this.currentPage, location: this.selectedLocation },
                    headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') }
                });
                if (response.data.status === "success") {
                    this.$refs.loader.loading = false;

                    this.dorms = response.data.dorms.data;
                    this.currentPage = response.data.dorms.current_page;
                    this.lastPage = response.data.dorms.last_page;
                } else {
                    console.error("Failed to fetch dorms by location:", response.data.message);
                    this.$refs.loader.loading = false;

                }
            }
            catch (error) {
                console.error("Error fetching dorms by location:", error);
                this.$refs.loader.loading = false;

            } finally {
                this.$refs.loader.loading = false;
            }

        },
        async dropdownAvailability(page = 1) {
            this.$refs.loader.loading = true;
            const response = await axios.get('/filter-availability', {
                params: { page: this.currentPage, availability: this.selectedAvailability },
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') }
            });
            if (response.data.status === "success") {
                this.dorms = response.data.dorms.data;
                this.currentPage = response.data.dorms.current_page;
                this.lastPage = response.data.dorms.last_page;
                this.$refs.loader.loading = false;

            } else {
                console.error("Failed to fetch dorms by availability:", response.data.message);
                this.$refs.loader.loading = false;
            }
        },
        //view Dorm data
        async viewDorm(dormId) {
            this.$refs.loader.loading = true;
            try {
                const response = await axios.get(`/view-dorm/${dormId}`, {
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });
                if (response.data.status === "success") {
                    this.$refs.loader.loading = false;
                    this.selectedDorm = response.data.dorm;
                    this.VisibleDisplayDataModal = true;
                    this.totalReviews = response.data.total_reviews;

                    // Add these lines
                    this.average_rating = response.data.average_rating;
                    this.average_stars = response.data.average_stars;
                    this.reviews = response.data.reviews;
                } else {
                    console.error("Failed to fetch dorm details:", response.data.message);
                }

            } catch (error) {
                console.error("Error fetching dorm details:", error);
            } finally {
                this.$refs.loader.loading = false;
            }
        },
        //end view doorm
        fill() {
            this.dorm_name = " ";
            this.address = " ";
            this.description = " ";
            this.total_rooms = 1;
            this.contact_email = " ";
            this.contact_phone = " ";
            this.rules = " ";
            this.gcashNumber = " ",
                this.roomImage1File = ' ';
            if (this.$refs.roomImage1Preview) {
                this.$refs.roomImage1Preview.value = ''; // Reset file input
            }

            this.roomImage2File = ' ';
            if (this.$refs.roomImage2Preview) {
                this.$refs.roomImage2Preview.value = ''; // Reset file input
            }
            this.roomImage3Preview = ' ';
            if (this.$refs.roomImage3Preview) {
                this.$refs.roomImage3Preview.value = ''; // Reset file input
            }

            this.currentStep = 0;


        },
        changeMainImage(imageUrl) {
            this.currentMainImage = imageUrl;
        },
        //end fill data
        //redirect rooms page
        ViewRoomsPage() {
            window.location.href = `/landlordRoomManagement/${this.landlord_id}`;
        },
        //end room page
        //functions for adding dormitories
        async AddnewDorm() {
            // this.$refs.loader.loading = true;
            const formData = new FormData();
            formData.append('dorm_name', this.dorm_name);
            formData.append('address', this.address);
            formData.append('description', this.description);
            formData.append('latitude', this.latitude);
            formData.append('longitude', this.longitude);
            formData.append('total_rooms', this.total_rooms);
            formData.append('contact_email', this.contact_email);
            formData.append('contact_phone', this.contact_phone);
            formData.append('availability', this.availability);
            formData.append('occupancy_type', this.occupancy_type);
            formData.append('building_type', this.building_type);
            formData.append('gcashNumber', this.gcashNumber);
            formData.append('roomImage1File', this.roomImage1File);
            formData.append('roomImage2File', this.roomImage2File);
            formData.append('roomImage3File', this.roomImage3File);

            try {
                const confirmed = await this.$refs.modal.show({
                    title: 'Adding Dorm',
                    message: `Are you sure you want to Add Dorm? ${this.dorm_name}`,
                    functionName: 'Add new Dormitory'
                });

                if (!confirmed) {
                    this.$refs.loader.loading = false;
                    return;
                }

                const response = await axios.post('/AddDorm', formData, {
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });

                this.$refs.loader.loading = false;

                if (response.data.status === "success") {
                    this.VisibleAddModal = false;
                    this.$refs.toast.showToast(response.data.message, 'success');
                    this.VisibleImagePostModal = false;
                    this.fill();
                    this.amenitiesModal = true;
                    this.errors = {};
                    this.currentStep = 0;
                    this.dormId = response.data.dormId;
                    await this.fetchDorms(); // Refresh dorm list
                } else {
                    // Handle other statuses if necessary
                    this.$refs.toast.showToast('Failed to add dorm. Please try again.', 'danger');
                    this.$refs.loader.loading = false;  // <== Add this here!

                }

            } catch (error) {
                this.$refs.loader.loading = false;
                if (error.response && error.response.status === 422) {
                    this.errors = error.response.data.errors;
                    this.$refs.loader.loading = false;

                } else if (error.response && error.response.data && error.response.data.errors) {
                    this.errors = error.response.data.errors;
                } else {
                    console.error("Error adding dorm:", error);
                    alert('An error occurred while adding the dorm. Please try again.');
                }
            }
        },

        CloseAddModal() {
            this.VisibleAddModal = false;
            this.fill();
            this.errors = {};
        },
        increamentRooms() {
            this.total_rooms++;
        },
        decreamnentRooms() {
            if (this.total_rooms <= 1) {

            }
            else {
                this.total_rooms--;
            }
        },
        async DisplayModalImages() {
            this.$refs.loader.loading = true;
            const formData = new FormData();
            formData.append('dorm_name', this.dorm_name);
            formData.append('address', this.address);
            formData.append('description', this.description);
            formData.append('total_rooms', this.total_rooms);
            formData.append('contact_email', this.contact_email);
            formData.append('contact_phone', this.contact_phone);
            formData.append('availability', this.availability);
            formData.append('occupancy_type', this.occupancy_type);
            formData.append('building_type', this.building_type);
            formData.append('gcashNumber', this.gcashNumber);


            try {
                const response = await axios.post('/input-text', formData, {
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });

                if (response.data.status === "success") {
                    this.$refs.loader.loading = false;

                    this.VisibleImagePostModal = true;
                    this.errors = {};
                }
            } catch (error) {
                this.$refs.loader.loading = false;

                if (error.response && error.response.status === 422) {
                    console.error("Validation errors:", error.response.data.message);
                    this.errors = error.response.data.message;
                    // this.$refs.toast.showToast(response.data.message, 'danger');
                } else {
                    console.error("An error occurred:", error);
                }
            }
        },
        //Room Images Picture
        handleroomImage1(event) {
            const file = event.target.files[0];
            if (file) {
                // Create object URL and revoke previous one if exists
                if (this.roomImage1Preview) {
                    URL.revokeObjectURL(this.roomImage1Preview);
                }
                this.roomImage1File = file;

                this.roomImage1Preview = URL.createObjectURL(file);
            }
        },
        triggerRoomImage1() {
            if (this.$refs.RoomsImages1Input) {
                this.$refs.RoomsImages1Input.click();
            }
        },

        removeRoomImages1() {
            if (this.roomImage1Preview) {
                URL.revokeObjectURL(this.roomImage1Preview);
            }
            this.roomImage1Preview = null;
            this.roomImage1File = null;
            // Add null check for safety
            if (this.$refs.roomImage1Preview) {
                this.$refs.roomImage1Preview.value = '';
                this.$refs.roomImage1File = '';
            }
        },
        //image 2
        handleroomImage2(event) {
            const file = event.target.files[0];
            if (file) {
                // Create object URL and revoke previous one if exists
                if (this.roomImage2Preview) {
                    URL.revokeObjectURL(this.roomImage2Preview);
                }
                this.roomImage2File = file;

                this.roomImage2Preview = URL.createObjectURL(file);
            }
        },
        triggerRoomImage2() {
            if (this.$refs.RoomsImages2Input) {
                this.$refs.RoomsImages2Input.click();
            }
        },

        removeRoomImages2() {
            if (this.roomImage2Preview) {
                URL.revokeObjectURL(this.roomImage2Preview);
            }
            this.roomImage2Preview = null;
            this.roomImage2File = "";

            // Add null check for safety
            if (this.$refs.roomImage2Preview) {
                this.$refs.roomImage2Preview.value = ''; // Reset file input
            }
        },
        //image 3
        handleroomImage3(event) {
            const file = event.target.files[0];
            if (file) {
                // Create object URL and revoke previous one if exists
                if (this.roomImage3Preview) {
                    URL.revokeObjectURL(this.roomImage3Preview);
                }
                this.roomImage3File = file;


                this.roomImage3Preview = URL.createObjectURL(file);
            }
        },
        triggerRoomImage3() {
            if (this.$refs.RoomsImages3Input) {
                this.$refs.RoomsImages3Input.click();
            }
        },

        removeRoomImages3() {
            if (this.roomImage3Preview) {
                URL.revokeObjectURL(this.roomImage3Preview);
            }
            this.roomImage3Preview = null;
            this.roomImag32File = "";

            // Add null check for safety
            if (this.$refs.roomImage3Preview) {
                this.$refs.roomImage3Preview.value = ''; // Reset file input
            }
        },
        async addnewAmenity() {
            if (!this.editDormData?.newAmenities || this.editDormData.newAmenities.trim() === '') {
                this.errors.editDormData ??= {};
                this.errors.editDormData.newAmenities = ['Please fill in the amenity field before submitting.'];
                return;
            }
            this.errors.amenities = [];

            const confirmed = await this.$refs.modal.show({
                title: 'Adding new Aminity',
                message: `Confirm adding this amenity to your dorm?`,
                functionName: 'Add new Aminity (Optional)'
            });

            if (!confirmed) {
                this.$refs.loader.loading = false;
                return;
            }

            this.$refs.loader.loading = true;
            const formData = new FormData();
            formData.append('amenities', this.editDormData.newAmenities);
            formData.append('dorm_id', this.editDormData.dorm_id);

            try {
                const response = await axios.post('/add-amenities', formData, {
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });

                const res = response.data;

                if (res.status === 'success') {
                    this.$refs.loader.loading = false;

                    this.$refs.toast.showToast(this.editDormData.newAmenities + 'added successfully.');
                    //this.editDormData.newAmenities = '';
                    this.VisibleUpdateModal = false;
                    this.errors = {};
                    this.fetchDorms();

                } else {
                    this.$refs.loader.loading = false;

                    this.errors.amenities = [res.message || 'Failed to add amenity.'];
                    this.$refs.toast.showToast(this.errors.amenities[0], 'error');
                }

            } catch (error) {
                if (error.response && error.response.data) {
                    this.$refs.loader.loading = false;

                    const res = error.response.data;

                    // Laravel's default validation error structure
                    if (res.errors) {
                        this.errors.editDormData ??= {};

                        if (res.errors.amenities) {
                            this.errors.editDormData.amenities = res.errors.amenities;
                            this.$refs.toast.showToast(res.errors.amenities[0], 'error');
                        }

                    } else if (res.message) {

                        this.errors.editDormData ??= {};
                        this.errors.editDormData.newAmenities = [res.message];


                    } else {
                        // Unexpected format
                        this.errors.editDormData ??= {};
                        this.errors.editDormData.amenities = ['An unexpected error occurred.'];
                        this.$refs.toast.showToast('An unexpected error occurred.', 'error');
                    }
                } else {
                    this.errors.editDormData ??= {};
                    this.errors.editDormData.amenities = ['Network or unknown error occurred.'];
                    this.$refs.toast.showToast('Network or unknown error occurred.', 'error');
                }
            }


        },
        addRulesAndPoliciesModal() {
            this.rulesandpoliciesModal = true;
            this.errors = {};
            this.rules = [''];
        },
        async addRulesAndpolicy() {
            const formData = new FormData();
            formData.append('rules', this.rules.join(','));
            formData.append('dorm_id', this.dormId);
            try {
                const confirmed = await this.$refs.modal.show({
                    title: 'Adding Rules and Policies',
                    message: `Are you sure you want to Add Rules and Policies?`,
                    functionName: 'Add new Rules and Policies (Optional)'
                });

                if (!confirmed) {
                    this.$refs.loader.loading = false;
                    return;
                }

                this.$refs.loader.loading = true;

                const response = await axios.post('/add-rules', formData, {
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });

                if (response.data.status === "success") {
                    this.$refs.loader.loading = false;
                    this.$refs.toast.showToast(response.data.message, 'success');
                    this.rules = [''];
                    this.errors = {};
                    this.inputrules = '';
                } else {
                    this.$refs.loader.loading = false;
                    this.$refs.toast.showToast(response.data.message, 'danger');
                }
            } catch (error) {
                this.$refs.loader.loading = false;

                if (error.response && error.response.status === 422) {
                    const validationErrors = error.response.data.message;
                    // let messages = Object.values(validationErrors).flat().join('\n');
                    this.errors.rules = [validationErrors];

                } if (error.response.status === 400) {
                    const message = error.response.data.message || 'Something went wrong.';
                    this.errors.rules = [message];
                }
            }
        },
        async deleteRulesAndPolicies(id) {
            this.rulesId = id;
            const confirmed = await this.$refs.modal.show({
                title: 'Delete Rule',
                message: 'Are you sure you want to delete this Rule?',
                functionName: 'Delete Rule',

            });

            if (!confirmed) return;

            this.$refs.loader.loading = true;
            if (this.rulesId) {

                try {
                    const response = await axios.delete(`/delete-rules/${this.rulesId}`, {
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    });

                    this.$refs.loader.loading = false;

                    if (response.data.status === "success") {
                        this.$refs.toast.showToast(response.data.message, 'success');
                        this.fetchDorms();
                        this.VisibleUpdateModal = false;
                    } else {
                        this.$refs.toast.showToast('Failed to delete rules. Please try again.', 'error');
                    }
                } catch (error) {
                    this.$refs.loader.loading = false;
                    console.error("Error deleting rules:", error);
                    console.log("Deleting rule with ID:", this.rulesId);

                }
            } else {
                console.warn("No dorm ID provided for deleting amenities.");
            }
        },
        async addNewRule() {
            if (!this.newRule === "") {
                this.$refs.toast.showToast('Please enter a rule before adding.', 'danger');
                return;
            }
            this.rules.push(this.newRule);
            this.newRule = '';
            this.errors = {};
            const confirmed = await this.$refs.modal.show({
                title: 'Adding New Rule',
                message: `Are you sure you want to add this rule?`,
                functionName: 'Add new Rule (Optional)'
            });
            if (!confirmed) {
                this.rules.pop();
                return;
            }
            this.$refs.loader.loading = true;
            try {
                const response = await axios.post('/add-rules', {
                    rules: this.newrules,
                    dorm_id: this.editDormData.dorm_id,
                }, {
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });

                if (response.data.status === 'success') {
                    this.$refs.loader.loading = false;
                    this.$refs.toast.showToast(`${this.newrules} added successfully.`, 'success');
                    this.VisibleUpdateModal = false;
                    this.newrules = '';
                } else if (response.data.errors) {
                    this.errors.rules = [response.data.message];
                }

            } catch (error) {
                this.$refs.loader.loading = false;

                // Show Laravel validation or custom error message
                if (error.response && error.response.data) {
                    const res = error.response.data;

                    if (res.errors && res.errors.rules) {
                        this.errors.newrules = res.errors.rules;
                    } else if (res.message) {
                        this.errors.newrules = [res.message];

                        this.$refs.loader.loading = false;
                    } else {
                        this.$refs.toast.showToast('An unexpected error occurred.', 'error');
                        this.$refs.loader.loading = false;
                    }
                } else {
                    this.$refs.toast.showToast('An unexpected error occurred.', 'error');
                    this.$refs.loader.loading = false;

                }
            } finally {
                this.$refs.loader.loading = false;
            }


        },
        async UploadImages1() {
            try {
                this.$refs.loader.loading = true;
                const formData = new FormData();
                formData.append('roomImage1File', this.roomImage1File);
                const response = await axios.post('/upload-main-image', formData, {
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });
                if (response.data.status === "success") {
                    this.currentStep = 1;
                    this.$refs.loader.loading = false;

                }
            }
            catch (error) {
                if (error.response && error.response.status === 422) {
                    // Validation errors from backend
                    this.errors = error.response.data.errors;
                    this.$refs.loader.loading = false;
                } else {
                    // Other errors
                    const message = error.response?.data?.message || 'Something went wrong';
                    this.$refs.toast.showToast(message, 'danger');
                    console.error(error);
                }
            }

            finally {
                this.$refs.loader.loading = false;

            }
        },
        async UploadImages2() {
            try {
                this.$refs.loader.loading = true;

                const formData = new FormData();
                formData.append('roomImage2File', this.roomImage2File);
                const response = await axios.post('/upload-secondary-image', formData, {
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });
                if (response.data.status === "success") {
                    this.$refs.loader.loading = false;
                    this.currentStep = 2;
                }
            }
            catch (error) {
                this.$refs.loader.loading = false;
                if (error.response && error.response.status === 422) {
                    this.errors = error.response.data.errors;
                    this.$refs.loader.loading = false;

                } else {
                    this.$refs.toast.showToast(response.data.messages, 'danger');
                    console.error(error);
                }
            }
            finally {
                this.$refs.loader.loading = false;

            }
        },
        async addAmenity() {

            if (this.amenities.some(a => a.trim() === '')) {
                this.errors.amenities = ['Please fill in all amenity fields before submitting.'];
                return;
            }
            this.errors = {};
            const confirmed = await this.$refs.modal.show({
                title: 'Adding Dorm',
                message: `Are you sure you want to Add Dorm?`,
                functionName: 'Add new Aminity (Optional)'
            });

            if (!confirmed) {
                this.$refs.loader.loading = false;
                return;
            }
            this.$refs.loader.loading = true;


            for (const amenity of this.amenities) {
                try {
                    const response = await axios.post('/add-amenities', {
                        amenities: amenity.trim(),
                        dorm_id: this.dormId,
                    }, {
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    });

                    if (response.data.status === 'success') {
                        this.$refs.loader.loading = false;
                        this.amenities = [''];
                        this.inputamenities = '';
                        this.amenitiesModal = true;

                        this.$refs.toast.showToast(`${amenity} added successfully.`, 'success');
                    } else if (response.data.errors) {
                        this.errors.amenities = [response.data.message];
                    }

                } catch (error) {
                    this.$refs.loader.loading = false;

                    // Show Laravel validation or custom error message
                    if (error.response && error.response.data) {
                        const res = error.response.data;

                        if (res.errors && res.errors.amenities) {
                            this.errors.amenities = res.errors.amenities;
                        } else if (res.message) {
                            this.errors.amenities = [res.message];
                            this.$refs.loader.loading = false;
                        } else {
                            this.$refs.toast.showToast('An unexpected error occurred.', 'error');
                            this.$refs.loader.loading = false;
                        }
                    } else {
                        this.$refs.toast.showToast('An unexpected error occurred.', 'error');
                        this.$refs.loader.loading = false;

                    }
                }
            }
        },
        closeaminitiemodal() {
            this.amenities = [''];
            this.inputamenities = '';
            this.amenitiesModal = false;
            this.errors = {};
            this.addRulesAndPoliciesModal();
        },

        prevStep() {
            if (this.currentStep > 0) {
                this.currentStep--;
            }
        },
        goToStep(index) {
            if (index <= this.currentStep) {
                this.currentStep = index;
            }
        },
        nextStep() {
            if (this.currentStep < this.steps.length - 1) {
                let isValid = true;

                if (this.currentStep === 0) {
                    isValid = this.UploadImages1();



                } else if (this.currentStep === 1) {
                    isValid = this.UploadImages2();
                }
            }
        },
        //end adding function
        //updating dorm functions
        async editDorm(dormId) {
            try {
                this.$refs.loader.loading = true;

                const response = await axios.get(`/view-dorm/${dormId}`);
                if (response.data.status === "success") {
                    this.editDormData = {
                        ...response.data.dorm,
                        dorm_id: dormId,
                        roomImage1Preview: response.data.dorm.images?.mainImage || null,
                        roomImage1: response.data.dorm.images?.mainImage || null,
                        roomImage1File: null,
                        roomImage2Preview: response.data.dorm.images?.secondaryImage || null,
                        roomImage2: response.data.dorm.images?.secondaryImage || null,
                        roomImage2File: null,
                        roomImage3Preview: response.data.dorm.images?.thirdImage || null,
                        roomImage3: response.data.dorm.images?.thirdImage || null,
                        roomImage3File: null,
                        image_id: response.data.dorm.images?.imagesID || null,
                    };
                    this.VisibleUpdateModal = true;
                } else {
                    console.error("Failed to fetch dorm details:", response.data.message);
                    alert("Failed to load dorm details for editing");
                }
            } catch (error) {
                console.error("Error fetching dorm details:", error);
                alert("An error occurred while loading dorm details");
            }
            finally {
                this.$refs.loader.loading = false;
            }
        },
        updateImages() {
            this.VisibleUpdateImagePostModal = true;
        },
        async updateDorm() {
            // Hide spinner

            const formData = new FormData();
            formData.append('dormName', this.editDormData.dormName);
            formData.append('address', this.editDormData.address);
            formData.append('description', this.editDormData.description);
            formData.append('latitude', this.editDormData.latitude);
            formData.append('longitude', this.editDormData.longitude);
            formData.append('totalRooms', this.editDormData.totalRooms);
            formData.append('contactEmail', this.editDormData.contactEmail);
            formData.append('contactPhone', this.editDormData.contactPhone);
            formData.append('availability', this.editDormData.availability);
            formData.append('occupancyType', this.editDormData.occupancyType);
            formData.append('buildingType', this.editDormData.buildingType);
            formData.append('gcashNumber', this.editDormData.gcashNumber);

            try {
                const confirmed = await this.$refs.modal.show({
                    title: 'Update Dorm',
                    message: `Confirm update to this dorm’s information?`,
                    functionName: 'Update Dormitory',
                });

                if (!confirmed) {
                    return;
                }
                this.$refs.loader.loading = true;

                const response = await axios.post(`/UpdateDorm/${this.editDormData.dorm_id}`, formData, {
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });

                // Hide spinner
                if (response.data.status === "success") {
                    this.$refs.toast.showToast(response.data.message, 'success');
                    this.$refs.loader.loading = false;
                    this.VisibleUpdateModal = false;
                    this.errors = {};
                    await this.fetchDorms(); // Refresh dorm list
                }
            } catch (error) {
                this.$refs.loader.loading = false; // Hide spinner

                if (error.response && error.response.status === 422) {
                    if (error.response.data.errors) {
                        // Validation errors from Laravel
                        this.errors.editDormData = error.response.data.errors;

                        console.log('Validation errors:', this.errors);
                    } else if (error.response && error.response.data.message) {
                        this.errors = { general: error.response.data.message };
                        this.$refs.toast.showToast(error.response.data.message, 'error');
                    } else {
                        console.error("Error updating dorm:", error);
                        alert('An unexpected error occurred. Please try again.');
                    }
                } else {
                    console.error("Error updating dorm:", error);
                    alert('An error occurred while updating the dorm. Please try again.');
                }
            }
        },
        updateincreamentRooms() {
            this.editDormData.totalRooms++;
        },
        updatedecreamnentRooms() {
            if (this.editDormData.totalRooms <= 1) {

            }
            else {
                this.editDormData.totalRooms--;
            }
        },
        async editUploadImages1() {
            try {
                this.$refs.loader.loading = true;

                const formData = new FormData();

                if (this.editDormData.roomImage1File) {
                    formData.append('roomImage1File', this.editDormData.roomImage1File);
                    formData.append('isNewImage', 'true');
                } else if (this.editDormData.roomImage1Preview) {
                    formData.append('existingImage', this.editDormData.roomImage1Preview);
                    formData.append('isNewImage', 'false');
                } else {
                    formData.append('existingImage', '');
                    formData.append('isNewImage', 'false');
                }

                const response = await axios.post('/edit-main-image', formData, {
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });

                if (response.data.status === "success") {
                    this.editcurrentStep = 1;
                    this.$refs.loader.loading = false;
                }
            } catch (error) {
                this.$refs.loader.loading = false;
                if (error.response && error.response.status === 422) {
                    const validationErrors = error.response.data.message;
                    let messages = Object.values(validationErrors).flat().join('\n');
                    this.$refs.toast.showToast(messages, 'danger');
                } else {
                    const msg = error.response?.data?.message || error.message || "An error occurred";
                    this.$refs.toast.showToast(msg, 'danger');
                    console.error(error);
                }
            }
        },

        async editUploadImages2() {
            try {
                this.$refs.loader.loading = true;


                const formData = new FormData();
                if (this.editDormData.roomImage2File) {
                    formData.append('roomImage2File', this.editDormData.roomImage2File);
                    formData.append('isNewImage', 'true'); // Optional flag to indicate new image uploaded
                } else if (this.editDormData.roomImage2Preview) {
                    formData.append('existingImage', this.editDormData.roomImage2Preview);
                    formData.append('isNewImage', 'false'); // Optional flag
                } else {
                    formData.append('existingImage', '');
                    formData.append('isNewImage', 'false');
                }
                const response = await axios.post('/edit-secondary-image', formData, {
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });
                if (response.data.status === "success") {
                    this.$refs.loader.loading = false;
                    this.editcurrentStep = 2;
                }
            }
            catch (error) {
                this.$refs.loader.loading = false;
                if (error.response && error.response.status === 422) {
                    const validationErrors = error.response.data.message;
                    let messages = Object.values(validationErrors).flat().join('\n');
                    this.$refs.toast.showToast(messages, 'danger');

                } else {
                    this.$refs.toast.showToast(response.data.messages, 'danger');
                    console.error(error);
                }
            }
        },
        updateprevStep() {
            if (this.editcurrentStep > 0) {
                this.editcurrentStep--;
            }
        },
        updategoToStep(index) {
            if (index <= this.editcurrentStep) {
                this.editcurrentStep = index;
            }
        },
        updatenextStep() {
            if (this.editcurrentStep < this.steps.length - 1) {
                let isValid = true;

                if (this.editcurrentStep === 0) {
                    isValid = this.editUploadImages1();



                } else if (this.editcurrentStep === 1) {
                    isValid = this.editUploadImages2();
                }
            }
        },
        edithandleroomImage1(event) {
            const file = event.target.files[0];
            if (file) {
                // Create object URL and revoke previous one if exists
                if (this.editDormData.roomImage1Preview) {
                    URL.revokeObjectURL(this.editDormData.roomImage1Preview);
                }
                this.editDormData.roomImage1File = file;

                this.editDormData.roomImage1Preview = URL.createObjectURL(file);
            }
        },
        edittriggerRoomImage1() {
            if (this.$refs.editRoomsImages1Input) {
                this.$refs.editRoomsImages1Input.click();
            }
        },

        editremoveRoomImages1() {
            if (this.editDormData.roomImage1Preview) {
                URL.revokeObjectURL(this.editDormData.roomImage1Preview);
            }
            this.editDormData.roomImage1Preview = null;
            this.editDormData.roomImage1File = "";

            // Add null check for safety
            if (this.$refs.editRoomsImages1Input) {
                this.$refs.editRoomsImages1Input.value = ''; // Reset file input
            }

        },
        //image 2
        edithandleroomImage2(event) {
            const file = event.target.files[0];
            if (file) {
                // Create object URL and revoke previous one if exists
                if (this.editDormData.roomImage2Preview) {
                    URL.revokeObjectURL(this.editDormData.roomImage2Preview);
                }
                this.editDormData.roomImage2File = file;

                this.editDormData.roomImage2Preview = URL.createObjectURL(file);
            }
        },
        edittriggerRoomImage2() {
            if (this.$refs.editRoomsImages2Input) {
                this.$refs.editRoomsImages2Input.click();
            }
        },

        editremoveRoomImages2() {
            if (this.editDormData.roomImage2Preview) {
                URL.revokeObjectURL(this.editDormData.roomImage2Preview);
            }
            this.editDormData.roomImage2Preview = null;
            this.editDormData.roomImage2File = "";

            // Add null check for safety
            if (this.$refs.editRoomsImages2Input) {
                this.$refs.editRoomsImages2Input.value = ''; // Reset file input
            }
        },
        //image 3
        edithandleroomImage3(event) {
            const file = event.target.files[0];
            if (file) {
                // Create object URL and revoke previous one if exists
                if (this.editDormData.roomImage3Preview) {
                    URL.revokeObjectURL(this.editDormData.roomImage3Preview);
                }
                this.editDormData.roomImage3File = file;
                this.editDormData.roomImage3Preview = URL.createObjectURL(file);
            }
        },
        edittriggerRoomImage3() {
            if (this.$refs.editRoomsImages3Input) {
                this.$refs.editRoomsImages3Input.click();
            }
        },
        editremoveRoomImages3() {
            if (this.editDormData.roomImage3Preview) {
                URL.revokeObjectURL(this.editDormData.roomImage3Preview);
            }
            this.editDormData.roomImage3Preview = null;
            this.editDormData.roomImage3File = "";

            // Add null check for safety
            if (this.$refs.editRoomsImages2Input) {
                this.$refs.editRoomsImages2Input.value = ''; // Reset file input
            }
        },
        async editImages() {

            const formData = new FormData();

            if (this.editDormData.roomImage1File instanceof File) {
                formData.append("roomImage1File", this.editDormData.roomImage1File);
            }
            if (this.editDormData.roomImage2File instanceof File) {
                formData.append("roomImage2File", this.editDormData.roomImage2File);
            }
            if (this.editDormData.roomImage3File instanceof File) {
                formData.append("roomImage3File", this.editDormData.roomImage3File);
            }
            formData.append("dorm_id", this.editDormData.dorm_id);
            const confirmed = await this.$refs.modal.show({
                title: 'Update Dorm',
                message: `Confirm update to this dorm’s Images?`,
                functionName: 'Update Dormitories Image'
            });
            if (confirmed === false) {
                return;
            }
            this.$refs.loader.loading = true;

            try {
                const response = await axios.post(`/edit-images/${this.editDormData.image_id}`, formData, {
                    headers: {
                        'Content-Type': 'multipart/form-data',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });

                if (response.data.status === 'success') {
                    this.$refs.loader.loading = false;
                    this.VisibleUpdateImagePostModal = false;
                    this.$refs.toast.showToast(response.data.message, 'success');
                    this.editDormData.roomImage1File = null;
                    this.editDormData.roomImage2File = null;
                    this.editDormData.roomImage3File = null;
                    this.editcurrentStep = 0;

                }
            } catch (error) {
                this.$refs.loader.loading = false;
            }
        },


        //end updating dorms functions
        //deleting dorm functions 

        async deleteAmenity(id) {

            this.amenitiesId = id;
            const confirmed = await this.$refs.modal.show({
                title: 'Delete Aminity',
                message: 'Are you sure you want to delete this Aminity?',
                functionName: 'Delete Aminity',

            });

            if (!confirmed) return;

            this.$refs.loader.loading = true;
            if (this.amenitiesId) {

                try {
                    const response = await axios.delete(`/delete-amenities/${this.amenitiesId}`, {
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    });

                    this.$refs.loader.loading = false;

                    if (response.data.status === "success") {
                        this.$refs.toast.showToast(response.data.message, 'success');
                        this.fetchDorms();
                        this.VisibleUpdateModal = false;
                    } else {
                        this.$refs.toast.showToast('Failed to delete amenities. Please try again.', 'error');
                    }
                } catch (error) {
                    this.$refs.loader.loading = false;
                    console.error("Error deleting amenities:", error);
                    console.log("Deleting amenity with ID:", this.amenitiesId);

                }
            } else {
                console.warn("No dorm ID provided for deleting amenities.");
            }
        },
        async deleteDorm(dormId) {
            this.currentDormId = dormId;

            try {
                // Show confirmation modal and wait for user to confirm
                const confirmed = await this.$refs.modal.show({
                    title: 'Delete Dorm',
                    message: 'Are you sure you want to delete this dorm?',
                    functionName: 'Confirm Delete',

                });

                if (!confirmed) return;

                this.$refs.loader.loading = true;

                const response = await axios.delete(`/DeleteDorm/${this.currentDormId}`, {
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });

                this.$refs.loader.loading = false;

                if (response.data.status === "success") {
                    this.fetchDorms(); // Refresh dorm list
                    this.$refs.toast.showToast(response.data.message, 'success');
                } else {
                    this.$refs.toast.showToast('Failed to delete dorm. Please try again.', 'danger');
                }
            } catch (err) {
                this.$refs.loader.loading = false;
                if (err !== false) {
                    console.error("Error deleting dorm:", err);
                    this.$refs.toast.showToast('Server error while deleting.', 'danger');
                }
                // else: user cancelled, no need to show error
            }
        },



        // end deleting functions
        //google map api function
        getAssetPath(path) {
            return `/` + path;
        },
        initMap() {
            const centerPoint = { lat: 10.32, lng: 123.93 };
            const defaultZoom = 13;

            // Invisible polygons for Mandaue and Lapu-Lapu/Mactan
            const mandauePolygon = new google.maps.Polygon({
                paths: [
                    { lat: 10.338, lng: 123.897 },
                    { lat: 10.348, lng: 123.935 },
                    { lat: 10.310, lng: 123.940 },
                    { lat: 10.295, lng: 123.900 },
                ],
                visible: false
            });

            const lapuLapuPolygon = new google.maps.Polygon({
                paths: [
                    { lat: 10.260, lng: 123.945 },
                    { lat: 10.280, lng: 123.945 },
                    { lat: 10.310, lng: 123.920 },
                    { lat: 10.335, lng: 123.945 },
                    { lat: 10.325, lng: 123.975 },
                    { lat: 10.300, lng: 123.980 },
                ],
                visible: false
            });

            const mapStyle = [
                { featureType: "all", elementType: "all", stylers: [{ saturation: -20 }, { lightness: 20 }] },
                { featureType: "poi", stylers: [{ visibility: "off" }] },
                { featureType: "transit", stylers: [{ visibility: "off" }] }
            ];

            const initializeMap = (elementId, initialPosition, isUpdate = false) => {
                const mapElement = document.getElementById(elementId);
                if (!mapElement || mapElement._map) return;

                const map = new google.maps.Map(mapElement, {
                    center: initialPosition,
                    zoom: defaultZoom,
                    styles: mapStyle
                });

                // Add polygons to map (invisible)
                mandauePolygon.setMap(map);
                lapuLapuPolygon.setMap(map);

                const geocoder = new google.maps.Geocoder();

                const updateLocation = (latLng) => {
                    const insideMandaue = google.maps.geometry.poly.containsLocation(latLng, mandauePolygon);
                    const insideLapuLapu = google.maps.geometry.poly.containsLocation(latLng, lapuLapuPolygon);

                    if (!insideMandaue && !insideLapuLapu) {
                        this.$refs.toast.showToast(
                            "Selected location is outside Mandaue, Lapu-Lapu, or Mactan.",
                            "danger"
                        );
                        return false;
                    }

                    geocoder.geocode({ location: latLng }, (results, status) => {
                        if (status === "OK" && results[0]) {
                            const address = results[0].formatted_address;
                            const latitude = latLng.lat();
                            const longitude = latLng.lng();

                            if (isUpdate) {
                                this.editDormData.address = address;
                                this.editDormData.latitude = latitude;
                                this.editDormData.longitude = longitude;
                                this.$refs.toast.showToast(address, "success");
                            } else {
                                this.address = address;
                                this.latitude = latitude;
                                this.longitude = longitude;
                                this.$refs.toast.showToast(address, "success");
                            }
                        }
                    });
                };

                const draggableMarker = new google.maps.Marker({
                    position: initialPosition,
                    map: map,
                    draggable: true,
                    title: "Drag to select location",
                    icon: {
                        url: "https://maps.google.com/mapfiles/ms/icons/yellow-dot.png",
                        scaledSize: new google.maps.Size(50, 50)
                    }
                });

                draggableMarker.addListener("dragend", (event) => {
                    const latLng = event.latLng;
                    const inside = google.maps.geometry.poly.containsLocation(latLng, mandauePolygon) ||
                        google.maps.geometry.poly.containsLocation(latLng, lapuLapuPolygon);

                    if (!inside) {
                        // Snap back to previous valid location
                        draggableMarker.setPosition(new google.maps.LatLng(
                            parseFloat(this.editDormData.latitude) || centerPoint.lat,
                            parseFloat(this.editDormData.longitude) || centerPoint.lng
                        ));
                        this.$refs.toast.showToast(
                            "Cannot place marker outside allowed cities.",
                            "danger"
                        );
                    } else {
                        updateLocation(latLng);
                    }
                });

                mapElement._map = map;
                mapElement._draggableMarker = draggableMarker;
            };

            if (this.VisibleMap) {
                initializeMap("AddMap", centerPoint, false);
            }

            if (this.UpdateVisibleMap) {
                const initialPosition = this.editDormData.latitude && this.editDormData.longitude
                    ? { lat: parseFloat(this.editDormData.latitude), lng: parseFloat(this.editDormData.longitude) }
                    : centerPoint;
                initializeMap("map", initialPosition, true);
            }
        },



        formatDate(dateStr) {
            const options = { year: 'numeric', month: 'long', day: 'numeric' };
            return new Date(dateStr).toLocaleDateString('en-US', options);
        }
    },
    // computed: {
    //     this.fetchDorms();
    // },
    mounted() {
        if (!window.google) {
            const script = document.createElement("script");
            script.src = "https://maps.googleapis.com/maps/api/js?key=AIzaSyCbVSKsv35IGFWYg9C96B5swf6UaVj9IGQ&callback=initMap";
            script.async = true;
            script.defer = true;
            window.initMap = this.initMap;
            script.onerror = () => {
                console.error("Google Maps failed to load.");
            };
            document.head.appendChild(script);
        } else {
            this.initMap(); // If already loaded
        }
        const element = document.getElementById("landlorddormManagement");
        this.landlord_id = element.dataset.landlordId;

        this.fetchDorms();
        this.subscribeToNotifications();
        this.getlandlordVerifiedStatus();
        window.vueInstance = this; // after mounting

    },


    watch: {
        selectedLocation(newVal) {
            if (newVal !== '') {
                this.selectedAvailability = ''; // Reset availability only when location is changed
                this.filterMode = 'location';
                this.handlePagination(1);
            }
        },
        selectedAvailability(newVal) {
            if (newVal !== '') {
                this.selectedLocation = ''; // Reset location only when availability is changed
                this.filterMode = 'availability';
                this.handlePagination(1);
            }
        },
        searchTerm: {
            handler: debounce(function (newVal) {
                this.filterMode = 'search';
                this.handlePagination(1);
            }, 300),
            immediate: false
        },

        VisibleMap(val) {
            if (val) {
                this.$nextTick(() => {
                    this.initMap();
                });
            }
        },
        UpdateVisibleMap(val) {
            if (val) {
                this.$nextTick(() => {
                    this.initMap();
                });
            }
        },
    },

};
</script>

<style scoped src="../../../../../public/css/landlordpage/auth/dormmanagement.css">

</style>