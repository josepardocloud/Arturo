<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Reporte de Riesgos: <?php echo htmlspecialchars($project['name']); ?></h5>
                <div>
                    <a href="/gestipro/reports/export/pdf/risks?project=<?php echo $project_id; ?>" class="btn btn-danger btn-sm">
                        <i class="fas fa-file-pdf"></i> PDF
                    </a>
                    <a href="/gestipro/reports/export/excel/risks?project=<?php echo $project_id; ?>" class="btn btn-success btn-sm">
                        <i class="fas fa-file-excel"></i> Excel
                    </a>
                </div>
            </div>
            <div class="card-body">
                <!-- Resumen de Riesgos -->
                <div class="row mb-4">
                    <div class="col-md-2 text-center">
                        <div class="card border-primary">
                            <div class="card-body">
                                <h3 class="text-primary"><?php echo $risk_stats['total_risks']; ?></h3>
                                <small class="text-muted">Total Riesgos</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2 text-center">
                        <div class="card border-danger">
                            <div class="card-body">
                                <h3 class="text-danger"><?php echo $risk_stats['critical_risks']; ?></h3>
                                <small class="text-muted">Críticos</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2 text-center">
                        <div class="card border-warning">
                            <div class="card-body">
                                <h3 class="text-warning"><?php echo $risk_stats['high_risks']; ?></h3>
                                <small class="text-muted">Altos</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2 text-center">
                        <div class="card border-info">
                            <div class="card-body">
                                <h3 class="text-info"><?php echo $risk_stats['medium_risks']; ?></h3>
                                <small class="text-muted">Medios</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2 text-center">
                        <div class="card border-success">
                            <div class="card-body">
                                <h3 class="text-success"><?php echo $risk_stats['low_risks']; ?></h3>
                                <small class="text-muted">Bajos</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2 text-center">
                        <div class="card border-secondary">
                            <div class="card-body">
                                <h3 class="text-secondary"><?php echo $risk_stats['open_risks']; ?></h3>
                                <small class="text-muted">Abiertos</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Matriz de Riesgos -->
                <h5 class="mb-3">Matriz de Riesgos</h5>
                <div class="table-responsive mb-4">
                    <table class="table table-bordered text-center">
                        <thead class="table-dark">
                            <tr>
                                <th colspan="2" rowspan="2"></th>
                                <th colspan="5">Probabilidad</th>
                            </tr>
                            <tr>
                                <th>1</th>
                                <th>2</th>
                                <th>3</th>
                                <th>4</th>
                                <th>5</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php for ($impact = 5; $impact >= 1; $impact--): ?>
                            <tr>
                                <th class="table-dark" rowspan="1">Impacto <?php echo $impact; ?></th>
                                <th class="table-dark"><?php echo getImpactLabel($impact); ?></th>
                                <?php for ($probability = 1; $probability <= 5; $probability++): ?>
                                <?php 
                                $exposure = $impact * $probability;
                                $risks_in_cell = array_filter($risks, function($risk) use ($impact, $probability) {
                                    return $risk['impact'] == $impact && $risk['probability'] == $probability;
                                });
                                ?>
                                <td class="risk-cell <?php echo getRiskCellClass($exposure); ?>" 
                                    data-bs-toggle="tooltip" 
                                    title="<?php echo count($risks_in_cell); ?> riesgo(s) en esta celda">
                                    <?php if (count($risks_in_cell) > 0): ?>
                                        <strong><?php echo count($risks_in_cell); ?></strong>
                                        <br>
                                        <small>Exp: <?php echo $exposure; ?></small>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <?php endfor; ?>
                            </tr>
                            <?php endfor; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Lista Detallada de Riesgos -->
                <h5 class="mb-3">Lista Detallada de Riesgos</h5>
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th>Título</th>
                                <th>Categoría</th>
                                <th>Probabilidad</th>
                                <th>Impacto</th>
                                <th>Exposición</th>
                                <th>Estrategia</th>
                                <th>Asignado</th>
                                <th>Estado</th>
                                <th>Fecha</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($risks as $risk): ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($risk['title']); ?></strong>
                                    <?php if ($risk['description']): ?>
                                        <br><small class="text-muted"><?php echo htmlspecialchars(substr($risk['description'], 0, 100)); ?>...</small>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo ucfirst($risk['category']); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo getProbabilityBadge($risk['probability']); ?>">
                                        <?php echo $risk['probability']; ?> - <?php echo getProbabilityText($risk['probability']); ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-<?php echo getImpactBadgeValue($risk['impact']); ?>">
                                        <?php echo $risk['impact']; ?> - <?php echo getImpactTextValue($risk['impact']); ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-<?php echo getRiskBadge($risk['exposure']); ?>">
                                        <?php echo $risk['exposure']; ?>
                                    </span>
                                </td>
                                <td><?php echo ucfirst($risk['strategy']); ?></td>
                                <td>
                                    <?php if ($risk['first_name']): ?>
                                        <?php echo htmlspecialchars($risk['first_name'] . ' ' . $risk['last_name']); ?>
                                    <?php else: ?>
                                        <span class="text-muted">No asignado</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-<?php echo getRiskStatusBadge($risk['status']); ?>">
                                        <?php echo ucfirst($risk['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('d/m/Y', strtotime($risk['created_at'])); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Riesgos por Categoría -->
                <h5 class="mb-3 mt-4">Distribución por Categoría</h5>
                <div class="row">
                    <?php
                    $categories = [];
                    foreach ($risks as $risk) {
                        $category = $risk['category'];
                        if (!isset($categories[$category])) {
                            $categories[$category] = 0;
                        }
                        $categories[$category]++;
                    }
                    ?>
                    <?php foreach ($categories as $category => $count): ?>
                    <div class="col-md-3 mb-3">
                        <div class="card">
                            <div class="card-body text-center">
                                <h4 class="text-primary"><?php echo $count; ?></h4>
                                <small class="text-muted"><?php echo ucfirst($category); ?></small>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Inicializar tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>

<?php
function getImpactLabel($impact) {
    $labels = [
        1 => 'Muy Bajo',
        2 => 'Bajo',
        3 => 'Medio',
        4 => 'Alto',
        5 => 'Muy Alto'
    ];
    return $labels[$impact] ?? 'N/A';
}

function getRiskCellClass($exposure) {
    if ($exposure >= 16) return 'risk-critical';
    if ($exposure >= 12) return 'risk-high';
    if ($exposure >= 8) return 'risk-medium';
    return 'risk-low';
}

function getProbabilityBadge($probability) {
    if ($probability >= 4) return 'danger';
    if ($probability >= 3) return 'warning';
    if ($probability >= 2) return 'info';
    return 'success';
}

function getProbabilityText($probability) {
    $texts = [
        1 => 'Muy Baja',
        2 => 'Baja',
        3 => 'Media',
        4 => 'Alta',
        5 => 'Muy Alta'
    ];
    return $texts[$probability] ?? 'N/A';
}

function getImpactBadgeValue($impact) {
    if ($impact >= 4) return 'danger';
    if ($impact >= 3) return 'warning';
    if ($impact >= 2) return 'info';
    return 'success';
}

function getImpactTextValue($impact) {
    $texts = [
        1 => 'Muy Bajo',
        2 => 'Bajo',
        3 => 'Medio',
        4 => 'Alto',
        5 => 'Muy Alto'
    ];
    return $texts[$impact] ?? 'N/A';
}
?>

<style>
.risk-cell {
    cursor: pointer;
    transition: all 0.3s;
}

.risk-cell:hover {
    transform: scale(1.05);
    z-index: 1;
    position: relative;
}

.risk-critical {
    background-color: #f8d7da !important;
    border: 2px solid #e74a3b;
}

.risk-high {
    background-color: #fff3cd !important;
    border: 2px solid #f6c23e;
}

.risk-medium {
    background-color: #d1ecf1 !important;
    border: 2px solid #36b9cc;
}

.risk-low {
    background-color: #d4edda !important;
    border: 2px solid #1cc88a;
}
</style>