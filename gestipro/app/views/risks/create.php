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
                <h5 class="card-title mb-0">Registrar Nuevo Riesgo</h5>
            </div>
            <div class="card-body">
                <form method="POST" id="riskForm">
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
                                <label for="category" class="form-label">Categoría *</label>
                                <select class="form-select" id="category" name="category" required>
                                    <option value="">Seleccionar categoría</option>
                                    <option value="technical">Técnico</option>
                                    <option value="resources">Recursos</option>
                                    <option value="scope">Alcance</option>
                                    <option value="time">Tiempo</option>
                                    <option value="quality">Calidad</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="title" class="form-label">Título del Riesgo *</label>
                        <input type="text" class="form-control" id="title" name="title" required maxlength="255" placeholder="Describa brevemente el riesgo...">
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Descripción Detallada</label>
                        <textarea class="form-control" id="description" name="description" rows="4" placeholder="Describa el riesgo en detalle, causas potenciales y posibles impactos..."></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="probability" class="form-label">Probabilidad *</label>
                                <select class="form-select" id="probability" name="probability" required>
                                    <option value="">Seleccionar probabilidad</option>
                                    <option value="1">1 - Muy Baja</option>
                                    <option value="2">2 - Baja</option>
                                    <option value="3">3 - Media</option>
                                    <option value="4">4 - Alta</option>
                                    <option value="5">5 - Muy Alta</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="impact" class="form-label">Impacto *</label>
                                <select class="form-select" id="impact" name="impact" required>
                                    <option value="">Seleccionar impacto</option>
                                    <option value="1">1 - Muy Bajo</option>
                                    <option value="2">2 - Bajo</option>
                                    <option value="3">3 - Medio</option>
                                    <option value="4">4 - Alto</option>
                                    <option value="5">5 - Muy Alto</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-info">
                        <i class="fas fa-calculator"></i>
                        <strong>Exposición al riesgo:</strong> <span id="riskExposure">--</span> puntos
                        <span id="riskLevel" class="badge ms-2">--</span>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="strategy" class="form-label">Estrategia de Respuesta *</label>
                                <select class="form-select" id="strategy" name="strategy" required>
                                    <option value="">Seleccionar estrategia</option>
                                    <option value="avoid">Evitar</option>
                                    <option value="mitigate">Mitigar</option>
                                    <option value="transfer">Transferir</option>
                                    <option value="accept">Aceptar</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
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
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="/gestipro/risks<?php echo $project_id ? '?project=' . $project_id : ''; ?>" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Registrar Riesgo</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const probabilitySelect = document.getElementById('probability');
    const impactSelect = document.getElementById('impact');
    const exposureSpan = document.getElementById('riskExposure');
    const riskLevelSpan = document.getElementById('riskLevel');

    function calculateExposure() {
        const probability = parseInt(probabilitySelect.value) || 0;
        const impact = parseInt(impactSelect.value) || 0;
        const exposure = probability * impact;

        exposureSpan.textContent = exposure || '--';

        if (exposure > 0) {
            let level = '';
            let badgeClass = '';

            if (exposure >= 16) {
                level = 'Crítico';
                badgeClass = 'bg-danger';
            } else if (exposure >= 12) {
                level = 'Alto';
                badgeClass = 'bg-warning';
            } else if (exposure >= 8) {
                level = 'Medio';
                badgeClass = 'bg-info';
            } else {
                level = 'Bajo';
                badgeClass = 'bg-success';
            }

            riskLevelSpan.textContent = level;
            riskLevelSpan.className = `badge ${badgeClass} ms-2`;
        } else {
            riskLevelSpan.textContent = '--';
            riskLevelSpan.className = 'badge bg-secondary ms-2';
        }
    }

    probabilitySelect.addEventListener('change', calculateExposure);
    impactSelect.addEventListener('change', calculateExposure);

    // Mostrar matriz de riesgos en tooltip
    const exposureAlert = document.querySelector('.alert-info');
    exposureAlert.setAttribute('data-bs-toggle', 'tooltip');
    exposureAlert.setAttribute('title', 
        'Matriz de Riesgos:\n' +
        '1-7: Bajo (Verde)\n' +
        '8-11: Medio (Azul)\n' +
        '12-15: Alto (Amarillo)\n' +
        '16-25: Crítico (Rojo)'
    );

    // Inicializar tooltips
    const tooltip = new bootstrap.Tooltip(exposureAlert);
});
</script>