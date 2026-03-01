<template>
    <div class="chart-wrapper p-4 rounded-4 shadow-sm bg-white border border-light">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h6 class="fw-bold text-dark m-0">Revenue & Occupancy Trends</h6>
                <small class="text-muted">Monthly performance overview</small>
            </div>
            <div class="icon-box bg-primary-subtle rounded-3 p-2">
                <i class="bi bi-graph-up text-primary"></i>
            </div>
        </div>

        <div class="chart-container" style="height: 250px; position: relative;">
            <Line :data="chartData" :options="chartOptions" />
        </div>
    </div>
</template>

<script setup>
import { Line } from 'vue-chartjs';
import {
    Chart as ChartJS,
    Title,
    Tooltip,
    Legend,
    LineElement,
    PointElement,
    CategoryScale,
    LinearScale
} from 'chart.js';

// Logic: Registering components as per your original code
ChartJS.register(
    Title,
    Tooltip,
    Legend,
    LineElement,
    PointElement,
    CategoryScale,
    LinearScale
);

// Logic: Accepting props exactly as you defined
const props = defineProps({
    chartData: Object,
    chartOptions: Object
});
</script>

<style scoped>
/* Keeping your height logic but adding responsive containment */
.chart-container {
    max-height: 300px;
    width: 100%;
}

canvas {
    max-height: 300px !important;
}

/* Matching the Modal/Doughnut Card design */
.chart-wrapper {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.chart-wrapper:hover {
    transform: translateY(-5px);
    box-shadow: 0 1rem 3rem rgba(0, 0, 0, 0.075) !important;
}

.rounded-4 {
    border-radius: 1.25rem !important;
}

.bg-primary-subtle {
    background-color: #eef2ff !important;
}

.icon-box {
    width: 38px;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
}
</style>