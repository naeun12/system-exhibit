<template>
    <Loader ref="loader" />
    <Toastcomponents ref="toast" />

    <div class="container min-vh-100 d-flex align-items-center justify-content-center py-5">
        <div class="card border-0 shadow-lg overflow-hidden w-100"
            style="max-width: 500px; border-radius: 30px; background: #ffffff;">

            <div style="height: 6px; background: linear-gradient(90deg, #4edce2, #1fb6ff);"></div>

            <div class="card-body p-4 p-md-5">
                <div class="text-center mb-5">
                    <div class="bg-primary bg-opacity-10 d-inline-block p-3 rounded-circle mb-3">
                        <i class="bi bi-house-heart-fill text-primary fs-1"></i>
                    </div>
                    <h2 class="fw-bold text-dark">Welcome Back</h2>
                    <p class="text-muted small">Manage your properties and tenants with ease.</p>
                </div>

                <form @submit.prevent="LandlordLogin" novalidate>
                    <div class="mb-4">
                        <label for="email" class="form-label small fw-bold text-muted text-uppercase">Email
                            Address</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-2 border-end-0"
                                style="border-color: #e9ecef; border-radius: 12px 0 0 12px;">
                                <i class="bi bi-envelope text-muted"></i>
                            </span>
                            <input type="email" name="email" id="email"
                                class="form-control border-2 border-start-0 p-3 shadow-none" v-model="email"
                                placeholder="name@example.com"
                                style="border-color: #e9ecef; border-radius: 0 12px 12px 0; font-size: 0.95rem;">
                        </div>
                        <span v-if="errors.email" class="text-danger x-small mt-1 d-block">
                            <i class="bi bi-exclamation-circle me-1"></i> {{ errors.email[0] }}
                        </span>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between">
                            <label for="password"
                                class="form-label small fw-bold text-muted text-uppercase">Password</label>
                        </div>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-2 border-end-0"
                                style="border-color: #e9ecef; border-radius: 12px 0 0 12px;">
                                <i class="bi bi-shield-lock text-muted"></i>
                            </span>
                            <input :type="showPassword ? 'text' : 'password'" id="password" name="password"
                                v-model="password" class="form-control border-2 border-start-0 p-3 shadow-none"
                                placeholder="Enter password"
                                style="border-color: #e9ecef; border-radius: 0 12px 12px 0; font-size: 0.95rem;">
                        </div>
                        <span v-if="errors.password" class="text-danger x-small mt-1 d-block">
                            <i class="bi bi-exclamation-circle me-1"></i> {{ errors.password[0] }}
                        </span>
                    </div>

                    <div class="d-flex align-items-center justify-content-between mb-4 mt-2">
                        <div class="form-check">
                            <input type="checkbox" id="show-password" class="form-check-input"
                                @click="toggleShowPassword" style="cursor: pointer;">
                            <label for="show-password" class="form-check-label small text-muted"
                                style="cursor: pointer;">
                                Show Password
                            </label>
                        </div>
                    </div>

                    <button type="submit"
                        class="btn btn-primary w-100 py-3 rounded-3 shadow-sm fw-bold border-0 transition-all hover-up"
                        style="background: linear-gradient(135deg, #4edce2, #1fb6ff); letter-spacing: 0.5px;">
                        LOG IN TO DASHBOARD
                    </button>
                </form>

                <div class="text-center mt-5">
                    <p class="text-muted small mb-0">
                        New to Dormhub?
                        <a @click="clickSignupLink" style="cursor: pointer;"
                            class="text-primary fw-bold text-decoration-none border-bottom border-primary border-2 pb-1 ms-1">
                            Create Landlord Account
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.x-small {
    font-size: 0.75rem;
}

.transition-all {
    transition: all 0.3s ease;
}

.hover-up:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(31, 182, 255, 0.2) !important;
    filter: brightness(1.05);
}

.input-group-text {
    transition: all 0.3s ease;
}

/* Highlight input group when focused */
.form-control:focus+.input-group-text,
.form-control:focus {
    border-color: #4edce2 !important;
}
</style>
<script>
import axios from 'axios';
import Toastcomponents from '@/components/Toastcomponents.vue';
import Loader from '@/components/loader.vue';

export default {
    components: {
        Toastcomponents,
        Loader

    },
    data() {
        return {
            email: '',
            password: '',
            errors: {},
            linkSignup: '',
        };

    },
    methods: {
        async LandlordLogin() {

            const formData = new FormData();
            formData.append('email', this.email);
            formData.append('password', this.password);
            try {
                this.$refs.loader.loading = true;

                const response = await axios.post('/loginLandlord', formData, {
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });
                if (response.data.status === "success") {
                    const userId = response.data.landlord.id;
                    const userName = response.data.landlord.firstname;
                    localStorage.setItem('landlord_id', userId);
                    localStorage.setItem('landlord_name', userName);
                    window.location.href = `/landlordDashboard/${userId}`;
                    this.$refs.loader.loading = false;;
                    this.errors = {};
                    this.fill();

                    return true;
                }
            }
            catch (error) {
                this.$refs.loader.loading = false;
                this.errors = {}; // clear previous errors
                if (error.response) {
                    if (error.response.status === 422) {
                        // Validation errors
                        this.errors = error.response.data.errors || {};
                    } else if (error.response.status === 401) {
                        this.$refs.toast.showToast(error.response.data.message, 'danger');
                    } else if (error.response.status === 403) {
                        this.$refs.toast.showToast(error.response.data.message, 'warning');
                    }
                }
            }

            finally { 
                this.$refs.loader.loading = false;

            }


        },

        fill() {
            this.email = "";
            this.password = "";
            this.messageToaste = "";
        },
        toggleShowPassword() {
            const passwordField = document.getElementById('password');
            const type = passwordField.type === 'password' ? 'text' : 'password';
            passwordField.type = type;
        },
        clickSignupLink() {

            window.location.href = "/landlordregister";
        }


    },

}

</script>