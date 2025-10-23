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
                <h5 class="card-title mb-0">Registrar Nuevo Stakeholder</h5>
            </div>
            <div class="card-body">
                <form method="POST" id="stakeholderForm">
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
                                <label for="role" class="form-label">Rol *</label>
                                <select class="form-select" id="role" name="role" required>
                                    <option value="">Seleccionar rol</option>
                                    <option value="sponsor">Sponsor</option>
                                    <option value="client">Cliente</option>
                                    <option value="end_user">Usuario Final</option>
                                    <option value="other">Otro</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="name" class="form-label">Nombre Completo *</label>
                        <input type="text" class="form-control" id="name" name="name" required maxlength="100">
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" maxlength="100">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="phone" class="form-label">Teléfono</label>
                                <input type="tel" class="form-control" id="phone" name="phone" maxlength="20">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="power_level" class="form-label">Nivel de Poder *</label>
                                <select class="form-select" id="power_level" name="power_level" required>
                                    <option value="">Seleccionar nivel</option>
                                    <option value="1">1 - Muy Bajo</option>
                                    <option value="2">2 - Bajo</option>
                                    <option value="3">3 - Medio</option>
                                    <option value="4">4 - Alto</option>
                                    <option value="5">5 - Muy Alto</option>
                                </select>
                                <div class="form-text">Influencia del stakeholder en el proyecto</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="interest_level" class="form-label">Nivel de Interés *</label>
                                <select class="form-select" id="interest_level" name="interest_level" required>
                                    <option value="">Seleccionar nivel</option>
                                    <option value="1">1 - Muy Bajo</option>
                                    <option value="2">2 - Bajo</option>
                                    <option value="3">3 - Medio</option>
                                    <option value="4">4 - Alto</option>
                                    <option value="5">5 - Muy Alto</option>
                                </select>
                                <div class="form-text">Interés del stakeholder en el proyecto</div>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-info" id="stakeholderMatrix">
                        <i class="fas fa-th"></i>
                        <strong>Posición en la matriz:</strong> 
                        <span id="matrixPosition">--</span>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="communication_frequency" class="form-label">Frecuencia de Comunicación</label>
                                <select class="form-select" id="communication_frequency" name="communication_frequency">
                                    <option value="daily">Diaria</option>
                                    <option value="weekly" selected>Semanal</option>
                                    <option value="monthly">Mensual</option>
                                    <option value="quarterly">Trimestral</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label">Notas Adicionales</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Información adicional, expectativas, requisitos específicos..."></textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="/gestipro/stakeholders<?php echo $project_id ? '?project=' . $project_id : ''; ?>" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Registrar Stakeholder</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const powerSelect = document.getElementById('power_level');
    const interestSelect = document.getElementById('interest_level');
    const matrixPosition = document.getElementById('matrixPosition');
    const matrixAlert = document.getElementById('stakeholderMatrix');

    function updateMatrixPosition() {
        const power = parseInt(powerSelect.value) || 0;
        const interest = parseInt(interestSelect.value) || 0;

        if (power > 0 && interest > 0) {
            let position = '';
            let alertClass = 'alert-';

            if (power >= 4 && interest >= 4) {
                position = 'Gestionar de Cerca (Alto Poder, Alto Interés)';
                alertClass += 'warning';
            } else if (power >= 4 && interest <= 3) {
                position = 'Mantener Satisfecho (Alto Poder, Bajo Interés)';
                alertClass += 'info';
            } else if (power <= 3 && interest >= 4) {
                position = 'Mantener Informado (Bajo Poder, Alto Interés)';
                alertClass += 'primary';
            } else {
                position = 'Monitorear (Bajo Poder, Bajo Interés)';
                alertClass += 'secondary';
            }

            matrixPosition.textContent = position;
            matrixAlert.className = `alert ${alertClass}`;
        } else {
            matrixPosition.textContent = '--';
            matrixAlert.className = 'alert alert-info';
        }
    }

    powerSelect.addEventListener('change', updateMatrixPosition);
    interestSelect.addEventListener('change', updateMatrixPosition);

    // Tooltip con explicación de la matriz
    matrixAlert.setAttribute('data-bs-toggle', 'tooltip');
    matrixAlert.setAttribute('title', 
        'Matriz Poder/Interés:\n\n' +
        '• Gestionar de Cerca: Stakeholders clave, involucramiento activo\n' +
        '• Mantener Satisfecho: Comunicación regular pero no excesiva\n' +
        '• Mantener Informado: Comunicaciones periódicas de progreso\n' +
        '• Monitorear: Comunicación mínima necesaria'
    );

    // Inicializar tooltip
    const tooltip = new bootstrap.Tooltip(matrixAlert);
});
</script>