<template>
    <div v-if="loading" class="loading-overlay">
        <div class="loader-container">
            <div class="modern-spinner">
                <div></div>
                <div></div>
                <div></div>
                <div></div>
            </div>
            <p class="loading-text">Processing...</p>
        </div>
    </div>
</template>


<script>
export default {
    name: 'Loader',
    data() {
        return {
            loading: false,

        };
    }
};
</script>

<style>
.loading-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(255, 255, 255, 0.7);
    backdrop-filter: blur(8px);
    /* Blurs the background content */
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 9999;
    transition: opacity 0.3s ease;
}

.loader-container {
    text-align: center;
}

.modern-spinner {
    display: inline-block;
    position: relative;
    width: 80px;
    height: 80px;
}

.modern-spinner div {
    box-sizing: border-box;
    display: block;
    position: absolute;
    width: 64px;
    height: 64px;
    margin: 8px;
    border: 6px solid #0d6efd;
    /* Your primary theme color */
    border-radius: 50%;
    animation: modern-spinner 1.2s cubic-bezier(0.5, 0, 0.5, 1) infinite;
    border-color: #0d6efd transparent transparent transparent;
}

.modern-spinner div:nth-child(1) {
    animation-delay: -0.45s;
}

.modern-spinner div:nth-child(2) {
    animation-delay: -0.3s;
}

.modern-spinner div:nth-child(3) {
    animation-delay: -0.15s;
}

@keyframes modern-spinner {
    0% {
        transform: rotate(0deg);
    }

    100% {
        transform: rotate(360deg);
    }
}

.loading-text {
    margin-top: 15px;
    font-weight: 600;
    color: #0d6efd;
    letter-spacing: 1px;
    text-transform: uppercase;
    font-size: 0.75rem;
    animation: pulse-text 1.5s ease-in-out infinite;
}

@keyframes pulse-text {

    0%,
    100% {
        opacity: 1;
    }

    50% {
        opacity: 0.5;
    }
}
</style>
