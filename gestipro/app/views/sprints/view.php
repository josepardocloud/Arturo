<div class="row">
    <div class="col-12">
        <?php if (isset($_GET['created'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle"></i> Sprint creado exitosamente
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Información del Sprint</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-sm">
                            <tr>
                                <th width="40%">Nombre:</th>
                                <td><?php echo htmlspecialchars($sprint['name']); ?></td>
                            </tr>
                            <tr>
                                <th>Proyecto:</th>
                                <td><?php echo htmlspecialchars($sprint['project_name']); ?></td>
                            </tr>
                            <tr>
                                <th>Objetivo:</th>
                                <td><?php echo nl2br(htmlspecialchars($sprint['goal'])); ?></td>
                            </tr>
                            <tr>
                                <th>Estado:</th>
                                <td>
                                    <span class="badge bg-<?php echo getSprintStatusBadge($sprint['status']); ?>">
                                        <?php echo getSprintStatusText($sprint['status']); ?>
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-sm">
                            <tr>
                                <th width="40%">Fechas:</th>
                                <td>
                                    <?php echo date('d/m/Y', strtotime($sprint['start_date'])); ?> - 
                                    <?php echo date('d/m/Y', strtotime($sprint['end_date'])); ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Duración:</th>
                                <td>
                                    <?php 
                                    $duration = (strtotime($sprint['end_date']) - strtotime($sprint['start_date'])) / (60 * 60 * 24) + 1;
                                    echo $duration . ' días';
                                    ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Velocity:</th>
                                <td><?php echo number_format($velocity, 2); ?> pts/día</td>
                            </tr>
                            <tr>
                                <th>Creado por:</th>
                                <td><?php echo htmlspecialchars($sprint['created_by_first'] . ' ' . $sprint['created_by_last']); ?></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Métricas del Sprint -->
        <div class="row mb-4">
            <div class="col-md-2">
                <div class="card border-primary">
                    <div class="card-body text-center">
                        <h3 class="text-primary"><?php echo $metrics['total_stories']; ?></h3>
                        <small class="text-muted">Total Stories</small>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="card border-success">
                    <div class="card-body text-center">
                        <h3 class="text-success"><?php echo $metrics['completed_stories']; ?></h3>
                        <small class="text-muted">Completadas</small>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="card border-warning">
                    <div class="card-body text-center">
                        <h3 class="text-warning"><?php echo $metrics['in_progress_stories']; ?></h3>
                        <small class="text-muted">En Progreso</small>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="card border-info">
                    <div class="card-body text-center">
                        <h3 class="text-info"><?php echo $metrics['completed_points']; ?>/<?php echo $metrics['total_points']; ?></h3>
                        <small class="text-muted">Story Points</small>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="card border-secondary">
                    <div class="card-body text-center">
                        <h3 class="text-secondary"><?php echo $metrics['team_members_involved']; ?></h3>
                        <small class="text-muted">Miembros</small>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="card border-dark">
                    <div class="card-body text-center">
                        <h3 class="text-dark"><?php echo $metrics['total_points'] > 0 ? round(($metrics['completed_points'] / $metrics['total_points']) * 100) : 0; ?>%</h3>
                        <small class="text-muted">Progreso</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- User Stories del Sprint -->
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">User Stories del Sprint</h5>
                <a href="/gestipro/backlog?project=<?php echo $sprint['project_id']; ?>&sprint=<?php echo $sprint['id']; ?>" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Agregar Stories
                </a>
            </div>
            <div class="card-body">
                <?php if (empty($user_stories)): ?>
                    <div class="text-center py-4">
                        <i class="fas fa-list fa-3x text-muted mb-3"></i>
                        <h5>No hay user stories en este sprint</h5>
                        <p class="text-muted">Agrega user stories desde el backlog</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Título</th>
                                    <th>Estado</th>
                                    <th>Story Points</th>
                                    <th>Asignado</th>
                                    <th>Prioridad</th>
                                    <th>Comentarios</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($user_stories as $story): ?>
                                <tr>
                                    <td>#<?php echo $story['id']; ?></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($story['title']); ?></strong>
                                        <?php if ($story['description']): ?>
                                            <br><small class="text-muted"><?php echo htmlspecialchars(substr($story['description'], 0, 100)); ?>...</small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?php echo getStoryStatusBadge($story['status']); ?>">
                                            <?php echo getStoryStatusText($story['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($story['story_points']): ?>
                                            <span class="badge bg-info"><?php echo $story['story_points']; ?></span>
                                        <?php else: ?>
                                            <span class="text-muted">?</span>
                                        <?php endif; ?>
                                    </td>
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
                                    <td>
                                        <?php if ($story['comment_count'] > 0): ?>
                                            <span class="badge bg-secondary">
                                                <i class="fas fa-comment"></i> <?php echo $story['comment_count']; ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="/gestipro/backlog?view=details&id=<?php echo $story['id']; ?>" 
                                               class="btn btn-outline-primary"
                                               data-bs-toggle="tooltip"
                                               title="Ver detalles">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="/gestipro/backlog/create?edit=<?php echo $story['id']; ?>" 
                                               class="btn btn-outline-secondary"
                                               data-bs-toggle="tooltip"
                                               title="Editar">
                                                <i class="fas fa-edit"></i>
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

        <!-- Daily Scrums -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Daily Scrums</h5>
            </div>
            <div class="card-body">
                <?php if (empty($daily_scrums)): ?>
                    <div class="text-center py-4">
                        <i class="fas fa-comments fa-3x text-muted mb-3"></i>
                        <h5>No hay daily scrums registrados</h5>
                        <p class="text-muted">Los daily scrums aparecerán aquí cuando se registren</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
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
                                    <td>
                                        <strong><?php echo date('d/m/Y', strtotime($scrum['date'])); ?></strong>
                                    </td>
                                    <td>
                                        <?php echo htmlspecialchars($scrum['first_name'] . ' ' . $scrum['last_name']); ?>
                                        <br>
                                        <small class="text-muted"><?php echo ucfirst($scrum['role']); ?></small>
                                    </td>
                                    <td><?php echo nl2br(htmlspecialchars($scrum['yesterday_work'])); ?></td>
                                    <td><?php echo nl2br(htmlspecialchars($scrum['today_work'])); ?></td>
                                    <td>
                                        <?php if ($scrum['impediments']): ?>
                                            <div class="alert alert-warning py-2 mb-0">
                                                <i class="fas fa-exclamation-triangle"></i>
                                                <?php echo nl2br(htmlspecialchars($scrum['impediments'])); ?>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-muted">Sin impedimentos</span>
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

        <!-- Impedimentos del Sprint -->
        <?php if (!empty($impediments)): ?>
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Impedimentos del Sprint</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Título</th>
                                <th>Impacto</th>
                                <th>Estado</th>
                                <th>Asignado</th>
                                <th>Fecha</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($impediments as $impediment): ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($impediment['title']); ?></strong>
                                    <?php if ($impediment['description']): ?>
                                        <br><small class="text-muted"><?php echo htmlspecialchars(substr($impediment['description'], 0, 100)); ?>...</small>
                                    <?php endif; ?>
                                </td>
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
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button class="btn btn-outline-primary" 
                                                onclick="showImpedimentDetails(<?php echo $impediment['id']; ?>)">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <a href="/gestipro/impediments/create?edit=<?php echo $impediment['id']; ?>" 
                                           class="btn btn-outline-secondary">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal para detalles de impedimento -->
<div class="modal fade" id="impedimentModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detalles del Impedimento</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="impedimentModalBody">
                <!-- Contenido cargado por AJAX -->
            </div>
        </div>
    </div>
</div>

<script>
function showImpedimentDetails(impedimentId) {
    fetch(`/gestipro/api/impediments/${impedimentId}`)
        .then(response => response.json())
        .then(impediment => {
            const modalBody = document.getElementById('impedimentModalBody');
            modalBody.innerHTML = `
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-sm">
                            <tr><th>Título:</th><td>${impediment.title}</td></tr>
                            <tr><th>Impacto:</th><td>${impediment.impact_level}</td></tr>
                            <tr><th>Estado:</th><td>${impediment.status}</td></tr>
                            <tr><th>Creado por:</th><td>${impediment.first_name} ${impediment.last_name}</td></tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-sm">
                            <tr><th>Asignado a:</th><td>${impediment.assigned_first ? impediment.assigned_first + ' ' + impediment.assigned_last : 'No asignado'}</td></tr>
                            <tr><th>Fecha creación:</th><td>${new Date(impediment.created_at).toLocaleDateString()}</td></tr>
                            <tr><th>Tiempo resolución:</th><td>${impediment.resolution_time || '--'} horas</td></tr>
                        </table>
                    </div>
                </div>
                <div class="mt-3">
                    <h6>Descripción</h6>
                    <p class="text-muted">${impediment.description || 'Sin descripción'}</p>
                </div>
            `;
            
            const modal = new bootstrap.Modal(document.getElementById('impedimentModal'));
            modal.show();
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error al cargar los detalles del impedimento');
        });
}
</script>

<?php
// Funciones helper para estilos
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