<script setup>
import { Pie } from 'vue-chartjs'
import { Chart as ChartJS, Title, Tooltip, Legend, ArcElement, CategoryScale } from 'chart.js'
import { computed } from 'vue'

ChartJS.register(Title, Tooltip, Legend, ArcElement, CategoryScale)

const props = defineProps({
    estaveis: Number,
    observacao: Number,
    criticos: Number
})

// Configuração dos dados do gráfico (Reativo)
const chartData = computed(() => ({
    labels: ['Estável', 'Observação', 'Crítico'],
    datasets: [{
        backgroundColor: ['#10b981', '#fbbf24', '#ef4444'],
        data: [props.estaveis, props.observacao, props.criticos]
    }]
}))

const chartOptions = {
    responsive: true,
    maintainAspectRatio: false
}
</script>

<template>
    <div class="h-64">
        <Pie :data="chartData" :options="chartOptions" />
    </div>
</template>
