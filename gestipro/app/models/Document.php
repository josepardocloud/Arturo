<?php
class Document {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getDocumentById($id) {
        return $this->db->fetch("
            SELECT d.*, p.name as project_name, s.name as sprint_name, 
                   us.title as user_story_title, u.first_name, u.last_name
            FROM documents d
            JOIN projects p ON d.project_id = p.id
            LEFT JOIN sprints s ON d.sprint_id = s.id
            LEFT JOIN user_stories us ON d.user_story_id = us.id
            LEFT JOIN users u ON d.uploaded_by = u.id
            WHERE d.id = ? AND d.is_deleted = FALSE
        ", [$id]);
    }

    public function getDocumentsByProject($projectId, $documentType = null) {
        $where = "d.project_id = ? AND d.is_deleted = FALSE";
        $params = [$projectId];

        if ($documentType) {
            $where .= " AND d.document_type = ?";
            $params[] = $documentType;
        }

        return $this->db->fetchAll("
            SELECT d.*, s.name as sprint_name, us.title as user_story_title, u.first_name, u.last_name
            FROM documents d
            LEFT JOIN sprints s ON d.sprint_id = s.id
            LEFT JOIN user_stories us ON d.user_story_id = us.id
            LEFT JOIN users u ON d.uploaded_by = u.id
            WHERE $where
            ORDER BY d.created_at DESC
        ", $params);
    }

    public function createDocument($documentData) {
        return $this->db->query("
            INSERT INTO documents (project_id, sprint_id, user_story_id, name, file_path, file_type, file_size, document_type, uploaded_by)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ", [
            $documentData['project_id'],
            $documentData['sprint_id'],
            $documentData['user_story_id'],
            $documentData['name'],
            $documentData['file_path'],
            $documentData['file_type'],
            $documentData['file_size'],
            $documentData['document_type'],
            $documentData['uploaded_by']
        ]);
    }

    public function updateDocument($id, $documentData) {
        return $this->db->query("
            UPDATE documents 
            SET name = ?, document_type = ?, sprint_id = ?, user_story_id = ?
            WHERE id = ?
        ", [
            $documentData['name'],
            $documentData['document_type'],
            $documentData['sprint_id'],
            $documentData['user_story_id'],
            $id
        ]);
    }

    public function softDeleteDocument($id) {
        return $this->db->query("
            UPDATE documents 
            SET is_deleted = TRUE 
            WHERE id = ?
        ", [$id]);
    }

    public function restoreDocument($id) {
        return $this->db->query("
            UPDATE documents 
            SET is_deleted = FALSE 
            WHERE id = ?
        ", [$id]);
    }

    public function permanentlyDeleteDocument($id) {
        // First get file path to delete physical file
        $document = $this->getDocumentById($id);
        if ($document && file_exists(UPLOAD_PATH . 'documents/' . $document['file_path'])) {
            unlink(UPLOAD_PATH . 'documents/' . $document['file_path']);
        }

        return $this->db->query("DELETE FROM documents WHERE id = ?", [$id]);
    }

    public function getDocumentStats($projectId = null) {
        $where = "d.is_deleted = FALSE";
        $params = [];

        if ($projectId) {
            $where .= " AND d.project_id = ?";
            $params[] = $projectId;
        }

        return $this->db->fetch("
            SELECT 
                COUNT(*) as total_documents,
                COUNT(CASE WHEN document_type = 'minute' THEN 1 END) as minutes,
                COUNT(CASE WHEN document_type = 'specification' THEN 1 END) as specifications,
                COUNT(CASE WHEN document_type = 'manual' THEN 1 END) as manuals,
                COUNT(CASE WHEN document_type = 'report' THEN 1 END) as reports,
                COUNT(CASE WHEN document_type = 'other' THEN 1 END) as others,
                COALESCE(SUM(file_size), 0) as total_size,
                COUNT(DISTINCT uploaded_by) as unique_uploaders
            FROM documents d
            WHERE $where
        ", $params);
    }

    public function searchDocuments($searchTerm, $projectId = null) {
        $where = "(d.name LIKE ? OR d.file_path LIKE ?) AND d.is_deleted = FALSE";
        $params = ["%$searchTerm%", "%$searchTerm%"];

        if ($projectId) {
            $where .= " AND d.project_id = ?";
            $params[] = $projectId;
        }

        return $this->db->fetchAll("
            SELECT d.*, p.name as project_name
            FROM documents d
            JOIN projects p ON d.project_id = p.id
            WHERE $where
            ORDER BY d.created_at DESC
            LIMIT 10
        ", $params);
    }

    public function getRecentDocuments($limit = 10, $projectId = null) {
        $where = "d.is_deleted = FALSE";
        $params = [];

        if ($projectId) {
            $where .= " AND d.project_id = ?";
            $params[] = $projectId;
        }

        $params[] = $limit;

        return $this->db->fetchAll("
            SELECT d.*, p.name as project_name, u.first_name, u.last_name
            FROM documents d
            JOIN projects p ON d.project_id = p.id
            LEFT JOIN users u ON d.uploaded_by = u.id
            WHERE $where
            ORDER BY d.created_at DESC
            LIMIT ?
        ", $params);
    }
}
?>