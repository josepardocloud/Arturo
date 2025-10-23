<nav id="sidebar" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
    <div class="position-sticky pt-3">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link active" href="/gestipro/dashboard">
                    <i class="fas fa-tachometer-alt"></i>
                    Dashboard Ejecutivo
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/gestipro/projects">
                    <i class="fas fa-folder"></i>
                    Proyectos
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/gestipro/sprints">
                    <i class="fas fa-running"></i>
                    Sprints
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/gestipro/backlog">
                    <i class="fas fa-list"></i>
                    Backlog
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/gestipro/risks">
                    <i class="fas fa-exclamation-triangle"></i>
                    Riesgos
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/gestipro/stakeholders">
                    <i class="fas fa-users"></i>
                    Stakeholders
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/gestipro/documents">
                    <i class="fas fa-file"></i>
                    Documentos
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/gestipro/impediments">
                    <i class="fas fa-ban"></i>
                    Impedimentos
                </a>
            </li>
        </ul>

        <?php if ($auth->hasRole('admin') || $auth->hasRole('project_manager')): ?>
        <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
            <span>Administración</span>
        </h6>
        <ul class="nav flex-column mb-2">
            <li class="nav-item">
                <a class="nav-link" href="#">
                    <i class="fas fa-user-cog"></i>
                    Usuarios
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#">
                    <i class="fas fa-chart-bar"></i>
                    Reportes
                </a>
            </li>
        </ul>
        <?php endif; ?>
    </div>
</nav>