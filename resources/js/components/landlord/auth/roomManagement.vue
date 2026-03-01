<template>

    <div class="container mt-5">
        <Loader ref="loader" />
        <NotificationList ref="toastRef" />
        <Toastcomponents ref="toast" />

        <!-- Header -->
        <div class="d-flex justify-content-end align-items-center mb-4">
            <div class=" w-100">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
                    <div>
                        <h4 class="fw-bold text-dark mb-1">Room Management</h4>
                        <p class="text-muted small mb-0">Manage, filter, and add rooms for your dormitories.</p>
                    </div>

                    <div class="d-flex gap-2">
                        <button @click="viewDormitories"
                            class="btn btn-white border shadow-sm px-4 py-2 rounded-pill d-flex align-items-center gap-2 hover-lift transition-all">
                            <i class="bi bi-building text-primary"></i>
                            <span class="fw-semibold small">View Dormitories</span>
                        </button>

                        <button @click="AddModal()"
                            class="btn btn-primary shadow-sm px-4 py-2 rounded-pill d-flex align-items-center gap-2 hover-lift transition-all">
                            <i class="bi bi-plus-lg"></i>
                            <span class="fw-semibold small">Add New Room</span>
                        </button>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 p-3 bg-light-subtle">
                    <div class="row g-3 align-items-center">
                        <div class="col-auto d-none d-lg-block">
                            <div class="bg-white p-2 rounded-3 border">
                                <i class="bi bi-filter text-muted"></i>
                            </div>
                        </div>

                        <div class="col-md-6 col-lg-3">
                            <label class="form-label small fw-bold text-muted ms-1">Room Type</label>
                            <select class="form-select border-0 shadow-sm rounded-3 py-2 custom-select"
                                v-model="selectedRoomType" @change="filterRoomsByRoomType">
                                <option disabled value="">Select Type</option>
                                <option value="all">All Room Types</option>
                                <option value="Single Room">Single Room</option>
                                <option value="Double Room">Double Room</option>
                                <option value="Bedspace / Multi-Sharing Room">Bedspace / Multi-Sharing</option>
                                <option value="Studio-Type Room">Studio-Type</option>
                                <option value="Partitioned Bedspace (Cubicle Style)">Partitioned Bedspace</option>
                                <option value="Loft Room / Mezzanine Type">Loft / Mezzanine</option>
                            </select>
                        </div>

                        <div class="col-md-6 col-lg-2">
                            <label class="form-label small fw-bold text-muted ms-1">Availability</label>
                            <select class="form-select border-0 shadow-sm rounded-3 py-2 custom-select"
                                v-model="selectedAvailability" @change="filterRoomsByAvailability">
                                <option disabled value="">Select Status</option>
                                <option value="all">All Statuses</option>
                                <option value="Available">Available</option>
                                <option value="Occupied">Occupied</option>
                                <option value="Under Maintenance">Maintenance</option>
                            </select>
                        </div>

                        <div class="col-md-6 col-lg-3">
                            <label class="form-label small fw-bold text-muted ms-1">Gender Preference</label>
                            <select class="form-select border-0 shadow-sm rounded-3 py-2 custom-select"
                                v-model="selectedGender" @change="filterRoomsByGender">
                                <option disabled value="">Select Preference</option>
                                <option value="all">Any Gender</option>
                                <option value="Male Only">Male Only</option>
                                <option value="Female Only">Female Only</option>
                                <option value="Any Gender">Any Gender</option>
                            </select>
                        </div>

                        <div class="col-md-6 col-lg-3">
                            <label class="form-label small fw-bold text-muted ms-1">Dormitory</label>
                            <select class="form-select border-0 shadow-sm rounded-3 py-2 custom-select"
                                v-model="selectedDormitory" @change="filterRoomsByDormitory">
                                <option disabled value="">Select Dormitory</option>
                                <option value="all">All Dormitories</option>
                                <option v-for="dorm in dorms" :key="dorm.dormID" :value="dorm.dormID">
                                    {{ dorm.dormName }}
                                </option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

  </div>

        <!-- Table -->
        <div v-if="!rooms.length"
            class="d-flex flex-column justify-content-center align-items-center bg-light rounded-4 border border-dashed"
            style="height: 300px;">
            <div class="bg-white shadow-sm rounded-circle p-4 mb-3">
                <i class="bi bi-search text-muted" style="font-size: 2.5rem;"></i>
            </div>
            <h5 class="text-dark fw-bold">No Rooms Found</h5>
            <p class="text-muted">Try adjusting your filters or adding a new room.</p>
        </div>

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 mt-2 mb-5">
            <div class="col" v-for="room in rooms" :key="room.roomID">
                <div class="card h-100 border-0 shadow-sm rounded-4 room-card overflow-hidden"
                    @click="ViewRoom(room.roomID)">

                    <div class="position-absolute top-0 end-0 p-3 z-3 d-flex flex-column gap-2 align-items-end">
                        <button class="btn btn-glass btn-sm rounded-circle shadow-sm"
                            @click.stop="deleteRoom(room.roomID)" title="Delete Room">
                            <i class="bi bi-trash3-fill text-danger"></i>
                        </button>
                        <span class="badge rounded-pill shadow-sm px-3 py-2"
                            :class="room.availability === 'Available' ? 'bg-success' : room.availability === 'Occupied' ? 'bg-danger' : 'bg-warning text-dark'">
                            {{ room.availability }}
                        </span>
                    </div>

                    <div class="card-body p-4 pt-5">
                        <div class="mb-3">
                            <h4 class="fw-extrabold text-dark mb-1">Room #{{ room.roomNumber }}</h4>
                            <p class="text-primary fw-bold mb-0">₱{{ room.price }} <span
                                    class="text-muted fw-normal fs-small">/ month</span></p>
                        </div>

                        <div class="room-details">
                            <div class="detail-item">
                                <i class="bi bi-building"></i>
                                <span>{{ room.dorm?.dormName }}</span>
                            </div>
                            <div class="detail-item">
                                <i class="bi bi-house-door"></i>
                                <span>{{ room.roomType }}</span>
                            </div>
                            <div class="detail-item">
                                <i class="bi bi-gender-ambiguous"></i>
                                <span>{{ room.genderPreference }}</span>
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-top d-flex gap-2">
                            <button class="btn btn-light w-100 fw-bold text-secondary rounded-3"
                                @click.stop="editRoom(room.roomID)">
                                <i class="bi bi-pencil-square me-2"></i>Edit Details
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div  class="d-flex justify-content-center mt-5">
            <nav class="pagination-container shadow-sm border rounded-pill bg-white px-2 py-1">
                <button class="btn btn-icon" :disabled="currentPage === 1" @click="handlePagination(currentPage - 1)">
                    <i class="bi bi-chevron-left"></i>
                </button>
                <span class="px-3 fw-bold text-muted small">Page {{ currentPage }} of {{ lastPage }}</span>
                <button class="btn btn-icon" :disabled="currentPage === lastPage"
                    @click="handlePagination(currentPage + 1)">
                    <i class="bi bi-chevron-right"></i>
                </button>
            </nav>
        </div>
        <div v-if="VisibleAddModal" class="modal fade show d-block" tabindex="-1"
            style="background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(5px);">
            <Toastcomponents ref="toast" />

            <div class="modal-dialog modal-xl modal-dialog-centered">
                <div class="modal-content border-0 shadow-2xl rounded-5 overflow-hidden">

                    <div class="modal-header bg-white border-0 pt-4 px-4 pb-0">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-primary-subtle p-2 rounded-3">
                                <i class="bi bi-plus-circle-fill text-primary fs-4"></i>
                            </div>
                            <div>
                                <h5 class="modal-title fw-bold text-dark mb-0">Add New Room</h5>
                                <p class="text-muted small mb-0">Fill in the details to list a new unit.</p>
                            </div>
                        </div>
                        <button type="button" class="btn-close shadow-none" @click="VisibleAddModal = false"></button>
                    </div>

                    <div class="modal-body p-4">
                        <div class="row g-4">

                            <div class="col-lg-4">
                                <div class="card border shadow-sm rounded-4 mb-4">
                                    <div class="card-body p-3">
                                        <label class="form-label small fw-bold text-muted mb-2">Target Dormitory</label>
                                        <div class="dropdown w-100">
                                            <button
                                                class="btn btn-white border w-100 d-flex justify-content-between align-items-center py-2 px-3 rounded-3"
                                                type="button" data-bs-toggle="dropdown">
                                                <span class="text-truncate"><i
                                                        class="bi bi-building me-2 text-primary"></i>Dorm Name</span>
                                                <i class="bi bi-chevron-down small text-muted"></i>
                                            </button>
                                            <ul class="dropdown-menu w-100 shadow rounded-3 border-0 p-2">
                                                <li v-for="dorm in dorms" :key="dorm.dormID">
                                                    <a class="dropdown-item rounded-2 py-2" href="#"
                                                        @click.prevent="dormId(dorm)">
                                                        <div class="fw-bold">{{ dorm.dormName }}</div>
                                                        <small class="text-muted">ID: {{ dorm.dormID }}</small>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="text-danger x-small mt-1" v-if="errors.dormsId">{{ errors.dormsId[0]
                                            }}</div>
                                    </div>
                                </div>

                                <div v-if="VisibleImage"
                                    class="upload-box rounded-4 d-flex flex-column align-items-center justify-content-center p-4 border-dashed"
                                    @click="triggerroomImagePreview3">
                                    <input ref="RoomsImages3Input" class="d-none" type="file" accept="image/*"
                                        @change="handleroomImagePreview3" />
                                    <i class="bi bi-cloud-arrow-up fs-1 text-primary mb-2"></i>
                                    <h6 class="fw-bold mb-1">Upload Room Photo</h6>
                                    <p class="text-muted small text-center mb-0">JPEG or PNG up to 5MB</p>
                                </div>

                                <div v-if="roomImagePreview"
                                    class="card border-0 shadow-sm rounded-4 overflow-hidden position-relative">
                                    <img :src="roomImagePreview" class="img-fluid w-100"
                                        style="height: 200px; object-fit: cover;" />
                                    <button @click="removeroomImagePreviews3"
                                        class="btn btn-danger btn-sm position-absolute top-0 end-0 m-2 rounded-circle">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="col-lg-8">
                                <div class="card border-0 bg-light-subtle rounded-4 p-4">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <div class="form-floating custom-form-floating">
                                                <input type="text" class="form-control" id="roomNumber"
                                                    placeholder="R-101" v-model="roomNumber">
                                                <label>Room Number</label>
                                            </div>
                                            <span class="text-danger x-small" v-if="errors.roomNumber">{{
                                                errors.roomNumber[0] }}</span>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-floating custom-form-floating">
                                                <input type="number" class="form-control" id="price" placeholder="0.00"
                                                    v-model="price">
                                                <label>Monthly Rate (₱)</label>
                                            </div>
                                            <span class="text-danger x-small" v-if="errors.price">{{ errors.price[0]
                                                }}</span>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-floating custom-form-floating">
                                                <select class="form-select" id="roomType" v-model="roomType">
                                                    <option value="" disabled>Choose...</option>
                                                    <option value="Single Room">Single Room</option>
                                                    <option value="Double Room / Shared Room">Double Room / Shared
                                                    </option>
                                                    <option value="Bedspace / Multi-Sharing Room">Bedspace /
                                                        Multi-Sharing</option>
                                                    <option value="Studio-Type Room">Studio-Type Room</option>
                                                </select>
                                                <label>Room Type</label>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-floating custom-form-floating">
                                                <select class="form-select" id="availability" v-model="availability">
                                                    <option value="">Status...</option>
                                                    <option v-for="slot in availibilityArray" :key="slot" :value="slot">
                                                        {{ slot }}</option>
                                                </select>
                                                <label>Initial Status</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-floating custom-form-floating">
                                                <input type="number" class="form-control" v-model="area_sqm"
                                                    placeholder="12">
                                                <label>Area (sqm)</label>
                                            </div>
                                        </div>

                                        <div class="col-md-8">
                                            <div class="form-floating custom-form-floating">
                                                <select class="form-select" v-model="listing_type">
                                                    <option v-for="bed in filteredBeds" :key="bed" :value="bed">{{ bed
                                                        }}</option>
                                                </select>
                                                <label>Bed Configuration</label>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-floating custom-form-floating">
                                                <select class="form-select" v-model="furnishing_status">
                                                    <option value="Fully Furnished">Fully Furnished</option>
                                                    <option value="Semi Furnished">Semi Furnished</option>
                                                    <option value="Unfurnished">Unfurnished</option>
                                                </select>
                                                <label>Furnishing</label>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-floating custom-form-floating">
                                                <select class="form-select" v-model="gender_preference">
                                                    <option value="Male Only">Male Only</option>
                                                    <option value="Female Only">Female Only</option>
                                                    <option value="Any Gender">Any Gender</option>
                                                </select>
                                                <label>Gender Preference</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex gap-3 mt-4">
                                    <button class="btn btn-light px-5 py-3 fw-bold text-secondary rounded-3"
                                        @click="VisibleAddModal = false">Discard</button>
                                    <button type="submit" @click="submitRoom"
                                        class="btn btn-primary px-5 py-3 fw-bold flex-grow-1 rounded-3 shadow-primary">
                                        <i class="bi bi-check2-circle me-2"></i>Publish Room
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!--modal add room-->
       </div>
        <div v-if="visibleRoomFeaturesModal" class="modal fade show d-block" tabindex="-1"
            style="background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px);"
            @click.self="visibleRoomFeaturesModal = false">

            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-2xl rounded-5 overflow-hidden">

                    <div class="modal-header border-0 pt-4 px-4 pb-2">
                        <div class="d-flex align-items-center justify-content-between w-100">
                            <div>
                                <h5 class="modal-title fw-bold text-dark mb-0">Room Features</h5>
                                <p class="text-muted small mb-0">Highlight what makes this room great.</p>
                            </div>
                            <div class="text-end">
                                <span class="badge rounded-pill"
                                    :class="roomFeatures.length >= 4 ? 'bg-warning text-dark' : 'bg-primary-subtle text-primary'">
                                    {{ roomFeatures.length }} / 4
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="modal-body p-4">
                        <div class="feature-list mb-3">
                            <div v-for="(feature, index) in roomFeatures" :key="index"
                                class="d-flex align-items-center gap-2 mb-3 animate-slide-in">

                                <div class="form-floating flex-grow-1 custom-floating">
                                    <input type="text" class="form-control rounded-3 border-light-subtle shadow-sm"
                                        v-model="roomFeatures[index]" :id="'feature' + index"
                                        placeholder="e.g. Free Wi-Fi" />
                                    <label :for="'feature' + index">Feature #{{ index + 1 }}</label>
                                </div>

                                <button class="btn btn-outline-danger border-0 rounded-circle p-2 shadow-none"
                                    @click="roomFeatures.splice(index, 1)" title="Remove feature">
                                    <i class="bi bi-trash3 fs-5"></i>
                                </button>
                            </div>
                        </div>

                        <transition name="fade">
                            <div v-if="errors.roomFeatures || errors.features"
                                class="alert alert-danger-subtle border-0 py-2 px-3 rounded-3 mb-3 d-flex align-items-center gap-2">
                                <i class="bi bi-exclamation-triangle-fill"></i>
                                <span class="small">{{ errors.roomFeatures?.[0] || errors.features?.[0] }}</span>
                            </div>
                        </transition>

                        <div class="d-grid gap-2">
                            <button
                                class="btn btn-primary py-3 rounded-4 fw-bold shadow-primary transition-all d-flex align-items-center justify-content-center gap-2"
                                @click="addRoomFeatures" :disabled="roomFeatures.length >= 4">
                                <i class="bi bi-plus-lg"></i>
                                {{ roomFeatures.length >= 4 ? 'Feature Limit Reached' : 'Add New Feature' }}
                            </button>

                            <button class="btn btn-link text-decoration-none text-muted small fw-semibold py-2"
                                @click="visibleRoomFeaturesModal = false">
                                Done & Close
                            </button>
                        </div>
                    </div>

                </div>
            </div>
        </div>



    <!--Delete Modal--->
    <div v-if="VisibleDeleteModal" class="modal fade show d-block w-100" tabindex="-1"
        style="background-color: rgba(0,0,0,0.5);" @click.self="VisibleDeleteModal = false">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content shadow-lg border-0 rounded-4">
                <div class="modal-header  text-danger rounded-top-4">
                    <h5 class="modal-title fw-bold">Delete Confirmation</h5>
                    <button type="button" class="btn-close btn-close-black" @click="VisibleDeleteModal = false"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <i class="bi bi-exclamation-triangle-fill text-warning fs-1 mb-3"></i>
                    <p class="fs-5">Are you sure you want to delete this Room? This action cannot be undone.</p>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-outline-secondary px-4"
                        @click="VisibleDeleteModal = false">Cancel</button>
                    <button type="button" class="btn btn-outline-danger px-4" @click="confirmDelete()">Delete</button>
                </div>
            </div>
        </div>
    </div>
    <!---Update Modal-->
    <div v-if="VisibleUpdateModal" class="modal fade show d-block" tabindex="-1"
        style="background: rgba(15, 23, 42, 0.7); backdrop-filter: blur(6px);">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content border-0 shadow-2xl rounded-5 overflow-hidden">

                <div class="modal-header border-0 bg-white pt-4 px-4 pb-0">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-info-subtle p-2 rounded-3">
                            <i class="bi bi-pencil-square text-info fs-4"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold text-dark mb-0">Update Room Configuration</h5>
                            <p class="text-muted small mb-0">Modify room details and managed features.</p>
                        </div>
                    </div>
                    <button type="button" class="btn-close shadow-none" @click="VisibleUpdateModal = false"></button>
                </div>

                <div class="modal-body p-4">
                    <div class="row g-4">

                        <div class="col-lg-4">
                            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-3">
                                <div class="position-relative">
                                    <div v-if="editData.roomImagePreview" class="image-container"
                                        style="height: 280px;">
                                        <img :src="editData.roomImagePreview"
                                            class="img-fluid w-100 h-100 object-fit-cover" alt="Room preview" />
                                    </div>
                                    <div v-else class="bg-light d-flex align-items-center justify-content-center"
                                        style="height: 280px;">
                                        <i class="bi bi-image text-muted fs-1"></i>
                                    </div>
                                    <div class="position-absolute bottom-0 w-100 p-3 bg-gradient-dark">
                                        <button class="btn btn-sm btn-light w-100 fw-bold rounded-3 shadow-sm"
                                            @click="edittriggerroomImagePreview3">
                                            <i class="bi bi-camera me-2"></i>Change Photo
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <input ref="editRoomsImages3Input" class="d-none" type="file" accept="image/*"
                                @change="edithandleroomImagePreview3" />

                            <div class="card border-info-subtle bg-info-subtle rounded-4 mb-3">
                                <div class="card-body p-3">
                                    <h6 class="fw-bold text-info-emphasis small mb-2">Reservation Logic</h6>
                                    <button class="btn btn-info w-100 text-white fw-bold rounded-3 py-2 shadow-sm"
                                        @click="AllowedRoomReservation(editData.roomID)">
                                        <i class="bi bi-shield-check me-2"></i>Enable Reservation
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 border-start border-end px-lg-4">
                            <div class="row g-3">
                                <div class="col-12">
                                    <div class="form-floating custom-floating">
                                        <input type="text" class="form-control bg-light" readonly
                                            v-model="editData.fkdormID">
                                        <label>Associated Dorm ID</label>
                                    </div>
                                </div>

                                <div class="col-6">
                                    <div class="form-floating custom-floating">
                                        <input type="text" class="form-control" v-model="editData.roomNumber">
                                        <label>Room No.</label>
                                    </div>
                                </div>

                                <div class="col-6">
                                    <div class="form-floating custom-floating">
                                        <input type="number" class="form-control" v-model="editData.areaSqm">
                                        <label>Area (m²)</label>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-floating custom-floating">
                                        <input type="number" class="form-control fw-bold text-primary"
                                            v-model="editData.price">
                                        <label>Monthly Price (₱)</label>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-floating custom-floating">
                                        <select class="form-select" v-model="editData.roomType">
                                            <option value="Single Room">Single Room</option>
                                            <option value="Double Room / Shared Room">Double Room / Shared</option>
                                            <option value="Bedspace / Multi-Sharing Room">Bedspace / Multi-Sharing
                                            </option>
                                            <option value="Studio-Type Room">Studio-Type Room</option>
                                        </select>
                                        <label>Room Category</label>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-floating custom-floating">
                                        <select class="form-select" v-model="editData.availability">
                                            <option value="Available">Available</option>
                                            <option value="Under Maintenance">Under Maintenance</option>
                                            <option value="Occupied">Occupied</option>
                                            <option value="Reserved">Reserved</option>
                                        </select>
                                        <label>Live Status</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <h6 class="fw-bold mb-3 d-flex justify-content-between align-items-center">
                                Amenities
                                <span class="badge bg-secondary-subtle text-secondary rounded-pill small">{{
                                    editData.features.length }}</span>
                            </h6>

                            <div class="input-group mb-3 shadow-sm rounded-3 overflow-hidden">
                                <input type="text" class="form-control border-0 bg-light" v-model="newRoomFeature"
                                    placeholder="Add new feature...">
                                <button class="btn btn-primary border-0 px-3" @click="addnewRoomFeatures()">
                                    <i class="bi bi-plus-lg"></i>
                                </button>
                            </div>

                            <div class="feature-scroll-area pe-2" style="max-height: 250px; overflow-y: auto;">
                                <div v-for="feature in editData.features" :key="feature.id"
                                    class="feature-card d-flex align-items-center justify-content-between p-2 mb-2 rounded-3 border bg-white shadow-sm">
                                    <span class="small fw-semibold text-dark text-truncate ms-2">{{ feature.featureName
                                        }}</span>
                                    <button class="btn btn-sm text-danger hover-bg-danger"
                                        @click.prevent="deleteRoomFeatures(feature.id)">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </div>
                                <div v-if="editData.features.length === 0" class="text-center py-4 text-muted small">
                                    <i class="bi bi-info-circle d-block fs-4 mb-2"></i>
                                    No features added yet.
                                </div>
                            </div>

                            <div class="mt-4 pt-3 border-top">
                                <button type="submit" @click="updateRoom"
                                    class="btn btn-primary w-100 py-3 fw-bold rounded-3 shadow-primary">
                                    <i class="bi bi-cloud-arrow-up me-2"></i>Save Changes
                                </button>
                                <button class="btn btn-link w-100 text-muted mt-2 text-decoration-none small"
                                    @click="VisibleUpdateModal = false">
                                    Discard Changes
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--Display Data Modal-->
    <div v-if="VisibleDisplayDataModal" class="modal fade show d-block" tabindex="-1"
        style="background: rgba(15, 23, 42, 0.7); backdrop-filter: blur(8px);"
        @click.self="VisibleDisplayDataModal = false">

        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-2xl rounded-5 overflow-hidden">

                <div class="position-relative">
                    <img :src="selectedRoom?.roomImages" class="w-100 object-fit-cover" alt="Room Image"
                        style="height: 350px;">

                    <button type="button"
                        class="btn btn-white btn-close-custom shadow-sm position-absolute top-0 end-0 m-3"
                        @click="VisibleDisplayDataModal = false">
                        <i class="bi bi-x-lg"></i>
                    </button>

                    <div class="position-absolute bottom-0 start-0 m-4 d-flex gap-2">
                        <span :class="selectedRoom?.isReservable ? 'bg-success' : 'bg-danger'"
                            class="badge rounded-pill px-3 py-2 shadow-sm border border-2 border-white">
                            <i class="bi"
                                :class="selectedRoom?.isReservable ? 'bi-calendar-check' : 'bi-calendar-x'"></i>
                            {{ selectedRoom?.isReservable ? 'Instant Booking' : 'Not Reservable' }}
                        </span>
                        <span class="badge rounded-pill px-3 py-2 shadow-sm border border-2 border-white bg-primary">
                            {{ selectedRoom?.roomType }}
                        </span>
                    </div>
                </div>

                <div class="modal-body p-4 p-md-5">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start mb-4">
                        <div>
                            <h3 class="fw-bold text-dark mb-1">Room #{{ selectedRoom?.roomNumber }}</h3>
                            <p class="text-muted d-flex align-items-center gap-1 mb-0">
                                <i class="bi bi-geo-alt-fill text-danger"></i>
                                {{ selectedRoom?.dorm.dormName }} — {{ selectedRoom?.dorm.address }}
                            </p>
                        </div>
                        <div class="text-md-end mt-3 mt-md-0">
                            <h2 class="fw-bold text-primary mb-0">₱{{ selectedRoom?.price }}</h2>
                            <span class="text-muted small">per month</span>
                        </div>
                    </div>

                    <hr class="opacity-10 my-4">

                    <div class="row g-4">
                        <div class="col-md-7">
                            <h6 class="fw-bold text-uppercase small ls-wide mb-3">Room Specifications</h6>
                            <div class="row g-3">
                                <div class="col-6">
                                    <div class="info-card p-3 rounded-4 bg-light border-0">
                                        <small class="text-muted d-block mb-1">Status</small>
                                        <span class="fw-bold d-flex align-items-center gap-2">
                                            <span class="status-dot"
                                                :class="selectedRoom?.availability === 'Available' ? 'bg-success' : 'bg-warning'"></span>
                                            {{ selectedRoom?.availability }}
                                        </span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="info-card p-3 rounded-4 bg-light border-0">
                                        <small class="text-muted d-block mb-1">Listed On</small>
                                        <span class="fw-bold">{{ formatDate(selectedRoom.created_at) }}</span>
                                    </div>
                                </div>
                            </div>

                            <h6 class="fw-bold text-uppercase small ls-wide mt-4 mb-3">Amenities</h6>
                            <div class="d-flex flex-wrap gap-2">
                                <div v-for="feature in selectedRoom?.features" :key="feature.id"
                                    class="amenity-pill px-3 py-2 rounded-3">
                                    <i class="bi bi-stars text-warning me-2"></i>{{ feature.featureName }}
                                </div>
                                <div v-if="!selectedRoom?.features?.length" class="text-muted small italic">
                                    No specific features listed.
                                </div>
                            </div>
                        </div>

                        <div class="col-md-5">
                            <div class="card border-0 bg-primary-subtle rounded-4 p-4">
                                <h6 class="fw-bold mb-3">Owner Contact</h6>
                                <div class="d-grid gap-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="icon-box bg-white text-primary rounded-3 shadow-sm">
                                            <i class="bi bi-envelope"></i>
                                        </div>
                                        <div class="text-truncate">
                                            <small class="text-muted d-block">Email</small>
                                            <span class="fw-semibold">{{ selectedRoom?.dorm.contactEmail }}</span>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="icon-box bg-white text-primary rounded-3 shadow-sm">
                                            <i class="bi bi-telephone"></i>
                                        </div>
                                        <div>
                                            <small class="text-muted d-block">Phone</small>
                                            <span class="fw-semibold">{{ selectedRoom?.dorm.contactPhone }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0 p-4 bg-light-subtle">
                    <button class="btn btn-secondary px-4 py-2 rounded-3 fw-semibold"
                        @click="VisibleDisplayDataModal = false">
                        Close Details
                    </button>
                </div>
            </div>
        </div>
    </div>
    <Toastcomponents ref="toast" />

    <Modalconfirmation ref="modal" />

</template>

<script>
import axios from 'axios';
import Toastcomponents from '@/components/Toastcomponents.vue';
import Loader from '@/components/loader.vue';
import Modalconfirmation from '@/components/modalconfirmation.vue';
import NotificationList from '@/components/notifications.vue';



export default {
    components: {
        Toastcomponents,
        Loader,
        Modalconfirmation,
        NotificationList

    },
    data() {
        return {
            notifications: [],
            VisibleAddModal: false,
            VisibleDeleteModal: false,
            VisibleUpdateModal: false,
            VisibleDisplayDataModal: false,
            VisibleImage: false,
            selectedDormitory: '',
            selectedGender: '',
            selectedAvailability: '',
            selectedRoomType: '',
            currentPage: 1,
            lastPage: 1,
            dorms: window.allRooms || [],
            dormsId: "",
            roomNumber: "",
            roomType: "",
            availability: '',
            availibilityArray: ['Available'],
            price: "",
            listing_type: '',
            bedOptions: {
                'Single Room': ['Single Bed', 'Private Room with Bed'],
                'Double Room / Shared Room': ['Single Bed', 'Shared Bed'],
                'Bedspace / Multi-Sharing Room': ['Bunk Bed', 'Double Deck (Lower)', 'Double Deck (Upper)'],
                'Studio-Type Room': ['Private Room with Bed'],
                'Partitioned Bedspace (Cubicle Style)': ['Single Bed'],
                'Loft Room / Mezzanine Type': ['Single Bed', 'Bunk Bed']
            },
            area_sqm: '',
            gender_preference: '',
            furnishing_status: '',
            roomImagePreview: '',
            roomImageFile: '',
            getRoomID: '',
            editSelectedID: '',
            roomFeatures: [''],
            visibleRoomFeaturesModal: false,
            editData:
            {
                fkdormID: '',
                roomNumber: '',
                roomType: '',
                availability: '',
                price: '',
                amenities: '',
                listingType: '',
                bedOptions: {
                    'Single Room': ['Single Bed', 'Private Room with Bed'],
                    'Double Room / Shared Room': ['Single Bed', 'Shared Bed'],
                    'Bedspace / Multi-Sharing Room': ['Bunk Bed', 'Double Deck (Lower)', 'Double Deck (Upper)'],
                    'Studio-Type Room': ['Private Room with Bed'],
                    'Partitioned Bedspace (Cubicle Style)': ['Single Bed'],
                    'Loft Room / Mezzanine Type': ['Single Bed', 'Bunk Bed']
                },
                areaSqm: '',
                genderPreference: '',
                roomImagePreview: '',
                roomImageFile: '',
            },
            errors: {},
            rooms: [],
            selectedRoom: {},
            newRoomFeature: '',
            currentRoomID: null,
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
        dormId(dorm) {
            this.dormsId = dorm.dormID;
        },
        handlePagination(page) {
            if (page < 1 || page > this.lastPage) return;
            this.currentPage = page;

            // 👇 Priority check (only one filter is expected at a time)
            if (this.selectedAvailability && this.selectedAvailability !== 'all') {
                this.filterRoomsByAvailability(page);
            } else if (this.selectedDormitory && this.selectedDormitory !== 'all') {
                this.filterRoomsByDormitory(page);
            } else if (this.selectedGender && this.selectedGender !== 'all') {
                this.filterRoomsByGender(page);
            } else if (this.selectedRoomType && this.selectedRoomType !== 'all') {
                this.filterRoomsByRoomType(page);
            } else {
                this.fetchRooms(page);
            }
        },

        async fetchRooms(page = 1) {
            this.$refs.loader.loading = true;

            try {
                const response = await axios.get('/ListRooms', {
                    params: { page: page },
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });
                this.rooms = response.data.rooms.data;
                this.currentPage = response.data.rooms.current_page;
                this.lastPage = response.data.rooms.last_page;
                this.$refs.loader.loading = false;

            } catch (error) {
                console.error('Error fetching rooms:', error);
            }
        },
        async filterRoomsByDormitory(page = 1) {
            try {
                this.$refs.loader.loading = true;
                if (this.selectedDormitory === 'all') {
                    this.fetchRooms(1);
                } else {
                    const response = await axios.get(`/get-rooms-by-dorm/${this.selectedDormitory}`,
                        {
                            params: { page: page },
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            }
                        });
                    this.rooms = response.data.rooms.data;
                    this.currentPage = response.data.rooms.current_page;
                    this.lastPage = response.data.rooms.last_page;
                    this.selectedAvailability = '';
                    this.selectedGender = '';
                    this.selectedRoomType = '';
                    this.$refs.loader.loading = false;

                }
            }
            catch (error) {

            }
        },
        async filterRoomsByGender(page = 1) {
            try {
                this.$refs.loader.loading = true;
                if (this.selectedGender === 'all') {
                    this.fetchRooms(1);
                    return;
                }
                const response = await axios.get(`/get-rooms-by-gender/${this.selectedGender}`, {
                    params: { page: page },
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });
                this.selectedAvailability = '';
                this.selectedRoomType = '';
                this.selectedDormitory = '';
                this.rooms = response.data.rooms.data;
                this.currentPage = response.data.rooms.current_page;
                this.lastPage = response.data.rooms.last_page;
                this.$refs.loader.loading = false;

            } catch (error) {
                console.error('Error fetching rooms by gender:', error);
            }
            finally {
                this.$refs.loader.loading = false;

            }
        },
        async filterRoomsByAvailability(page = 1) {
            try {
                this.$refs.loader.loading = true;
                if (this.selectedAvailability === 'all') {
                    await this.fetchRooms(1);
                    return;
                }
                const response = await axios.get(`/get-rooms-by-availability/${this.selectedAvailability}`, {
                    params: { page: page },
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });
                this.rooms = response.data.rooms.data;
                this.currentPage = response.data.rooms.current_page;
                this.lastPage = response.data.rooms.last_page;
                this.selectedGender = '';
                this.selectedRoomType = '';
                this.selectedDormitory = '';
                this.$refs.loader.loading = false;

            } catch (error) {
                console.error('Error fetching rooms by availability:', error);
            }
            finally {
                this.$refs.loader.loading = false;

            }
        },
        async filterRoomsByRoomType(page = 1) {
            try {
                this.$refs.loader.loading = true;
                if (this.selectedRoomType === 'all') {
                    this.fetchRooms(1);
                    return;
                }
                const response = await axios.get('/get-rooms-by-room-type', {
                    params: { page: page, roomType: this.selectedRoomType },
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });
                this.selectedAvailability = '';
                this.selectedGender = '';
                this.selectedDormitory = '';
                this.rooms = response.data.rooms.data;
                this.currentPage = response.data.rooms.current_page;
                this.lastPage = response.data.rooms.last_page;
                this.$refs.loader.loading = false;

            } catch (error) {
                console.error('Error fetching rooms by room type:', error);
            }
            finally {
                this.$refs.loader.loading = false;

            }
        },
        formatDate(dateString) {
            if (!dateString) return '';
            const options = { year: 'numeric', month: 'long', day: 'numeric' };
            return new Date(dateString).toLocaleDateString(undefined, options);
        },
        clearFiltered() {
            this.selectedAvailability = '';
            this.selectedDormitory = '';
            this.selectedGender = '';
            this.selectedRoomType = '';
        },
        AddModal() {
            this.VisibleAddModal = true;
            this.VisibleImage = true;
            this.emptyfill();
            this.clearFiltered();
        },
        handleroomImagePreview3(event) {
            const file = event.target.files[0];
            if (file) {
                // Create object URL and revoke previous one if exists
                if (this.roomImagePreview) {
                    URL.revokeObjectURL(this.roomImagePreview);
                }
                this.roomImageFile = file;
                this.VisibleImage = false;
                this.roomImagePreview = URL.createObjectURL(file);
            }
        },
        triggerroomImagePreview3() {
            if (this.$refs.RoomsImages3Input) {
                this.$refs.RoomsImages3Input.click();
            }
        },

        removeroomImagePreviews3() {
            if (this.roomImagePreview) {
                URL.revokeObjectURL(this.roomImagePreview);
            }
            this.roomImagePreview = null;
            this.roomImageFile = '';
            this.VisibleImage = true;

            // Add null check for safety
            if (this.$refs.roomImagePreview) {
                this.$refs.roomImagePreview.value = ''; // Reset file input
            }
        },

        async submitRoom() {
            // const confirmed = await this.$refs.modal.show({
            //     title: 'Confirm New Room',
            //     message: 'Do you want to add this room now?',
            //     functionName: 'Add Room'
            // });

            // if (!confirmed) {
            //     this.$refs.loader.loading = false;
            //     return;
            // }

            try {
                this.$refs.loader.loading = true;
                const formData = new FormData();
                formData.append('dormsId', this.dormsId);
                formData.append('roomNumber', this.roomNumber);
                formData.append('roomType', this.roomType);
                formData.append('availability', this.availability);
                formData.append('price', this.price);
                formData.append('listing_type', this.listing_type);
                formData.append('area_sqm', this.area_sqm);
                formData.append('gender_preference', this.gender_preference);
                formData.append('furnishing_status', this.furnishing_status);
                formData.append('roomImageFile', this.roomImageFile);
                const response = await axios.post('/addRoom', formData, {
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });

                if (response.data.status === "success") {
                    this.$refs.toast.showToast(response.data.message, 'success');
                    this.$refs.loader.loading = false;
                    this.fetchRooms();
                    this.emptyfill();
                    this.getRoomID = response.data.room_id;
                    this.roomFeaturesModal();
                    this.VisibleAddModal = false;
                }
                else if(response.data.status === "error"){
                    this.$refs.loader.loading = false;
                    this.$refs.toast.showToast(response.data.message, 'danger');
                }
            } catch (error) {
                if (error.response && error.response.status === 422) {
                    const data = error.response.data;

                    // Show backend message in toast
                    if (data.message) {
                        this.$refs.toast.showToast(data.message, 'danger');
                        this.VisibleAddModal = false;

                    }

                    // Field validation errors
                    this.errors = data.errors || {};

                    this.$refs.loader.loading = false;
                } else {
                    this.$refs.loader.loading = false;
                    this.$refs.toast.showToast('Something went wrong.', 'danger');
                }
            }

            finally {
                this.$refs.loader.loading = false;

            }
        },
        roomFeaturesModal() {
            this.visibleRoomFeaturesModal = true;
            this.errors = {};
        },
        async addRoomFeatures() {
            const formData = new FormData();
            formData.append('features', this.roomFeatures.join(','));
            formData.append('room_id', this.getRoomID);
            try {
                const confirmed = await this.$refs.modal.show({
                    title: 'Adding Room Features',
                    message: `Are you sure you want to Add Room Features?`,
                    functionName: 'Add new Room Features (Optional)'
                });

                if (!confirmed) {
                    this.$refs.loader.loading = false;
                    return;
                }

                this.$refs.loader.loading = true;

                const response = await axios.post('/add-roomfeatures', formData, {
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });

                if (response.data.status === "success") {
                    this.$refs.loader.loading = false;
                    this.$refs.toast.showToast(response.data.message, 'success');
                    this.roomFeatures = ['']; // Reset room features
                    this.errors = {};
                } else {
                    this.$refs.loader.loading = false;
                    this.$refs.toast.showToast(response.data.message, 'danger');
                }
            } catch (error) {
                this.$refs.loader.loading = false;
                if (error.response && error.response.status === 422) {
                    this.errors = error.response.data.errors || {};
                } else if (error.response && error.response.status === 400) {
                    this.errors = { roomFeatures: [error.response.data.message] };
                }
            }

            
        },

        async ViewRoom(roomId) {
            try {
                this.$refs.loader.loading = true;

                const response = await axios.get(`/ViewRoom/${roomId}`, {
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });
                if (response.data.status === "success") {
                    this.$refs.loader.loading = false;
                    this.fetchRooms();
                    this.selectedRoom = response.data.room;
                    this.VisibleDisplayDataModal = true;
                } else {
                    console.error("Failed to fetch dorm details:", response.data.message);

                }
            } catch (error) {
                console.error("Error fetching dorm details:", error);
            }

        },
        async editRoom(roomId) {

            this.$refs.loader.loading = true;

            try {
                const response = await axios.get(`/ViewRoom/${roomId}`);
                if (response.data.status === "success") {
                    this.$refs.loader.loading = false;
                    this.editData = {

                        ...response.data.room,
                        room_id: roomId,
                        roomImagePreview: response.data.room.roomImages || "",


                    };

                    this.VisibleUpdateModal = true;
                    this.editSelectedID = roomId;

                } else {
                    console.error("Failed to fetch dorm details:", response.data.message);
                    alert("Failed to load dorm details for editing");
                }
            } catch (error) {
                console.error("Error fetching dorm details:", error);
                alert("An error occurred while loading dorm details");
            }
        },
        async deleteRoomFeatures(id) {
            this.rulesId = id;
            const confirmed = await this.$refs.modal.show({
                title: 'Delete Feature',
                message: 'Are you sure you want to delete this Feature?',
                functionName: 'Delete Feature',

            });

            if (!confirmed) return;

            this.$refs.loader.loading = true;
            if (this.rulesId) {

                try {
                    const response = await axios.delete(`/delete-roomfeatures/${this.rulesId}`, {
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    });

                    this.$refs.loader.loading = false;

                    if (response.data.status === "success") {
                        this.$refs.toast.showToast(response.data.message, 'success');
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
        async addnewRoomFeatures() {
            this.errors = {};
            const confirmed = await this.$refs.modal.show({
                title: 'Adding New Room Feature',
                message: `Are you sure you want to add this room feature?`,
                functionName: 'Add new Room Feature (Optional)'
            });
            if(!confirmed){
                return;
            }

            this.$refs.loader.loading = true;
            try {
                const response = await axios.post('/add-roomfeatures', {
                    features: this.newRoomFeature,
                    room_id: this.editData.room_id,
                }, {
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });

                if (response.data.status === 'success') {
                    this.$refs.loader.loading = false;
                    this.$refs.toast.showToast(`${this.newRoomFeature} added successfully.`, 'success');
                    this.VisibleUpdateModal = false;
                    this.newRoomFeature = '';
                    this.errors = {};
                } else if (response.data.errors) {
                    this.errors.newRoomFeature = [response.data.message];
                }

            } catch (error) {
                this.$refs.loader.loading = false;

                // Show Laravel validation or custom error message
                if (error.response && error.response.data) {
                    const res = error.response.data;

                    if (res.errors && res.errors.newRoomFeature) {
                        this.errors.newRoomFeature = res.errors.newRoomFeature;
                    } else if (res.message) {
                        this.errors.newRoomFeature = [res.message];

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

        edithandleroomImagePreview3(event) {
            const file = event.target.files[0];
            if (file) {
                // Update both preview and file
                this.editData.roomImagePreview = URL.createObjectURL(file);
                this.editData.roomImageFile = file;
            } else {
                // If no file is selected, reset to existing preview and clear file
                this.editData.roomImageFile = null;
            }
        },
        edittriggerroomImagePreview3() {
            if (this.$refs.editRoomsImages3Input) {
                this.$refs.editRoomsImages3Input.click();
            }
        },
        async updateRoom() {
            // const confirmed = await this.$refs.modal.show({
            //     title: 'Confirm Update',
            //     message: 'Are you sure you want to update the details of this room? This action will overwrite the existing information.',
            //     functionName: 'Update Room'
            // });

            // if (!confirmed) {
            //     this.$refs.loader.loading = false;
            //     return;
            // }

            this.$refs.loader.loading = true;

            const formData = new FormData();
            formData.append('dormitory_id', this.editData.fkdormID);
            formData.append('room_number', this.editData.roomNumber);
            formData.append('room_type', this.editData.roomType);
            formData.append('availability', this.editData.availability);
            formData.append('price', this.editData.price);
            formData.append('listing_type', this.editData.listingType);
            formData.append('area_sqm', this.editData.areaSqm);
            formData.append('gender_preference', this.editData.genderPreference);
            formData.append('furnishing_status', this.editData.furnishing_status);
            if (this.editData.roomImageFile) {
                // User selected a new image file, send it
                formData.append('roomImageFile', this.editData.roomImageFile);
                formData.append('isNewImage', 'true'); // Optional flag to indicate new image uploaded
            } else if (this.editData.roomImagePreview) {
                // No new file, send the current image path or name to keep it
                formData.append('existingImage', this.editData.roomImagePreview);
                formData.append('isNewImage', 'false'); // Optional flag
            } else {
                // No image at all — handle accordingly (maybe send empty or alert user)
                formData.append('existingImage', '');
                formData.append('isNewImage', 'false');
            }
            try {
                const response = await axios.post(`/update-room/${this.editSelectedID}`, formData, {
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),


                    },
                });
                if (response.data.status === "success") {
                    this.handlePagination(this.currentPage);
                    this.$refs.toast.showToast(response.data.message, 'success');
                    this.VisibleUpdateModal = false;
                    this.errors = {};
                } else if (response.data.errors) {
                    this.errors = response.data.errors;
                }
            } catch (error) {
                if (error.response && error.response.status === 422) {
                    const laravelErrors = error.response.data.errors;
                    this.errors.editData = {};

                    // Convert snake_case to camelCase
                    for (const key in laravelErrors) {
                        const camelKey = key.replace(/_([a-z])/g, (g) => g[1].toUpperCase());
                        this.errors.editData[camelKey] = laravelErrors[key];
                    }

                    this.$refs.loader.loading = false;
                }

            } finally {
                this.$refs.loader.loading = false;
            }
        },
        async deleteRoom(roomId) {
            this.currentRoomID = roomId;
            const confirmed = await this.$refs.modal.show({
                title: 'Delete Room?',
                message: 'This will permanently remove the room. Proceed?',
                functionName: 'Delete Room'
            });

            if (!confirmed) {
                this.$refs.loader.loading = false;
                return;
            }
            this.$refs.loader.loading = true; // Show loading indicator
            try {
                const response = await axios.delete(`/DeleteRoom/${this.currentRoomID}`, {}, {
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });
                if (response.data.status === "success") {
                    this.fetchRooms();

                    this.$refs.loader.loading = false;

                    this.$refs.toast.showToast(response.data.message, 'success');

                    this.VisibleDeleteModal = false; // Close the modal
                }
                else {
                    this.$refs.toast.showToast(response.data.message, 'error');
                }
            }
            catch (error) {
                console.error('Error deleting room:', error);
                this.$refs.toast.showToast('Failed to delete room.', 'error');
            } finally {
                this.$refs.loader.loading = false; // Hide loading indicator

            }
        },
        updateEmpty() {
            this.editData = {
                room_id: '',
                room_number: '',
                room_type: '',
                availability: '',
                price: '',
                listing_type: '',
                area_sqm: '',
                gender_preference: '',
                roomImagePreview: '',
                roomImageFile: '',

            };
            this.errors = {};
        },
        emptyfill() {

            this.dormsId = "";
            this.roomNumber = "";
            this.roomType = "";
            this.availability = '';
            this.price = "";
            this.furnishing_status = "";
            this.listing_type = '';
            this.area_sqm = '';
            this.gender_preference = '';
            this.roomImagePreview = '';
            this.roomImageFile = '';
            this.errors = {};
        },
        viewDormitories() {
            window.location.href = `/landlordDormManagement/${this.landlord_id}`;
        },
        async AllowedRoomReservation(id) { 
            try {
                const confirmed = await this.$refs.modal.show({
                    title: 'Allow Room Reservation?',
                    message: 'Do you want to allow reservations for this room?',
                    functionName: 'Confirm'
                });

                if (!confirmed) {
                    this.$refs.loader.loading = false;
                    return;
                }
                this.$refs.loader.loading = true;
                const response = await axios.post(`/rooms/allow-reserve/${id}`, {}, {
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });

                if (response.data.success) {
                    this.$refs.toast.showToast(response.data.message, 'success');
                    this.VisibleUpdateModal = false;

                }
            } catch (error) {
                console.error(error);
                alert('Something went wrong.');
            }
            finally { 
                this.$refs.loader.loading = false; 

            }
        },
       
        




    },
    mounted() {
        const element = document.getElementById("landlordroomManagement"); // ✅ define it
        this.landlord_id = element.dataset.landlordId;
        this.subscribeToNotifications();
        this.handlePagination();
        // this.fetchRooms();
    },
    watch:
    {
        ListRooms(newVal) {
            if (newVal !== '') {
                this.filterMode = 'list';
                this.handlePagination(1);
            }
        },
        selectedDormitory(newVal) {
            this.filterRoomsByDormitory(newVal);
        },
        selectedGender(newVal) {
            this.filterRoomsByGender(newVal);
        },
        selectedAvailability(newVal) {
            this.filterRoomsByAvailability(newVal);
        },
        selectedRoomType(newVal) {
            this.filterRoomsByRoomType(newVal);
        }
    },
    computed: {

        filteredBeds() {
            return this.bedOptions[this.roomType] || [];
        },
        editfilteredBeds() {
            return this.bedOptions[this.editData.roomType] || [];
        },


    },
    watch: {



    },

};
</script>

<style scoped>
.table-responsive {
    border-radius: 10px;
    overflow: hidden;
}
</style>
<style scoped>
.hover-lift:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1) !important;
}

.transition-all {
    transition: all 0.2s ease-in-out;
}

.btn-white {
    background-color: #fff;
    color: #444;
}

.custom-select {
    cursor: pointer;
    background-color: #ffffff;
    border-right: 8px solid transparent;
    /* Fixes padding in some browsers */
}

.custom-select:focus {
    box-shadow: 0 0 0 3px rgba(var(--bs-primary-rgb), 0.15);
    background-color: #fff;
}

.bg-light-subtle {
    background-color: #f8f9fa;
    border: 1px solid #eef0f2;
}
</style>
<style scoped>
.room-card {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    cursor: pointer;
    background: #ffffff;
    border: 1px solid #f0f2f5 !important;
}

.room-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04) !important;
}

/* Glass effect for top buttons */
.btn-glass {
    background: rgba(255, 255, 255, 0.8);
    backdrop-filter: blur(4px);
    border: 1px solid rgba(255, 255, 255, 0.3);
}

.btn-glass:hover {
    background: #fff;
    transform: scale(1.1);
}

/* Clean Row Details */
.room-details {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.detail-item {
    display: flex;
    align-items: center;
    gap: 12px;
    color: #64748b;
    font-size: 0.9rem;
}

.detail-item i {
    color: #94a3b8;
    font-size: 1.1rem;
}

.fw-extrabold {
    font-weight: 800;
}

.fs-small {
    font-size: 0.8rem;
}

/* Pagination Styling */
.pagination-container {
    display: flex;
    align-items: center;
    gap: 10px;
}

.btn-icon {
    border-radius: 50%;
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: none;
    background: transparent;
    transition: background 0.2s;
}

.btn-icon:hover:not(:disabled) {
    background: #f1f5f9;
}
/* Main Modal Styling */
.rounded-5 {
    border-radius: 1.5rem !important;
}

.shadow-2xl {
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
}

/* Custom Form Floating Styling */
.custom-form-floating .form-control,
.custom-form-floating .form-select {
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    background-color: white;
}

.custom-form-floating .form-control:focus,
.custom-form-floating .form-select:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
}

/* Upload Box Styling */
.upload-box {
    border: 2px dashed #cbd5e1;
    cursor: pointer;
    transition: all 0.2s ease;
    background: #f8fafc;
}

.upload-box:hover {
    border-color: #3b82f6;
    background: #eff6ff;
}

/* Accent Shadows */
.shadow-primary {
    box-shadow: 0 4px 14px 0 rgba(0, 118, 255, 0.3);
}

.bg-light-subtle {
    background-color: #f1f5f9;
}

.x-small {
    font-size: 0.75rem;
}

.bg-primary-subtle {
    background-color: #e0e7ff;
}
</style>
<style scoped>
.rounded-5 {
    border-radius: 1.5rem !important;
}

.shadow-2xl {
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.3);
}

/* Custom Floating Label Overrides */
.custom-floating .form-control,
.custom-floating .form-select {
    border: 1px solid #e2e8f0;
    border-radius: 12px;
}

.custom-floating .form-control:focus {
    border-color: #0dcaf0;
    box-shadow: 0 0 0 4px rgba(13, 202, 240, 0.1);
}

/* Feature List Management */
.feature-card {
    transition: transform 0.2s ease, border-color 0.2s ease;
}

.feature-card:hover {
    border-color: #0dcaf0;
    transform: translateX(4px);
}

.hover-bg-danger:hover {
    background-color: #fee2e2;
}

/* Gradient Overlay for Image Button */
.bg-gradient-dark {
    background: linear-gradient(transparent, rgba(0, 0, 0, 0.7));
}

.feature-scroll-area::-webkit-scrollbar {
    width: 4px;
}

.feature-scroll-area::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 10px;
}

.shadow-primary {
    box-shadow: 0 4px 14px 0 rgba(13, 110, 253, 0.35);
}

.bg-info-subtle {
    background-color: #e0f7fa !important;
}

.bg-info-subtle.border-info-subtle {
    border: 1px solid #b2ebf2 !important;
}
</style>
<style scoped>
.rounded-5 {
    border-radius: 2rem !important;
}

.shadow-2xl {
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.4);
}

/* Close Button Override */
.btn-close-custom {
    background: white;
    border: none;
    border-radius: 50%;
    width: 35px;
    height: 35px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s;
}

.btn-close-custom:hover {
    background: #f8f9fa;
    transform: rotate(90deg);
}

/* Typography */
.ls-wide {
    letter-spacing: 0.05em;
}

/* Components */
.info-card {
    transition: transform 0.2s;
}

.info-card:hover {
    transform: translateY(-2px);
    background-color: #f1f5f9 !important;
}

.status-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
}

.amenity-pill {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    font-size: 0.85rem;
    font-weight: 500;
    color: #475569;
}

.icon-box {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
}

.bg-primary-subtle {
    background-color: #eef2ff !important;
    color: #3730a3;
}

/* Gradient for badges overlay */
.object-fit-cover {
    object-fit: cover;
}
</style>
