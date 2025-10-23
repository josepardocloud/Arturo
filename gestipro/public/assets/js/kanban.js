class KanbanBoard {
    constructor(containerId) {
        this.container = document.getElementById(containerId);
        this.columns = {};
        this.init();
    }

    init() {
        this.setupColumns();
        this.setupDragAndDrop();
        this.setupEventListeners();
    }

    setupColumns() {
        const columns = this.container.querySelectorAll('.kanban-column');
        columns.forEach(column => {
            const status = column.dataset.status;
            this.columns[status] = column;
        });
    }

    setupDragAndDrop() {
        this.container.addEventListener('dragstart', (e) => {
            if (e.target.classList.contains('kanban-item')) {
                e.target.classList.add('dragging');
                e.dataTransfer.setData('text/plain', e.target.dataset.id);
            }
        });

        this.container.addEventListener('dragend', (e) => {
            if (e.target.classList.contains('kanban-item')) {
                e.target.classList.remove('dragging');
            }
        });

        this.container.addEventListener('dragover', (e) => {
            e.preventDefault();
            const afterElement = this.getDragAfterElement(e.target.closest('.kanban-column'), e.clientY);
            const draggable = document.querySelector('.dragging');
            
            if (draggable && e.target.classList.contains('kanban-column')) {
                if (afterElement == null) {
                    e.target.appendChild(draggable);
                } else {
                    e.target.insertBefore(draggable, afterElement);
                }
            }
        });

        this.container.addEventListener('drop', (e) => {
            e.preventDefault();
            const id = e.dataTransfer.getData('text/plain');
            const item = document.querySelector(`[data-id="${id}"]`);
            const column = e.target.closest('.kanban-column');
            
            if (item && column) {
                const newStatus = column.dataset.status;
                this.updateItemStatus(id, newStatus);
            }
        });
    }

    getDragAfterElement(column, y) {
        const draggableElements = [...column.querySelectorAll('.kanban-item:not(.dragging)')];

        return draggableElements.reduce((closest, child) => {
            const box = child.getBoundingClientRect();
            const offset = y - box.top - box.height / 2;
            
            if (offset < 0 && offset > closest.offset) {
                return { offset: offset, element: child };
            } else {
                return closest;
            }
        }, { offset: Number.NEGATIVE_INFINITY }).element;
    }

    async updateItemStatus(itemId, newStatus) {
        try {
            const response = await fetch('/gestipro/api/user-stories/update-status', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    id: itemId,
                    status: newStatus
                })
            });

            const result = await response.json();

            if (!result.success) {
                throw new Error(result.message);
            }

            window.gestipro.showNotification('Estado actualizado correctamente', 'success');
        } catch (error) {
            window.gestipro.showNotification('Error al actualizar estado: ' + error.message, 'error');
            // Revertir visualmente el cambio
            this.revertItemPosition(itemId);
        }
    }

    revertItemPosition(itemId) {
        // Implementar lógica para revertir la posición del item
        console.log('Revertir posición del item:', itemId);
    }

    setupEventListeners() {
        // Agregar event listeners para acciones específicas del kanban
        this.container.addEventListener('click', (e) => {
            if (e.target.matches('.kanban-item .btn-edit')) {
                this.editItem(e.target.closest('.kanban-item').dataset.id);
            }
            
            if (e.target.matches('.kanban-item .btn-delete')) {
                this.deleteItem(e.target.closest('.kanban-item').dataset.id);
            }
        });
    }

    editItem(itemId) {
        // Implementar edición de item
        console.log('Editar item:', itemId);
    }

    deleteItem(itemId) {
        if (confirm('¿Está seguro de eliminar este item?')) {
            // Implementar eliminación de item
            console.log('Eliminar item:', itemId);
        }
    }

    addItem(columnStatus, itemData) {
        const column = this.columns[columnStatus];
        if (column) {
            const itemElement = this.createItemElement(itemData);
            column.appendChild(itemElement);
        }
    }

    createItemElement(itemData) {
        const div = document.createElement('div');
        div.className = 'kanban-item';
        div.dataset.id = itemData.id;
        div.draggable = true;
        
        div.innerHTML = `
            <div class="d-flex justify-content-between align-items-start mb-2">
                <h6 class="mb-0">${this.escapeHtml(itemData.title)}</h6>
                <span class="story-points">${itemData.story_points}</span>
            </div>
            <p class="small text-muted mb-2">${this.escapeHtml(itemData.description.substring(0, 100))}...</p>
            <div class="d-flex justify-content-between align-items-center">
                <small class="text-muted">#${itemData.id}</small>
                <div>
                    <button class="btn btn-sm btn-outline-primary btn-edit" data-bs-toggle="tooltip" title="Editar">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-danger btn-delete" data-bs-toggle="tooltip" title="Eliminar">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        `;
        
        return div;
    }

    escapeHtml(unsafe) {
        return unsafe
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }
}

// Inicializar kanban boards
document.addEventListener('DOMContentLoaded', () => {
    const kanbanContainer = document.getElementById('kanban-board');
    if (kanbanContainer) {
        window.kanbanBoard = new KanbanBoard('kanban-board');
    }
});