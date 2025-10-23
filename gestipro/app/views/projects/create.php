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
                <h5 class="card-title mb-0">Crear Nuevo Proyecto</h5>
            </div>
            <div class="card-body">
                <form method="POST" id="projectForm">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name" class="form-label">Nombre del Proyecto *</label>
                                <input type="text" class="form-control" id="name" name="name" required maxlength="100">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="methodology" class="form-label">Metodología *</label>
                                <select class="form-select" id="methodology" name="methodology" required>
                                    <option value="">Seleccionar metodología</option>
                                    <option value="scrum">Scrum</option>
                                    <option value="kanban">Kanban</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Descripción</label>
                        <textarea class="form-control" id="description" name="description" rows="3" maxlength="500"></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="product_owner_id" class="form-label">Product Owner *</label>
                                <select class="form-select" id="product_owner_id" name="product_owner_id" required>
                                    <option value="">Seleccionar Product Owner</option>
                                    <?php foreach ($users as $user): ?>
                                        <?php if ($user['role'] === 'product_owner'): ?>
                                            <option value="<?php echo $user['id']; ?>">
                                                <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?>
                                            </option>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="scrum_master_id" class="form-label">Scrum Master *</label>
                                <select class="form-select" id="scrum_master_id" name="scrum_master_id" required>
                                    <option value="">Seleccionar Scrum Master</option>
                                    <?php foreach ($users as $user): ?>
                                        <?php if ($user['role'] === 'scrum_master'): ?>
                                            <option value="<?php echo $user['id']; ?>">
                                                <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?>
                                            </option>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="start_date" class="form-label">Fecha de Inicio</label>
                                <input type="date" class="form-control" id="start_date" name="start_date">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="end_date" class="form-label">Fecha de Fin Estimada</label>
                                <input type="date" class="form-control" id="end_date" name="end_date">
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="budget" class="form-label">Presupuesto (opcional)</label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" class="form-control" id="budget" name="budget" step="0.01" min="0">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Miembros del Equipo (opcional)</label>
                        <div class="border rounded p-3">
                            <?php foreach ($users as $user): ?>
                                <?php if (in_array($user['role'], ['developer', 'tester'])): ?>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="team_members[]" value="<?php echo $user['id']; ?>" id="member_<?php echo $user['id']; ?>">
                                        <label class="form-check-label" for="member_<?php echo $user['id']; ?>">
                                            <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?>
                                            <small class="text-muted">(<?php echo $user['role']; ?>)</small>
                                        </label>
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="/gestipro/projects" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Crear Proyecto</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('projectForm').addEventListener('submit', function(e) {
    const startDate = new Date(document.getElementById('start_date').value);
    const endDate = new Date(document.getElementById('end_date').value);
    
    if (endDate < startDate) {
        e.preventDefault();
        alert('La fecha de fin no puede ser anterior a la fecha de inicio');
        return false;
    }
});
</script>