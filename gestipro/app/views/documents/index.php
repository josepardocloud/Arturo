<div class="row">
    <div class="col-12">
        <?php if (isset($_GET['created'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle"></i> Documento subido exitosamente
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
                    <div class="col-md-3">
                        <label for="type_filter" class="form-label">Tipo de Documento</label>
                        <select class="form-select" id="type_filter" name="type">
                            <option value="">Todos los tipos</option>
                            <option value="minute">Acta</option>
                            <option value="specification">Especificación</option>
                            <option value="manual">Manual</option>
                            <option value="report">Reporte</option>
                            <option value="other">Otro</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="search_filter" class="form-label">Buscar</label>
                        <input type="text" class="form-control" id="search_filter" name="search" placeholder="Buscar por nombre...">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">&nbsp;</label>
                        <div>
                            <button type="submit" class="btn btn-primary">Filtrar</button>
                            <a href="/gestipro/documents" class="btn btn-secondary">Limpiar</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Documentos</h5>
            </div>
            <div class="card-body">
                <?php if (empty($documents)): ?>
                    <div class="text-center py-4">
                        <i class="fas fa-file fa-3x text-muted mb-3"></i>
                        <h5>No hay documentos registrados</h5>
                        <p class="text-muted">Comienza subiendo tu primer documento</p>
                        <a href="/gestipro/documents/upload?project=<?php echo $project_id; ?>" class="btn btn-primary">
                            <i class="fas fa-upload"></i> Subir Documento
                        </a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Proyecto</th>
                                    <th>Tipo</th>
                                    <th>Tamaño</th>
                                    <th>Subido por</th>
                                    <th>Fecha</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($documents as $document): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-file-<?php echo getFileIcon($document['file_type']); ?> text-primary me-2"></i>
                                            <div>
                                                <strong><?php echo htmlspecialchars($document['name']); ?></strong>
                                                <br>
                                                <small class="text-muted">
                                                    <?php if ($document['sprint_name']): ?>
                                                        Sprint: <?php echo htmlspecialchars($document['sprint_name']); ?> 
                                                    <?php endif; ?>
                                                    <?php if ($document['user_story_title']): ?>
                                                        • Story: <?php echo htmlspecialchars(substr($document['user_story_title'], 0, 30)); ?>...
                                                    <?php endif; ?>
                                                </small>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?php echo htmlspecialchars($document['project_name']); ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo getDocumentTypeBadge($document['document_type']); ?>">
                                            <?php echo getDocumentTypeText($document['document_type']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <small class="text-muted"><?php echo formatFileSize($document['file_size']); ?></small>
                                        <br>
                                        <small class="text-muted">.<?php echo strtoupper($document['file_type']); ?></small>
                                    </td>
                                    <td>
                                        <?php echo htmlspecialchars($document['first_name'] . ' ' . $document['last_name']); ?>
                                    </td>
                                    <td>
                                        <?php echo date('d/m/Y H:i', strtotime($document['created_at'])); ?>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="/gestipro/documents/download/<?php echo $document['id']; ?>" 
                                               class="btn btn-outline-primary"
                                               data-bs-toggle="tooltip"
                                               title="Descargar">
                                                <i class="fas fa-download"></i>
                                            </a>
                                            <button class="btn btn-outline-info"
                                                    data-bs-toggle="tooltip"
                                                    title="Vista previa"
                                                    onclick="showDocumentPreview(<?php echo $document['id']; ?>)">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <?php if ($auth->hasRole('admin') || $auth->hasRole('project_manager')): ?>
                                            <button class="btn btn-outline-danger"
                                                    data-bs-toggle="tooltip"
                                                    title="Eliminar"
                                                    onclick="confirmDelete(<?php echo $document['id']; ?>, '<?php echo htmlspecialchars($document['name']); ?>')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            <?php endif; ?>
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

<!-- Modal para vista previa -->
<div class="modal fade" id="previewModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="previewModalTitle">Vista Previa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="previewModalBody">
                <div class="text-center py-4">
                    <div class="spinner-border text-primary"></div>
                    <p class="mt-2">Cargando vista previa...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function showDocumentPreview(documentId) {
    const modal = new bootstrap.Modal(document.getElementById('previewModal'));
    const modalBody = document.getElementById('previewModalBody');
    
    fetch(`/gestipro/api/documents/${documentId}/preview`)
        .then(response => response.json())
        .then(document => {
            let previewContent = '';
            
            if (document.file_type === 'pdf') {
                previewContent = `
                    <embed src="/gestipro/public/assets/uploads/documents/${document.file_path}" 
                           type="application/pdf" 
                           width="100%" 
                           height="600px">
                `;
            } else if (['jpg', 'jpeg', 'png', 'gif'].includes(document.file_type)) {
                previewContent = `
                    <div class="text-center">
                        <img src="/gestipro/public/assets/uploads/documents/${document.file_path}" 
                             class="img-fluid" 
                             alt="${document.name}">
                    </div>
                `;
            } else {
                previewContent = `
                    <div class="alert alert-info text-center">
                        <i class="fas fa-info-circle fa-2x mb-3"></i>
                        <h5>Vista previa no disponible</h5>
                        <p>Este tipo de archivo no puede ser previsualizado en el navegador.</p>
                        <a href="/gestipro/documents/download/${document.id}" class="btn btn-primary">
                            <i class="fas fa-download"></i> Descargar Archivo
                        </a>
                    </div>
                `;
            }
            
            modalBody.innerHTML = previewContent;
            document.getElementById('previewModalTitle').textContent = document.name;
        })
        .catch(error => {
            console.error('Error:', error);
            modalBody.innerHTML = `
                <div class="alert alert-danger text-center">
                    <i class="fas fa-exclamation-triangle fa-2x mb-3"></i>
                    <h5>Error al cargar la vista previa</h5>
                    <p>No se pudo cargar el documento. Intente nuevamente.</p>
                </div>
            `;
        });
    
    modal.show();
}

function confirmDelete(documentId, documentName) {
    if (confirm(`¿Está seguro de eliminar el documento "${documentName}"? Esta acción no se puede deshacer.`)) {
        fetch(`/gestipro/api/documents/${documentId}`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
            }
        })
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                location.reload();
            } else {
                alert('Error al eliminar el documento: ' + result.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error al eliminar el documento');
        });
    }
}
</script>

<?php
function getFileIcon($fileType) {
    $icons = [
        'pdf' => 'pdf',
        'doc' => 'word',
        'docx' => 'word',
        'xls' => 'excel',
        'xlsx' => 'excel',
        'jpg' => 'image',
        'jpeg' => 'image',
        'png' => 'image',
        'gif' => 'image'
    ];
    return $icons[$fileType] ?? 'file';
}

function getDocumentTypeBadge($type) {
    switch ($type) {
        case 'minute': return 'primary';
        case 'specification': return 'info';
        case 'manual': return 'warning';
        case 'report': return 'success';
        case 'other': return 'secondary';
        default: return 'secondary';
    }
}

function getDocumentTypeText($type) {
    $types = [
        'minute' => 'Acta',
        'specification' => 'Especificación',
        'manual' => 'Manual',
        'report' => 'Reporte',
        'other' => 'Otro'
    ];
    return $types[$type] ?? ucfirst($type);
}

function formatFileSize($bytes) {
    if ($bytes >= 1073741824) {
        return number_format($bytes / 1073741824, 2) . ' GB';
    } elseif ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 2) . ' MB';
    } elseif ($bytes >= 1024) {
        return number_format($bytes / 1024, 2) . ' KB';
    } else {
        return $bytes . ' bytes';
    }
}
?>