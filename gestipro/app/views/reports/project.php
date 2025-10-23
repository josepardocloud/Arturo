<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Reporte de Proyecto: <?php echo htmlspecialchars($project['name']); ?></h5>
                <div>
                    <a href="/gestipro/reports/export/pdf/project?project=<?php echo $project['id']; ?>" class="btn btn-danger btn-sm">
                        <i class="fas fa-file-pdf"></i> PDF
                    </a>
                    <a href="/gestipro/reports/export/excel/project?project=<?php echo $project['id']; ?>" class="btn btn-success btn-sm">
                        <i class="fas fa-file-excel"></i> Excel
                    </a>
                </div>
            </div>
            <div class="card-body">
                <!-- Información del Proyecto -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <table class="table table-sm">
                            <tr>
                                <th width="40%">Nombre:</th>
                                <td><?php echo htmlspecialchars($project['name']); ?></td>
                            </tr>
                            <tr>
                                <th>Metodología:</th>
                                <td>
                                    <span class="badge bg-<?php echo $project['methodology'] === 'scrum' ? 'info' : 'warning'; ?>">
                                        <?php echo strtoupper($project['methodology']); ?>
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Estado:</th>
                                <td>
                                    <span class="badge bg-<?php echo getProjectStatusBadge($project['status']); ?>">
                                        <?php echo getProjectStatusText($project['status']); ?>
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Product Owner:</th>
                                <td>
                                    <?php if ($project['po_first_name']): ?>
                                        <?php echo htmlspecialchars($project['po_first_name'] . ' ' . $project['po_last_name']); ?>
                                    <?php else: ?>
                                        <span class="text-muted">No asignado</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-sm">
                            <tr>
                                <th width="40%">Scrum Master:</th>
                                <td>
                                    <?php if ($project['sm_first_name']): ?>
                                        <?php echo htmlspecialchars($project['sm_first_name'] . ' ' . $project['sm_last_name']); ?>
                                    <?php else: ?>
                                        <span class="text-muted">No asignado</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Fecha Inicio:</th>
                                <td><?php echo $project['start_date'] ? date('d/m/Y', strtotime($project['start_date'])) : '--'; ?></td>
                            </tr>
                            <tr>
                                <th>Fecha Fin:</th>
                                <td><?php echo $project['end_date'] ? date('d/m/Y', strtotime($project['end_date'])) : '--'; ?></td>
                            </tr>
                            <tr>
                                <th>Presupuesto:</th>
                                <td><?php echo $project['budget'] ? '$' . number_format($project['budget'], 2) : '--'; ?></td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Métricas Principales -->
                <div class="row mb-4">
                    <div class="col-md-2 text-center">
                        <div class="card border-primary">
                            <div class="card-body">
                                <h3 class="text-primary"><?php echo $metrics['total_stories']; ?></h3>
                                <small class="text-muted">Total Stories</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2 text-center">
                        <div class="card border-success">
                            <div class="card-body">
                                <h3 class="text-success"><?php echo $metrics['completed_stories']; ?></h3>
                                <small class="text-muted">Completadas</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2 text-center">
                        <div class="card border-info">
                            <div class="card-body">
                                <h3 class="text-info"><?php echo $metrics['completed_points']; ?>/<?php echo $metrics['total_points']; ?></h3>
                                <small class="text-muted">Story Points</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2 text-center">
                        <div class="card border-warning">
                            <div class="card-body">
                                <h3 class="text-warning"><?php echo $metrics['total_sprints']; ?></h3>
                                <small class="text-muted">Sprints</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2 text-center">
                        <div class="card border-danger">
                            <div class="card-body">
                                <h3 class="text-danger"><?php echo count($risks); ?></h3>
                                <small class="text-muted">Riesgos</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2 text-center">
                        <div class="card border-secondary">
                            <div class="card-body">
                                <h3 class="text-secondary"><?php echo $metrics['team_members']; ?></h3>
                                <small class="text-muted">Miembros</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sprints -->
                <h5 class="mb-3">Sprints del Proyecto</h5>
                <div class="table-responsive mb-4">
                    <table class="table table-striped table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th>Nombre</th>
                                <th>Fechas</th>
                                <th>Estado</th>
                                <th>Stories</th>
                                <th>Story Points</th>
                                <th>Completado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($sprints as $sprint): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($sprint['name']); ?></td>
                                <td>
                                    <?php echo date('d/m/Y', strtotime($sprint['start_date'])); ?> - 
                                    <?php echo date('d/m/Y', strtotime($sprint['end_date'])); ?>
                                </td>
                                <td>
                                    <span class="badge bg-<?php echo getSprintStatusBadge($sprint['status']); ?>">
                                        <?php echo getSprintStatusText($sprint['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo $sprint['completed_stories']; ?>/<?php echo $sprint['total_stories']; ?></td>
                                <td><?php echo $sprint['completed_points']; ?></td>
                                <td>
                                    <?php 
                                    $completion = $sprint['total_stories'] > 0 ? ($sprint['completed_stories'] / $sprint['total_stories']) * 100 : 0;
                                    ?>
                                    <div class="progress" style="height: 20px;">
                                        <div class="progress-bar bg-success" style="width: <?php echo $completion; ?>%">
                                            <?php echo round($completion); ?>%
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Equipo -->
                <h5 class="mb-3">Equipo del Proyecto</h5>
                <div class="table-responsive mb-4">
                    <table class="table table-striped table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th>Nombre</th>
                                <th>Rol en el Proyecto</th>
                                <th>Rol del Sistema</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($team as $member): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($member['first_name'] . ' ' . $member['last_name']); ?></td>
                                <td><?php echo ucfirst($member['team_role']); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo getRoleBadge($member['role']); ?>">
                                        <?php echo ucfirst($member['role']); ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Riesgos Críticos -->
                <?php if (!empty($risks)): ?>
                <h5 class="mb-3">Riesgos del Proyecto</h5>
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th>Título</th>
                                <th>Categoría</th>
                                <th>Exposición</th>
                                <th>Estrategia</th>
                                <th>Asignado</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($risks as $risk): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($risk['title']); ?></td>
                                <td><?php echo ucfirst($risk['category']); ?></td>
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
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>

                <!-- Stakeholders -->
                <?php if (!empty($stakeholders)): ?>
                <h5 class="mb-3 mt-4">Stakeholders</h5>
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th>Nombre</th>
                                <th>Rol</th>
                                <th>Poder</th>
                                <th>Interés</th>
                                <th>Contacto</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($stakeholders as $stakeholder): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($stakeholder['name']); ?></td>
                                <td><?php echo ucfirst($stakeholder['role']); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo getPowerBadge($stakeholder['power_level']); ?>">
                                        <?php echo $stakeholder['power_level']; ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-<?php echo getInterestBadge($stakeholder['interest_level']); ?>">
                                        <?php echo $stakeholder['interest_level']; ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($stakeholder['email']): ?>
                                        <?php echo htmlspecialchars($stakeholder['email']); ?>
                                    <?php else: ?>
                                        <span class="text-muted">No contact</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php
// Funciones helper para estilos (las mismas que en sprint.php más algunas adicionales)
function getProjectStatusBadge($status) {
    switch ($status) {
        case 'active': return 'success';
        case 'planning': return 'info';
        case 'paused': return 'warning';
        case 'completed': return 'secondary';
        case 'cancelled': return 'danger';
        default: return 'secondary';
    }
}

function getProjectStatusText($status) {
    $statuses = [
        'active' => 'Activo',
        'planning' => 'Planificación',
        'paused' => 'Pausado',
        'completed' => 'Completado',
        'cancelled' => 'Cancelado'
    ];
    return $statuses[$status] ?? ucfirst($status);
}

function getRoleBadge($role) {
    switch ($role) {
        case 'admin': return 'danger';
        case 'project_manager': return 'primary';
        case 'product_owner': return 'success';
        case 'scrum_master': return 'info';
        case 'developer': return 'warning';
        case 'tester': return 'secondary';
        default: return 'secondary';
    }
}

function getRiskBadge($exposure) {
    if ($exposure >= 16) return 'danger';
    if ($exposure >= 12) return 'warning';
    if ($exposure >= 8) return 'info';
    return 'success';
}

function getRiskStatusBadge($status) {
    switch ($status) {
        case 'open': return 'danger';
        case 'monitoring': return 'warning';
        case 'closed': return 'success';
        default: return 'secondary';
    }
}

function getPowerBadge($level) {
    if ($level >= 4) return 'danger';
    if ($level >= 3) return 'warning';
    return 'info';
}

function getInterestBadge($level) {
    if ($level >= 4) return 'success';
    if ($level >= 3) return 'info';
    return 'secondary';
}
?>