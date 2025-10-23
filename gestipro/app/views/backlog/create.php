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
                <h5 class="card-title mb-0">Crear User Story</h5>
            </div>
            <div class="card-body">
                <form method="POST" id="userStoryForm">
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
                                <label for="epic_id" class="form-label">Épica (opcional)</label>
                                <select class="form-select" id="epic_id" name="epic_id">
                                    <option value="">Sin épica</option>
                                    <?php foreach ($epics as $epic): ?>
                                        <option value="<?php echo $epic['id']; ?>">
                                            <?php echo htmlspecialchars($epic['name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="title" class="form-label">Título *</label>
                        <input type="text" class="form-control" id="title" name="title" required maxlength="255" placeholder="Como [rol], quiero [funcionalidad], para [beneficio]">
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Descripción *</label>
                        <textarea class="form-control" id="description" name="description" rows="4" required placeholder="Describe detalladamente la funcionalidad..."></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="acceptance_criteria" class="form-label">Criterios de Aceptación</label>
                        <textarea class="form-control" id="acceptance_criteria" name="acceptance_criteria" rows="3" placeholder="Lista de criterios que deben cumplirse para considerar la story completada..."></textarea>
                        <div class="form-text">Separar cada criterio con un salto de línea.</div>
                    </div>

                    <div class="row">
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="story_points" class="form-label">Story Points</label>
                                <select class="form-select" id="story_points" name="story_points">
                                    <option value="">Sin estimar</option>
                                    <option value="1">1</option>
                                    <option value="2">2</option>
                                    <option value="3">3</option>
                                    <option value="5">5</option>
                                    <option value="8">8</option>
                                    <option value="13">13</option>
                                    <option value="21">21</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="priority" class="form-label">Prioridad *</label>
                                <select class="form-select" id="priority" name="priority" required>
                                    <option value="high">Alta</option>
                                    <option value="medium" selected>Media</option>
                                    <option value="low">Baja</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="sprint_id" class="form-label">Sprint (opcional)</label>
                                <select class="form-select" id="sprint_id" name="sprint_id">
                                    <option value="">Backlog</option>
                                    <?php foreach ($sprints as $sprint): ?>
                                        <option value="<?php echo $sprint['id']; ?>">
                                            <?php echo htmlspecialchars($sprint['name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="assigned_to" class="form-label">Asignar a (opcional)</label>
                                <select class="form-select" id="assigned_to" name="assigned_to">
                                    <option value="">Sin asignar</option>
                                    <?php foreach ($team_members as $member): ?>
                                        <option value="<?php echo $member['id']; ?>">
                                            <?php echo htmlspecialchars($member['first_name'] . ' ' . $member['last_name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="/gestipro/backlog<?php echo $project_id ? '?project=' . $project_id : ''; ?>" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Crear User Story</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const projectSelect = document.getElementById('project_id');
    const epicSelect = document.getElementById('epic_id');
    const sprintSelect = document.getElementById('sprint_id');
    const assignSelect = document.getElementById('assigned_to');

    // Cargar épicas, sprints y equipo cuando cambie el proyecto
    projectSelect.addEventListener('change', function() {
        const projectId = this.value;
        
        if (projectId) {
            // Cargar épicas
            fetch(`/gestipro/api/projects/${projectId}/epics`)
                .then(response => response.json())
                .then(epics => {
                    epicSelect.innerHTML = '<option value="">Sin épica</option>';
                    epics.forEach(epic => {
                        epicSelect.innerHTML += `<option value="${epic.id}">${epic.name}</option>`;
                    });
                });

            // Cargar sprints
            fetch(`/gestipro/api/projects/${projectId}/sprints`)
                .then(response => response.json())
                .then(sprints => {
                    sprintSelect.innerHTML = '<option value="">Backlog</option>';
                    sprints.forEach(sprint => {
                        sprintSelect.innerHTML += `<option value="${sprint.id}">${sprint.name}</option>`;
                    });
                });

            // Cargar equipo
            fetch(`/gestipro/api/projects/${projectId}/team`)
                .then(response => response.json())
                .then(team => {
                    assignSelect.innerHTML = '<option value="">Sin asignar</option>';
                    team.forEach(member => {
                        assignSelect.innerHTML += `<option value="${member.id}">${member.first_name} ${member.last_name}</option>`;
                    });
                });
        } else {
            // Limpiar selects si no hay proyecto seleccionado
            epicSelect.innerHTML = '<option value="">Sin épica</option>';
            sprintSelect.innerHTML = '<option value="">Backlog</option>';
            assignSelect.innerHTML = '<option value="">Sin asignar</option>';
        }
    });

    // Validación del formato de user story
    document.getElementById('userStoryForm').addEventListener('submit', function(e) {
        const title = document.getElementById('title').value;
        
        // Validar formato básico (opcional)
        if (!title.includes('Como') || !title.includes('quiero') || !title.includes('para')) {
            if (!confirm('El título no sigue el formato estándar de user story. ¿Deseas continuar?')) {
                e.preventDefault();
                return false;
            }
        }
    });
});
</script>