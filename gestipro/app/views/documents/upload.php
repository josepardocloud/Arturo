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
                <h5 class="card-title mb-0">Subir Documento</h5>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data" id="documentForm">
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
                                <label for="document_type" class="form-label">Tipo de Documento *</label>
                                <select class="form-select" id="document_type" name="document_type" required>
                                    <option value="">Seleccionar tipo</option>
                                    <option value="minute">Acta</option>
                                    <option value="specification">Especificación</option>
                                    <option value="manual">Manual</option>
                                    <option value="report">Reporte</option>
                                    <option value="other">Otro</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="name" class="form-label">Nombre del Documento *</label>
                        <input type="text" class="form-control" id="name" name="name" required maxlength="255" placeholder="Ingrese un nombre descriptivo para el documento...">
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
                        <label for="document_file" class="form-label">Archivo *</label>
                        <input type="file" class="form-control" id="document_file" name="document_file" required accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png,.gif">
                        <div class="form-text">
                            Formatos permitidos: PDF, DOC, DOCX, XLS, XLSX, JPG, JPEG, PNG, GIF. Tamaño máximo: 10MB.
                        </div>
                    </div>

                    <div class="alert alert-info" id="fileInfo">
                        <i class="fas fa-info-circle"></i>
                        <span id="fileInfoText">Seleccione un archivo para ver información detallada</span>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="/gestipro/documents<?php echo $project_id ? '?project=' . $project_id : ''; ?>" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary" id="submitBtn">
                            <i class="fas fa-upload"></i> Subir Documento
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.getElementById('document_file');
    const fileInfo = document.getElementById('fileInfo');
    const fileInfoText = document.getElementById('fileInfoText');
    const submitBtn = document.getElementById('submitBtn');
    const projectSelect = document.getElementById('project_id');

    // Actualizar información del archivo seleccionado
    fileInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const fileSize = (file.size / (1024 * 1024)).toFixed(2);
            fileInfoText.textContent = 
                `Archivo: ${file.name} | Tamaño: ${fileSize} MB | Tipo: ${file.type || 'No identificado'}`;
            
            // Validar tamaño
            if (file.size > 10 * 1024 * 1024) {
                fileInfo.className = 'alert alert-danger';
                fileInfoText.innerHTML += ' <strong class="text-danger">(Archivo demasiado grande)</strong>';
                submitBtn.disabled = true;
            } else {
                fileInfo.className = 'alert alert-info';
                submitBtn.disabled = false;
            }
        } else {
            fileInfoText.textContent = 'Seleccione un archivo para ver información detallada';
            fileInfo.className = 'alert alert-info';
            submitBtn.disabled = false;
        }
    });

    // Cargar sprints y user stories cuando cambie el proyecto
    projectSelect.addEventListener('change', function() {
        const projectId = this.value;
        
        if (projectId) {
            // Cargar sprints
            fetch(`/gestipro/api/projects/${projectId}/sprints`)
                .then(response => response.json())
                .then(sprints => {
                    const sprintSelect = document.getElementById('sprint_id');
                    sprintSelect.innerHTML = '<option value="">Sin sprint específico</option>';
                    sprints.forEach(sprint => {
                        sprintSelect.innerHTML += `<option value="${sprint.id}">${sprint.name}</option>`;
                    });
                });

            // Cargar user stories
            fetch(`/gestipro/api/projects/${projectId}/user-stories`)
                .then(response => response.json())
                .then(stories => {
                    const storySelect = document.getElementById('user_story_id');
                    storySelect.innerHTML = '<option value="">Sin user story específica</option>';
                    stories.forEach(story => {
                        storySelect.innerHTML += `<option value="${story.id}">#${story.id} - ${story.title}</option>`;
                    });
                });
        }
    });

    // Prevenir envío doble
    document.getElementById('documentForm').addEventListener('submit', function() {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Subiendo...';
    });
});
</script>