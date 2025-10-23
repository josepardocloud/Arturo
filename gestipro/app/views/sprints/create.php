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
                <h5 class="card-title mb-0">Crear Nuevo Sprint</h5>
            </div>
            <div class="card-body">
                <form method="POST" id="sprintForm">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="project_id" class="form-label">Proyecto *</label>
                                <select class="form-select" id="project_id" name="project_id" required>
                                    <option value="">Seleccionar proyecto</option>
                                    <?php foreach ($projects as $project): ?>
                                        <option value="<?php echo $project['id']; ?>" <?php echo isset($_GET['project']) && $_GET['project'] == $project['id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($project['name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name" class="form-label">Nombre del Sprint *</label>
                                <input type="text" class="form-control" id="name" name="name" required maxlength="100">
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="goal" class="form-label">Objetivo del Sprint</label>
                        <textarea class="form-control" id="goal" name="goal" rows="3" maxlength="500" placeholder="¿Qué se espera lograr en este sprint?"></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="start_date" class="form-label">Fecha de Inicio *</label>
                                <input type="date" class="form-control" id="start_date" name="start_date" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="end_date" class="form-label">Fecha de Fin *</label>
                                <input type="date" class="form-control" id="end_date" name="end_date" required>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        <strong>Duración del sprint:</strong> <span id="sprintDuration">--</span> días
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="/gestipro/sprints" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Crear Sprint</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const startDate = document.getElementById('start_date');
    const endDate = document.getElementById('end_date');
    const durationSpan = document.getElementById('sprintDuration');

    function calculateDuration() {
        if (startDate.value && endDate.value) {
            const start = new Date(startDate.value);
            const end = new Date(endDate.value);
            const diffTime = Math.abs(end - start);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
            durationSpan.textContent = diffDays;
        } else {
            durationSpan.textContent = '--';
        }
    }

    startDate.addEventListener('change', calculateDuration);
    endDate.addEventListener('change', calculateDuration);

    // Establecer fechas por defecto (próximo lunes a viernes)
    const today = new Date();
    const nextMonday = new Date(today);
    nextMonday.setDate(today.getDate() + (1 + 7 - today.getDay()) % 7);
    
    const nextFriday = new Date(nextMonday);
    nextFriday.setDate(nextMonday.getDate() + 4);

    // Formatear a YYYY-MM-DD
    function formatDate(date) {
        return date.toISOString().split('T')[0];
    }

    startDate.value = formatDate(nextMonday);
    endDate.value = formatDate(nextFriday);
    calculateDuration();

    // Validación del formulario
    document.getElementById('sprintForm').addEventListener('submit', function(e) {
        if (startDate.value && endDate.value) {
            const start = new Date(startDate.value);
            const end = new Date(endDate.value);
            
            if (end < start) {
                e.preventDefault();
                alert('La fecha de fin no puede ser anterior a la fecha de inicio');
                return false;
            }

            const diffDays = Math.ceil((end - start) / (1000 * 60 * 60 * 24)) + 1;
            if (diffDays < 3 || diffDays > 30) {
                e.preventDefault();
                alert('La duración del sprint debe ser entre 3 y 30 días');
                return false;
            }
        }
    });
});
</script>