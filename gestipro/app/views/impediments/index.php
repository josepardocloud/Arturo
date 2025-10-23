<div class="row">
    <div class="col-12">
        <?php if (isset($_GET['created'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle"></i> Impedimento registrado exitosamente
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Filtros</h5>
            </div>
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-3">
                        <label for="project_filter" class="form-label">Proyecto</label>
                        <select class="form-select" id="project_filter" name="project">
                            <option value="">Todos los proyectos</option>
                            <?php foreach ($projects as $proj): ?>
                                <option value="<?php echo $proj['id']; ?>" <?php echo $project_id == $proj['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($proj['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="status_filter" class="form-label">Estado</label>
                        <select class="form-select" id="status_filter" name="status">
                            <option value="">Todos los estados</option>
                            <option value="open">Abierto</option>
                            <option value="in_progress">En Proceso</option>
                            <option value="resolved">Resuelto</option>
                            <option value="closed">Cerrado</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="impact_filter" class="form-label">Impacto</label>
                        <select class="form-select" id="impact_filter" name="impact">
                            <option value="">Todos los impactos</option>
                            <option value="critical">Crítico</option>
                            <option value="high">Alto</option>
                            <option value="medium">Medio</option>
                            <option value="low">Bajo</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">&nbsp;</label>
                        <div>
                            <button type="submit" class="btn btn-primary">Filtrar</button>
                            <a href="/gestipro/impediments" class="btn btn-secondary">Limpiar</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Impedimentos</h5>
            </div>
            <div class="card-body">
                <?php if (empty($impediments)): ?>
                    <div class="text-center py-4">
                        <i class="fas fa-ban fa-3x text-muted mb-3"></i>
                        <h5>No hay impedimentos registrados</h5>
                        <p class="text-muted">¡Excelente! No hay impedimentos reportados</p>
                        <a href="/gestipro/impediments/create?project=<?php echo $project_id; ?>" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Reportar Impedimento
                        </a>
                    </div>
                <?php else: ?>
                    <!-- Estadísticas Rápidas -->
                    <div class="row mb-4">
                        <div class="col-md-2">
                            <div class="card bg-primary text-white">
                                <div class="card-body py-2">
                                    <h6 class="card-title">Total</h6>
                                    <h4><?php echo $impediment_stats['total_impediments']; ?></h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="card bg-danger text-white">
                                <div class="card-body py-2">
                                    <h6 class="card-title">Críticos</h6>
                                    <h4><?php echo $impediment_stats['critical_impediments']; ?></h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="card bg-warning text-white">
                                <div class="card-body py-2">
                                    <h6 class="card-title">Abiertos</h6>
                                    <h4><?php echo $impediment_stats['open_impediments']; ?></h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="card bg-info text-white">
                                <div class="card-body py-2">
                                    <h6 class="card-title">En Proceso</h6>
                                    <h4><?php echo $impediment_stats['in_progress_impediments']; ?></h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="card bg-success text-white">
                                <div class="card-body py-2">
                                    <h6 class="card-title">Resueltos</h6>
                                    <h4><?php echo $impediment_stats['resolved_impediments']; ?></h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="card bg-secondary text-white">
                                <div class="card-body py-2">
                                    <h6 class="card-title">Sin Asignar</h6>
                                    <h4><?php echo $impediment_stats['unassigned_impediments']; ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Título</th>
                                    <th>Proyecto</th>
                                    <th>Impacto</th>
                                    <th>Estado</th>
                                    <th>Asignado</th>
                                    <th>Fecha</th>
                                    <th>Tiempo Resolución</th>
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
                                        <?php if ($impediment['sprint_name']): ?>
                                            <br><small class="text-info"><i class="fas fa-running"></i> <?php echo htmlspecialchars($impediment['sprint_name']); ?></small>
                                        <?php endif; ?>
                                        <?php if ($impediment['user_story_title']): ?>
                                            <br><small class="text-success"><i class="fas fa-list"></i> <?php echo htmlspecialchars(substr($impediment['user_story_title'], 0, 50)); ?>...</small>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($impediment['project_name']); ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo getImpactBadge($impediment['impact_level']); ?>">
                                            <?php echo getImpactText($impediment['impact_level']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?php echo getImpedimentStatusBadge($impediment['status']); ?>">
                                            <?php echo getImpedimentStatusText($impediment['status']); ?>
                                        </span>
                                        <?php if (isImpedimentStale($impediment['created_at'], $impediment['status'])): ?>
                                            <br><small class="text-danger"><i class="fas fa-clock"></i> Antiguo</small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($impediment['assigned_first']): ?>
                                            <?php echo htmlspecialchars($impediment['assigned_first'] . ' ' . $impediment['assigned_last']); ?>
                                        <?php else: ?>
                                            <span class="text-muted">No asignado</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php echo date('d/m/Y', strtotime($impediment['created_at'])); ?>
                                        <br>
                                        <small class="text-muted"><?php echo getTimeElapsed($impediment['created_at']); ?></small>
                                    </td>
                                    <td>
                                        <?php if ($impediment['resolution_time'] > 0): ?>
                                            <span class="badge bg-success"><?php echo $impediment['resolution_time']; ?>h</span>
                                        <?php else: ?>
                                            <span class="text-muted">--</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <button class="btn btn-outline-primary" 
                                                    data-bs-toggle="tooltip" 
                                                    title="Ver detalles"
                                                    onclick="showImpedimentDetails(<?php echo $impediment['id']; ?>)">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-outline-info"
                                                    data-bs-toggle="tooltip"
                                                    title="Actualizar estado"
                                                    onclick="updateImpedimentStatus(<?php echo $impediment['id']; ?>)">
                                                <i class="fas fa-sync"></i>
                                            </button>
                                            <?php if ($auth->hasRole('admin') || $auth->hasRole('scrum_master')): ?>
                                            <a href="/gestipro/impediments/create?edit=<?php echo $impediment['id']; ?>" 
                                               class="btn btn-outline-secondary"
                                               data-bs-toggle="tooltip"
                                               title="Editar">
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

<!-- Modal para detalles del impedimento -->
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

<!-- Modal para actualizar estado -->
<div class="modal fade" id="statusModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Actualizar Estado del Impedimento</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="statusForm">
                    <input type="hidden" id="impedimentId" name="impediment_id">
                    <div class="mb-3">
                        <label for="statusSelect" class="form-label">Nuevo Estado</label>
                        <select class="form-select" id="statusSelect" name="status" required>
                            <option value="open">Abierto</option>
                            <option value="in_progress">En Proceso</option>
                            <option value="resolved">Resuelto</option>
                            <option value="closed">Cerrado</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="resolutionNotes" class="form-label">Notas de Resolución (opcional)</label>
                        <textarea class="form-control" id="resolutionNotes" name="resolution_notes" rows="3"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="submitStatusUpdate()">Actualizar Estado</button>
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
                            <tr><th>Proyecto:</th><td>${impediment.project_name}</td></tr>
                            <tr><th>Impacto:</th><td>${impediment.impact_level}</td></tr>
                            <tr><th>Estado:</th><td>${impediment.status}</td></tr>
                            <tr><th>Creado por:</th><td>${impediment.first_name} ${impediment.last_name}</td></tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-sm">
                            <tr><th>Asignado a:</th><td>${impediment.assigned_first ? impediment.assigned_first + ' ' + impediment.assigned_last : 'No asignado'}</td></tr>
                            <tr><th>Sprint:</th><td>${impediment.sprint_name || 'No asignado'}</td></tr>
                            <tr><th>User Story:</th><td>${impediment.user_story_title || 'No asignado'}</td></tr>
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

function updateImpedimentStatus(impedimentId) {
    document.getElementById('impedimentId').value = impedimentId;
    const modal = new bootstrap.Modal(document.getElementById('statusModal'));
    modal.show();
}

function submitStatusUpdate() {
    const formData = new FormData(document.getElementById('statusForm'));
    
    fetch('/gestipro/api/impediments/update-status', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            location.reload();
        } else {
            alert('Error al actualizar el estado: ' + result.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error al actualizar el estado');
    });
}
</script>

<?php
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

function isImpedimentStale($createdAt, $status) {
    if ($status !== 'open' && $status !== 'in_progress') {
        return false;
    }
    
    $created = new DateTime($createdAt);
    $now = new DateTime();
    $diff = $created->diff($now);
    
    return $diff->days >= 2; // 2 días o más
}

function getTimeElapsed($datetime) {
    $time = strtotime($datetime);
    $now = time();
    $diff = $now - $time;
    
    if ($diff < 60) {
        return 'Hace un momento';
    } elseif ($diff < 3600) {
        return 'Hace ' . floor($diff / 60) . ' min';
    } elseif ($diff < 86400) {
        return 'Hace ' . floor($diff / 3600) . ' h';
    } else {
        return 'Hace ' . floor($diff / 86400) . ' d';
    }
}
?>