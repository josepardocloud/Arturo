<div class="row">
    <div class="col-12">
        <?php if (isset($_GET['created'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle"></i> User story creada exitosamente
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
                    <div class="col-md-2">
                        <label for="status_filter" class="form-label">Estado</label>
                        <select class="form-select" id="status_filter" name="status">
                            <option value="">Todos los estados</option>
                            <option value="backlog">Backlog</option>
                            <option value="todo">To Do</option>
                            <option value="in_progress">In Progress</option>
                            <option value="review">Review</option>
                            <option value="done">Done</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="priority_filter" class="form-label">Prioridad</label>
                        <select class="form-select" id="priority_filter" name="priority">
                            <option value="">Todas</option>
                            <option value="high">Alta</option>
                            <option value="medium">Media</option>
                            <option value="low">Baja</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="search_filter" class="form-label">Buscar</label>
                        <input type="text" class="form-control" id="search_filter" name="search" placeholder="Buscar en títulos...">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">&nbsp;</label>
                        <div>
                            <button type="submit" class="btn btn-primary">Filtrar</button>
                            <a href="/gestipro/backlog" class="btn btn-secondary">Limpiar</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Product Backlog</h5>
            </div>
            <div class="card-body">
                <?php if (empty($user_stories)): ?>
                    <div class="text-center py-4">
                        <i class="fas fa-list fa-3x text-muted mb-3"></i>
                        <h5>No hay user stories en el backlog</h5>
                        <p class="text-muted">Comienza creando tu primera user story</p>
                        <a href="/gestipro/backlog/create?project=<?php echo $project_id; ?>" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Crear User Story
                        </a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Título</th>
                                    <th>Proyecto</th>
                                    <th>Estado</th>
                                    <th>Story Points</th>
                                    <th>Asignado</th>
                                    <th>Prioridad</th>
                                    <th>Sprint</th>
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
                                        <?php if ($story['epic_name']): ?>
                                            <br><small class="text-info"><i class="fas fa-layer-group"></i> <?php echo htmlspecialchars($story['epic_name']); ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($story['project_name']); ?></td>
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
                                        <?php if ($story['sprint_name']): ?>
                                            <span class="badge bg-secondary"><?php echo htmlspecialchars($story['sprint_name']); ?></span>
                                        <?php else: ?>
                                            <span class="text-muted">Backlog</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($story['comment_count'] > 0): ?>
                                            <span class="badge bg-light text-dark">
                                                <i class="fas fa-comment"></i> <?php echo $story['comment_count']; ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <button class="btn btn-outline-primary" 
                                                    data-bs-toggle="tooltip" 
                                                    title="Ver detalles"
                                                    onclick="showStoryDetails(<?php echo $story['id']; ?>)">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <a href="/gestipro/backlog/create?edit=<?php echo $story['id']; ?>" 
                                               class="btn btn-outline-secondary"
                                               data-bs-toggle="tooltip"
                                               title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button class="btn btn-outline-info"
                                                    data-bs-toggle="tooltip"
                                                    title="Mover a Sprint"
                                                    onclick="assignToSprint(<?php echo $story['id']; ?>)">
                                                <i class="fas fa-running"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Resumen de Story Points -->
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="card-title mb-0">Resumen de Story Points</h6>
                                </div>
                                <div class="card-body">
                                    <?php
                                    $total_points = 0;
                                    $points_by_status = [
                                        'backlog' => 0,
                                        'todo' => 0,
                                        'in_progress' => 0,
                                        'review' => 0,
                                        'done' => 0
                                    ];
                                    
                                    foreach ($user_stories as $story) {
                                        if ($story['story_points']) {
                                            $total_points += $story['story_points'];
                                            $points_by_status[$story['status']] += $story['story_points'];
                                        }
                                    }
                                    ?>
                                    <div class="row text-center">
                                        <div class="col-md-2">
                                            <h4 class="text-primary"><?php echo $total_points; ?></h4>
                                            <small class="text-muted">Total Points</small>
                                        </div>
                                        <div class="col-md-2">
                                            <h4 class="text-secondary"><?php echo $points_by_status['backlog']; ?></h4>
                                            <small class="text-muted">Backlog</small>
                                        </div>
                                        <div class="col-md-2">
                                            <h4 class="text-info"><?php echo $points_by_status['todo']; ?></h4>
                                            <small class="text-muted">To Do</small>
                                        </div>
                                        <div class="col-md-2">
                                            <h4 class="text-warning"><?php echo $points_by_status['in_progress']; ?></h4>
                                            <small class="text-muted">In Progress</small>
                                        </div>
                                        <div class="col-md-2">
                                            <h4 class="text-primary"><?php echo $points_by_status['review']; ?></h4>
                                            <small class="text-muted">Review</small>
                                        </div>
                                        <div class="col-md-2">
                                            <h4 class="text-success"><?php echo $points_by_status['done']; ?></h4>
                                            <small class="text-muted">Done</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal para detalles de user story -->
<div class="modal fade" id="storyModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detalles de User Story</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="storyModalBody">
                <!-- Contenido cargado por AJAX -->
            </div>
        </div>
    </div>
</div>

<!-- Modal para asignar a sprint -->
<div class="modal fade" id="sprintModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Asignar a Sprint</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="sprintForm">
                    <input type="hidden" id="storyId" name="story_id">
                    <div class="mb-3">
                        <label for="sprintSelect" class="form-label">Seleccionar Sprint</label>
                        <select class="form-select" id="sprintSelect" name="sprint_id">
                            <option value="">Remover del sprint (volver al backlog)</option>
                            <!-- Los sprints se cargarán por AJAX -->
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="submitSprintAssignment()">Asignar</button>
            </div>
        </div>
    </div>
</div>

<script>
function showStoryDetails(storyId) {
    fetch(`/gestipro/api/user-stories/${storyId}`)
        .then(response => response.json())
        .then(story => {
            const modalBody = document.getElementById('storyModalBody');
            modalBody.innerHTML = `
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-sm">
                            <tr><th>Título:</th><td>${story.title}</td></tr>
                            <tr><th>Proyecto:</th><td>${story.project_name}</td></tr>
                            <tr><th>Estado:</th><td>${story.status}</td></tr>
                            <tr><th>Story Points:</th><td>${story.story_points || 'No estimado'}</td></tr>
                            <tr><th>Prioridad:</th><td>${story.priority}</td></tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-sm">
                            <tr><th>Épica:</th><td>${story.epic_name || 'No asignada'}</td></tr>
                            <tr><th>Sprint:</th><td>${story.sprint_name || 'Backlog'}</td></tr>
                            <tr><th>Asignado a:</th><td>${story.first_name ? story.first_name + ' ' + story.last_name : 'No asignado'}</td></tr>
                            <tr><th>Creado por:</th><td>${story.created_by_first} ${story.created_by_last}</td></tr>
                            <tr><th>Fecha creación:</th><td>${new Date(story.created_at).toLocaleDateString()}</td></tr>
                        </table>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-12">
                        <h6>Descripción</h6>
                        <p class="text-muted">${story.description || 'Sin descripción'}</p>
                    </div>
                </div>
                ${story.acceptance_criteria ? `
                <div class="row mt-3">
                    <div class="col-md-12">
                        <h6>Criterios de Aceptación</h6>
                        <div class="text-muted">${story.acceptance_criteria.replace(/\n/g, '<br>')}</div>
                    </div>
                </div>
                ` : ''}
            `;
            
            const modal = new bootstrap.Modal(document.getElementById('storyModal'));
            modal.show();
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error al cargar los detalles de la user story');
        });
}

function assignToSprint(storyId) {
    document.getElementById('storyId').value = storyId;
    
    // Cargar sprints disponibles
    fetch('/gestipro/api/sprints/active')
        .then(response => response.json())
        .then(sprints => {
            const sprintSelect = document.getElementById('sprintSelect');
            sprintSelect.innerHTML = '<option value="">Remover del sprint (volver al backlog)</option>';
            
            sprints.forEach(sprint => {
                sprintSelect.innerHTML += `<option value="${sprint.id}">${sprint.name} - ${sprint.project_name}</option>`;
            });
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error al cargar los sprints');
        });
    
    const modal = new bootstrap.Modal(document.getElementById('sprintModal'));
    modal.show();
}

function submitSprintAssignment() {
    const formData = new FormData(document.getElementById('sprintForm'));
    
    fetch('/gestipro/api/user-stories/assign-sprint', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            location.reload();
        } else {
            alert('Error al asignar al sprint: ' + result.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error al asignar al sprint');
    });
}
</script>

<?php
// Funciones helper para estilos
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
?>