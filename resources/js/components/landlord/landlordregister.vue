<template>
    <Loader ref="loader" />
    <Toastcomponents ref="toast" />

    <div class="container py-5 d-flex justify-content-center">
            <div style="height: 8px; background: linear-gradient(90deg, #4edce2, #1fb6ff);"></div>

            <div class="card-body p-4 p-md-5">
                <div class="mb-5">
                    <div class="d-flex justify-content-between position-relative">
                        <div class="position-absolute top-50 start-0 end-0 translate-middle-y bg-light"
                            style="height: 3px; z-index: 0;"></div>
                        <div class="position-absolute top-50 start-0 translate-middle-y bg-primary transition-all"
                            :style="{ width: (currentStep / (steps.length - 1)) * 100 + '%', height: '3px' }">
                        </div>

                        <div v-for="(step, index) in steps" :key="index" class="position-relative text-center"
                            style="z-index: 1;">
                            <button
                                class="btn rounded-circle d-flex align-items-center justify-content-center border-3 p-0 mx-auto transition-all"
                                :class="currentStep >= index ? 'btn-primary border-primary text-white' : 'btn-light border-light text-muted'"
                                :disabled="index > currentStep" style="width: 45px; height: 45px; font-weight: 700;">
                                <i v-if="currentStep > index" class="bi bi-check-lg"></i>
                                <span v-else>{{ index + 1 }}</span>
                            </button>
                            <p class="small mt-2 mb-0 d-none d-md-block fw-bold text-uppercase"
                                :class="currentStep === index ? 'text-primary' : 'text-muted'"
                                style="font-size: 11px; letter-spacing: 0.5px;">
                                {{ step }}
                            </p>
                        </div>
                    </div>
                </div>

                <form @submit.prevent="nextStep">
                    <div class="tab-content">

                        <div v-if="currentStep === 0" class="animate__animated animate__fadeIn">
                            <div class="text-center mb-4">
                                <h2 class="fw-bold text-dark">Create Landlord Account</h2>
                                <p class="text-muted">Start by setting up your professional profile.</p>
                            </div>

                            <div class="d-flex justify-content-center mb-5">
                                <div class="position-relative">
                                    <div class="avatar-wrapper rounded-circle border border-4 border-light shadow-sm overflow-hidden"
                                        style="width: 140px; height: 140px;">
                                        <img class="profile-pic w-100 h-100 object-fit-cover" :src="previewPic"
                                            alt="Profile Picture" />
                                    </div>
                                    <button type="button"
                                        class="btn btn-primary position-absolute bottom-0 end-0 rounded-circle shadow"
                                        @click="triggerProfileInput"
                                        style="width: 40px; height: 40px; border: 3px solid white;">
                                        <i class="bi bi-camera-fill"></i>
                                    </button>
                                    <input ref="fileInput" class="d-none" name="profile_pic" id="profile-pic"
                                        type="file" accept="image/*" @change="handleImageUpload" />
                                </div>
                            </div>

                            <div v-if="errors.profilePic"
                                class="alert alert-danger border-0 rounded-3 small py-2 text-center mb-4">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ errors.profilePic[0] }}
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="firstname" class="form-label small fw-bold text-muted">FIRST
                                        NAME</label>
                                    <input type="text" class="form-control p-3 custom-input" placeholder="John"
                                        v-model="firstname" id="firstname" name="firstname" />
                                    <span v-if="errors.firstname" class="text-danger small mt-1 d-block">{{
                                        errors.firstname[0] }}</span>
                                </div>
                                <div class="col-md-6">
                                    <label for="lastname" class="form-label small fw-bold text-muted">LAST NAME</label>
                                    <input type="text" class="form-control p-3 custom-input" placeholder="Doe"
                                        v-model="lastname" name="lastname" id="lastname" />
                                    <span v-if="errors.lastname" class="text-danger small mt-1 d-block">{{
                                        errors.lastname[0] }}</span>
                                </div>
                                <div class="col-12">
                                    <label for="email" class="form-label small fw-bold text-muted">EMAIL ADDRESS</label>
                                    <input type="email" class="form-control p-3 custom-input" id="email" name="email"
                                        placeholder="example@email.com" v-model="email" />
                                    <span v-if="errors.email" class="text-danger small mt-1 d-block">{{ errors.email[0]
                                        }}</span>
                                </div>
                                <div class="col-md-6">
                                    <label for="password" class="form-label small fw-bold text-muted">PASSWORD</label>
                                    <input type="password" class="form-control p-3 custom-input" placeholder="••••••••"
                                        v-model="password" name="password" id="password" />
                                    <span v-if="errors.password" class="text-danger small mt-1 d-block">{{
                                        errors.password[0] }}</span>
                                </div>
                                <div class="col-md-6">
                                    <label for="password_confirmation"
                                        class="form-label small fw-bold text-muted">CONFIRM PASSWORD</label>
                                    <input type="password" class="form-control p-3 custom-input" placeholder="••••••••"
                                        v-model="password_confirmation" name="password_confirmation"
                                        id="password_confirmation" />
                                </div>
                                <div class="col-12">
                                    <div class="form-check form-switch mb-3">
                                        <input class="form-check-input" type="checkbox" id="showpassword"
                                            @click="showpassword" style="cursor: pointer;">
                                        <label class="form-check-label small text-muted" for="showpassword">Show
                                            Passwords</label>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <label for="phonenumber" class="form-label small fw-bold text-muted">PHONE
                                        NUMBER</label>
                                    <input type="tel" id="phonenumber" class="form-control p-3 custom-input"
                                        placeholder="09XX XXX XXXX" v-model="phonenumber" name="phonenumber" />
                                    <span v-if="errors.phonenumber" class="text-danger small mt-1 d-block">{{
                                        errors.phonenumber[0] }}</span>
                                </div>
                                <div class="col-md-4">
                                    <label for="gender" class="form-label small fw-bold text-muted">GENDER</label>
                                    <select class="form-select p-3 custom-input" name="gender" v-model="gender"
                                        id="gender">
                                        <option value="">Select</option>
                                        <option value="male">Male</option>
                                        <option value="female">Female</option>
                                    </select>
                                    <span v-if="errors.gender" class="text-danger small mt-1 d-block">{{
                                        errors.gender[0] }}</span>
                                </div>
                            </div>
                        </div>

                        <div v-if="currentStep === 1" class="animate__animated animate__fadeIn text-center py-4">
                            <h2 class="fw-bold mb-3">Identity Verification</h2>
                            <p class="text-muted mb-5">Please upload a valid government-issued ID to verify your
                                identity.</p>

                            <div class="upload-area p-5 border-2 border-dashed rounded-4 transition-all"
                                @click="triggerGovIdInput"
                                style="cursor: pointer; background: #fbfdfe; border-color: #4edce2;">
                                <input ref="govIdInput" class="d-none" id="gov-id" type="file" accept="image/*"
                                    @change="handleGovermentIdUpload" />
                                <div class="mb-3">
                                    <i class="bi bi-card-heading text-primary" style="font-size: 4rem;"></i>
                                </div>
                                <h5 class="fw-bold">Upload Government ID</h5>
                                <p class="text-muted small">Click to browse or drag and drop image file</p>
                            </div>

                            <div v-if="govermentIdPicPreview" class="mt-4 animate__animated animate__zoomIn">
                                <div class="position-relative d-inline-block">
                                    <img :src="govermentIdPicPreview" alt="Uploaded ID"
                                        class="img-fluid rounded-3 shadow" style="max-height: 250px;" />
                                    <button type="button" @click="removeGovermentPermitPic"
                                        class="btn btn-danger btn-sm position-absolute top-0 end-0 m-2 rounded-circle shadow">
                                        <i class="bi bi-x"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div v-if="currentStep === 2" class="animate__animated animate__fadeIn text-center py-4">
                            <h2 class="fw-bold mb-3">Business Accreditation</h2>
                            <p class="text-muted mb-5">Upload your valid Business Permit to start listing your
                                properties.</p>

                            <div class="upload-area p-5 border-2 border-dashed rounded-4 transition-all"
                                @click="triggerBusinessPermitInput"
                                style="cursor: pointer; background: #fbfdfe; border-color: #4edce2;">
                                <input ref="businessPermitInput" class="d-none" id="business-permit" type="file"
                                    accept="image/*" @change="handleBusinessPermitUpload" />
                                <div class="mb-3">
                                    <i class="bi bi-file-earmark-check text-primary" style="font-size: 4rem;"></i>
                                </div>
                                <h5 class="fw-bold">Upload Business Permit</h5>
                                <p class="text-muted small">Click to browse or drag and drop image file</p>
                            </div>

                            <div v-if="businessIdPicPreview" class="mt-4 animate__animated animate__zoomIn">
                                <div class="position-relative d-inline-block">
                                    <img :src="businessIdPicPreview" alt="Uploaded ID"
                                        class="img-fluid rounded-3 shadow" style="max-height: 250px;" />
                                    <button type="button" @click="removeBusinessPermitPic"
                                        class="btn btn-danger btn-sm position-absolute top-0 end-0 m-2 rounded-circle shadow">
                                        <i class="bi bi-x"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div v-if="currentStep === 3" class="animate__animated animate__fadeIn text-center py-5">
                            <div class="mb-4">
                                <div class="bg-primary bg-opacity-10 d-inline-block p-4 rounded-circle mb-3">
                                    <i class="bi bi-shield-lock-fill text-primary" style="font-size: 3rem;"></i>
                                </div>
                                <h2 class="fw-bold">OTP Verification</h2>
                                <p class="text-muted">Enter the 6-digit verification code sent to your email.</p>
                            </div>

                            <div class="d-flex justify-content-center gap-2 mb-4">
                                <input v-for="(digit, index) in otpdigits" :key="index" type="text"
                                    :ref="'otpInput' + index" maxlength="1"
                                    class="form-control text-center fw-bold fs-3 otp-box" v-model="otpdigits[index]"
                                    @input="handleInput(index, $event)"
                                    @keydown.backspace="handleBackspace(index, $event)" />
                            </div>

                            <div class="mb-5">
                                <div class="badge rounded-pill bg-light text-primary px-3 py-2 fw-bold"
                                    v-if="otpTimer > 0">
                                    <i class="bi bi-clock-history me-2"></i>Expires in: {{ formattedTime }}
                                </div>
                            </div>

                            <div class="d-grid gap-3 d-sm-flex justify-content-sm-center">
                                <button type="button" @click="RegisterLandlord"
                                    class="btn btn-primary px-5 py-3 rounded-pill fw-bold shadow-sm"
                                    style="background: linear-gradient(135deg, #4edce2, #1fb6ff); border: none;">
                                    Verify & Register
                                </button>
                                <button type="button" @click="resendOtp"
                                    class="btn btn-outline-secondary px-5 py-3 rounded-pill fw-bold"
                                    :disabled="otpTimer > 0">
                                    Resend OTP
                                </button>
                            </div>
                        </div>
                    </div>

                    <div v-if="currentStep < 3" class="d-flex justify-content-between mt-5 pt-4 border-top">
                        <button type="button" class="btn btn-light px-4 py-2 rounded-3 fw-bold text-muted"
                            @click="prevStep" :disabled="currentStep === 0">
                            <i class="bi bi-chevron-left me-2"></i>Previous
                        </button>
                        <button type="button" class="btn btn-primary px-5 py-2 rounded-3 fw-bold shadow-sm"
                            @click="nextStep" :disabled="currentStep === steps.length - 1"
                            style="background: #1fb6ff; border: none;">
                            Next Step<i class="bi bi-chevron-right ms-2"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
</template>

<style scoped>
.custom-input {
    border: 2px solid #edf2f7;
    border-radius: 12px;
    transition: all 0.3s;
}

.custom-input:focus {
    border-color: #4edce2;
    box-shadow: 0 0 0 4px rgba(78, 220, 226, 0.15);
}

.upload-area:hover {
    background: #f0fdfa !important;
    border-color: #1fb6ff !important;
    transform: translateY(-2px);
}

.otp-box {
    width: 55px;
    height: 65px;
    border: 2px solid #edf2f7;
    border-radius: 12px;
    transition: all 0.3s;
}

.otp-box:focus {
    border-color: #4edce2;
    background: #f0fdfa;
    box-shadow: 0 0 0 4px rgba(78, 220, 226, 0.15);
}

.transition-all {
    transition: all 0.3s ease;
}
</style>
<script>
import Loader from '@/components/loader.vue';
import axios from 'axios';
import Toastcomponents from '@/components/Toastcomponents.vue';

export default {
    components: {
        Toastcomponents,
        Loader

    },

    name: 'LandlordRegister',
    data() {
        return {
            //images
            previewPic: "/images/registertenant/Profile-PNG-Photo.png",
            govermentIdPicPreview: "",
            businessIdPicPreview: "",
            //messages, modals and toaster
            errors: {},
            //steps
            steps: ["Personal Details", "Identity Verification", "Business Documentation", "Email Verification"],
            currentStep: 0,
            //data
            firstname: "",
            lastname: "",
            email: "",
            password: "",
            password_confirmation: "",
            phonenumber: "",
            gender: "",
            profilePic: "",
            governmentIdFile: "",
            businessPermitFile: "",
            //loader and otp
            otpTimer: 0,
            otpdigits: Array(6).fill(''),


        };
    },
    //timer
  
    methods: {
        showToast(message, color = 'success') {
            this.messageToaster = message;
            this.toastColor = color;
            this.toaster = true;

            // Auto-hide after 3 seconds
            setTimeout(() => {
                this.ExitToaster();
            }, 3000);
        },
        ExitToaster() {
            this.toaster = false;
        },
        formattedTime() {

            const minutes = Math.floor(this.otpTimer / 60);
            const seconds = this.otpTimer % 60;
            return `${minutes}:${seconds < 10 ? '0' : ''}${seconds}`;
        },
        //Steps 1 to 4
       async nextStep() {
            if (this.currentStep < this.steps.length - 1) {
                let isValid = true;

                if (this.currentStep === 0) {
                    isValid = this.PersonalDetails();



                } else if (this.currentStep === 1) {
                    isValid = this.IdentityVerification();
                }
                else if (this.currentStep === 2) {
                    isValid = this.BusinessDocumentation();
                }


            }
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
        // image handler
        //profilePic
        handleImageUpload(event) {
            const file = event.target.files[0];
            if (file) {
                this.profilePic = file;
                this.previewPic = URL.createObjectURL(file);


            } else {
                this.previewPic = "/images/registertenant/Profile-PNG-Photo.png";
            }
        },
        triggerProfileInput() {
            if (this.$refs.fileInput) {
                this.$refs.fileInput.click();
            }
        },
        //GovermentId Picture
        handleGovermentIdUpload(event) {
            const file = event.target.files[0];
            if (file) {
                if (this.govermentIdPicPreview) {
                    URL.revokeObjectURL(this.govermentIdPicPreview);
                }
                this.governmentIdFile = file;
                this.govermentIdPicPreview = URL.createObjectURL(file);
            }
        },
        removeGovermentPermitPic() {
            if (this.govermentIdPicPreview) {
                URL.revokeObjectURL(this.govermentIdPicPreview);
                this.govermentIdPicPreview = "";
                this.governmentIdFile = "";

            }
            this.govermentIdPicPreview = "";
            this.governmentIdFile = "";


            if (this.$refs.govIdInput) {
                this.$refs.govIdInput.value = ''; // Reset file input
            }
        },
        //Business Permit Picture
        handleBusinessPermitUpload(event) {
            const file = event.target.files[0];
            if (file) {
                // Create object URL and revoke previous one if exists
                if (this.businessIdPicPreview) {
                    URL.revokeObjectURL(this.businessIdPicPreview);
                }
                this.businessPermitFile = file;

                this.businessIdPicPreview = URL.createObjectURL(file);
            }
        },
        triggerBusinessPermitInput() {
            if (this.$refs.businessPermitInput) {
                this.$refs.businessPermitInput.click();
            }
        },
        triggerGovIdInput() {
            if (this.$refs.govIdInput) {
                this.$refs.govIdInput.click();
            }
        },
        removeBusinessPermitPic() {
            if (this.businessIdPicPreview) {
                URL.revokeObjectURL(this.businessIdPicPreview);
            }
            this.businessIdPicPreview = null;
            // Add null check for safety
            if (this.$refs.businessIdPicPreview) {
                this.$refs.businessIdPicPreview.value = ''; // Reset file input
            }
        },
        //validations 
        //Input Data
        //personal Details
        async PersonalDetails() {
            this.$refs.loader.loading = true;

            const formData = new FormData();
            formData.append('firstname', this.firstname.trim());
            formData.append('lastname', this.lastname.trim());
            formData.append('email', this.email.trim());
            formData.append('phonenumber', this.phonenumber.trim());
            formData.append('password', this.password.trim());
            formData.append('password_confirmation', this.password_confirmation.trim());
            formData.append("profilePic", this.profilePic);
            formData.append("gender", this.gender);
            try {
                const response = await axios.post('/personalDetails', formData, {
                    headers: {
                        // DON'T set Content-Type when using FormData
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });

                if (response.data.status === 'success') {
                    this.currentStep = 1;
                    this.$refs.loader.loading = false;
                    this.errors = {};

                    return true;
                }
            } catch (error) {
                this.$refs.loader.loading = false;
                console.clear();
                if (error.response) {
                    if (error.response.status === 422) {
                        this.errors = error.response.data.errors || {};
                    } else {
                        this.errorMessage = error.response.data;
                    }
                }
            }
        },
        //Identify Verifaction
        async IdentityVerification() {
            this.$refs.loader.loading = true;

            const formData = new FormData();

            formData.append('governmentIdPic', this.governmentIdFile);
            try {
                const response = await axios.post('/IdentityVerifaction', formData, {
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });
                if (response.data.status === "success") {
                    this.currentStep = 2;
                    this.$refs.loader.loading = false;

                    return true;
                }
            }
            catch (error) {
                if (error.response) {
                    this.$refs.loader.loading = false;

                    if (error.response.status === 422) {
                        const errorMessages = Object.values(error.response.data.errors).flat().join('\n');
                        console.log('Validation errors:', errorMessages);
                        this.$refs.toast.showToast(errorMessages, 'danger');

                    } else {
                        console.error('Registration error:', error.response.data);
                    }
                } else {
                    console.error('Network error:', error.message);
                }
            }
            return true;
        },

        //Business Documentation
        async BusinessDocumentation() {
            this.$refs.loader.loading = true;

            const formData = new FormData();
            formData.append('businessPermitPic', this.businessPermitFile);
            formData.append('email', this.email);

            try {
                const response = await axios.post('/businessPermitValidation', formData, {
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });
                if (response.data.status === "success") {
                    this.$refs.toast.showToast(response.data.message, 'success');
                    this.startOtpTimer(response.data.timer);
                    this.currentStep = 3;
                    this.$refs.loader.loading = false;
                    return true;
                }
            }
            catch (error) {
                this.$refs.loader.loading = false;

                if (error.response) {

                    if (error.response.status === 422) {

                        const message = Object.values(error.response.data.message).flat().join('\n');
                        this.$refs.toast.showToast(message, 'danger');

                    } else {
                        const message = Object.values(error.response.data.message).flat().join('\n');
                        this.$refs.toast.showToast(message, 'danger');
                    }
                } else {
                    const message = Object.values(error.response.data.message).flat().join('\n');
                    this.$refs.toast.showToast(message, 'danger');
                }
            }
            finally {
                this.$refs.loader.loading = false;
            }
            return false;
        },
        //Register Landlord
        async RegisterLandlord() {
            this.$refs.loader.loading = true;

            const formData = new FormData();
            formData.append('firstname', this.firstname.trim());
            formData.append('lastname', this.lastname.trim());
            formData.append('email', this.email.trim());
            formData.append('password', this.password.trim());
            formData.append('password_confirmation', this.password_confirmation.trim());
            formData.append('phonenumber', this.phonenumber.trim());
            formData.append('gender', this.gender);
            formData.append("profilePic", this.profilePic);
            formData.append('governmentIdPic', this.governmentIdFile);
            formData.append('businessPermitPic', this.businessPermitFile);
            formData.append('codeotp', this.otpdigits.join(''));
            try {
                const response = await axios.post('/RegisterLandlord', formData, {
                    headers: {
                        // DON'T set Content-Type when using FormData
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });
                if (response.data.status === "success") {
                    this.$refs.toast.showToast(response.data.message, 'success');
                    this.$refs.loader.loading = false;
                    this.Emptyfill();
                    this.currentStep = 0;
                    this.errors = {};
                    window.location.href = `/landlordLogin`;
                    return true;
                }
            }
            catch (error) {
                if (error.response) {
                    const response = error.response;
                    if (response.data.status === "error") {
                        this.$refs.toast.showToast(response.data.message, 'danger');
                        this.$refs.loader.loading = false;

                    }
                } else {
                    this.$refs.toast.showToast(response.data.message, 'danger');
                    this.$refs.loader.loading = false;

                }
            }
            return false;

        },

        //Timer and OTP
        startOtpTimer(timerValue) {
            const expirationTime = new Date(timerValue);
            const currentTime = new Date();
            let remainingSeconds = Math.floor((expirationTime - currentTime) / 1000);

            this.otpTimer = remainingSeconds;

            if (this.otpInterval) {
                clearInterval(this.otpInterval);
            }

            this.otpInterval = setInterval(() => {
                if (remainingSeconds <= 0) {
                    clearInterval(this.otpInterval);
                    this.otpTimer = 0;
                } else {
                    this.otpTimer = remainingSeconds;
                    remainingSeconds--;
                }
            }, 1000);
        },
        startTimer() {
            this.intervalId = setInterval(() => {
                if (this.otpTimer > 0) {
                    this.otpTimer--;
                } else {
                    this.stopTimer();
                }
            }, 1000);
        },
        stopTimer() {
            clearInterval(this.intervalId);
        },
        resetTimer() {
            this.otpTimer = 60;
            this.startTimer();
        },
        mounted() {
            this.startTimer();
        },
        beforeUnmount() {
            this.stopTimer();
        },
        handleInput(index, event) {
            const value = event.target.value;

            // Only allow digits (0-9)
            if (!/^\d$/.test(value)) {
                this.otpdigits[index] = '';
                return;
            }

            this.otpdigits[index] = value;

            // Move focus to next input if not last
            if (index < this.otpdigits.length - 1) {
                const nextInput = this.$refs[`otpInput${index + 1}`];
                if (nextInput) {
                    nextInput.focus();
                }
            }
        },

        handleOtpInput(index) {
            const currentValue = this.otpdigits[index];

            // If one digit is typed, move to the next input
            if (currentValue.length === 1 && index < this.otpdigits.length - 1) {
                this.$refs[`otpInput${index + 1}`]?.focus();
            }
        },

        handleBackspace(index, event) {
            if (event.key === 'Backspace' && this.otpdigits[index] === '' && index > 0) {
                const prevInput = this.$refs[`otpInput${index - 1}`];
                if (prevInput) {
                    prevInput.focus();
                }
            }
        },

        getOtpCode() {
            return this.otpDigits.join('');
        },
        handlePaste(event) {
            const pasted = event.clipboardData.getData('text').replace(/\D/g, '').slice(0, 6);
            for (let i = 0; i < pasted.length; i++) {
                this.otpdigits[i] = pasted[i];
            }
            this.$nextTick(() => {
                const nextIndex = pasted.length >= 6 ? 5 : pasted.length;
                this.$refs[`otpInput${nextIndex}`]?.focus();
            });
        },

        async resendOtp() {

            try {
                this.LoaderSendingEmail = true;
                this.errors = {};
                this.errorMessage = '';
                this.otpTimer = 0;
                const requestData = {
                    email: this.email.trim(),
                }
                const response = await axios.post('/resendOtp', requestData);
                if (response.data.status === "success") {
                    setTimeout(() => {
                        this.LoaderSendingEmail = false;
                    }, 300);
                    this.toaster = true;
                    this.Message = response.data.message;
                    this.toastColor = "success";
                    setTimeout(() => {
                        this.toaster = false;
                    }, 5000);
                    this.startOtpTimer(response.data.timer);


                }

            }
            catch (error) {
                // Handle validation errors (status 422)
                if (error.response && error.response.status === 422) {
                    this.LoaderSendingEmail = false;

                    this.errors = error.response.data.errors || {};
                    this.errorMessage = 'Please correct the errors below.';
                }
                // Handle unexpected server errors (status 500)
                else if (error.response && error.response.status === 500) {
                    this.errorMessage = error.response.data.message || 'An unexpected error occurred. Please try again.';
                }
                // Handle network errors
                else {
                    this.errorMessage = 'A network error occurred. Please check your connection.';
                }
            } finally {
                // Re-enable the Resend OTP button
                // this.isResending = false;
            }
        },
        //filling data
        Emptyfill() {
            this.profilePic = "";
            this.previewPic = "/images/registertenant/Profile-PNG-Photo.png";
            this.firstname = "";
            this.lastname = "";
            this.email = "";
            this.password = "";
            this.password_confirmation = "";
            this.phonenumber = "";
            this.gender = "";
            this.govermentIdPicPreview = "";
            this.governmentIdFile = "";
            this.businessIdPicPreview = "";
            this.businessPermitFile = "";
            this.otpTimer = 0;
            this.otpdigits = Array(6).fill('');

        },
        showpassword() {
            const passwordField = document.getElementById('password');
            const confirmPasswordField = document.getElementById('password_confirmation');
            const type = passwordField.type === 'password' ? 'text' : 'password';
            passwordField.type = type;
            confirmPasswordField.type = type;
        }


    },
    computed: {
        formattedTime() {
            const minutes = Math.floor(this.otpTimer / 60);
            const seconds = this.otpTimer % 60;
            return `${minutes}:${seconds < 10 ? '0' : ''}${seconds}`;
        },
    },
    mounted() {
        this.$nextTick(() => {
            if (this.currentStep === 3) {
                this.$refs.otpInput0?.focus();
            }
        });
    }



};
</script>
