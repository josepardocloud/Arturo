<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Tablero Kanban - Backlog</h5>
            </div>
            <div class="card-body">
                <?php if (empty($user_stories)): ?>
                    <div class="text-center py-4">
                        <i class="fas fa-columns fa-3x text-muted mb-3"></i>
                        <h5>No hay user stories en el backlog</h5>
                        <p class="text-muted">Comienza creando tu primera user story</p>
                        <a href="/gestipro/backlog/create?project=<?php echo $project_id; ?>" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Crear User Story
                        </a>
                    </div>
                <?php else: ?>
                    <div id="kanban-board" class="kanban-board">
                        <div class="kanban-column backlog" data-status="backlog">
                            <h5 class="text-secondary">
                                <i class="fas fa-inbox"></i> Backlog
                                <span class="badge bg-secondary"><?php echo count(array_filter($user_stories, fn($us) => $us['status'] === 'backlog')); ?></span>
                            </h5>
                            <?php foreach ($user_stories as $story): ?>
                                <?php if ($story['status'] === 'backlog'): ?>
                                    <div class="kanban-item" data-id="<?php echo $story['id']; ?>">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <h6 class="mb-0"><?php echo htmlspecialchars($story['title']); ?></h6>
                                            <span class="story-points"><?php echo $story['story_points'] ?? '?'; ?></span>
                                        </div>
                                        <p class="small text-muted mb-2"><?php echo htmlspecialchars(substr($story['description'], 0, 100)); ?>...</p>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <small class="text-muted">#<?php echo $story['id']; ?></small>
                                            <div>
                                                <?php if ($story['assigned_to']): ?>
                                                    <span class="badge bg-info"><?php echo $story['first_name'][0] . $story['last_name'][0]; ?></span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>

                        <div class="kanban-column todo" data-status="todo">
                            <h5 class="text-info">
                                <i class="fas fa-clipboard-list"></i> To Do
                                <span class="badge bg-info"><?php echo count(array_filter($user_stories, fn($us) => $us['status'] === 'todo')); ?></span>
                            </h5>
                            <?php foreach ($user_stories as $story): ?>
                                <?php if ($story['status'] === 'todo'): ?>
                                    <div class="kanban-item" data-id="<?php echo $story['id']; ?>">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <h6 class="mb-0"><?php echo htmlspecialchars($story['title']); ?></h6>
                                            <span class="story-points"><?php echo $story['story_points'] ?? '?'; ?></span>
                                        </div>
                                        <p class="small text-muted mb-2"><?php echo htmlspecialchars(substr($story['description'], 0, 100)); ?>...</p>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <small class="text-muted">#<?php echo $story['id']; ?></small>
                                            <div>
                                                <?php if ($story['assigned_to']): ?>
                                                    <span class="badge bg-info"><?php echo $story['first_name'][0] . $story['last_name'][0]; ?></span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>

                        <div class="kanban-column in_progress" data-status="in_progress">
                            <h5 class="text-warning">
                                <i class="fas fa-spinner"></i> In Progress
                                <span class="badge bg-warning"><?php echo count(array_filter($user_stories, fn($us) => $us['status'] === 'in_progress')); ?></span>
                            </h5>
                            <?php foreach ($user_stories as $story): ?>
                                <?php if ($story['status'] === 'in_progress'): ?>
                                    <div class="kanban-item" data-id="<?php echo $story['id']; ?>">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <h6 class="mb-0"><?php echo htmlspecialchars($story['title']); ?></h6>
                                            <span class="story-points"><?php echo $story['story_points'] ?? '?'; ?></span>
                                        </div>
                                        <p class="small text-muted mb-2"><?php echo htmlspecialchars(substr($story['description'], 0, 100)); ?>...</p>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <small class="text-muted">#<?php echo $story['id']; ?></small>
                                            <div>
                                                <?php if ($story['assigned_to']): ?>
                                                    <span class="badge bg-info"><?php echo $story['first_name'][0] . $story['last_name'][0]; ?></span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>

                        <div class="kanban-column review" data-status="review">
                            <h5 class="text-primary">
                                <i class="fas fa-search"></i> Review
                                <span class="badge bg-primary"><?php echo count(array_filter($user_stories, fn($us) => $us['status'] === 'review')); ?></span>
                            </h5>
                            <?php foreach ($user_stories as $story): ?>
                                <?php if ($story['status'] === 'review'): ?>
                                    <div class="kanban-item" data-id="<?php echo $story['id']; ?>">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <h6 class="mb-0"><?php echo htmlspecialchars($story['title']); ?></h6>
                                            <span class="story-points"><?php echo $story['story_points'] ?? '?'; ?></span>
                                        </div>
                                        <p class="small text-muted mb-2"><?php echo htmlspecialchars(substr($story['description'], 0, 100)); ?>...</p>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <small class="text-muted">#<?php echo $story['id']; ?></small>
                                            <div>
                                                <?php if ($story['assigned_to']): ?>
                                                    <span class="badge bg-info"><?php echo $story['first_name'][0] . $story['last_name'][0]; ?></span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>

                        <div class="kanban-column done" data-status="done">
                            <h5 class="text-success">
                                <i class="fas fa-check"></i> Done
                                <span class="badge bg-success"><?php echo count(array_filter($user_stories, fn($us) => $us['status'] === 'done')); ?></span>
                            </h5>
                            <?php foreach ($user_stories as $story): ?>
                                <?php if ($story['status'] === 'done'): ?>
                                    <div class="kanban-item" data-id="<?php echo $story['id']; ?>">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <h6 class="mb-0"><?php echo htmlspecialchars($story['title']); ?></h6>
                                            <span class="story-points"><?php echo $story['story_points'] ?? '?'; ?></span>
                                        </div>
                                        <p class="small text-muted mb-2"><?php echo htmlspecialchars(substr($story['description'], 0, 100)); ?>...</p>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <small class="text-muted">#<?php echo $story['id']; ?></small>
                                            <div>
                                                <?php if ($story['assigned_to']): ?>
                                                    <span class="badge bg-info"><?php echo $story['first_name'][0] . $story['last_name'][0]; ?></span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Inicializar Kanban board
    if (typeof KanbanBoard !== 'undefined') {
        window.kanbanBoard = new KanbanBoard('kanban-board');
    }
});
</script>