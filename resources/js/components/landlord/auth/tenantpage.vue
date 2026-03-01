<template>
    <NotificationList ref="toastRef" />
    <Loader ref="loader" />
    <Toastcomponents ref="toast" />
    <div class="p-4 mt-4 mb-3">
        <!-- Search Bar -->
        <div class="bg-white p-3 rounded-4 shadow-sm border border-light-subtle mb-4">
            <div class="row g-3 align-items-center">

                <div class="col-12 col-xl-4">
                    <div class="input-group shadow-none rounded-pill overflow-hidden border"
                        style="border-color: #4edce2 !important;">
                        <span class="input-group-text bg-white border-0 ps-3">
                            <i class="bi bi-search text-info"></i>
                        </span>
                        <input type="text" class="form-control border-0 shadow-none py-2"
                            placeholder="Search Tenant's name..." v-model="searchTerm" @input="searchTenants" />
                    </div>
                </div>

                <div class="col-12 col-md-6 col-xl-4">
                    <div class="d-flex gap-2">
                        <div class="input-group rounded-3 border flex-grow-1" style="border-color: #4edce2 !important;">
                            <span class="input-group-text bg-white border-0 text-muted small"><i
                                    class="bi bi-building"></i></span>
                            <select class="form-select border-0 shadow-none py-2 small fw-semibold"
                                v-model="selectedDormId" @change="filterDorms">
                                <option value="" disabled>Select Dorm</option>
                                <option value="all">All Dorms</option>
                                <option v-for="dorm in dorms" :key="dorm.dormID" :value="dorm.dormID">
                                    {{ dorm.dormName }}
                                </option>
                            </select>
                        </div>
                        <div class="input-group rounded-3 border flex-grow-1" style="border-color: #4edce2 !important;">
                            <span class="input-group-text bg-white border-0 text-muted small"><i
                                    class="bi bi-calendar-event"></i></span>
                            <input type="date" class="form-control border-0 shadow-none py-2 small" v-model="startDate"
                                @change="filterByDate" />
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-xl-4 text-md-end">
                    <div class="d-flex gap-2 justify-content-md-end">
                        <button
                            class="btn btn-success rounded-3 px-3 py-2 fw-bold shadow-sm d-flex align-items-center gap-2"
                            @click="viewMoveInTenants">
                            <i class="bi bi-house-check"></i>
                            <span class="d-none d-sm-inline">Move-in Tenants</span>
                        </button>

                        <div class="dropdown">
                            <button
                                class="btn btn-primary rounded-3 px-3 py-2 fw-bold shadow-sm dropdown-toggle d-flex align-items-center gap-2"
                                type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-file-earmark-bar-graph"></i>
                                <span class="d-none d-sm-inline">Reports</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-3 mt-2">
                                <li>
                                    <button class="dropdown-item py-2" @click="downloadReport">
                                        <i class="bi bi-person-check text-primary me-2"></i> Active Tenant Report
                                    </button>
                                </li>
                                <li>
                                    <button class="dropdown-item py-2" @click="extensionReport">
                                        <i class="bi bi-credit-card text-success me-2"></i> Extension Payment Report
                                    </button>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>
        </div>


        <!-- Filters & Buttons Row -->
      


        <!-- Confirmed Move-in Modal -->
        <div v-if="clickConfirmedMoveInTenantModal" class="modal d-block modal-lg modal-dialog-centered" tabindex="-1">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content shadow-lg border-0 rounded-4 overflow-hidden">
                    <div class="modal-header bg-info text-white rounded-top-4">
                        <h5 class="modal-title fw-semibold">
                            <i class="bi bi-house-door me-2"></i> Confirmed Move-in Tenant
                        </h5>
                        <button type="button" class="btn-close btn-close-white"
                            @click="clickConfirmedMoveInTenantModal = false"></button>
                    </div>
                    <div class="modal-body">
                        <div class="input-group mb-2 w-100 shadow-sm rounded-pill overflow-hidden"
                            style="border: 1px solid #4edce2;">
                            <span class="input-group-text bg-white border-0">
                                <i class="bi bi-search text-primary"></i>
                            </span>
                            <input type="text" class="form-control border-0 shadow-none"
                                placeholder="Search Tenants name" v-model="searchMoveIn" @input="searchMoveInTenant" />
                        </div>
                        <div v-if="moveInTenants.length > 0">
                            <div class="card border-0 shadow-sm rounded-3 overflow-hidden mb-3"
                                v-for="moveInTenant in moveInTenants" :key="moveInTenant.approvedID">
                                <div class="position-relative d-flex justify-content-center align-items-center">
                                    <img :src="moveInTenant.pictureID" alt="Tenant Image" class="card-img-top"
                                        style="height: 200px; width: 100%; object-fit: cover;" />
                                    <span class="badge bg-success position-absolute top-0 end-0 m-2 px-2 py-1 shadow">
                                        <i class="bi bi-check-circle me-1"></i> {{ moveInTenant.source_type }}
                                    </span>
                                </div>
                                <div class="card-body">
                                    <h6 class="fw-bold text-info mb-2">
                                        <i class="bi bi-person-circle me-2"></i> Tenant Information
                                    </h6>
                                    <ul class="list-group list-group-flush mb-3">
                                        <li class="list-group-item"><strong>Name:</strong> {{ moveInTenant.firstname }}
                                            {{ moveInTenant.lastname }}</li>
                                        <li class="list-group-item"><strong>Email:</strong> {{ moveInTenant.contactEmail
                                            }}</li>
                                        <li class="list-group-item"><strong>Phone:</strong> {{
                                            moveInTenant.contactNumber }}</li>
                                    </ul>
                                    <h6 class="fw-bold text-info mb-2">
                                        <i class="bi bi-door-closed me-2"></i> Room Information
                                    </h6>
                                    <ul class="list-group list-group-flush mb-3">
                                        <li class="list-group-item"><strong>Dorm:</strong> {{
                                            moveInTenant.room?.dorm?.dormName }}</li>
                                        <li class="list-group-item"><strong>Room Number:</strong> {{
                                            moveInTenant.room?.roomNumber }}</li>
                                        <li class="list-group-item"><strong>Room Type:</strong> {{
                                            moveInTenant.room?.roomType }}</li>
                                        <li class="list-group-item"><strong>Move-in Date:</strong> {{
                                            formatDate(moveInTenant.moveInDate) }}</li>
                                    </ul>
                                    <div class="d-grid">
                                        <button class="btn btn-success fw-semibold shadow-sm"
                                            @click="moveInTenantBTN(moveInTenant.approvedID)">
                                            <i class="bi bi-house-door me-1"></i> Move in
                                        </button>
                                    </div>
                                </div>
                            </div>


                            <!-- Pagination -->
                            <div class="d-flex justify-content-center mt-3">
                                <nav>
                                    <ul class="pagination pagination-sm mb-0 shadow-sm">
                                        <li class="page-item" :class="{ disabled: currentPage === 1 }">
                                            <a class="page-link" href="#"
                                                @click.prevent="viewMoveInTenants(currentPage - 1)">« Previous</a>
                                        </li>
                                        <li v-for="page in totalPages" :key="page" class="page-item"
                                            :class="{ active: currentPage === page }">
                                            <a class="page-link" href="#" @click.prevent="viewMoveInTenants(page)">{{
                                                page }}</a>
                                        </li>
                                        <li class="page-item" :class="{ disabled: currentPage === totalPages }">
                                            <a class="page-link" href="#"
                                                @click.prevent="viewMoveInTenants(currentPage + 1)">Next »</a>
                                        </li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                        <div v-else class="text-center text-muted py-4">
                            <i class="bi bi-person-x fs-3 d-block mb-2"></i>
                            <span>No tenants found</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <!-- No Tenants Message -->
        <div v-if="!tenants.length" class="d-flex flex-column justify-content-center align-items-center py-5">
            <div class="bg-light rounded-circle p-4 mb-3">
                <i class="bi bi-people text-muted" style="font-size: 3rem;"></i>
            </div>
            <h5 class="text-secondary fw-bold">No Tenants Found</h5>
            <p class="text-muted small">We couldn't find any tenants matching your current filters.</p>
        </div>

        <div class="card border-0 shadow-sm mt-4 overflow-hidden" style="border-radius: 15px;">
            <div class="table-responsive" style="max-height: 700px; overflow-y: auto;">

                <table class="table table-hover align-middle mb-0 d-none d-md-table">
                    <thead class="bg-info text-white sticky-top">
                        <tr class="text-center">
                            <th class="py-3 ps-4 text-start" style="width: 80px;">ID</th>
                            <th class="py-3 text-start">Tenant Details</th>
                            <th class="py-3 text-start">Dormitory</th>
                            <th class="py-3">Room</th>
                            <th class="py-3">Status</th>
                            <th class="py-3 pe-4" style="width: 120px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="tenant in tenants" :key="tenant.approvedID" class="text-center transition-all">
                            <td class="ps-4 text-start text-muted fw-bold">#{{ tenant.approvedID }}</td>
                            <td class="text-start">
                                <div class="d-flex flex-column">
                                    <span class="fw-bold text-dark">{{ tenant.firstname }} {{ tenant.lastname }}</span>
                                    <small class="text-muted"><i class="bi bi-envelope me-1"></i>{{ tenant.contactEmail
                                        }}</small>
                                </div>
                            </td>
                            <td class="text-start">
                                <span class="badge bg-light text-dark border fw-medium px-2 py-1">
                                    <i class="bi bi-building me-1 text-info"></i>
                                    {{ tenant.room?.dorm?.dormName ?? 'N/A' }}
                                </span>
                            </td>
                            <td>
                                <span class="fw-bold text-info">Room {{ tenant.room?.roomNumber ?? 'N/A' }}</span>
                            </td>
                            <td>
                                <span class="badge rounded-pill px-3 py-2 text-uppercase" style="font-size: 0.7rem;"
                                    :class="{
                                        'bg-success-subtle text-success border border-success': tenant.status === 'active',
                                        'bg-secondary-subtle text-secondary border border-secondary': tenant.status === 'moved_out',
                                        'bg-warning-subtle text-warning-emphasis border border-warning': tenant.status === 'pending_moveout',
                                        'bg-info-subtle text-info border border-info': tenant.status === 'transferring',
                                    }">
                                    <i class="bi bi-circle-fill me-1" style="font-size: 0.5rem;"></i>
                                    {{ tenant.status?.replace('_', ' ') }}
                                </span>
                            </td>
                            <td class="pe-4">
                                <div class="d-flex justify-content-center gap-2">
                                    <button class="btn btn-sm btn-light border text-primary shadow-sm"
                                        @click="displaytenantInformation(tenant.approvedID)" title="View Profile">
                                        <i class="bi bi-person-lines-fill"></i>
                                    </button>
                                    <button class="btn btn-sm btn-light border text-danger shadow-sm"
                                        @click="softDelete(tenant)" title="Archive Tenant">
                                        <i class="bi bi-archive"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div class="d-md-none p-2 bg-light">
                    <div v-for="tenant in tenants" :key="tenant.approvedID"
                        class="card border-0 shadow-sm mb-3 rounded-4">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="d-flex align-items-center">
                                    <div class="bg-info bg-opacity-10 text-info rounded-circle d-flex align-items-center justify-content-center me-2"
                                        style="width: 40px; height: 40px;">
                                        <span class="fw-bold small">{{ tenant.firstname[0] }}{{ tenant.lastname[0]
                                            }}</span>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-bold">{{ tenant.firstname }} {{ tenant.lastname }}</h6>
                                        <small class="text-muted">#{{ tenant.approvedID }}</small>
                                    </div>
                                </div>
                                <span class="badge rounded-pill px-2 py-1 small" :class="{
                                    'bg-success text-white': tenant.status === 'active',
                                    'bg-secondary text-white': tenant.status === 'moved_out',
                                    'bg-warning text-dark': tenant.status === 'pending_moveout',
                                    'bg-info text-white': tenant.status === 'transferring',
                                }">
                                    {{ tenant.status?.replace('_', ' ').toUpperCase() }}
                                </span>
                            </div>

                            <div class="bg-light rounded-3 p-3 mb-3 small">
                                <div class="mb-1"><i class="bi bi-envelope text-muted me-2"></i>{{ tenant.contactEmail
                                    }}</div>
                                <div class="mb-1"><i class="bi bi-building text-muted me-2"></i>{{
                                    tenant.room?.dorm?.dormName ?? 'N/A' }}</div>
                                <div><i class="bi bi-door-open text-muted me-2"></i>Room {{ tenant.room?.roomNumber ??
                                    'N/A' }}</div>
                            </div>

                            <div class="row g-2">
                                <div class="col-6">
                                    <button class="btn btn-outline-primary w-100 rounded-3 btn-sm py-2"
                                        @click="displaytenantInformation(tenant.approvedID)">
                                        <i class="bi bi-eye me-1"></i> Details
                                    </button>
                                </div>
                                <div class="col-6">
                                    <button class="btn btn-outline-danger w-100 rounded-3 btn-sm py-2"
                                        @click="softDelete(tenant)">
                                        <i class="bi bi-trash me-1"></i> Delete
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>


        <!-- Tenant Info Modal -->
       <div v-if="VisibleTenantModal" class="modal fade show d-block" style="background: rgba(0, 0, 0, 0.6); backdrop-filter: blur(4px);" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content shadow-lg rounded-4 border-0">
            
            <div class="modal-header bg-info bg-gradient border-bottom-0 py-3 px-4">
                <h5 class="modal-title text-white fw-bold d-flex align-items-center gap-2">
                    <i class="bi bi-person-badge-fill"></i> Tenant Profile Details
                </h5>
                <button type="button" class="btn-close btn-close-white" @click="VisibleTenantModal = false"></button>
            </div>

            <div class="modal-body p-0">
                <div class="row g-0">
                    <div class="col-lg-4 bg-light border-end p-4 text-center">
                        <div class="position-relative d-inline-block mb-3">
                            <img :src="selectedtenant.pictureID" 
                                 class="rounded-circle shadow border border-4 border-white" 
                                 style="width: 150px; height: 150px; object-fit: cover;" />
                            <span class="position-absolute bottom-0 end-0 p-2 bg-white rounded-circle shadow-sm">
                                <i class="bi bi-camera-fill text-info"></i>
                            </span>
                        </div>
                        <h4 class="fw-bold text-dark mb-1">{{ selectedtenant.firstname }} {{ selectedtenant.lastname }}</h4>
                        <p class="text-muted small mb-3">Tenant ID: #{{ selectedtenant.approvedID }}</p>
                        
                        <div class="d-grid gap-2">
                            <span class="badge rounded-pill py-2 fs-6 shadow-sm" :class="{
                                'bg-success': tenantStatus === 'active',
                                'bg-secondary': tenantStatus === 'moved_out',
                                'bg-warning text-dark': tenantStatus === 'pending_moveout',
                                'bg-info': tenantStatus === 'transferring',
                            }">
                                {{ tenantStatus?.replace('_', ' ').toUpperCase() }}
                            </span>
                        </div>

                        <hr class="my-4 text-muted opacity-25">
                        
                        <div class="row text-start g-3">
                            <div class="col-6">
                                <label class="text-muted small d-block">Monthly Rent</label>
                                <span class="fw-bold text-success">₱ {{ selectedtenant.room?.price }}</span>
                            </div>
                            <div class="col-6">
                                <label class="text-muted small d-block">Room No.</label>
                                <span class="fw-bold text-info">{{ selectedtenant?.room?.roomNumber }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-8 p-4 p-md-5">
                        <StatusAlert :status="tenantStatus" role="Landlord" class="mb-4" />
                        
                        <h6 class="text-info fw-bold mb-3 border-bottom pb-2">Personal Information</h6>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">First Name</label>
                                <input type="text" class="form-control bg-light border-0 shadow-none py-2" v-model="selectedtenant.firstname" />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Last Name</label>
                                <input type="text" class="form-control bg-light border-0 shadow-none py-2" v-model="selectedtenant.lastname" />
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Age</label>
                                <input type="number" class="form-control bg-light border-0 py-2" v-model="selectedtenant.age" />
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Gender</label>
                                <select class="form-select bg-light border-0 py-2" v-model="selectedtenant.gender">
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Contact Number</label>
                                <input type="text" class="form-control bg-light border-0 py-2" v-model="selectedtenant.contactNumber" />
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold">Email Address</label>
                                <input type="email" class="form-control bg-light border-0 py-2" v-model="selectedtenant.contactEmail" />
                            </div>
                        </div>

                        <h6 class="text-info fw-bold mb-3 border-bottom pb-2">Lease & Location</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Select Dormitory</label>
                                <select v-model="selectedDormId" class="form-select border-info-subtle py-2">
                                    <option v-for="dorm in dorms" :key="dorm.dormID" :value="dorm.dormID">{{ dorm.dormName }}</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Lease Status</label>
                                <select v-model="selectedtenant.status" class="form-select border-info-subtle py-2">
                                    <option value="active">Active</option>
                                    <option value="moved_out">Moved Out</option>
                                    <option value="pending_moveout">Pending Move Out</option>
                                    <option value="transferring">Transferring</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Move-In Date</label>
                                <input type="text" class="form-control border-0 py-2" :value="formatDate(selectedtenant.moveInDate)" readonly />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Move-Out Date</label>
                                <input type="text" class="form-control border-0 py-2" :value="formatDate(selectedtenant.moveOutDate)" readonly />
                            </div>
                        </div>
                        
                        <div v-if="tenantStatus === 'transferring'" class="mt-4">
                            <button class="btn btn-primary w-100 rounded-pill shadow-sm py-2" @click="onDormChange()">
                                <i class="bi bi-arrow-left-right me-2"></i>Process Room Transfer
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer bg-light border-top-0 px-4 py-3">
                <div class="d-flex flex-wrap justify-content-between w-100 gap-3">
                    <button class="btn btn-outline-primary px-4 rounded-3 d-flex align-items-center gap-2" @click="messagePage(selectedtenant)">
                        <i class="bi bi-chat-dots"></i> Message Tenant
                    </button>
                    
                    <div class="d-flex gap-2">
                        <button v-if="selectedtenant.notifyRent === 0" @click="notifyTenant(selectedtenant)"
                                class="btn btn-success px-4 rounded-3">
                            <i class="bi bi-bell-fill me-2"></i> Notify Extension
                        </button>
                        <button v-else-if="selectedtenant.notifyRent === 1"
                                @click="btnViewTenantPaymentModal(selectedtenant)"
                                class="btn btn-primary px-4 rounded-3">
                            <i class="bi bi-receipt me-2"></i> View Payment
                        </button>

                        <button class="btn btn-info text-white px-4 rounded-3 fw-bold shadow-sm" @click="updateTenantInformation">
                            Save Changes
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <Toastcomponents ref="toast" />
</div>


        <!-- Room Modal -->
        <div v-if="selectedRoomModal" class="modal fade show d-block" style="background: rgba(0, 0, 0, 0.5);"
            tabindex="-1">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content shadow-lg rounded-4 border-0">
                    <div class="modal-header text-dark">
                        <h5 class="modal-title fw-bold">Room Details</h5>
                        <button type="button" class="btn-close btn-close-dark"
                            @click="selectedRoomModal = false"></button>
                    </div>
                    <div class="modal-body bg-light rounded p-3">
                        <div class="mb-4">
                            <label class="form-label fw-bold"><i class="bi bi-door-closed me-2"></i>Select Room</label>
                            <select class="form-select shadow-sm w-100" @change="onchangeRoomDetails"
                                v-model="selectedRoomId">
                                <option disabled value="">Select Room</option>
                                <option v-for="room in rooms" :key="room.roomID" :value="room.roomID">
                                    Room {{ room.roomNumber }} - {{ room.roomType }} - {{ room.availability }}
                                </option>
                            </select>
                        </div>
                        <div class="mb-3 text-dark text-center fw-bold p-2 rounded shadow-sm bg-white"
                            style="border-left: 5px solid #0d6efd;">
                            🏠 Room Details
                        </div>
                        <div class="card shadow-sm border-0">
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Room ID</label>
                                        <input type="text" class="form-control" v-model="roomsdetails.roomID"
                                            readonly />
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Dorm ID</label>
                                        <input type="text" class="form-control" v-model="roomsdetails.fkdormID"
                                            readonly />
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Room Number</label>
                                        <input type="text" class="form-control" v-model="roomsdetails.roomNumber"
                                            readonly />
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Room Type</label>
                                        <input type="text" class="form-control" v-model="roomsdetails.roomType"
                                            readonly />
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Monthly Rent</label>
                                        <input type="text" class="form-control" v-model="roomsdetails.price" />
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Availability</label>
                                        <div>
                                            <span v-if="roomsdetails.availability === 'Available'"
                                                class="badge bg-success p-2">Available</span>
                                            <span v-else class="badge bg-danger p-2">Occupied</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Furnishing Status</label>
                                        <input type="text" class="form-control" v-model="roomsdetails.furnishing_status"
                                            readonly />
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Listing Type</label>
                                        <input type="text" class="form-control" v-model="roomsdetails.listingType"
                                            readonly />
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Area (Sqm)</label>
                                        <input type="text" class="form-control" v-model="roomsdetails.areaSqm"
                                            readonly />
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Gender Preference</label>
                                        <input type="text" class="form-control" v-model="roomsdetails.genderPreference"
                                            readonly />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light" v-if="isButtonChangingRoom">
                        <button type="button" class="btn btn-primary px-4" @click="updateRoom(roomsdetails.roomID)">
                            <i class="bi bi-save me-2"></i> Save Changes
                        </button>
                    </div>
                </div>
            </div>
        </div>


        <!-- Tenant Payment Modal -->
        <div v-if="viewtenantpaymentModal" class="modal fade show d-block" style="background: rgba(0, 0, 0, 0.6); backdrop-filter: blur(4px);" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg border-0 rounded-4 overflow-hidden">
            
            <div class="modal-header bg-info bg-gradient text-white border-bottom-0 py-3">
                <h5 class="modal-title fw-bold d-flex align-items-center">
                    <i class="bi bi-shield-check me-2"></i> Payment Verification
                </h5>
                <button type="button" class="btn-close btn-close-white" @click="viewtenantpaymentModal = false"></button>
            </div>

            <div class="modal-body p-0 bg-light">
                
                <div v-if="tenantpayment.paymentOption === 'online'">
                    <div class="row g-0">
                        <div class="col-md-5 bg-dark d-flex flex-column align-items-center justify-content-center p-4">
                            <h6 class="text-white-50 small mb-3 text-uppercase fw-bold">Submitted Proof</h6>
                            <div class="position-relative group">
                                <img :src="tenantpayment?.payments?.[0]?.paymentImage || 'default-placeholder.png'"
                                    alt="Payment Proof" class="img-fluid rounded shadow-lg border border-secondary"
                                    style="max-height: 350px; object-fit: contain;" />
                                <div class="mt-3 text-center">
                                    <a :href="tenantpayment?.payments?.[0]?.paymentImage" target="_blank" class="btn btn-sm btn-outline-light rounded-pill px-3">
                                        <i class="bi bi-zoom-in me-1"></i> View Full Image
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-7 p-4 bg-white">
                            <div class="d-flex align-items-center mb-4">
                                <div class="bg-primary bg-opacity-10 p-2 rounded-circle me-3">
                                    <i class="bi bi-wallet2 text-primary fs-4"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold mb-0">Online Transaction</h5>
                                    <small class="text-muted">Verify the GCash/Bank transfer below</small>
                                </div>
                            </div>

                            <div class="list-group list-group-flush mb-4">
                                <div class="list-group-item px-0 py-2 border-0">
                                    <small class="text-muted d-block text-uppercase fw-bold" style="font-size: 0.7rem;">Tenant</small>
                                    <span class="fw-semibold text-dark">{{ tenantpayment.firstname }} {{ tenantpayment.lastname }}</span>
                                </div>
                                <div class="list-group-item px-0 py-2 border-0">
                                    <small class="text-muted d-block text-uppercase fw-bold" style="font-size: 0.7rem;">Amount Paid</small>
                                    <span class="fw-bold text-success fs-5">₱{{ tenantpayment?.payments?.[0]?.amount || '0.00' }}</span>
                                </div>
                            </div>

                            <div class="bg-light p-3 rounded-3 mb-4">
                                <label class="form-label fw-bold small"><i class="bi bi-calendar-event me-2 text-primary"></i>New Move-out Date</label>
                                <input type="date" v-model="extensionDate"
                                    :min="tenantpayment.moveOutDate.split(' ')[0]" class="form-control border-0 shadow-sm" />
                                <div class="form-text mt-2 small">This date will update the tenant's lease record upon approval.</div>
                            </div>

                            <div class="row g-2">
                                <div class="col-6">
                                    <button class="btn btn-success w-100 py-2 fw-bold shadow-sm"
                                        @click="updateOnlinePayment(tenantpayment?.payments?.[0], tenantpayment.approvedID, 'approved')">
                                        APPROVE
                                    </button>
                                </div>
                                <div class="col-6">
                                    <button class="btn btn-outline-danger w-100 py-2 fw-bold"
                                        @click="updateOnlinePayment(tenantpayment?.payments?.[0], tenantpayment.approvedID, 'rejected')">
                                        REJECT
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div v-if="tenantpayment.paymentOption === 'onsite'" class="p-4">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                        <div class="bg-success bg-opacity-10 p-4 text-center border-bottom border-success border-opacity-25">
                            <i class="bi bi-cash-stack text-success fs-1 mb-2"></i>
                            <h5 class="fw-bold text-success mb-0">Onsite Cash Payment</h5>
                            <p class="text-muted small">Hand-to-hand transaction verification</p>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-4">
                                <div class="col-md-6 border-end">
                                    <label class="text-muted small text-uppercase fw-bold">Tenant Name</label>
                                    <p class="fw-bold text-dark">{{ tenantpayment.firstname }} {{ tenantpayment.lastname }}</p>
                                    
                                    <label class="text-muted small text-uppercase fw-bold mt-3">Monthly Rate</label>
                                    <p class="fw-bold text-dark">₱{{ tenantpayment?.room?.price }}</p>
                                </div>
                                <div class="col-md-6 ps-md-4">
                                    <label class="text-muted small text-uppercase fw-bold d-block mb-2">Set Extension Date</label>
                                    <input type="date" v-model="extensionDate"
                                        :min="tenantpayment.moveOutDate.split(' ')[0]" class="form-control border-2 shadow-none" style="border-color: #dee2e6;" />
                                    <div class="alert alert-warning py-2 px-3 mt-3 border-0 small">
                                        <i class="bi bi-exclamation-triangle-fill me-2"></i> Ensure you have received the cash before updating.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button class="btn btn-success w-100 py-3 fw-bold shadow rounded-3"
                        @click="updateExtension(tenantpayment.approvedID)">
                        <i class="bi bi-check2-all me-2"></i> Confirm Cash Receipt & Update Lease
                    </button>
                </div>

            </div>
        </div>
    </div>
</div>
    </div>
    <Modalconfirmation ref="modal" />
</template>

<script>
import axios from 'axios';
import Toastcomponents from '@/components/Toastcomponents.vue';
import Loader from '@/components/loader.vue';
import Modalconfirmation from '@/components/modalconfirmation.vue';
import { debounce } from 'lodash';
import NotificationList from '@/components/notifications.vue';
import StatusAlert from '@/components/approveTenantsAlert.vue';
import { update } from 'lodash';
export default {
    components: {
        Toastcomponents,
        Loader,
        Modalconfirmation,
        NotificationList,
        StatusAlert

    },
    data() {
        return {
            searchTerm: '',
            selectedDormId: '',
            selectedRoomNumber: '',
            selectedRoomId: '',
            currentRoomID: '',
            currentTenantID: '',
            isButtonChangingRoom: false,
            isButtonChangingDorm: false,
            tenantStatus: '',
            selectedRoomModal: false,
            dorms: [],
            rooms: [],
            errors: {},
            roomsdetails: [],
            selectedroomNumber: '',
            tenants: [],
            selectedtenant: {
                firstname: "",
                lastname: "",
                gender: "",
                age: "",
                contactEmail: "",
                contactNumber: "",
                status: ""
            }, VisibleTenantModal: false,
            notifications: [],
            hasSubscribed: false,
            receiverID: '',
            landlord_id: '',
            searchTimeout: null,
            clickConfirmedMoveInTenantModal: false,
            moveInTenants: [],
            currentPage: 1,
            totalPages: 1,
            searchMoveInTenantTimeout: null,
            searchMoveIn: '',
            viewtenantpaymentModal: false,
            tenantpayment: [],
            extensionDate: '',
            startDate: this.getTodayDate(), // set default to today
        }
    },
    watch:
    {
        'selectedtenant.room.dorm.dormID'(newVal) {
            if (newVal) {
                this.selectedDormId = newVal;
            }
        },
        searchTerm(newValue) {
            clearTimeout(this.searchTimeout);
            this.searchTimeout = setTimeout(() => {
                this.searchTenants(newValue);
            }, 500); // 3 seconds delay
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

        async getDormId() {
            const res = await axios.get(`/get-dorms/${this.landlord_id}`);
            this.dorms = res.data.dorms;
            console.log(this.dorms);
        },
        async getTenantList() {
            try {
                this.$refs.loader.loading = true;

                const response = await axios.get('/tenants-list', { withCredentials: true });
                this.tenants = response.data.tenant;
            } catch (error) {
                console.error("Error fetching tenant list:", error.response?.data || error.message);
            } finally {
                this.$refs.loader.loading = false;

            }
        },

        async displaytenantInformation(tenantID) {
            this.errors = {};

            try {
                this.$refs.loader.loading = true;

                const response = await axios.get(`/tenants-view/${tenantID}`);
                if (response.data.status === 'success') {
                    this.selectedtenant = response.data.tenant;
                    this.currentRoomID = response.data.tenant?.room.roomID;
                    this.currentTenantID = response.data.tenant.approvedID;
                    this.tenantStatus = response.data.tenant.status;
                    this.VisibleTenantModal = true;
                }

            } catch (error) {
                console.error('Error fetching reservation details:', error);
            }
            finally {
                this.$refs.loader.loading = false;

            }
        },
        async updateTenantInformation() {
            try {

                const confirmed = await this.$refs.modal.show({
                    title: 'Update Tenant Information',
                    message: `Are you sure you want to update this tenant's information?`,
                    functionName: 'Update Tenant Info (Optional)'
                });
                if (!confirmed) {
                    this.rules.pop();
                    return;
                }
                this.$refs.loader.loading = true;

                const response = await axios.put(`/tenants-update/${this.selectedtenant.approvedID}`, this.selectedtenant);
                if (response.data.status === 'success') {
                    this.VisibleTenantModal = false;
                    this.$refs.toast.showToast(response.data.message, 'success');
                    this.errors = {};
                    this.getTenantList();

                }
            } catch (error) {
                if (error.response && error.response.status === 422) {
                    // Laravel validation errors
                    this.errors = error.response.data.errors;
                } else {
                    this.$refs.toast.showToast("Something went wrong.", 'danger');
                }
                console.error('Error updating tenant information:', error);
            } finally {
                this.$refs.loader.loading = false;
            }
        },

        onDormChange() {
            this.$refs.loader.loading = true;
            this.isButtonChangingRoom = false;
            axios.get('/get/rooms', {
                params: { dormID: this.selectedDormId }
            })
                .then(response => {
                    if (response.data.status === 'success') {
                        this.rooms = response.data.data;
                        this.selectedRoomModal = true;
                        this.$refs.loader.loading = false;
                        this.roomsdetails = [];
                        this.selectedRoomId = '';


                    }
                })
                .catch(error => {
                    console.error('Error fetching rooms:', error);
                    this.$refs.loader.loading = false;

                });
        },
        async onchangeRoomDetails() {
            this.$refs.loader.loading = true;
            this.isButtonChangingRoom = true;
            axios.get('/get/roomsdetails', {
                params: { roomID: this.selectedRoomId }
            })
                .then(response => {
                    if (response.data.status === 'success') {
                        this.roomsdetails = response.data.data[0] || {};
                        this.$refs.loader.loading = false;

                    }
                })
                .catch(error => {
                    this.$refs.loader.loading = false;

                    console.error('Error fetching rooms:', error);
                });
        },
        async updateRoom(newRoomID) {
            this.errors = {}; // clear previous errors

            try {
                const confirmed = await this.$refs.modal.show({
                    title: 'Change Tenant Room',
                    message: `Are you sure you want to move this tenant to another room?`,
                    functionName: 'Change Tenant Room (Optional)'
                });
                if (!confirmed) {
                    this.rules.pop();
                    return;
                }
                this.$refs.loader.loading = true;
                const res = await axios.put(`/tenant/room/update/${newRoomID}`, {
                    current_room_id: this.currentRoomID,
                    tenant_id: this.currentTenantID
                });
                if (res.data.status === 'success') {
                    this.selectedRoomModal = false;
                    this.VisibleTenantModal = false;
                    this.$refs.toast.showToast(res.data.message, 'success');
                    this.getTenantList();
                }
                else if (res.data.status === 'error') {
                    this.$refs.toast.showToast(res.data.message, 'danger');
                    this.selectedRoomModal = false;
                    this.VisibleTenantModal = false;
                }


            } catch (error) {

            }
            finally {
                this.$refs.loader.loading = false;

            }
        },
        async searchTenants() {
            try {
                this.$refs.loader.loading = true;
                this.selectedDormId = '';
                if (this.searchTerm === '') {
                    this.getTenantList();
                    return; // stop execution kung walay gi‑type


                }

                const res = await axios.get(`/tenants/search`, {
                    params: { query: this.searchTerm }
                });
                this.tenants = res.data.tenants;

            } catch (error) {
                console.error("Error searching tenants:", error);
            }
            finally {
                this.$refs.loader.loading = false;

            }
        },
        async filterDorms() {
            try {
                this.$refs.loader.loading = true;
                // Kung "all" ang gipili, kuhaon tanan tenants
                if (this.selectedDormId === 'all') {
                    this.getTenantList();
                    return;
                }

                // Fetch tenants filtered by dorm ID
                const res = await axios.get(`/tenants/filter-by-dorm`, {
                    params: { dorm_id: this.selectedDormId }
                });

                if (res.data.status === 'success') {
                    this.tenants = res.data.tenants;
                    this.searchTerm = '';

                } else {
                    this.tenants = [];
                }
            } catch (error) {
                console.error("Error filtering tenants:", error);
            } finally {
                this.$refs.loader.loading = false;
            }
        },
        messagePage(selectedReservation) {
            const tenantID = selectedReservation.fktenantID;

            if (!tenantID) {
                alert('No tenant assigned to this reservation.');
                return;
            }

            const url = `/api/select/landlord/conversations/${this.landlord_id}?tenant_id=${tenantID}`;
            window.location.href = url;
        },
        async notifyTenant(selectedtenant) {
            try {
                const confirmed = await this.$refs.modal.show({
                    title: 'Confirm Rent Extension',
                    message: `Are you sure you want to notify this tenant about their rent extension?`,
                    functionName: 'Send Notification'
                });

                if (!confirmed) {
                    if (this.rules && this.rules.length > 0) {
                        this.rules.pop();
                    }
                    return;
                }
                this.$refs.loader.loading = true;
                const response = await axios.post('/notify/tenant', {
                    landlordID: this.landlord_id,
                    approveID: selectedtenant.approvedID
                });

                if (response.data.status === 'success') {
                    this.$refs.toast.showToast(response.data.message, 'success');
                    this.VisibleTenantModal = false;

                } else {
                    this.$refs.toast.showToast('Failed to send notification.', 'error');
                    this.VisibleTenantModal = false;

                }
            }
            catch (error) {
                console.error(error);
                this.$refs.toast.showToast('Something went wrong while sending the notification.', 'error');
            }
            finally {
                this.$refs.loader.loading = false;
            }
        },
        async viewMoveInTenants(page = 1) {
            try {
                this.$refs.loader.loading = true;

                const response = await axios.get('/add/movein/tenant', {
                    params: { page }
                });

                if (response.data.status === 'success') {
                    this.clickConfirmedMoveInTenantModal = true;
                    this.moveInTenants = response.data.moveInTenant.data; // tenants
                    this.currentPage = response.data.moveInTenant.current_page;
                    this.totalPages = response.data.moveInTenant.last_page;
                }
            } catch (error) {
                console.error(error);
            } finally {
                this.$refs.loader.loading = false;
            }
        },
        async searchMoveInTenant() {
            this.$refs.loader.loading = true;

            try {
                const response = await axios.get('/search/movein/tenant', {
                    params: {
                        searchMoveIn: this.searchMoveIn
                    }
                });

                if (response.data.status === 'success') {
                    this.moveInTenants = response.data.tenants.data;
                } else {
                    this.moveInTenants = [];
                }
            } catch (error) {
                console.error("Error searching move-in tenants:", error);
            } finally {
                this.$refs.loader.loading = false;
            }
        },
        async moveInTenantBTN(approvedID) {
            try {
                const confirmed = await this.$refs.modal.show({
                    title: 'Confirm Move-In',
                    message: `Are you sure you want to move in this tenant?`,
                    functionName: 'Move In Tenant'
                });
                if (confirmed === false) {
                    if (this.rules && this.rules.length > 0) {
                        this.rules.pop();
                    }
                    return;
                }
                this.$refs.loader.loading = true;
                const response = await axios.get('/movein/tenant', {
                    params: { approvedID }
                });
                if (response.data.status === 'success') {
                    this.$refs.toast.showToast(response.data.message, 'success');
                    this.clickConfirmedMoveInTenantModal = false;
                    this.getTenantList();
                } else if (response.data.status === 'error') {
                    this.$refs.toast.showToast(response.data.message, 'danger');
                    this.clickConfirmedMoveInTenantModal = false;
                } else {
                    this.$refs.toast.showToast('Failed to move in tenant.', 'danger');
                }

            } catch (error) {
                console.error("Error moving in tenant:", error);
            } finally {
                this.$refs.loader.loading = false;
            }
        },
        async btnViewTenantPaymentModal(selectedtenant) {
            try {
                const res = await axios.get(`/view/tenant/payment/${selectedtenant.approvedID}`);
                this.$refs.loader.loading = true;
                this.tenantpayment = res.data.tenant;
                this.extensionDate = this.tenantpayment.moveOutDate;
                this.viewtenantpaymentModal = true;
            } catch (error) {
                console.error("Error viewing tenant payment:", error);
            }
            finally {
                this.$refs.loader.loading = false;
            }

        },
        async updateExtension(approveID) {
            try {
                const confirmed = await this.$refs.modal.show({
                    title: 'Confirm Extension Update',
                    message: `Are you sure you want to update the extension date to ${this.extensionDate.split(' ')[0]}?`,
                    functionName: 'Update Extension'
                });

                if (confirmed) {
                    this.$refs.loader.loading = true;

                    const response = await axios.post(`/update/extension/${approveID}`, {
                        extensionDate: this.extensionDate
                    });

                    if (response.data.status === 'success') {
                        this.$refs.toast.showToast(response.data.message, 'success');
                        this.viewtenantpaymentModal = false;
                        this.VisibleTenantModal = false;

                        this.getTenantList();
                    } else {
                        this.$refs.toast.showToast('Failed to update extension.', 'error');
                    }
                } else {
                    if (this.rules && this.rules.length > 0) {
                        this.rules.pop();
                    }
                    return;
                }
            }
            catch (error) {
                console.error("Error updating extension:", error);
            }
            finally {
                this.$refs.loader.loading = false;
            }
        },
        async updateOnlinePayment(tenantPayment, approvedID, status) {
            try {
                const confirmed = await this.$refs.modal.show({
                    title: 'Confirm Payment {}'.replace('{}', status.charAt(0).toUpperCase() + status.slice(1)),
                    message: `Are you sure you want to ${status} this payment?`,
                    functionName: `${status.charAt(0).toUpperCase() + status.slice(1)} Payment`
                });

                if (confirmed) {
                    this.$refs.loader.loading = true;

                    const response = await axios.post(`/update/tenant/payment/extension/${approvedID}`, {
                        status: status,
                        paymentID: tenantPayment,
                        extensionDate: this.extensionDate

                    });

                    if (response.data.status === 'success') {
                        this.$refs.toast.showToast(response.data.message, 'success');
                        this.viewtenantpaymentModal = false;
                        this.VisibleTenantModal = false;

                        this.getTenantList();
                    } else {
                        this.$refs.toast.showToast('Failed to approve payment.', 'error');
                    }
                } else {
                    if (this.rules && this.rules.length > 0) {
                        this.rules.pop();
                    }
                    return;
                }
            }
            catch (error) {
                console.error("Error approving payment:", error);
            }
            finally {
                this.$refs.loader.loading = false;
            }
        },
        async softDelete(tenant) {
            const confirmed = await this.$refs.modal.show({
                title: 'Delete Tenant',
                message: `Are you sure you want to delete this tenant? This action cannot be undone.`,
                functionName: 'Delete Tenant'
            });
            try {
                if (confirmed) {
                    this.$refs.loader.loading = true;

                    const response = await axios.post(`/soft-delete/tenant/${tenant.approvedID}`);

                    if (response.data.status === 'success') {
                        this.$refs.toast.showToast(response.data.message, 'success');
                        this.getTenantList();

                    } else {
                        this.$refs.toast.showToast('Failed to delete tenant.', 'error');
                    }
                } else {
                    if (this.rules && this.rules.length > 0) {
                        this.rules.pop();
                    }
                    return;
                }
            }
            catch (error) {

            }
            finally {
                this.$refs.loader.loading = false;
            }

        },
        formatDate(date) {
            if (!date) return "N/A";
            return new Date(date).toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
        },
        getTodayDate() {
            const today = new Date();
            const yyyy = today.getFullYear();
            const mm = String(today.getMonth() + 1).padStart(2, '0');
            const dd = String(today.getDate()).padStart(2, '0');
            return `${yyyy}-${mm}-${dd}`;
        },
        nextDay(date) {
            if (!date) return null;
            let d = new Date(date);
            d.setDate(d.getDate() + 1);
            return d.toISOString().split('T')[0]; // format YYYY-MM-DD
        },
        downloadReport() {
            const dateParam = this.startDate || this.getTodayDate(); // fallback to today
            window.open(`/report/active-tenants?date=${dateParam}`, '_blank');
        },
        extensionReport() {
            const dateParam = this.startDate || this.getTodayDate();
            window.open(`/report/extension-payments?date=${dateParam}`, '_blank');
        },


    },

    mounted() {
        this.landlord_id = document.getElementById('tenantpage').dataset.landlordId;

        this.subscribeToNotifications();
        this.getTenantList();
        if (this.selectedtenant?.room?.dorm?.dormID) {
            this.selectedDormId = this.selectedtenant.room.dorm.dormID;
        }

        this.getDormId();

    },
    computed:
    {

        selectedDorm() {
            return this.dorms.find(d => d.dormID === this.selectedDormId) || {};
        },

        filteredRooms() {
            const dorm = this.selectedDorm;
            return dorm ? dorm.rooms : [];
        },

    },


}
</script>