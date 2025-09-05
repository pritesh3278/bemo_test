<template>
  <div class="dashboard">
    <h1 class="dashboard__title">Dashboard</h1>
    
    <div class="stats-grid">
      <div class="stat-card" v-for="(count, status) in stats.status_counts" :key="status">
        <div class="stat-card__value">{{ count }}</div>
        <div class="stat-card__label">{{ status }} tickets</div>
      </div>
    </div>
    
    <div class="chart-container">
      <h3 class="chart-title">Tickets by Category</h3>
      <canvas ref="categoryChart"></canvas>
    </div>
    
    <div class="chart-container">
      <h3 class="chart-title">Tickets by Status</h3>
      <canvas ref="statusChart"></canvas>
    </div>
  </div>
</template>

<script>
import Chart from 'chart.js/auto'

import axios from 'axios'; 

export default {
  name: 'Dashboard',
  data() {
    return {
      stats: {
        status_counts: {},
        category_counts: {}
      },
      categoryChart: null,
      statusChart: null
    }
  },
  async mounted() {
    await this.fetchStats()
    this.renderCharts()
  },
  beforeUnmount() {
    if (this.categoryChart) {
      this.categoryChart.destroy()
    }
    if (this.statusChart) {
      this.statusChart.destroy()
    }
  },
  methods: {
    async fetchStats() {
      try {
        const response = await axios.get('/stats')
        this.stats = response.data
      } catch (error) {
        console.error('Error fetching stats:', error)
        alert('Failed to load dashboard data')
      }
    },
    renderCharts() {
      // Category chart
      const categoryCtx = this.$refs.categoryChart.getContext('2d')
      const categoryLabels = Object.keys(this.stats.category_counts)
      const categoryData = Object.values(this.stats.category_counts)
      
      this.categoryChart = new Chart(categoryCtx, {
        type: 'pie',
        data: {
          labels: categoryLabels,
          datasets: [{
            data: categoryData,
            backgroundColor: [
              '#FF6384',
              '#36A2EB',
              '#FFCE56',
              '#4BC0C0',
              '#9966FF',
              '#FF9F40'
            ]
          }]
        },
        options: {
          responsive: true,
          plugins: {
            legend: {
              position: 'bottom'
            }
          }
        }
      })
      
      // Status chart
      const statusCtx = this.$refs.statusChart.getContext('2d')
      const statusLabels = Object.keys(this.stats.status_counts)
      const statusData = Object.values(this.stats.status_counts)
      
      this.statusChart = new Chart(statusCtx, {
        type: 'bar',
        data: {
          labels: statusLabels,
          datasets: [{
            label: 'Tickets by Status',
            data: statusData,
            backgroundColor: [
              '#36A2EB', // open
              '#FFCE56', // pending
              '#4BC0C0'  // resolved
            ]
          }]
        },
        options: {
          responsive: true,
          scales: {
            y: {
              beginAtZero: true,
              ticks: {
                stepSize: 1
              }
            }
          }
        }
      })
    }
  }
}
</script>

<style scoped>
.dashboard__title {
  margin-bottom: 1.5rem;
}
</style>