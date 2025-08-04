<template>
  <div class="histogramme-container">
    <h2 class="chart-title">Histogramme des Ventes Mensuelles</h2>
    <Bar
      v-if="chartData.datasets[0].data.length > 0 && chartData.datasets[0].data[0] !== 0"
      :data ="chartData"
      :options = "chartOptions"
      class="my-chart"
    />
    <p v-else class="loading-message">Chargement des données ou aucune donnée disponible...</p>
    <div class="stats-summary">
      <p><strong>Total des ventes:</strong> {{ total.toFixed(2) }}</p>
      <p><strong>Prix minimal:</strong> {{ min.toFixed(2) }}</p>
      <p><strong>Prix maximal:</strong> {{ max.toFixed(2) }}</p>
    </div>
  </div>
</template>

<script>
import { ref, onMounted } from 'vue';
import { Bar } from 'vue-chartjs';
import { Chart as ChartJS, Title, Tooltip, Legend, BarElement, CategoryScale, LinearScale } from 'chart.js';
import axios from 'axios';

ChartJS.register(Title, Tooltip, Legend, BarElement, CategoryScale, LinearScale);

export default {
  name: 'Histogramme',
  components: {
    Bar, 
  },
  setup() {
    const chartData = ref({
      labels: ['Total', 'Prix Minimal', 'Prix Maximal'],
      datasets: [{
        label: 'Statistiques des prix',
        backgroundColor: ['#42b983', '#e74c3c', '#3498db'],
        data: [0, 0, 0], 
      }]
    });

    const chartOptions = ref({
      responsive: true,
      maintainAspectRatio: false, 
      plugins: {
        legend: {
          display: false, 
        },
        title: {
          display: true,
          text: 'Résumé des Prix (Total, Min, Max)', 
        }
      },
      scales: {
        x: {
          title: {
            display: true,
            text: 'Catégorie'
          },
          grid: {
            display: false 
          }
        },
        y: {
          title: {
            display: true,
            text: 'Valeur (Ariary)' 
          },
          beginAtZero: true
        }
      }
    });

    const tableA = ref([]);
    const total = ref(0);
    const min = ref(0);
    const max = ref(0);

    const fetchData = async () => {
      try {
        const response = await axios.post("http://localhost/BackendVueJs/Backend.php?action=bilan");
        tableA.value = response.data;

        if (Array.isArray(tableA.value) && tableA.value.length > 0) {
          total.value = tableA.value.reduce((sum, produit) => {
            const prix = parseFloat(produit.prix) || 0;
            const quantite = parseFloat(produit.quantite) || 0;
            return sum + (prix * quantite);
          }, 0);

          const prices = tableA.value.map(p => parseFloat(p.prix) || 0);
          const validPrices = prices.filter(p => p > 0);

          if (validPrices.length > 0) {
            min.value = Math.min(...validPrices);
            max.value = Math.max(...validPrices);
          } else {
            min.value = 0;
            max.value = 0;
          }

          chartData.value.datasets[0].data = [total.value, min.value, max.value];


        } else {
          console.warn("tableA.value est vide ou n'est pas un tableau valide.");
          total.value = 0;
          min.value = 0;
          max.value = 0;
          chartData.value.datasets[0].data = [0, 0, 0];
        }

      } catch (error) {
        console.error("Erreur lors de la récupération des données:", error);
        total.value = 0;
        min.value = 0;
        max.value = 0;
        chartData.value.datasets[0].data = [0, 0, 0];
      }
    };

    onMounted(() => {
      fetchData();
    });

    return {
      chartData,
      chartOptions,
      total,
      min,
      max,
    };
  }
};
</script>

<style scoped>
.histogramme-container {
  max-width: 800px;
  margin: 20px auto;
  padding: 20px;
  border: 1px solid #ddd;
  border-radius: 8px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
  background-color: #fff;
  max-height:500px ;
}

.chart-title {
  text-align: center;
  color: #333;
  margin-bottom: 20px;
}

.my-chart {
  height: 350px; /* Définir une hauteur pour le graphique */
}

.stats-summary {
  margin-top: 30px;
  text-align: center;
  font-size: 1.1em;
  color: #555;
}

.stats-summary p {
  margin: 8px 0;
}

.stats-summary strong {
  color: #333;
}

.loading-message {
  text-align: center;
  color: #888;
  font-style: italic;
  padding: 50px;
}
</style>
