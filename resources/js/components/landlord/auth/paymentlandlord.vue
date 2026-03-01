<template>
    <Loader ref="loader" />
    <NotificationList ref="toastRef" />

    <div class="container-fluid bg-light min-vh-100 p-0 overflow-hidden">
        <div class="row g-0 h-100">
            <div class="col-lg-4 col-xl-3 bg-dark text-white p-4 p-md-5 d-flex flex-column shadow-lg z-1">
                <div class="mb-5">
                    <span class="badge bg-warning text-dark fw-bold px-3 py-2 mb-3">DORMHUB PRO</span>
                    <h2 class="fw-bold">Unlock Your Full Potential</h2>
                    <p class="text-white-50">Join our community of verified landlords and start filling your rooms
                        today.</p>
                </div>

                <div class="flex-grow-1">
                    <div class="d-flex align-items-start mb-4">
                        <div class="bg-primary bg-opacity-25 p-2 rounded-3 me-3">
                            <i class="bi bi-cloud-arrow-up text-info fs-4"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Unlimited Listings</h6>
                            <small class="text-white-50">Upload and manage all your properties in one dashboard.</small>
                        </div>
                    </div>

                    <div class="d-flex align-items-start mb-4">
                        <div class="bg-primary bg-opacity-25 p-2 rounded-3 me-3">
                            <i class="bi bi-megaphone text-info fs-4"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Priority Placement</h6>
                            <small class="text-white-50">Your dorms appear at the top of tenant search results.</small>
                        </div>
                    </div>

                    <div class="d-flex align-items-start mb-4">
                        <div class="bg-primary bg-opacity-25 p-2 rounded-3 me-3">
                            <i class="bi bi-patch-check text-info fs-4"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Verified Trust Badge</h6>
                            <small class="text-white-50">Increase tenant inquiries by up to 40% with a verified
                                profile.</small>
                        </div>
                    </div>
                </div>

                <div class="mt-auto pt-4 border-top border-secondary text-center">
                    <div class="d-flex justify-content-center gap-3 opacity-50 mb-2">
                        <i class="bi bi-shield-lock fs-5"></i>
                        <i class="bi bi-credit-card fs-5"></i>
                        <i class="bi bi-incognito fs-5"></i>
                    </div>
                    <small class="text-white-50 fst-italic">Secure End-to-End Encryption</small>
                </div>
            </div>

            <div class="col-lg-8 col-xl-9 d-flex align-items-center justify-content-center p-3 p-md-5">

                <div v-if="verified === 0" class="card border-0 shadow-lg rounded-4 overflow-hidden w-100"
                    style="max-width: 500px;">
                    <div class="bg-primary p-4 text-center text-white">
                        <h4 class="fw-bold mb-1">Account Upgrade</h4>
                        <p class="mb-0 opacity-75">Secure One-Time Verification Fee</p>
                    </div>

                    <div class="card-body p-4 p-md-5">
                        <div class="text-center mb-4">
                            <div class="display-5 fw-bold text-dark mb-1">₱{{ amount }}</div>
                            <span class="text-muted small">Lifetime Verification</span>
                        </div>

                        <div
                            class="bg-light rounded-4 p-3 mb-4 d-flex align-items-center justify-content-between border">
                            <div class="d-flex align-items-center">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/5a/GCash_logo.png/1200px-GCash_logo.png"
                                    alt="GCash" style="height: 20px;" class="me-3">
                                <span class="fw-bold text-secondary">GCash E-Wallet</span>
                            </div>
                            <i class="bi bi-chevron-down text-muted"></i>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold text-uppercase text-muted">Billing Email
                                Address</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0"><i
                                        class="bi bi-envelope text-primary"></i></span>
                                <input type="email" class="form-control border-start-0 py-2 shadow-none"
                                    placeholder="you@email.com" v-model="email" />
                            </div>
                            <p class="text-danger mt-1 small" v-if="error.email"><i
                                    class="bi bi-exclamation-circle me-1"></i>{{ error.email[0] }}</p>
                        </div>

                        <button class="btn btn-primary btn-lg w-100 py-3 rounded-3 shadow fw-bold mb-3"
                            @click="payWithGCash" :disabled="loading">
                            <span v-if="loading">
                                <span class="spinner-border spinner-border-sm me-2"></span>Processing...
                            </span>
                            <span v-else>
                                <i class="bi bi-lock-fill me-2"></i> Pay Now ₱{{ amount }}
                            </span>
                        </button>

                        <div class="text-center">
                            <p class="text-muted small mb-0">By clicking "Pay Now", you agree to our <a href="#"
                                    class="text-decoration-none">Terms of Service</a></p>
                        </div>
                    </div>
                </div>

                <div v-else class="text-center animate__animated animate__fadeIn" style="max-width: 450px;">
                    <div class="mb-4">
                        <div class="bg-success bg-opacity-10 d-inline-block p-4 rounded-circle shadow-sm mb-3">
                            <i class="bi bi-check-circle-fill text-success" style="font-size: 5rem;"></i>
                        </div>
                    </div>
                    <h2 class="fw-bold text-dark">Welcome Aboard!</h2>
                    <p class="text-muted fs-5 mb-4">Your account is fully verified. Your verified badge is now active on
                        all your listings.</p>
                    <div class="d-grid gap-2">
                        <button class="btn btn-dark btn-lg rounded-pill shadow-sm" @click="$router.push('/dashboard')">
                            Go to Dashboard <i class="bi bi-arrow-right ms-2"></i>
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>
</template>

<style scoped>
.z-1 {
    z-index: 1;
}

.transition-all {
    transition: all 0.2s ease-in-out;
}

.shadow-lg {
    box-shadow: 0 1rem 3rem rgba(0, 0, 0, 0.175) !important;
}

/* Custom text-info for dark backgrounds */
.text-info {
    color: #4edce2 !important;
}
</style>

<script>
import axios from "axios";
import Loader from '@/components/loader.vue';
import Modalconfirmation from '@/components/modalconfirmation.vue';
import NotificationList from '@/components/notifications.vue';
export default {
     components: {
        Loader,
        Modalconfirmation,
        NotificationList
    },
    data() {
        return {
            email: "",
            amount: 500, 
            loading: false,
            error: {},
            verified: 0,
            landlord_id: '',
        };
    },
    methods: {
        async payWithGCash() {

            if (!this.email) {
                this.error.email = ['Email is required.'];
                return;
            }
            
            try {
                this.$refs.loader.loading = true;

                const res = await axios.post(
                    `/landlord/verify-payment`,
                    {
                        paymentEmail: this.email,
                        amount: this.amount,

                    }
                );
                window.location.href = res.data.checkout_url;
                this.error = {};

            } catch (err) {
                console.error(err.response?.data || err);
                alert("Something went wrong. Please try again.");
            } finally {
                this.$refs.loader.loading = false;
            }
        },
        async cancelAnimationFrame() {
            const response = await axios.get('/landlord/{landlord_id}/payment-cancel');
            if(response.data.status === 'cancelled') {
                alert('Payment was cancelled. Please try again.');
            }
        },
        async fetchLandlordData() {

            try {
                const response = await axios.get(`/get/landlord/data/${this.landlord_id}`);
                this.verified = response.data.landlord.isVerified;
            } catch (error) {
                console.error('Error fetching landlord data:', error);
            }
        }
    },
    mounted() { 
        const element = document.getElementById('paymentLandlord');
        this.landlord_id = element.dataset.landlordId;
        this.fetchLandlordData();
        const params = new URLSearchParams(window.location.search);
        const status = params.get('status');

        if (status === 'success') {
            this.$refs.toast.show('✅ Payment Success! Your account is now verified.');
            // Optional: call backend to save payment info
        } else if (status === 'cancelled') {
            this.$refs.toast.show('⚠️ Payment was cancelled.');
        }
     
    }
};
</script>
