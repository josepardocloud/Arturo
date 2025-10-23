<div class="row">
    <div class="col-12">
        <?php if (isset($_GET['created'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle"></i> Sprint creado exitosamente
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Sprints</h5>
            </div>
            <div class="card-body">
                <?php if (empty($sprints)): ?>
                    <div class="text-center py-4">
                        <i class="fas fa-running fa-3x text-muted mb-3"></i>
                        <h5>No hay sprints registrados</h5>
                        <p class="text-muted">Comienza creando tu primer sprint</p>
                        <a href="/gestipro/sprints/create" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Crear Sprint
                        </a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Proyecto</th>
                                    <th>Estado</th>
                                    <th>Fechas</th>
                                    <th>Progreso</th>
                                    <th>Velocity</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($sprints as $sprint): ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($sprint['name']); ?></strong>
                                        <?php if ($sprint['goal']): ?>
                                            <br><small class="text-muted"><?php echo htmlspecialchars(substr($sprint['goal'], 0, 100)); ?>...</small>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($sprint['project_name']); ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo getSprintStatusBadge($sprint['status']); ?>">
                                            <?php echo getSprintStatusText($sprint['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <small>
                                            <?php echo date('d/m/Y', strtotime($sprint['start_date'])); ?> 
                                            - 
                                            <?php echo date('d/m/Y', strtotime($sprint['end_date'])); ?>
                                        </small>
                                        <br>
                                        <small class="text-muted">
                                            <?php echo getDaysRemaining($sprint['start_date'], $sprint['end_date'], $sprint['status']); ?>
                                        </small>
                                    </td>
                                    <td>
                                        <?php
                                        $total_stories = $sprint['total_stories'] ?? 0;
                                        $completed_stories = $sprint['completed_stories'] ?? 0;
                                        $progress = $total_stories > 0 ? round(($completed_stories / $total_stories) * 100) : 0;
                                        ?>
                                        <div class="d-flex align-items-center">
                                            <div class="progress flex-grow-1 me-2" style="height: 8px;">
                                                <div class="progress-bar bg-<?php echo getProgressColor($progress); ?>" style="width: <?php echo $progress; ?>%"></div>
                                            </div>
                                            <small><?php echo $progress; ?>%</small>
                                        </div>
                                        <small class="text-muted"><?php echo $completed_stories; ?>/<?php echo $total_stories; ?> stories</small>
                                    </td>
                                    <td>
                                        <?php if ($sprint['velocity'] > 0): ?>
                                            <span class="badge bg-info"><?php echo $sprint['velocity']; ?> pts/sprint</span>
                                        <?php else: ?>
                                            <span class="text-muted">--</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="/gestipro/sprints/view/<?php echo $sprint['id']; ?>" class="btn btn-outline-primary" title="Ver">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="/gestipro/sprints/board/<?php echo $sprint['id']; ?>" class="btn btn-outline-info" title="Tablero">
                                                <i class="fas fa-columns"></i>
                                            </a>
                                        </div>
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

function getDaysRemaining($startDate, $endDate, $status) {
    if ($status !== 'active') {
        return '';
    }
    
    $today = new DateTime();
    $end = new DateTime($endDate);
    $diff = $today->diff($end);
    
    if ($today > $end) {
        return $diff->days . ' días de retraso';
    } else {
        return $diff->days . ' días restantes';
    }
}

function getProgressColor($progress) {
    if ($progress >= 80) return 'success';
    if ($progress >= 50) return 'info';
    if ($progress >= 25) return 'warning';
    return 'danger';
}
?>