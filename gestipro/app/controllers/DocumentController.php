<?php
class DocumentController {
    private $auth;
    private $db;

    public function __construct() {
        $this->auth = new Auth();
        $this->db = new Database();
        $this->auth->requireAuth();
    }

    public function index() {
        $project_id = $_GET['project'] ?? null;

        // Obtener proyectos disponibles
        $projects = $this->db->fetchAll("
            SELECT p.* 
            FROM projects p
            LEFT JOIN project_teams pt ON p.id = pt.project_id
            WHERE (p.product_owner_id = ? OR p.scrum_master_id = ? OR pt.user_id = ? OR ? IN ('admin', 'project_manager'))
            GROUP BY p.id
            ORDER BY p.name
        ", [$_SESSION['user_id'], $_SESSION['user_id'], $_SESSION['user_id'], $_SESSION['user_role']]);

        // Obtener documentos
        $where_conditions = ["d.is_deleted = FALSE"];
        $params = [];

        if ($project_id) {
            $where_conditions[] = "d.project_id = ?";
            $params[] = $project_id;
        }

        $where_sql = "WHERE " . implode(" AND ", $where_conditions);

        $documents = $this->db->fetchAll("
            SELECT d.*, p.name as project_name, s.name as sprint_name, 
                   us.title as user_story_title, u.first_name, u.last_name
            FROM documents d
            JOIN projects p ON d.project_id = p.id
            LEFT JOIN sprints s ON d.sprint_id = s.id
            LEFT JOIN user_stories us ON d.user_story_id = us.id
            LEFT JOIN users u ON d.uploaded_by = u.id
            $where_sql
            ORDER BY d.created_at DESC
        ", $params);

        $page_title = 'Gestión Documental';
        $page_actions = [
            ['url' => '/gestipro/documents/upload?project=' . $project_id, 'text' => 'Subir Documento', 'icon' => 'fas fa-upload', 'type' => 'success']
        ];
        
        include APP_PATH . '/views/layouts/header.php';
        include APP_PATH . '/views/documents/index.php';
        include APP_PATH . '/views/layouts/footer.php';
    }

    public function upload() {
        $this->auth->requireRole('admin|project_manager|scrum_master|product_owner');

        $project_id = $_GET['project'] ?? null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $documentData = [
                'project_id' => filter_var($_POST['project_id'], FILTER_VALIDATE_INT),
                'sprint_id' => !empty($_POST['sprint_id']) ? filter_var($_POST['sprint_id'], FILTER_VALIDATE_INT) : null,
                'user_story_id' => !empty($_POST['user_story_id']) ? filter_var($_POST['user_story_id'], FILTER_VALIDATE_INT) : null,
                'name' => filter_var($_POST['name'], FILTER_SANITIZE_STRING),
                'document_type' => filter_var($_POST['document_type'], FILTER_SANITIZE_STRING),
                'uploaded_by' => $_SESSION['user_id']
            ];

            // Procesar archivo
            if (isset($_FILES['document_file']) && $_FILES['document_file']['error'] === UPLOAD_ERR_OK) {
                $file = $_FILES['document_file'];
                
                // Validar archivo
                $validation = $this->validateFile($file);
                if (!$validation['success']) {
                    $error = $validation['message'];
                } else {
                    // Generar nombre único
                    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
                    $filename = uniqid() . '_' . Helper::slugify($documentData['name']) . '.' . $extension;
                    $upload_path = UPLOAD_PATH . 'documents/' . $filename;

                    if (move_uploaded_file($file['tmp_name'], $upload_path)) {
                        $documentData['file_path'] = $filename;
                        $documentData['file_type'] = $extension;
                        $documentData['file_size'] = $file['size'];

                        try {
                            $this->db->query("
                                INSERT INTO documents (project_id, sprint_id, user_story_id, name, file_path, file_type, file_size, document_type, uploaded_by) 
                                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
                            ", array_values($documentData));

                            $documentId = $this->db->lastInsertId();
                            header('Location: /gestipro/documents?created=' . $documentId . '&project=' . $documentData['project_id']);
                            exit;
                        } catch (Exception $e) {
                            // Eliminar archivo si hay error en la BD
                            unlink($upload_path);
                            $error = "Error al guardar el documento: " . $e->getMessage();
                        }
                    } else {
                        $error = "Error al subir el archivo";
                    }
                }
            } else {
                $error = "Por favor seleccione un archivo válido";
            }
        }

        // Obtener proyectos disponibles
        $projects = $this->db->fetchAll("
            SELECT p.* 
            FROM projects p
            LEFT JOIN project_teams pt ON p.id = pt.project_id
            WHERE p.status IN ('active', 'planning')
            AND (p.product_owner_id = ? OR p.scrum_master_id = ? OR pt.user_id = ? OR ? IN ('admin', 'project_manager'))
            GROUP BY p.id
            ORDER BY p.name
        ", [$_SESSION['user_id'], $_SESSION['user_id'], $_SESSION['user_id'], $_SESSION['user_role']]);

        // Obtener sprints del proyecto seleccionado
        $sprints = [];
        if ($project_id) {
            $sprints = $this->db->fetchAll("
                SELECT * FROM sprints 
                WHERE project_id = ? 
                ORDER BY start_date DESC
            ", [$project_id]);
        }

        // Obtener user stories del proyecto seleccionado
        $user_stories = [];
        if ($project_id) {
            $user_stories = $this->db->fetchAll("
                SELECT id, title FROM user_stories 
                WHERE project_id = ? 
                ORDER BY title
            ", [$project_id]);
        }

        $page_title = 'Subir Documento';
        include APP_PATH . '/views/layouts/header.php';
        include APP_PATH . '/views/documents/upload.php';
        include APP_PATH . '/views/layouts/footer.php';
    }

    private function validateFile($file) {
        $allowedTypes = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'jpg', 'jpeg', 'png', 'gif'];
        $maxSize = 10 * 1024 * 1024; // 10MB

        // Verificar errores
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['success' => false, 'message' => 'Error en la carga del archivo'];
        }

        // Verificar tamaño
        if ($file['size'] > $maxSize) {
            return ['success' => false, 'message' => 'El archivo excede el tamaño máximo de 10MB'];
        }

        // Verificar extensión
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($extension, $allowedTypes)) {
            return ['success' => false, 'message' => 'Tipo de archivo no permitido'];
        }

        return ['success' => true];
    }
}
?>