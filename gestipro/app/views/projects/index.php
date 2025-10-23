<div class="row">
    <div class="col-12">
        <?php if (isset($_GET['created'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle"></i> Proyecto creado exitosamente
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Lista de Proyectos</h5>
            </div>
            <div class="card-body">
                <?php if (empty($projects)): ?>
                    <div class="text-center py-4">
                        <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                        <h5>No hay proyectos registrados</h5>
                        <p class="text-muted">Comienza creando tu primer proyecto</p>
                        <a href="/gestipro/projects/create" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Crear Proyecto
                        </a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Metodología</th>
                                    <th>Estado</th>
                                    <th>Product Owner</th>
                                    <th>Progreso</th>
                                    <th>Fecha Inicio</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($projects as $project): ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($project['name']); ?></strong>
                                        <?php if ($project['description']): ?>
                                            <br><small class="text-muted"><?php echo htmlspecialchars(substr($project['description'], 0, 100)); ?>...</small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?php echo $project['methodology'] === 'scrum' ? 'info' : 'warning'; ?>">
                                            <?php echo strtoupper($project['methodology']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?php echo getProjectStatusBadge($project['status']); ?>">
                                            <?php echo getProjectStatusText($project['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($project['po_first_name']): ?>
                                            <?php echo htmlspecialchars($project['po_first_name'] . ' ' . $project['po_last_name']); ?>
                                        <?php else: ?>
                                            <span class="text-muted">No asignado</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php
                                        $total_stories = $project['total_stories'] ?? 0;
                                        $completed_stories = $project['completed_stories'] ?? 0;
                                        $progress = $total_stories > 0 ? round(($completed_stories / $total_stories) * 100) : 0;
                                        ?>
                                        <div class="d-flex align-items-center">
                                            <div class="progress flex-grow-1 me-2" style="height: 8px;">
                                                <div class="progress-bar bg-success" style="width: <?php echo $progress; ?>%"></div>
                                            </div>
                                            <small><?php echo $progress; ?>%</small>
                                        </div>
                                        <small class="text-muted"><?php echo $completed_stories; ?>/<?php echo $total_stories; ?> stories</small>
                                    </td>
                                    <td>
                                        <?php echo $project['start_date'] ? date('d/m/Y', strtotime($project['start_date'])) : '--'; ?>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="/gestipro/projects/view/<?php echo $project['id']; ?>" class="btn btn-outline-primary" title="Ver">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <?php if ($auth->hasRole('admin') || $auth->hasRole('project_manager')): ?>
                                            <a href="/gestipro/projects/edit/<?php echo $project['id']; ?>" class="btn btn-outline-secondary" title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <?php endif; ?>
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
?>