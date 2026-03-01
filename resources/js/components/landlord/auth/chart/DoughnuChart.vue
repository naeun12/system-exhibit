<template>
    <div class="chart-wrapper p-4 rounded-4 shadow-sm bg-white border border-light">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h6 class="fw-bold text-dark m-0">Room Status Distribution</h6>
            <i class="bi bi-pie-chart text-primary"></i>
        </div>

        <div class="chart-container" style="height: 250px; position: relative;">
            <Doughnut :data="chartData" :options="chartOptions" />
        </div>
    </div>
</template>

<script setup>
import {
    Chart as ChartJS,
    Title,
    Tooltip,
    Legend,
    ArcElement,
    CategoryScale
} from 'chart.js';

import { Doughnut } from 'vue-chartjs';

// Logic: Registering components as per your original code
ChartJS.register(
    Title,
    Tooltip,
    Legend,
    ArcElement,
    CategoryScale
);

// Logic: Accepting props exactly as you defined
defineProps({
    chartData: Object,
    chartOptions: Object
});
</script>

<style scoped>
/* Keeping your max-height logic but making it responsive */
.chart-container {
    max-height: 300px;
    width: 100%;
    display: flex;
    justify-content: center;
}

canvas {
    max-height: 300px !important;
}

/* Enhancing the container style */
.chart-wrapper {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.chart-wrapper:hover {
    transform: translateY(-5px);
    box-shadow: 0 1rem 3rem rgba(0, 0, 0, .1) !important;
}

.rounded-4 {
    border-radius: 1.25rem !important;
}
</style>