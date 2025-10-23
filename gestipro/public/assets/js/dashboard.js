// Funciones específicas para dashboards
class DashboardCharts {
    constructor() {
        this.charts = {};
    }

    initBurndownChart(canvasId, data) {
        const ctx = document.getElementById(canvasId).getContext('2d');
        
        const idealData = this.calculateIdealBurndown(data);
        
        this.charts.burndown = new Chart(ctx, {
            type: 'line',
            data: {
                labels: data.map(d => d.date),
                datasets: [
                    {
                        label: 'Trabajo Real',
                        data: data.map(d => d.remaining_points),
                        borderColor: '#e74a3b',
                        backgroundColor: 'rgba(231, 74, 59, 0.1)',
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'Línea Ideal',
                        data: idealData,
                        borderColor: '#858796',
                        borderDash: [5, 5],
                        fill: false,
                        pointRadius: 0
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    title: {
                        display: true,
                        text: 'Burndown Chart'
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false
                    }
                },
                scales: {
                    x: {
                        display: true,
                        title: {
                            display: true,
                            text: 'Días del Sprint'
                        }
                    },
                    y: {
                        display: true,
                        title: {
                            display: true,
                            text: 'Story Points Restantes'
                        },
                        beginAtZero: true
                    }
                }
            }
        });
    }

    calculateIdealBurndown(data) {
        if (data.length === 0) return [];
        
        const totalPoints = data[0].remaining_points;
        const pointsPerDay = totalPoints / (data.length - 1);
        
        return data.map((_, index) => {
            return Math.max(0, totalPoints - (pointsPerDay * index));
        });
    }

    initVelocityChart(canvasId, data) {
        const ctx = document.getElementById(canvasId).getContext('2d');
        
        this.charts.velocity = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: data.map(d => d.name),
                datasets: [{
                    label: 'Velocity (pts/día)',
                    data: data.map(d => d.velocity),
                    backgroundColor: '#4e73df',
                    borderColor: '#2e59d9',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    title: {
                        display: true,
                        text: 'Velocity por Sprint'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Story Points por Día'
                        }
                    }
                }
            }
        });
    }

    initRiskMatrix(canvasId, risks) {
        const ctx = document.getElementById(canvasId).getContext('2d');
        
        // Agrupar riesgos por probabilidad e impacto
        const riskGroups = {};
        risks.forEach(risk => {
            const key = `${risk.probability}-${risk.impact}`;
            if (!riskGroups[key]) {
                riskGroups[key] = [];
            }
            riskGroups[key].push(risk);
        });

        const matrixData = {
            datasets: Object.keys(riskGroups).map(key => {
                const [prob, impact] = key.split('-');
                const risksInGroup = riskGroups[key];
                
                return {
                    label: `Riesgos (${risksInGroup.length})`,
                    data: [{
                        x: parseInt(prob),
                        y: parseInt(impact),
                        r: Math.min(20, 5 + risksInGroup.length * 3)
                    }],
                    backgroundColor: this.getRiskColor(parseInt(prob) * parseInt(impact))
                };
            })
        };

        this.charts.riskMatrix = new Chart(ctx, {
            type: 'bubble',
            data: matrixData,
            options: {
                responsive: true,
                plugins: {
                    title: {
                        display: true,
                        text: 'Matriz de Riesgos'
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const risks = riskGroups[`${context.raw.x}-${context.raw.y}`];
                                return risks.map(r => r.title).join(', ');
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        title: {
                            display: true,
                            text: 'Probabilidad'
                        },
                        min: 0.5,
                        max: 5.5,
                        ticks: {
                            stepSize: 1
                        }
                    },
                    y: {
                        title: {
                            display: true,
                            text: 'Impacto'
                        },
                        min: 0.5,
                        max: 5.5,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    }

    getRiskColor(exposure) {
        if (exposure >= 16) return 'rgba(231, 74, 59, 0.7)';
        if (exposure >= 12) return 'rgba(246, 194, 62, 0.7)';
        if (exposure >= 8) return 'rgba(54, 185, 204, 0.7)';
        return 'rgba(28, 200, 138, 0.7)';
    }

    initProgressChart(canvasId, completed, total) {
        const ctx = document.getElementById(canvasId).getContext('2d');
        const progress = (completed / total) * 100;
        
        this.charts.progress = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Completado', 'Restante'],
                datasets: [{
                    data: [completed, total - completed],
                    backgroundColor: ['#1cc88a', '#e74a3b'],
                    hoverBackgroundColor: ['#17a673', '#be2617'],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                cutout: '70%',
                plugins: {
                    legend: {
                        position: 'bottom'
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const value = context.parsed;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = Math.round((value / total) * 100);
                                return `${context.label}: ${value} (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        });
    }

    destroyCharts() {
        Object.values(this.charts).forEach(chart => {
            chart.destroy();
        });
        this.charts = {};
    }
}

// Inicializar dashboards
document.addEventListener('DOMContentLoaded', function() {
    window.dashboardCharts = new DashboardCharts();
    
    // Inicializar tooltips de Bootstrap
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    const tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Auto-update de dashboards cada 2 minutos
    setInterval(() => {
        if (document.querySelector('[data-auto-refresh]')) {
            location.reload();
        }
    }, 120000);
});

// Funciones de utilidad para dashboards
function updateMetricCard(cardId, newValue, animation = true) {
    const card = document.getElementById(cardId);
    if (!card) return;
    
    const valueElement = card.querySelector('.metric-value');
    if (!valueElement) return;
    
    const oldValue = parseInt(valueElement.textContent) || 0;
    
    if (animation) {
        animateValue(valueElement, oldValue, newValue, 1000);
    } else {
        valueElement.textContent = newValue;
    }
}

function animateValue(element, start, end, duration) {
    let startTimestamp = null;
    const step = (timestamp) => {
        if (!startTimestamp) startTimestamp = timestamp;
        const progress = Math.min((timestamp - startTimestamp) / duration, 1);
        const value = Math.floor(progress * (end - start) + start);
        element.textContent = value;
        if (progress < 1) {
            window.requestAnimationFrame(step);
        }
    };
    window.requestAnimationFrame(step);
}

// Filtros dinámicos para tablas
function filterTable(tableId, searchTerm) {
    const table = document.getElementById(tableId);
    if (!table) return;
    
    const rows = table.querySelectorAll('tbody tr');
    const searchLower = searchTerm.toLowerCase();
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(searchLower) ? '' : 'none';
    });
}

// Ordenamiento de tablas
function sortTable(tableId, columnIndex, isNumeric = false) {
    const table = document.getElementById(tableId);
    if (!table) return;
    
    const tbody = table.querySelector('tbody');
    const rows = Array.from(tbody.querySelectorAll('tr'));
    
    rows.sort((a, b) => {
        const aValue = a.cells[columnIndex].textContent.trim();
        const bValue = b.cells[columnIndex].textContent.trim();
        
        if (isNumeric) {
            return parseFloat(aValue) - parseFloat(bValue);
        } else {
            return aValue.localeCompare(bValue);
        }
    });
    
    // Limpiar y reinsertar filas ordenadas
    while (tbody.firstChild) {
        tbody.removeChild(tbody.firstChild);
    }
    
    rows.forEach(row => tbody.appendChild(row));
}