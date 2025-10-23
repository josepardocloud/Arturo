<div class="row">
    <div class="col-12">
        <?php if (isset($_GET['created'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle"></i> Stakeholder registrado exitosamente
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Filtros</h5>
            </div>
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-4">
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
                    <div class="col-md-4">
                        <label for="role_filter" class="form-label">Rol</label>
                        <select class="form-select" id="role_filter" name="role">
                            <option value="">Todos los roles</option>
                            <option value="sponsor">Sponsor</option>
                            <option value="client">Cliente</option>
                            <option value="end_user">Usuario Final</option>
                            <option value="other">Otro</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">&nbsp;</label>
                        <div>
                            <button type="submit" class="btn btn-primary">Filtrar</button>
                            <a href="/gestipro/stakeholders" class="btn btn-secondary">Limpiar</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Stakeholders</h5>
            </div>
            <div class="card-body">
                <?php if (empty($stakeholders)): ?>
                    <div class="text-center py-4">
                        <i class="fas fa-users fa-3x text-muted mb-3"></i>
                        <h5>No hay stakeholders registrados</h5>
                        <p class="text-muted">Comienza registrando tu primer stakeholder</p>
                        <a href="/gestipro/stakeholders/create?project=<?php echo $project_id; ?>" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Registrar Stakeholder
                        </a>
                    </div>
                <?php else: ?>
                    <!-- Estadísticas Rápidas -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card bg-primary text-white">
                                <div class="card-body py-2">
                                    <h6 class="card-title">Total</h6>
                                    <h4><?php echo $stakeholder_stats['total_stakeholders']; ?></h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body py-2">
                                    <h6 class="card-title">Alto Poder</h6>
                                    <h4><?php echo $stakeholder_stats['high_power']; ?></h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-info text-white">
                                <div class="card-body py-2">
                                    <h6 class="card-title">Alto Interés</h6>
                                    <h4><?php echo $stakeholder_stats['high_interest']; ?></h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-success text-white">
                                <div class="card-body py-2">
                                    <h6 class="card-title">Sponsors</h6>
                                    <h4><?php echo $stakeholder_stats['sponsors']; ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Proyecto</th>
                                    <th>Rol</th>
                                    <th>Poder/Interés</th>
                                    <th>Contacto</th>
                                    <th>Comunicación</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($stakeholders as $stakeholder): ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($stakeholder['name']); ?></strong>
                                        <?php if ($stakeholder['notes']): ?>
                                            <br><small class="text-muted"><?php echo htmlspecialchars(substr($stakeholder['notes'], 0, 50)); ?>...</small>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($stakeholder['project_name']); ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo getStakeholderRoleBadge($stakeholder['role']); ?>">
                                            <?php echo getStakeholderRoleText($stakeholder['role']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <span class="badge bg-danger me-1">P: <?php echo $stakeholder['power_level']; ?></span>
                                            <span class="badge bg-success">I: <?php echo $stakeholder['interest_level']; ?></span>
                                        </div>
                                        <small class="text-muted"><?php echo getStakeholderMatrixPosition($stakeholder['power_level'], $stakeholder['interest_level']); ?></small>
                                    </td>
                                    <td>
                                        <?php if ($stakeholder['email']): ?>
                                            <div><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($stakeholder['email']); ?></div>
                                        <?php endif; ?>
                                        <?php if ($stakeholder['phone']): ?>
                                            <div><i class="fas fa-phone"></i> <?php echo htmlspecialchars($stakeholder['phone']); ?></div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">
                                            <?php echo getCommunicationFrequencyText($stakeholder['communication_frequency']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <button class="btn btn-outline-primary" 
                                                    data-bs-toggle="tooltip" 
                                                    title="Ver detalles"
                                                    onclick="showStakeholderDetails(<?php echo $stakeholder['id']; ?>)">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <a href="/gestipro/stakeholders/create?edit=<?php echo $stakeholder['id']; ?>" 
                                               class="btn btn-outline-secondary"
                                               data-bs-toggle="tooltip"
                                               title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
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

<!-- Modal para detalles del stakeholder -->
<div class="modal fade" id="stakeholderModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detalles del Stakeholder</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="stakeholderModalBody">
                <!-- Contenido cargado por AJAX -->
            </div>
        </div>
    </div>
</div>

<script>
function showStakeholderDetails(stakeholderId) {
    fetch(`/gestipro/api/stakeholders/${stakeholderId}`)
        .then(response => response.json())
        .then(stakeholder => {
            const modalBody = document.getElementById('stakeholderModalBody');
            modalBody.innerHTML = `
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-sm">
                            <tr><th>Nombre:</th><td>${stakeholder.name}</td></tr>
                            <tr><th>Proyecto:</th><td>${stakeholder.project_name}</td></tr>
                            <tr><th>Rol:</th><td>${stakeholder.role}</td></tr>
                            <tr><th>Email:</th><td>${stakeholder.email || 'No especificado'}</td></tr>
                            <tr><th>Teléfono:</th><td>${stakeholder.phone || 'No especificado'}</td></tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-sm">
                            <tr><th>Nivel de Poder:</th><td>${stakeholder.power_level}/5</td></tr>
                            <tr><th>Nivel de Interés:</th><td>${stakeholder.interest_level}/5</td></tr>
                            <tr><th>Frecuencia Comunicación:</th><td>${stakeholder.communication_frequency}</td></tr>
                            <tr><th>Registrado por:</th><td>${stakeholder.created_by_first} ${stakeholder.created_by_last}</td></tr>
                            <tr><th>Fecha registro:</th><td>${new Date(stakeholder.created_at).toLocaleDateString()}</td></tr>
                        </table>
                    </div>
                </div>
                ${stakeholder.notes ? `
                <div class="mt-3">
                    <h6>Notas Adicionales</h6>
                    <p class="text-muted">${stakeholder.notes}</p>
                </div>
                ` : ''}
            `;
            
            const modal = new bootstrap.Modal(document.getElementById('stakeholderModal'));
            modal.show();
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error al cargar los detalles del stakeholder');
        });
}
</script>

<?php
function getStakeholderRoleBadge($role) {
    switch ($role) {
        case 'sponsor': return 'danger';
        case 'client': return 'primary';
        case 'end_user': return 'success';
        case 'other': return 'secondary';
        default: return 'secondary';
    }
}

function getStakeholderRoleText($role) {
    $roles = [
        'sponsor' => 'Sponsor',
        'client' => 'Cliente',
        'end_user' => 'Usuario Final',
        'other' => 'Otro'
    ];
    return $roles[$role] ?? ucfirst($role);
}

function getStakeholderMatrixPosition($power, $interest) {
    if ($power >= 4 && $interest >= 4) return 'Gestionar de Cerca';
    if ($power >= 4 && $interest <= 3) return 'Mantener Satisfecho';
    if ($power <= 3 && $interest >= 4) return 'Mantener Informado';
    return 'Monitorear';
}

function getCommunicationFrequencyText($frequency) {
    $frequencies = [
        'daily' => 'Diaria',
        'weekly' => 'Semanal',
        'monthly' => 'Mensual',
        'quarterly' => 'Trimestral'
    ];
    return $frequencies[$frequency] ?? ucfirst($frequency);
}
?>