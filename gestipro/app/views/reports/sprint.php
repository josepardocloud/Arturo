<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Reporte de Sprint: <?php echo htmlspecialchars($sprint['name']); ?></h5>
                <div>
                    <a href="/gestipro/reports/export/pdf/sprint?sprint=<?php echo $sprint['id']; ?>" class="btn btn-danger btn-sm">
                        <i class="fas fa-file-pdf"></i> PDF
                    </a>
                    <a href="/gestipro/reports/export/excel/sprint?sprint=<?php echo $sprint['id']; ?>" class="btn btn-success btn-sm">
                        <i class="fas fa-file-excel"></i> Excel
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <table class="table table-sm">
                            <tr>
                                <th width="40%">Proyecto:</th>
                                <td><?php echo htmlspecialchars($sprint['project_name']); ?></td>
                            </tr>
                            <tr>
                                <th>Objetivo:</th>
                                <td><?php echo nl2br(htmlspecialchars($sprint['goal'])); ?></td>
                            </tr>
                            <tr>
                                <th>Fechas:</th>
                                <td>
                                    <?php echo date('d/m/Y', strtotime($sprint['start_date'])); ?> - 
                                    <?php echo date('d/m/Y', strtotime($sprint['end_date'])); ?>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-sm">
                            <tr>
                                <th width="40%">Duración:</th>
                                <td>
                                    <?php 
                                    $duration = (strtotime($sprint['end_date']) - strtotime($sprint['start_date'])) / (60 * 60 * 24) + 1;
                                    echo $duration . ' días';
                                    ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Estado:</th>
                                <td>
                                    <span class="badge bg-<?php echo getSprintStatusBadge($sprint['status']); ?>">
                                        <?php echo getSprintStatusText($sprint['status']); ?>
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Velocity:</th>
                                <td><?php echo number_format($velocity, 2); ?> pts/día</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Métricas del Sprint -->
                <div class="row mb-4">
                    <div class="col-md-3 text-center">
                        <div class="card border-primary">
                            <div class="card-body">
                                <h3 class="text-primary"><?php echo $metrics['total_stories']; ?></h3>
                                <small class="text-muted">Total Stories</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 text-center">
                        <div class="card border-success">
                            <div class="card-body">
                                <h3 class="text-success"><?php echo $metrics['completed_stories']; ?></h3>
                                <small class="text-muted">Completadas</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 text-center">
                        <div class="card border-info">
                            <div class="card-body">
                                <h3 class="text-info"><?php echo $metrics['completed_points']; ?>/<?php echo $metrics['total_points']; ?></h3>
                                <small class="text-muted">Story Points</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 text-center">
                        <div class="card border-warning">
                            <div class="card-body">
                                <h3 class="text-warning"><?php echo $metrics['team_members_involved']; ?></h3>
                                <small class="text-muted">Miembros</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- User Stories -->
                <h5 class="mb-3">User Stories del Sprint</h5>
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Título</th>
                                <th>Estado</th>
                                <th>Story Points</th>
                                <th>Asignado</th>
                                <th>Prioridad</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($user_stories as $story): ?>
                            <tr>
                                <td>#<?php echo $story['id']; ?></td>
                                <td><?php echo htmlspecialchars($story['title']); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo getStoryStatusBadge($story['status']); ?>">
                                        <?php echo getStoryStatusText($story['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo $story['story_points'] ?? '?'; ?></td>
                                <td>
                                    <?php if ($story['first_name']): ?>
                                        <?php echo htmlspecialchars($story['first_name'] . ' ' . $story['last_name']); ?>
                                    <?php else: ?>
                                        <span class="text-muted">No asignado</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-<?php echo getPriorityBadge($story['priority']); ?>">
                                        <?php echo getPriorityText($story['priority']); ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Impedimentos -->
                <?php if (!empty($impediments)): ?>
                <h5 class="mb-3 mt-4">Impedimentos del Sprint</h5>
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th>Título</th>
                                <th>Impacto</th>
                                <th>Estado</th>
                                <th>Asignado</th>
                                <th>Fecha</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($impediments as $impediment): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($impediment['title']); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo getImpactBadge($impediment['impact_level']); ?>">
                                        <?php echo getImpactText($impediment['impact_level']); ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-<?php echo getImpedimentStatusBadge($impediment['status']); ?>">
                                        <?php echo getImpedimentStatusText($impediment['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($impediment['first_name']): ?>
                                        <?php echo htmlspecialchars($impediment['first_name'] . ' ' . $impediment['last_name']); ?>
                                    <?php else: ?>
                                        <span class="text-muted">No asignado</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo date('d/m/Y', strtotime($impediment['created_at'])); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>

                <!-- Daily Scrums -->
                <?php if (!empty($daily_scrums)): ?>
                <h5 class="mb-3 mt-4">Resumen de Daily Scrums</h5>
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th>Fecha</th>
                                <th>Usuario</th>
                                <th>Trabajo de Ayer</th>
                                <th>Trabajo de Hoy</th>
                                <th>Impedimentos</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($daily_scrums as $scrum): ?>
                            <tr>
                                <td><?php echo date('d/m/Y', strtotime($scrum['date'])); ?></td>
                                <td><?php echo htmlspecialchars($scrum['first_name'] . ' ' . $scrum['last_name']); ?></td>
                                <td><?php echo nl2br(htmlspecialchars(substr($scrum['yesterday_work'], 0, 100))); ?>...</td>
                                <td><?php echo nl2br(htmlspecialchars(substr($scrum['today_work'], 0, 100))); ?>...</td>
                                <td><?php echo $scrum['impediments'] ? nl2br(htmlspecialchars(substr($scrum['impediments'], 0, 100))) . '...' : 'Ninguno'; ?></td>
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
function getSprintStatusBadge($status) {
    switch ($status) {
        case 'active': return 'success';
        case 'planning': return 'info';
        case 'completed': return 'secondary';
        case 'cancelled': return 'danger';
        default: return 'secondary';
    }
}

function getSprintStatusText($status) {
    $statuses = [
        'active' => 'Activo',
        'planning' => 'Planificación',
        'completed' => 'Completado',
        'cancelled' => 'Cancelado'
    ];
    return $statuses[$status] ?? ucfirst($status);
}

function getStoryStatusBadge($status) {
    switch ($status) {
        case 'done': return 'success';
        case 'in_progress': return 'warning';
        case 'review': return 'info';
        case 'todo': return 'primary';
        case 'backlog': return 'secondary';
        default: return 'secondary';
    }
}

function getStoryStatusText($status) {
    $statuses = [
        'backlog' => 'Backlog',
        'todo' => 'To Do',
        'in_progress' => 'In Progress',
        'review' => 'Review',
        'done' => 'Done'
    ];
    return $statuses[$status] ?? ucfirst($status);
}

function getPriorityBadge($priority) {
    switch ($priority) {
        case 'high': return 'danger';
        case 'medium': return 'warning';
        case 'low': return 'info';
        default: return 'secondary';
    }
}

function getPriorityText($priority) {
    $priorities = [
        'high' => 'Alta',
        'medium' => 'Media',
        'low' => 'Baja'
    ];
    return $priorities[$priority] ?? ucfirst($priority);
}

function getImpactBadge($impact) {
    switch ($impact) {
        case 'critical': return 'danger';
        case 'high': return 'warning';
        case 'medium': return 'info';
        case 'low': return 'success';
        default: return 'secondary';
    }
}

function getImpactText($impact) {
    $impacts = [
        'critical' => 'Crítico',
        'high' => 'Alto',
        'medium' => 'Medio',
        'low' => 'Bajo'
    ];
    return $impacts[$impact] ?? ucfirst($impact);
}

function getImpedimentStatusBadge($status) {
    switch ($status) {
        case 'open': return 'danger';
        case 'in_progress': return 'warning';
        case 'resolved': return 'success';
        case 'closed': return 'secondary';
        default: return 'secondary';
    }
}

function getImpedimentStatusText($status) {
    $statuses = [
        'open' => 'Abierto',
        'in_progress' => 'En Proceso',
        'resolved' => 'Resuelto',
        'closed' => 'Cerrado'
    ];
    return $statuses[$status] ?? ucfirst($status);
}
?>