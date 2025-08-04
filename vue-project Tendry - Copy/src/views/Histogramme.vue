<template>
  <div class="chart-container">
    <Bar :data="chartData" :options="chartOptions" />
  </div>
</template>

<script>
import { Bar } from 'vue-chartjs';
import { Chart as ChartJS, Title, Tooltip, Legend, BarElement, CategoryScale, LinearScale } from 'chart.js';
import { ref } from 'vue';
import { onMounted } from 'vue';
import axios from 'axios';
const tableA = ref([])
const total = ref(0)
const min = ref(0)
const max = ref(0)
ChartJS.register(Title, Tooltip, Legend, BarElement, CategoryScale, LinearScale);
export default {
  name: 'Histogramme',
  components: { Bar },
  data() {
    return {
      chartData: {
        labels: ['Total', 'Prix Minimal', 'Prix Maximal'],
        datasets: [
          {
            label: 'Ventes mensuelles',
            backgroundColor: ['rgb(130, 171, 195)','rgb(240, 132, 163)','rgb(95, 211, 163)'],
            // data: [8, 20, 60],
            data: [total.value, min.value, max.value],
          },
        ],
      },
      chartOptions: {
        responsive: true,
        plugins: {
          legend: {
            position: 'top',
          },
          title: {
            display: true,
            text: 'Histogramme des ventes',
          },
        },
        scales: {
          x: {
            title: {
              display: true,
              text: 'Montant',
            },
          },
          y: {
            title: {
              display: true,
              text: 'Ventes',
            },
            beginAtZero: true,
          },
        },
      },
    };
},mounted()
{
  this.dat()
  
},
methods:
{
  async dat()
  {
    const response = await axios.post("http://localhost/BackendVueJs/Backend.php?action=bilan");
    tableA.value = response.data;
    total.value =  tableA.value.reduce((total,produits) =>
    {
        return total+produits.prix * produits.quantite ;

    } ,0);
     min.value = Math.min(...tableA.value.map(p => parseFloat(p.prix)));
     max.value = Math.max(...tableA.value.map(p => parseFloat(p.prix)));
     alert(max.value + " " + min.value +" "+total.value)
    
  }
}
};
</script>

<style scoped>
.chart-container {
  max-width: 800px;
  max-height: 350px;
  margin: 0 auto;
}
</style>

