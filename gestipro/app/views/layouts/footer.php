            </main>
        </div>
    </div>

    <!-- Modal genérico -->
    <div class="modal fade" id="genericModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="genericModalTitle">Modal title</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="genericModalBody">
                    ...
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" id="genericModalConfirm">Confirmar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
    <script src="/gestipro/public/assets/js/main.js"></script>
    <script src="/gestipro/public/assets/js/dashboard.js"></script>
    
    <?php if (strpos($_SERVER['REQUEST_URI'], 'kanban') !== false): ?>
    <script src="/gestipro/public/assets/js/kanban.js"></script>
    <?php endif; ?>
    
    <?php if (strpos($_SERVER['REQUEST_URI'], 'dashboard') !== false): ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="/gestipro/public/assets/js/charts.js"></script>
    <?php endif; ?>

    <script>
    // Inicializar tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });

    // Auto-ocultar alerts después de 5 segundos
    setTimeout(function() {
        var alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
        alerts.forEach(function(alert) {
            var bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);

    // Manejar modales genéricos
    function showGenericModal(title, body, confirmCallback = null) {
        document.getElementById('genericModalTitle').textContent = title;
        document.getElementById('genericModalBody').innerHTML = body;
        
        var confirmBtn = document.getElementById('genericModalConfirm');
        if (confirmCallback) {
            confirmBtn.onclick = confirmCallback;
            confirmBtn.style.display = 'inline-block';
        } else {
            confirmBtn.style.display = 'none';
        }
        
        var modal = new bootstrap.Modal(document.getElementById('genericModal'));
        modal.show();
    }
    </script>
</body>
</html>