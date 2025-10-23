<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Tablero Kanban - <?php echo htmlspecialchars($sprint['name']); ?></h5>
                <div>
                    <a href="/gestipro/sprints/view/<?php echo $sprint['id']; ?>" class="btn btn-secondary btn-sm">
                        <i class="fas fa-list"></i> Vista Lista
                    </a>
                    <a href="/gestipro/reports/sprint?sprint=<?php echo $sprint['id']; ?>" class="btn btn-info btn-sm">
                        <i class="fas fa-chart-bar"></i> Reporte
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div id="kanban-board" class="kanban-board">
                    <!-- Columna Backlog -->
                    <div class="kanban-column backlog" data-status="backlog">
                        <h5 class="text-secondary">
                            <i class="fas fa-inbox"></i> Backlog
                            <span class="badge bg-secondary"><?php echo count($user_stories['backlog']); ?></span>
                        </h5>
                        <?php foreach ($user_stories['backlog'] as $story): ?>
                            <div class="kanban-item" data-id="<?php echo $story['id']; ?>">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h6 class="mb-0"><?php echo htmlspecialchars($story['title']); ?></h6>
                                    <?php if ($story['story_points']): ?>
                                        <span class="story-points"><?php echo $story['story_points']; ?></span>
                                    <?php endif; ?>
                                </div>
                                <p class="small text-muted mb-2"><?php echo htmlspecialchars(substr($story['description'], 0, 100)); ?>...</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">#<?php echo $story['id']; ?></small>
                                    <div>
                                        <?php if ($story['first_name']): ?>
                                            <span class="badge bg-info" data-bs-toggle="tooltip" title="<?php echo htmlspecialchars($story['first_name'] . ' ' . $story['last_name']); ?>">
                                                <?php echo substr($story['first_name'], 0, 1) . substr($story['last_name'], 0, 1); ?>
                                            </span>
                                        <?php endif; ?>
                                        <span class="badge bg-<?php echo getPriorityBadge($story['priority']); ?> ms-1">
                                            <?php echo getPriorityText($story['priority']); ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Columna To Do -->
                    <div class="kanban-column todo" data-status="todo">
                        <h5 class="text-info">
                            <i class="fas fa-clipboard-list"></i> To Do
                            <span class="badge bg-info"><?php echo count($user_stories['todo']); ?></span>
                        </h5>
                        <?php foreach ($user_stories['todo'] as $story): ?>
                            <div class="kanban-item" data-id="<?php echo $story['id']; ?>">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h6 class="mb-0"><?php echo htmlspecialchars($story['title']); ?></h6>
                                    <?php if ($story['story_points']): ?>
                                        <span class="story-points"><?php echo $story['story_points']; ?></span>
                                    <?php endif; ?>
                                </div>
                                <p class="small text-muted mb-2"><?php echo htmlspecialchars(substr($story['description'], 0, 100)); ?>...</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">#<?php echo $story['id']; ?></small>
                                    <div>
                                        <?php if ($story['first_name']): ?>
                                            <span class="badge bg-info" data-bs-toggle="tooltip" title="<?php echo htmlspecialchars($story['first_name'] . ' ' . $story['last_name']); ?>">
                                                <?php echo substr($story['first_name'], 0, 1) . substr($story['last_name'], 0, 1); ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Columna In Progress -->
                    <div class="kanban-column in_progress" data-status="in_progress">
                        <h5 class="text-warning">
                            <i class="fas fa-spinner"></i> In Progress
                            <span class="badge bg-warning"><?php echo count($user_stories['in_progress']); ?></span>
                        </h5>
                        <?php foreach ($user_stories['in_progress'] as $story): ?>
                            <div class="kanban-item" data-id="<?php echo $story['id']; ?>">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h6 class="mb-0"><?php echo htmlspecialchars($story['title']); ?></h6>
                                    <?php if ($story['story_points']): ?>
                                        <span class="story-points"><?php echo $story['story_points']; ?></span>
                                    <?php endif; ?>
                                </div>
                                <p class="small text-muted mb-2"><?php echo htmlspecialchars(substr($story['description'], 0, 100)); ?>...</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">#<?php echo $story['id']; ?></small>
                                    <div>
                                        <?php if ($story['first_name']): ?>
                                            <span class="badge bg-info" data-bs-toggle="tooltip" title="<?php echo htmlspecialchars($story['first_name'] . ' ' . $story['last_name']); ?>">
                                                <?php echo substr($story['first_name'], 0, 1) . substr($story['last_name'], 0, 1); ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Columna Review -->
                    <div class="kanban-column review" data-status="review">
                        <h5 class="text-primary">
                            <i class="fas fa-search"></i> Review
                            <span class="badge bg-primary"><?php echo count($user_stories['review']); ?></span>
                        </h5>
                        <?php foreach ($user_stories['review'] as $story): ?>
                            <div class="kanban-item" data-id="<?php echo $story['id']; ?>">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h6 class="mb-0"><?php echo htmlspecialchars($story['title']); ?></h6>
                                    <?php if ($story['story_points']): ?>
                                        <span class="story-points"><?php echo $story['story_points']; ?></span>
                                    <?php endif; ?>
                                </div>
                                <p class="small text-muted mb-2"><?php echo htmlspecialchars(substr($story['description'], 0, 100)); ?>...</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">#<?php echo $story['id']; ?></small>
                                    <div>
                                        <?php if ($story['first_name']): ?>
                                            <span class="badge bg-info" data-bs-toggle="tooltip" title="<?php echo htmlspecialchars($story['first_name'] . ' ' . $story['last_name']); ?>">
                                                <?php echo substr($story['first_name'], 0, 1) . substr($story['last_name'], 0, 1); ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Columna Done -->
                    <div class="kanban-column done" data-status="done">
                        <h5 class="text-success">
                            <i class="fas fa-check"></i> Done
                            <span class="badge bg-success"><?php echo count($user_stories['done']); ?></span>
                        </h5>
                        <?php foreach ($user_stories['done'] as $story): ?>
                            <div class="kanban-item" data-id="<?php echo $story['id']; ?>">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h6 class="mb-0"><?php echo htmlspecialchars($story['title']); ?></h6>
                                    <?php if ($story['story_points']): ?>
                                        <span class="story-points"><?php echo $story['story_points']; ?></span>
                                    <?php endif; ?>
                                </div>
                                <p class="small text-muted mb-2"><?php echo htmlspecialchars(substr($story['description'], 0, 100)); ?>...</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">#<?php echo $story['id']; ?></small>
                                    <div>
                                        <?php if ($story['first_name']): ?>
                                            <span class="badge bg-info" data-bs-toggle="tooltip" title="<?php echo htmlspecialchars($story['first_name'] . ' ' . $story['last_name']); ?>">
                                                <?php echo substr($story['first_name'], 0, 1) . substr($story['last_name'], 0, 1); ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Estadísticas del Tablero -->
        <div class="row mt-4">
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body text-center">
                        <h4 class="text-primary"><?php echo array_sum(array_map('count', $user_stories)); ?></h4>
                        <small class="text-muted">Total Stories</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body text-center">
                        <h4 class="text-success"><?php echo count($user_stories['done']); ?></h4>
                        <small class="text-muted">Completadas</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body text-center">
                        <?php
                        $total_points = 0;
                        $completed_points = 0;
                        
                        foreach ($user_stories as $status => $stories) {
                            foreach ($stories as $story) {
                                if ($story['story_points']) {
                                    $total_points += $story['story_points'];
                                    if ($status === 'done') {
                                        $completed_points += $story['story_points'];
                                    }
                                }
                            }
                        }
                        ?>
                        <h4 class="text-info"><?php echo $completed_points; ?>/<?php echo $total_points; ?></h4>
                        <small class="text-muted">Story Points</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body text-center">
                        <h4 class="text-warning"><?php echo $total_points > 0 ? round(($completed_points / $total_points) * 100) : 0; ?>%</h4>
                        <small class="text-muted">Progreso</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Inicializar tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Inicializar Kanban board si existe la clase
    if (typeof KanbanBoard !== 'undefined') {
        window.kanbanBoard = new KanbanBoard('kanban-board');
    }
});
</script>

<style>
.kanban-board {
    display: flex;
    gap: 1rem;
    overflow-x: auto;
    padding: 1rem 0;
    min-height: 600px;
}

.kanban-column {
    min-width: 300px;
    background: #f8f9fa;
    border-radius: 0.5rem;
    padding: 1rem;
    min-height: 500px;
}

.kanban-column h5 {
    border-bottom: 3px solid;
    padding-bottom: 0.5rem;
    margin-bottom: 1rem;
    font-size: 1rem;
}

.kanban-column.backlog h5 { border-color: #6c757d; }
.kanban-column.todo h5 { border-color: #0dcaf0; }
.kanban-column.in_progress h5 { border-color: #ffc107; }
.kanban-column.review h5 { border-color: #0d6efd; }
.kanban-column.done h5 { border-color: #198754; }

.kanban-item {
    background: white;
    border-radius: 0.35rem;
    padding: 1rem;
    margin-bottom: 0.75rem;
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    cursor: move;
    border-left: 4px solid #0d6efd;
    transition: all 0.3s;
}

.kanban-item:hover {
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    transform: translateY(-2px);
}

.kanban-item.dragging {
    opacity: 0.5;
    transform: rotate(5deg);
}

.story-points {
    background: #0d6efd;
    color: white;
    border-radius: 50%;
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.8rem;
    font-weight: bold;
}

/* Responsive */
@media (max-width: 768px) {
    .kanban-board {
        flex-direction: column;
    }
    
    .kanban-column {
        min-width: auto;
    }
}
</style>