<template>
    <Loader ref="loader" />
    <NotificationList ref="toastRef" />

    <div class="container py-4">
        <div class="profile-header card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
            <div class="header-bg"></div>
            <div class="card-body text-center position-relative pt-0">
                <div class="avatar-wrapper">
                    <img :src="tenant.previewPicUrl || (tenant.profilePicUrl ? '/storage/' + tenant.profilePicUrl : '/default-avatar.png')"
                        alt="Profile Preview" class="profile-img shadow">

                    <label for="profilePic" class="btn-camera shadow-sm">
                        <i class="bi bi-camera-fill"></i>
                    </label>
                </div>

                <input type="file" id="profilePic" name="profilePicUrl" accept="image/*" class="d-none"
                    @change="previewImage">

                <h4 class="fw-bold mt-3 mb-1">{{ tenant.firstname }} {{ tenant.lastname }}</h4>
                <span v-if="tenant.role" class="badge-role">
                    <i class="bi bi-patch-check-fill me-1"></i> Verified Tenant
                </span>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4 p-4">
            <div class="row g-4">
                <div class="col-12 border-bottom pb-2">
                    <h6 class="fw-bold text-primary text-uppercase letter-spacing-1">
                        <i class="bi bi-person-lines-fill me-2"></i>Personal Information
                    </h6>
                </div>

                <div class="col-md-6">
                    <label class="form-label-custom required">First Name</label>
                    <div class="input-group-custom">
                        <i class="bi bi-person icon-prefix"></i>
                        <input type="text" class="form-control-custom" v-model="tenant.firstname"
                            placeholder="Enter first name">
                    </div>
                    <p class="error-msg" v-if="error.firstname">{{ error.firstname[0] }}</p>
                </div>

                <div class="col-md-6">
                    <label class="form-label-custom required">Last Name</label>
                    <div class="input-group-custom">
                        <i class="bi bi-person icon-prefix"></i>
                        <input type="text" class="form-control-custom" v-model="tenant.lastname"
                            placeholder="Enter last name">
                    </div>
                    <p class="error-msg" v-if="error.lastname">{{ error.lastname[0] }}</p>
                </div>

                <div class="col-md-6">
                    <label class="form-label-custom">Email Address <i
                            class="bi bi-lock-fill ms-1 text-muted"></i></label>
                    <div class="input-group-custom disabled">
                        <i class="bi bi-envelope icon-prefix"></i>
                        <input type="email" class="form-control-custom" v-model="tenant.email" readonly>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label-custom">Phone Number <i
                            class="bi bi-lock-fill ms-1 text-muted"></i></label>
                    <div class="input-group-custom disabled">
                        <i class="bi bi-phone icon-prefix"></i>
                        <input type="tel" class="form-control-custom" v-model="tenant.phoneNumber" readonly>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label-custom required">Gender</label>
                    <div class="input-group-custom">
                        <i class="bi bi-gender-ambiguous icon-prefix"></i>
                        <select class="form-select-custom" v-model="tenant.gender">
                            <option disabled value="">Select gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>
                </div>

                <div class="col-12 border-bottom pb-2 mt-5">
                    <h6 class="fw-bold text-primary text-uppercase letter-spacing-1">
                        <i class="bi bi-geo-alt-fill me-2"></i>Address Details
                    </h6>
                </div>

                <div class="col-md-4">
                    <label class="form-label-custom">City</label>
                    <input type="text" class="form-control-custom light-input" v-model="tenant.city" readonly>
                </div>

                <div class="col-md-4">
                    <label class="form-label-custom">Province</label>
                    <input type="text" class="form-control-custom light-input" v-model="tenant.province" readonly>
                </div>

                <div class="col-md-4">
                    <label class="form-label-custom">Postal Code</label>
                    <input type="text" class="form-control-custom light-input" v-model="tenant.postalCode" readonly>
                </div>

                <div class="col-12">
                    <label class="form-label-custom">Current Full Address</label>
                    <div class="input-group-custom disabled">
                        <i class="bi bi-map icon-prefix"></i>
                        <input type="text" class="form-control-custom" v-model="tenant.currentAddress" readonly>
                    </div>
                </div>
            </div>

            <div class="text-center mt-5">
                <button type="submit" class="btn btn-update shadow" @click="updateTenantAccount">
                    <i class="bi bi-cloud-arrow-up-fill me-2"></i> Save Profile Changes
                </button>
            </div>
        </div>
    </div>

    <Modalconfirmation ref="modal" />
    <Toastcomponents ref="toast" />
</template>

<style scoped>
/* Header Styling */
.header-bg {
    height: 100px;
    background: linear-gradient(90deg, #4edce2 0%, #34b5b9 100%);
}

.avatar-wrapper {
    position: relative;
    margin-top: -70px;
    display: inline-block;
}

.profile-img {
    width: 140px;
    height: 140px;
    object-fit: cover;
    border-radius: 50%;
    border: 5px solid #fff;
    background: #fff;
}

.btn-camera {
    position: absolute;
    bottom: 5px;
    right: 5px;
    width: 40px;
    height: 40px;
    background: #fff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    color: #4edce2;
    transition: 0.3s;
}

.btn-camera:hover {
    transform: scale(1.1);
    background: #4edce2;
    color: #fff;
}

.badge-role {
    background: #e1f9fa;
    color: #2da5a9;
    padding: 6px 16px;
    border-radius: 50px;
    font-size: 0.85rem;
    font-weight: 700;
}

/* Form Styling */
.form-label-custom {
    font-weight: 700;
    font-size: 0.85rem;
    color: #475569;
    margin-bottom: 8px;
}

.input-group-custom {
    position: relative;
    display: flex;
    align-items: center;
}

.icon-prefix {
    position: absolute;
    left: 15px;
    color: #94a3b8;
}

.form-control-custom,
.form-select-custom {
    width: 100%;
    padding: 12px 12px 12px 45px;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    background: #fff;
    transition: 0.3s;
    font-size: 0.95rem;
}

.form-control-custom:focus {
    outline: none;
    border-color: #4edce2;
    box-shadow: 0 0 0 4px rgba(78, 220, 226, 0.1);
}

.disabled .form-control-custom {
    background-color: #f8fafc;
    color: #64748b;
    cursor: not-allowed;
}

.light-input {
    padding-left: 15px;
    background: #f8fafc;
}

/* Errors & Buttons */
.error-msg {
    color: #dc3545;
    font-size: 0.75rem;
    font-style: italic;
    margin-top: 5px;
}

.btn-update {
    background: #4edce2;
    color: white;
    padding: 14px 40px;
    border-radius: 50px;
    border: none;
    font-weight: 700;
    transition: 0.3s;
}

.btn-update:hover {
    background: #34b5b9;
    transform: translateY(-2px);
}

.letter-spacing-1 {
    letter-spacing: 1px;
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
    name: 'TenantUpdate',
    data() {
        return {
            tenant: {
                tenantID: '',
                firstname: '',
                lastname: '',
                email: '',
                gender: '',
                city: '',
                province: '',
                region: '',
                currentAddress: '',
                postalCode: '',
                role: '',
                phoneNumber: '',
                profilePicUrl: '',
                previewPicUrl: '',
                profilePicFile: '',
            },
            error: {},
            tenant_id: '',
            clickUpdateDocument: false,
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
        async fetchTenantData() {
            this.$refs.loader.loading = true;
            try {
                const response = await axios.get('/get/tenant/data/' + this.tenant_id);

                if (response.data.tenant) {
                    this.tenant = {
                        firstname: response.data.tenant.firstname ?? '',
                        lastname: response.data.tenant.lastname ?? '',
                        email: response.data.tenant.email ?? '',
                        gender: response.data.tenant.gender ?? '',
                        phoneNumber: response.data.tenant.phoneNumber ?? '',
                        tenantID: response.data.tenant.tenantID ?? '',
                        profilePicUrl: response.data.tenant.profilePicUrl ?? '',
                        isVerified: response.data.tenant.isVerified ?? '',
                        govermentID: response.data.tenant.govermentID ?? '',
                        businessPermit: response.data.tenant.businessPermit ?? '',
                        city: response.data.tenant.city ?? '',
                        province: response.data.tenant.province ?? '',
                        postalCode: response.data.tenant.postalCode ?? '',
                        currentAddress: response.data.tenant.currentAddress ?? '',
                        role: response.data.tenant.role ?? '',
                        region: response.data.tenant.region ?? '',

                        


                    };
                } else {
                    console.error('Tenant data not found');
                }
            }
            catch (error) {
                console.error('Error fetching tenant data:', error);
            }
            finally {
                this.$refs.loader.loading = false;
            }
        },

        btnclickUpdateDocument() {
            this.clickUpdateDocument = true;
        },
        async updateTenantAccount() {
            try {
                const confirmed = await this.$refs.modal.show({
                    title: 'Update Account',
                    message: `Confirm update to this account information?`,
                    functionName: 'Update Account',
                });
                if (!confirmed) {
                    return false;
                }
                this.$refs.loader.loading = true;
               
                const formdata = new FormData();
                formdata.append('firstname', this.tenant.firstname);
                formdata.append('lastname', this.tenant.lastname);
                formdata.append('gender', this.tenant.gender);
                if (this.tenant.profilePicFile) {
                    formdata.append('profilePicUrl', this.tenant.profilePicFile); // only append file
                }
                const response = await axios.post(`/update/tenant/data/${this.tenant.tenantID}`, formdata, {
                    headers: { 'Content-Type': 'multipart/form-data' }
                });
                if (response.data.status === 'success') {
                    this.error = {};
                    this.tenant = response.data.tenant;
                    this.$refs.toast.showToast(response.data.message, 'success');
                    return true; 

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
       
        previewImage(event) {
            const file = event.target.files[0];
            if (file) {
                this.tenant.previewPicUrl = URL.createObjectURL(file);
                this.tenant.profilePicFile = file; // ✅ diri siya gi-assign
            }
        },
      
    },
    mounted() {
        const element = document.getElementById('tenantupdateaccount');
        this.tenant_id = element.dataset.tenantId;
        this.fetchTenantData();
        this.subscribeToNotifications();
      


    }
}
</script>
