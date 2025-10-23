// Configuración global de Chart.js
Chart.defaults.font.family = "'Inter', 'Roboto', 'Segoe UI', sans-serif";
Chart.defaults.color = '#6c757d';
Chart.defaults.plugins.tooltip.backgroundColor = 'rgba(0, 0, 0, 0.8)';
Chart.defaults.plugins.legend.labels.boxWidth = 12;

// Funciones de gráficos reutilizables
class ChartManager {
    static createLineChart(canvasId, data, options = {}) {
        const ctx = document.getElementById(canvasId);
        if (!ctx) return null;
        
        const defaultOptions = {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                }
            },
            scales: {
                x: {
                    grid: {
                        display: false
                    }
                },
                y: {
                    beginAtZero: true,
                    grid: {
                        borderDash: [2]
                    }
                }
            }
        };
        
        return new Chart(ctx, {
            type: 'line',
            data: data,
            options: { ...defaultOptions, ...options }
        });
    }

    static createBarChart(canvasId, data, options = {}) {
        const ctx = document.getElementById(canvasId);
        if (!ctx) return null;
        
        const defaultOptions = {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                }
            },
            scales: {
                x: {
                    grid: {
                        display: false
                    }
                },
                y: {
                    beginAtZero: true,
                    grid: {
                        borderDash: [2]
                    }
                }
            }
        };
        
        return new Chart(ctx, {
            type: 'bar',
            data: data,
            options: { ...defaultOptions, ...options }
        });
    }

    static createPieChart(canvasId, data, options = {}) {
        const ctx = document.getElementById(canvasId);
        if (!ctx) return null;
        
        const defaultOptions = {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                }
            }
        };
        
        return new Chart(ctx, {
            type: 'pie',
            data: data,
            options: { ...defaultOptions, ...options }
        });
    }

    static createDoughnutChart(canvasId, data, options = {}) {
        const ctx = document.getElementById(canvasId);
        if (!ctx) return null;
        
        const defaultOptions = {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '60%',
            plugins: {
                legend: {
                    position: 'bottom',
                }
            }
        };
        
        return new Chart(ctx, {
            type: 'doughnut',
            data: data,
            options: { ...defaultOptions, ...options }
        });
    }

    // Método para actualizar datos de gráficos
    static updateChart(chart, newData) {
        if (!chart) return;
        
        chart.data = newData;
        chart.update();
    }

    // Método para destruir gráficos
    static destroyChart(chart) {
        if (chart) {
            chart.destroy();
        }
    }
}

// Ejemplos de uso común
const ChartTemplates = {
    // Burndown chart para sprints
    burndown: (idealData, actualData, labels) => ({
        labels: labels,
        datasets: [
            {
                label: 'Línea Ideal',
                data: idealData,
                borderColor: '#858796',
                borderDash: [5, 5],
                backgroundColor: 'transparent',
                pointRadius: 0,
                tension: 0
            },
            {
                label: 'Trabajo Real',
                data: actualData,
                borderColor: '#e74a3b',
                backgroundColor: 'rgba(231, 74, 59, 0.1)',
                fill: true,
                tension: 0.4
            }
        ]
    }),

    // Velocity chart
    velocity: (sprintNames, velocities) => ({
        labels: sprintNames,
        datasets: [{
            label: 'Velocity',
            data: velocities,
            backgroundColor: '#4e73df',
            borderColor: '#2e59d9',
            borderWidth: 1
        }]
    }),

    // Distribución de user stories por estado
    storyStatus: (statusCounts) => ({
        labels: Object.keys(statusCounts),
        datasets: [{
            data: Object.values(statusCounts),
            backgroundColor: [
                '#858796', // backlog
                '#36b9cc', // todo
                '#f6c23e', // in progress
                '#4e73df', // review
                '#1cc88a'  // done
            ]
        }]
    }),

    // Riesgos por categoría
    riskByCategory: (categoryCounts) => ({
        labels: Object.keys(categoryCounts),
        datasets: [{
            data: Object.values(categoryCounts),
            backgroundColor: [
                '#e74a3b', // técnico
                '#f6c23e', // recursos
                '#36b9cc', // alcance
                '#4e73df', // tiempo
                '#1cc88a'  // calidad
            ]
        }]
    })
};

// Inicialización automática de gráficos con data attributes
document.addEventListener('DOMContentLoaded', function() {
    // Buscar elementos con data-chart
    const chartElements = document.querySelectorAll('[data-chart]');
    
    chartElements.forEach(element => {
        const chartType = element.getAttribute('data-chart');
        const chartData = element.getAttribute('data-chart-data');
        
        if (chartData) {
            try {
                const data = JSON.parse(chartData);
                let chart;
                
                switch (chartType) {
                    case 'line':
                        chart = ChartManager.createLineChart(element.id, data);
                        break;
                    case 'bar':
                        chart = ChartManager.createBarChart(element.id, data);
                        break;
                    case 'pie':
                        chart = ChartManager.createPieChart(element.id, data);
                        break;
                    case 'doughnut':
                        chart = ChartManager.createDoughnutChart(element.id, data);
                        break;
                }
                
                // Guardar referencia al chart en el elemento
                if (chart) {
                    element.chart = chart;
                }
            } catch (e) {
                console.error('Error al parsear datos del chart:', e);
            }
        }
    });
});

// Exportar para uso global
window.ChartManager = ChartManager;
window.ChartTemplates = ChartTemplates;