<div class="row">
    <div class="col-12">
        <?php if (isset($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Registrar Nuevo Impedimento</h5>
            </div>
            <div class="card-body">
                <form method="POST" id="impedimentForm">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="project_id" class="form-label">Proyecto *</label>
                                <select class="form-select" id="project_id" name="project_id" required>
                                    <option value="">Seleccionar proyecto</option>
                                    <?php foreach ($projects as $project): ?>
                                        <option value="<?php echo $project['id']; ?>" <?php echo $project_id == $project['id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($project['name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="impact_level" class="form-label">Nivel de Impacto *</label>
                                <select class="form-select" id="impact_level" name="impact_level" required>
                                    <option value="">Seleccionar impacto</option>
                                    <option value="low">Bajo</option>
                                    <option value="medium">Medio</option>
                                    <option value="high">Alto</option>
                                    <option value="critical">Crítico</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="title" class="form-label">Título del Impedimento *</label>
                        <input type="text" class="form-control" id="title" name="title" required maxlength="255" placeholder="Describa brevemente el impedimento...">
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Descripción Detallada *</label>
                        <textarea class="form-control" id="description" name="description" rows="4" required placeholder="Describa el impedimento en detalle, causas y efectos en el proyecto..."></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="sprint_id" class="form-label">Sprint (opcional)</label>
                                <select class="form-select" id="sprint_id" name="sprint_id">
                                    <option value="">Sin sprint específico</option>
                                    <?php foreach ($sprints as $sprint): ?>
                                        <option value="<?php echo $sprint['id']; ?>">
                                            <?php echo htmlspecialchars($sprint['name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="user_story_id" class="form-label">User Story (opcional)</label>
                                <select class="form-select" id="user_story_id" name="user_story_id">
                                    <option value="">Sin user story específica</option>
                                    <?php foreach ($user_stories as $story): ?>
                                        <option value="<?php echo $story['id']; ?>">
                                            #<?php echo $story['id']; ?> - <?php echo htmlspecialchars($story['title']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="assigned_to" class="form-label">Asignar a (opcional)</label>
                        <select class="form-select" id="assigned_to" name="assigned_to">
                            <option value="">Sin asignar</option>
                            <?php foreach ($users as $user): ?>
                                <option value="<?php echo $user['id']; ?>">
                                    <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="form-text">Persona responsable de resolver el impedimento</div>
                    </div>

                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                        <strong>Nota:</strong> Los impedimentos críticos generarán notificaciones automáticas 
                        a los Scrum Masters y Project Managers.
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="/gestipro/impediments<?php echo $project_id ? '?project=' . $project_id : ''; ?>" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Registrar Impedimento</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const projectSelect = document.getElementById('project_id');
    const sprintSelect = document.getElementById('sprint_id');
    const storySelect = document.getElementById('user_story_id');

    // Cargar sprints y user stories cuando cambie el proyecto
    projectSelect.addEventListener('change', function() {
        const projectId = this.value;
        
        if (projectId) {
            // Cargar sprints activos
            fetch(`/gestipro/api/projects/${projectId}/sprints?status=active`)
                .then(response => response.json())
                .then(sprints => {
                    sprintSelect.innerHTML = '<option value="">Sin sprint específico</option>';
                    sprints.forEach(sprint => {
                        sprintSelect.innerHTML += `<option value="${sprint.id}">${sprint.name}</option>`;
                    });
                });

            // Cargar user stories en progreso
            fetch(`/gestipro/api/projects/${projectId}/user-stories?status=in_progress`)
                .then(response => response.json())
                .then(stories => {
                    storySelect.innerHTML = '<option value="">Sin user story específica</option>';
                    stories.forEach(story => {
                        storySelect.innerHTML += `<option value="${story.id}">#${story.id} - ${story.title}</option>`;
                    });
                });
        } else {
            // Limpiar selects si no hay proyecto seleccionado
            sprintSelect.innerHTML = '<option value="">Sin sprint específico</option>';
            storySelect.innerHTML = '<option value="">Sin user story específica</option>';
        }
    });

    // Validación de impedimentos críticos
    document.getElementById('impedimentForm').addEventListener('submit', function(e) {
        const impactLevel = document.getElementById('impact_level').value;
        const assignedTo = document.getElementById('assigned_to').value;

        if (impactLevel === 'critical' && !assignedTo) {
            if (!confirm('Este es un impedimento CRÍTICO pero no está asignado a nadie. ¿Desea continuar?')) {
                e.preventDefault();
                return false;
            }
        }
    });
});
</script>