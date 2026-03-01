<template>
    <Loader ref="loader" />
    <NotificationList ref="toastRef" />

    <div class="container-fluid p-0 bg-white rounded-4 shadow-sm border overflow-hidden">
        <div class="bg-primary bg-opacity-10 p-5 text-center border-bottom">
            <div class="position-relative d-inline-block">
                <img :src="landlord.previewPicUrl || (landlord.profilePicUrl ? '/' + landlord.profilePicUrl : '/default-avatar.png')"
                    alt="Profile Preview" class="rounded-circle shadow border border-4 border-white"
                    style="width: 150px; height: 150px; object-fit: cover;">

                <label for="profilePic"
                    class="btn btn-primary position-absolute bottom-0 end-0 rounded-circle shadow-sm d-flex align-items-center justify-content-center"
                    style="width: 42px; height: 42px; border: 3px solid white; cursor: pointer;">
                    <i class="bi bi-pencil-fill fs-6"></i>
                </label>
            </div>
            <input type="file" id="profilePic" name="profilePicUrl" accept="image/*" class="d-none"
                @change="previewImage">

            <div class="mt-3">
                <h4 class="fw-bold text-dark mb-1">{{ landlord.firstname }} {{ landlord.lastname }}</h4>
                <div v-if="landlord.isVerified"
                    class="badge bg-success-subtle text-success border border-success px-3 py-2 rounded-pill fw-bold">
                    <i class="bi bi-patch-check-fill me-1"></i> VERIFIED LANDLORD
                </div>
                <div v-else
                    class="badge bg-danger-subtle text-danger border border-danger px-3 py-2 rounded-pill fw-bold">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i> PENDING VERIFICATION
                </div>
            </div>
        </div>

        <div class="p-4 p-md-5">
            <div class="d-flex align-items-center mb-4">
                <i class="bi bi-person-lines-fill text-primary fs-4 me-2"></i>
                <h5 class="fw-bold mb-0">Personal Information</h5>
            </div>

            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label small fw-bold text-muted text-uppercase">First Name</label>
                    <div class="input-group shadow-sm rounded-3 overflow-hidden">
                        <span class="input-group-text bg-white border-end-0"><i
                                class="bi bi-person text-primary"></i></span>
                        <input type="text" class="form-control border-start-0 ps-0 shadow-none"
                            v-model="landlord.firstname" placeholder="First Name">
                    </div>
                    <p class="text-danger small mt-1" v-if="error.firstname"><i class="bi bi-info-circle me-1"></i>{{
                        error.firstname[0] }}</p>
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-bold text-muted text-uppercase">Last Name</label>
                    <div class="input-group shadow-sm rounded-3 overflow-hidden">
                        <span class="input-group-text bg-white border-end-0"><i
                                class="bi bi-person text-primary"></i></span>
                        <input type="text" class="form-control border-start-0 ps-0 shadow-none"
                            v-model="landlord.lastname" placeholder="Last Name">
                    </div>
                    <p class="text-danger small mt-1" v-if="error.lastname"><i class="bi bi-info-circle me-1"></i>{{
                        error.lastname[0] }}</p>
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-bold text-muted text-uppercase">Email Address</label>
                    <div class="input-group shadow-sm rounded-3">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope-at"></i></span>
                        <input type="email" class="form-control bg-light border-start-0 ps-0 shadow-none"
                            v-model="landlord.email" readonly>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-bold text-muted text-uppercase">Phone Number</label>
                    <div class="input-group shadow-sm rounded-3">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-phone"></i></span>
                        <input type="tel" class="form-control bg-light border-start-0 ps-0 shadow-none"
                            v-model="landlord.phoneNumber" readonly>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-bold text-muted text-uppercase">Gender</label>
                    <select class="form-select shadow-sm rounded-3 border-primary border-opacity-25"
                        v-model="landlord.gender">
                        <option disabled value="">Select gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>
                </div>

                <div class="col-md-6 d-flex align-items-end">
                    <button @click="btnclickUpdateDocument()"
                        class="btn btn-outline-primary w-100 py-2 fw-bold shadow-sm">
                        <i class="bi bi-folder-check me-2"></i> Manage Legal Documents
                    </button>
                </div>
            </div>

            <div class="mt-5 pt-4 border-top">
                <button class="btn btn-primary btn-lg px-5 rounded-pill shadow fw-bold float-end"
                    @click="updateLandlordAccount">
                    Save Changes <i class="bi bi-check-lg ms-2"></i>
                </button>
            </div>
        </div>

        <div v-if="clickUpdateDocument" class="modal fade show d-block" tabindex="-1"
            style="background: rgba(0,0,0,0.6); backdrop-filter: blur(4px);">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content shadow-lg rounded-4 border-0">
                    <div class="modal-header bg-dark text-white p-4">
                        <h5 class="modal-title fw-bold">
                            <i class="bi bi-shield-check text-info me-2"></i> Identity & Business Verification
                        </h5>
                        <button type="button" class="btn-close btn-close-white"
                            @click="clickUpdateDocument = false"></button>
                    </div>

                    <div class="modal-body p-4 bg-light">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="card h-100 border-0 shadow-sm rounded-4">
                                    <div class="card-body p-4 text-center">
                                        <div class="mb-3 d-flex justify-content-between align-items-center">
                                            <span class="badge bg-primary rounded-pill">REQUIRED</span>
                                            <h6 class="mb-0 fw-bold">Business Permit</h6>
                                        </div>
                                        <div
                                            class="position-relative group mb-3 rounded-3 overflow-hidden border-2 border border-dashed p-1">
                                            <img :src="landlord.businessPermitPreview || (landlord.businessPermit ? '/' + landlord.businessPermit : '/images/no-file.png')"
                                                class="img-fluid rounded shadow-sm"
                                                style="height: 180px; width: 100%; object-fit: contain;">
                                            <label for="businessPermit"
                                                class="btn btn-sm btn-dark position-absolute top-50 start-50 translate-middle opacity-0 group-hover-visible">
                                                Change Image
                                            </label>
                                        </div>
                                        <input type="file" id="businessPermit" class="d-none" accept="image/*"
                                            @change="previewBusinessPermit">
                                        <label for="businessPermit" class="btn btn-light border w-100 fw-bold py-2"><i
                                                class="bi bi-upload me-2"></i>Upload Permit</label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="card h-100 border-0 shadow-sm rounded-4">
                                    <div class="card-body p-4 text-center">
                                        <div class="mb-3 d-flex justify-content-between align-items-center">
                                            <span class="badge bg-success rounded-pill">REQUIRED</span>
                                            <h6 class="mb-0 fw-bold">Government ID</h6>
                                        </div>
                                        <div
                                            class="position-relative group mb-3 rounded-3 overflow-hidden border-2 border border-dashed p-1">
                                            <img :src="landlord.governmentIDPreview || (landlord.govermentID ? '/' + landlord.govermentID : '/images/no-file.png')"
                                                class="img-fluid rounded shadow-sm"
                                                style="height: 180px; width: 100%; object-fit: contain;">
                                            <label for="governmentID"
                                                class="btn btn-sm btn-dark position-absolute top-50 start-50 translate-middle opacity-0 group-hover-visible">
                                                Change Image
                                            </label>
                                        </div>
                                        <input type="file" id="governmentID" class="d-none" accept="image/*"
                                            @change="previewGovernmentID">
                                        <label for="governmentID" class="btn btn-light border w-100 fw-bold py-2"><i
                                                class="bi bi-upload me-2"></i>Upload ID</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer border-0 p-4">
                        <button class="btn btn-dark w-100 py-3 fw-bold rounded-3 shadow-sm" @click="updateDocuments">
                            <i class="bi bi-cloud-arrow-up-fill me-2"></i> COMMIT DOCUMENT UPDATES
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <Modalconfirmation ref="modal" />
    <Toastcomponents ref="toast" />
</template>

<style scoped>
.group:hover .group-hover-visible {
    opacity: 1 !important;
    transition: 0.3s;
}

.group-hover-visible {
    transition: 0.3s;
}

.input-group-text {
    border-color: #dee2e6;
}

.form-control:focus {
    border-color: #0d6efd;
    box-shadow: none;
}
</style>
<script>
import axios from 'axios';
import Toastcomponents from '@/components/Toastcomponents.vue';
import Loader from '@/components/loader.vue';
import Modalconfirmation from '@/components/modalconfirmation.vue';
import { debounce } from 'lodash';
import NotificationList from '@/components/notifications.vue';
export default {
    components: {
        Toastcomponents,
        Loader,
        Modalconfirmation,
        NotificationList,
    },
    name: 'LandlordUpdate',
    data() { 
        return {
            landlord: {
                landlordID: '',
                firstname: '',
                lastname: '',
                email: '',
                gender: '',
                phoneNumber: '',
                profilePicUrl: '',
                previewPicUrl: '',
                profilePicFile: '',  
                isVerified: '',
                businessPermit: '',
                businessPermitPreview: '',
                businessPermitFile: '',
                govermentID: '',
                governmentIDPreview: '',
                governmentIDFile : '',
            },
            error: {},
            landlord_id: '',
            clickUpdateDocument: false,

        }
    },
    methods: {
        fetchLandlordData() {
            this.$refs.loader.loading = true;

            fetch('/get/landlord/data/' + this.landlord_id)
                .then(response => response.json())
                .then(data => {
                    if (data.landlord) {
                            this.landlord = {
                                firstname: data.landlord.firstname ?? '',
                                lastname: data.landlord.lastname ?? '',
                                email: data.landlord.email ?? '',
                                gender: data.landlord.gender ?? '',
                                phoneNumber: data.landlord.phoneNumber ?? '',
                                landlordID: data.landlord.landlordID ?? '',
                                profilePicUrl: data.landlord.profilePicUrl ?? '',
                                isVerified: data.landlord.isVerified ?? '',
                                govermentID: data.landlord.govermentID ?? '',
                                businessPermit: data.landlord.businessPermit ?? '',

                            };
                         this.$refs.loader.loading = false;

                    } else {
                        console.error('Landlord data not found');
                        this.$refs.loader.loading = false;

                    }
                })
                .catch(error => console.error('Error fetching landlord data:', error));
        },
         btnclickUpdateDocument() { 
            this.clickUpdateDocument = true;
        },
        async updateLandlordAccount() { 
            try {
                const confirmed = await this.$refs.modal.show({
                    title: 'Update Account',
                    message: `Confirm update to this account information?`,
                    functionName: 'Update Account',
                });
                if (!confirmed) {
                    return;
                }
                this.$refs.loader.loading = true;
                const formdata = new FormData();
                formdata.append('firstname', this.landlord.firstname);
                formdata.append('lastname', this.landlord.lastname);
                formdata.append('gender', this.landlord.gender);
                if (this.landlord.profilePicFile) {
                    formdata.append('profilePicUrl', this.landlord.profilePicFile);
                }
                const response = await axios.post(`/update/landlord/data/${this.landlord.landlordID}`, formdata, {
                    headers: { 'Content-Type': 'multipart/form-data' }
                });        
                if (response.data.status === 'success') { 
                    this.error = {};
                    this.landlord = response.data.landlord;
                    this.$refs.toast.showToast(response.data.message, 'success');
                }
                    
            }
            catch (error) {
                    if (error.response && error.response.status === 422) {
                        // Laravel validation errors
                        this.error = error.response.data.errors;
                    } else {
                        console.log(error);
                    }
                }

            
            finally { 
                this.$refs.loader.loading = false;

            }
        },
        async updateDocuments() {
            try {
                this.$refs.loader.loading = true;

                const formdata = new FormData();

                // Business Permit
                if (this.landlord.businessPermitFile) {
                    formdata.append('businessPermit', this.landlord.businessPermitFile);
                }

                // Government ID
                if (this.landlord.governmentIDFile) {
                    formdata.append('governmentID', this.landlord.governmentIDFile);
                }

                // Send to backend
                const response = await axios.post(
                    `/update/landlord/documents/${this.landlord.landlordID}`,
                    formdata,
                    { headers: { "Content-Type": "multipart/form-data" } }
                );

                if (response.data.status === "success") {
                    this.landlord = response.data.landlord; 
                    this.clickUpdateDocument = false;
                    this.$refs.toast.showToast(response.data.message, "success");
                }
            }
            catch (error) {
                if (error.response && error.response.status === 422) {
                    this.error = error.response.data.errors; // validation errors
                } else {
                    console.error(error);
                    this.$refs.toast.showToast("Something went wrong. Try again.", "error");
                }
            }
            finally {
                console.log("Update documents request finished.");
                this.$refs.loader.loading = false;

            }
        },

        previewImage(event) {
            const file = event.target.files[0];
            if (file) {
                this.landlord.previewPicUrl = URL.createObjectURL(file);
                this.landlord.profilePicFile = file; // ✅ diri siya gi-assign
            }
        },
        previewBusinessPermit(event) {
            const file = event.target.files[0];
            if (file) {
                this.landlord.businessPermitPreview = URL.createObjectURL(file);
                this.landlord.businessPermitFile = file; // keep file for upload
            }
        },
        previewGovernmentID(event) {
            const file = event.target.files[0];
            if (file) {
                this.landlord.governmentIDPreview = URL.createObjectURL(file);
                this.landlord.governmentIDFile = file; // keep file for upload
            }
        },
    },
    mounted() {
        const element = document.getElementById('landlordaccountUpdated');
        this.landlord_id = element.dataset.landlordId;
        this.fetchLandlordData();
        // window.vueInstance = this;


        }
}
</script>
