USE gestipro;

-- Insertar usuario administrador
INSERT INTO users (username, email, password, first_name, last_name, role, is_active) VALUES
('admin', 'admin@gestipro.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin', 'Sistema', 'admin', TRUE);

-- Insertar otros usuarios de ejemplo
INSERT INTO users (username, email, password, first_name, last_name, role, is_active) VALUES
('pm1', 'pm1@company.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Juan', 'Pérez', 'project_manager', TRUE),
('po1', 'po1@company.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'María', 'Gómez', 'product_owner', TRUE),
('sm1', 'sm1@company.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Carlos', 'López', 'scrum_master', TRUE),
('dev1', 'dev1@company.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Ana', 'Rodríguez', 'developer', TRUE),
('dev2', 'dev2@company.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Pedro', 'Martínez', 'developer', TRUE),
('tester1', 'tester1@company.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Laura', 'Hernández', 'tester', TRUE);

-- Insertar proyectos de ejemplo
INSERT INTO projects (name, description, product_owner_id, scrum_master_id, methodology, status, start_date, end_date, created_by) VALUES
('Sistema de Gestión de Inventarios', 'Desarrollo de sistema para control de inventarios con reportes en tiempo real', 3, 4, 'scrum', 'active', '2024-01-15', '2024-06-15', 2),
('Portal de Clientes Web', 'Portal web para gestión de clientes y servicios en línea', 3, 4, 'kanban', 'active', '2024-02-01', '2024-05-30', 2),
('App Móvil de Ventas', 'Aplicación móvil para fuerza de ventas con sincronización offline', 3, 4, 'scrum', 'planning', '2024-03-01', '2024-08-31', 2);

-- Insertar equipos de proyecto
INSERT INTO project_teams (project_id, user_id, role) VALUES
(1, 5, 'developer'),
(1, 6, 'developer'),
(1, 7, 'tester'),
(2, 5, 'developer'),
(2, 7, 'tester');

-- Insertar épicas
INSERT INTO epics (project_id, name, description, priority, created_by) VALUES
(1, 'Gestión de Productos', 'Funcionalidades relacionadas con el manejo de productos en inventario', 'high', 3),
(1, 'Reportes y Analytics', 'Sistema de reportes y análisis de datos del inventario', 'medium', 3);

-- Insertar user stories
INSERT INTO user_stories (epic_id, project_id, title, description, acceptance_criteria, story_points, priority, status, assigned_to, created_by) VALUES
(1, 1, 'Como usuario, quiero agregar nuevos productos al inventario', 'Para mantener actualizado el stock disponible', 'Debe validar campos obligatorios, generar SKU automático, permitir carga de imagen', 5, 'high', 'todo', 5, 3),
(1, 1, 'Como usuario, quiero buscar productos por diferentes criterios', 'Para encontrar rápidamente productos específicos', 'Búsqueda por nombre, categoría, SKU, filtros avanzados', 3, 'medium', 'in_progress', 6, 3),
(2, 1, 'Como gerente, quiero ver reportes de inventario en tiempo real', 'Para tomar decisiones basadas en datos actualizados', 'Gráficos de stock, movimientos, alertas de stock bajo', 8, 'high', 'backlog', NULL, 3);

-- Insertar sprints
INSERT INTO sprints (project_id, name, goal, start_date, end_date, status, created_by) VALUES
(1, 'Sprint 1 - MVP Inventario', 'Implementar funcionalidades básicas de gestión de productos', '2024-01-15', '2024-01-29', 'completed', 4),
(1, 'Sprint 2 - Búsqueda y Filtros', 'Mejorar experiencia de búsqueda y filtrado de productos', '2024-01-30', '2024-02-12', 'active', 4);

-- Insertar riesgos
INSERT INTO risks (project_id, title, description, category, probability, impact, strategy, assigned_to, status, created_by) VALUES
(1, 'Cambios en requisitos del cliente', 'El cliente puede solicitar cambios significativos durante el desarrollo', 'scope', 4, 3, 'mitigate', 4, 'open', 2),
(1, 'Problemas de rendimiento en base de datos', 'Posibles cuellos de botella con grandes volúmenes de datos', 'technical', 3, 4, 'mitigate', 5, 'open', 2);

-- Insertar stakeholders
INSERT INTO stakeholders (project_id, name, email, phone, role, power_level, interest_level, communication_frequency, notes, created_by) VALUES
(1, 'Roberto Silva', 'roberto.silva@client.com', '+1234567890', 'sponsor', 5, 4, 'weekly', 'CEO de la empresa cliente', 2),
(1, 'Elena Morales', 'elena.morales@client.com', '+1234567891', 'end_user', 3, 5, 'weekly', 'Gerente de operaciones - usuario principal', 2);