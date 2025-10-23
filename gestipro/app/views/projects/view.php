<div class="row">
    <div class="col-12">
        <?php if (isset($_GET['created'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle"></i> Proyecto creado exitosamente
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['updated'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle"></i> Proyecto actualizado exitosamente
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <!-- Información del Proyecto -->
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Información del Proyecto</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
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

                        <?php if ($project['description']): ?>
                        <div class="mt-3">
                            <h6>Descripción</h6>
                            <p class="text-muted"><?php echo nl2br(htmlspecialchars($project['description'])); ?></p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Métricas del Proyecto -->
                <div class="row">
                    <div class="col-md-3 mb-4">
                        <div class="card border-left-primary shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                            Total Stories
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $stats['total_stories']; ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-list fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 mb-4">
                        <div class="card border-left-success shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                            Completadas
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $stats['completed_stories']; ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 mb-4">
                        <div class="card border-left-info shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                            En Progreso
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $stats['in_progress_stories']; ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-spinner fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 mb-4">
                        <div class="card border-left-warning shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                            Story Points
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $stats['completed_points']; ?>/<?php echo $stats['total_points']; ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Equipo del Proyecto -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Equipo</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($team)): ?>
                            <p class="text-muted">No hay miembros en el equipo</p>
                        <?php else: ?>
                            <div class="list-group list-group-flush">
                                <?php foreach ($team as $member): ?>
                                <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <div>
                                        <h6 class="mb-0"><?php echo htmlspecialchars($member['first_name'] . ' ' . $member['last_name']); ?></h6>
                                        <small class="text-muted"><?php echo ucfirst($member['team_role']); ?></small>
                                    </div>
                                    <span class="badge bg-<?php echo getRoleBadge($member['role']); ?>">
                                        <?php echo ucfirst($member['role']); ?>
                                    </span>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Sprints Activos -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Sprints Activos</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($active_sprints)): ?>
                            <p class="text-muted">No hay sprints activos</p>
                        <?php else: ?>
                            <?php foreach ($active_sprints as $sprint): ?>
                            <div class="mb-3 pb-2 border-bottom">
                                <h6 class="mb-1"><?php echo htmlspecialchars($sprint['name']); ?></h6>
                                <small class="text-muted d-block">
                                    <?php echo date('d/m/Y', strtotime($sprint['start_date'])); ?> - 
                                    <?php echo date('d/m/Y', strtotime($sprint['end_date'])); ?>
                                </small>
                                <a href="/gestipro/sprints/view/<?php echo $sprint['id']; ?>" class="btn btn-sm btn-outline-primary mt-1">
                                    Ver Sprint
                                </a>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Riesgos Críticos -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Riesgos Críticos</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($risks)): ?>
                            <p class="text-muted">No hay riesgos registrados</p>
                        <?php else: ?>
                            <?php foreach (array_slice($risks, 0, 3) as $risk): ?>
                            <div class="mb-2">
                                <div class="d-flex justify-content-between align-items-start">
                                    <h6 class="mb-0 small"><?php echo htmlspecialchars($risk['title']); ?></h6>
                                    <span class="badge bg-<?php echo getRiskBadge($risk['exposure']); ?>">
                                        <?php echo $risk['exposure']; ?>
                                    </span>
                                </div>
                                <small class="text-muted">
                                    <?php echo ucfirst($risk['category']); ?> • 
                                    <?php echo $risk['first_name'] ? htmlspecialchars($risk['first_name']) : 'Sin asignar'; ?>
                                </small>
                            </div>
                            <?php endforeach; ?>
                            <?php if (count($risks) > 3): ?>
                            <a href="/gestipro/risks?project=<?php echo $project['id']; ?>" class="btn btn-sm btn-outline-primary w-100 mt-2">
                                Ver Todos los Riesgos
                            </a>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pestañas de Navegación -->
        <ul class="nav nav-tabs" id="projectTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="sprints-tab" data-bs-toggle="tab" data-bs-target="#sprints" type="button" role="tab">
                    <i class="fas fa-running"></i> Sprints
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="backlog-tab" data-bs-toggle="tab" data-bs-target="#backlog" type="button" role="tab">
                    <i class="fas fa-list"></i> Backlog
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="risks-tab" data-bs-toggle="tab" data-bs-target="#risks" type="button" role="tab">
                    <i class="fas fa-exclamation-triangle"></i> Riesgos
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="documents-tab" data-bs-toggle="tab" data-bs-target="#documents" type="button" role="tab">
                    <i class="fas fa-file"></i> Documentos
                </button>
            </li>
        </ul>

        <div class="tab-content" id="projectTabsContent">
            <div class="tab-pane fade show active" id="sprints" role="tabpanel">
                <div class="card mt-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="card-title mb-0">Sprints del Proyecto</h5>
                            <a href="/gestipro/sprints/create?project=<?php echo $project['id']; ?>" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus"></i> Nuevo Sprint
                            </a>
                        </div>
                        <!-- Contenido de sprints será cargado aquí -->
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="backlog" role="tabpanel">
                <div class="card mt-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="card-title mb-0">Product Backlog</h5>
                            <a href="/gestipro/backlog/create?project=<?php echo $project['id']; ?>" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus"></i> Nueva User Story
                            </a>
                        </div>
                        <!-- Contenido de backlog será cargado aquí -->
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="risks" role="tabpanel">
                <div class="card mt-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="card-title mb-0">Riesgos del Proyecto</h5>
                            <a href="/gestipro/risks/create?project=<?php echo $project['id']; ?>" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus"></i> Nuevo Riesgo
                            </a>
                        </div>
                        <!-- Contenido de riesgos será cargado aquí -->
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="documents" role="tabpanel">
                <div class="card mt-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="card-title mb-0">Documentos del Proyecto</h5>
                            <a href="/gestipro/documents/upload?project=<?php echo $project['id']; ?>" class="btn btn-primary btn-sm">
                                <i class="fas fa-upload"></i> Subir Documento
                            </a>
                        </div>
                        <!-- Contenido de documentos será cargado aquí -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Cargar contenido de pestañas al hacer clic
    const tabs = document.querySelectorAll('#projectTabs button[data-bs-toggle="tab"]');
    tabs.forEach(tab => {
        tab.addEventListener('shown.bs.tab', function (event) {
            const target = event.target.getAttribute('data-bs-target');
            loadTabContent(target.substring(1)); // Remover el #
        });
    });

    // Cargar contenido inicial
    loadTabContent('sprints');
});

function loadTabContent(tabName) {
    const projectId = <?php echo $project['id']; ?>;
    const container = document.querySelector(`#${tabName} .card-body`);
    
    // Mostrar loading
    container.innerHTML = '<div class="text-center py-4"><div class="spinner-border text-primary"></div></div>';
    
    fetch(`/gestipro/api/projects/${projectId}/tab/${tabName}`)
        .then(response => response.text())
        .then(html => {
            container.innerHTML = html;
        })
        .catch(error => {
            container.innerHTML = '<div class="alert alert-danger">Error al cargar el contenido</div>';
            console.error('Error:', error);
        });
}
</script>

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
?>