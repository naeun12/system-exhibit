<template>
    <transition name="modal-bounce">
        <div v-if="visible" class="modal-overlay" @click.self="cancel">

            <div class="modal-dialog modal-dialog-centered custom-modal-width">
                <div class="modal-content border-0 shadow-2xl rounded-5 overflow-hidden">

                    <div class="h-1 w-100 bg-primary opacity-50"></div>

                    <div class="modal-header border-0 pt-4 px-4 pb-2 d-flex align-items-center justify-content-between">
                        <h5 class="modal-title fw-bold text-dark mb-0" style="letter-spacing: -0.02em;">
                            {{ title }}
                        </h5>
                        <button type="button" class="btn-close shadow-none" @click="cancel" aria-label="Close"
                            style="font-size: 0.8rem;">
                        </button>
                    </div>

                    <div class="modal-body px-4 py-3">
                        <p class="text-secondary mb-0" style="font-size: 0.95rem; line-height: 1.6;">
                            {{ message }}
                        </p>
                    </div>

                    <div class="d-flex gap-3 px-4 pb-4 mt-2">
                        <button type="button"
                            class="btn btn-link text-decoration-none text-secondary fw-semibold flex-fill py-2 rounded-3 hover-bg-light"
                            @click="cancel">
                            Cancel
                        </button>

                        <button type="button"
                            class="btn btn-primary shadow-sm fw-bold flex-fill py-2 rounded-3 transition-all hover-lift"
                            @click="confirm">
                            {{ functionName }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </transition>
</template>
<script>
export default {
    name: "ConfirmModal",
    data() {
        return {
            visible: false,
            title: 'Confirmation',
            message: 'Are you sure?',
            functionName: 'name ',
            resolve: null,
            reject: null,
        };
    },
    methods: {
        show({ title = 'Confirmation', message = 'Are you sure?', functionName = '' } = {}) {
            this.title = title;
            this.message = message;
            this.functionName = functionName;
            this.visible = true;

            return new Promise((resolve, reject) => {
                this.resolve = resolve;
                this.reject = reject;
            });
        },
        confirm() {
            this.visible = false;
            this.resolve?.(true);
        },
        cancel() {
            this.visible = false;
        }
    }
};
</script>

<style scoped>
.modal {
    display: block;
}
</style>
<style scoped>
/* Modern Glassmorphism Backdrop */
.modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(80, 119, 209, 0.4);
    backdrop-filter: blur(8px);
    /* This makes the background content look high-end */
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1060;
}

.custom-modal-width {
    width: 100%;
    max-width: 420px;
    /* Slightly slimmer than default for a cleaner look */
}

/* Entrance Animation */
.modal-bounce-enter-active {
    animation: modal-icon-bounce 0.4s cubic-bezier(0.3, 1.4, 0.6, 1);
}

.modal-bounce-leave-active {
    transition: all 0.2s ease-in;
    opacity: 0;
    transform: scale(0.9);
}

@keyframes modal-icon-bounce {
    0% {
        opacity: 0;
        transform: scale(0.8);
    }

    100% {
        opacity: 1;
        transform: scale(1);
    }
}

/* Button & Interaction Refinements */
.hover-bg-light:hover {
    background-color: #7bafe4;
    color: #1e293b !important;
}

.hover-lift {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.hover-lift:hover {
    transform: translateY(-1px);
    box-shadow: 0 10px 15px -3px rgba(var(--bs-primary-rgb), 0.25) !important;
}

.h-1 {
    height: 4px;
}

.rounded-5 {
    border-radius: 1.25rem !important;
}

.shadow-2xl {
    box-shadow: 0 25px 50px -12px rgba(255, 255, 255, 0.15);
}
</style>

