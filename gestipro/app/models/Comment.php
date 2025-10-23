<?php
class Comment {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getCommentById($id) {
        return $this->db->fetch("
            SELECT c.*, u.first_name, u.last_name, u.avatar
            FROM comments c
            JOIN users u ON c.user_id = u.id
            WHERE c.id = ?
        ", [$id]);
    }

    public function getCommentsByUserStory($userStoryId) {
        return $this->db->fetchAll("
            SELECT c.*, u.first_name, u.last_name, u.avatar, u.role
            FROM comments c
            JOIN users u ON c.user_id = u.id
            WHERE c.user_story_id = ?
            ORDER BY c.created_at ASC
        ", [$userStoryId]);
    }

    public function createComment($commentData) {
        return $this->db->query("
            INSERT INTO comments (user_story_id, user_id, comment_text, parent_id)
            VALUES (?, ?, ?, ?)
        ", [
            $commentData['user_story_id'],
            $commentData['user_id'],
            $commentData['comment_text'],
            $commentData['parent_id'] ?? null
        ]);
    }

    public function updateComment($id, $commentData) {
        return $this->db->query("
            UPDATE comments 
            SET comment_text = ?, is_edited = TRUE, updated_at = NOW()
            WHERE id = ? AND user_id = ?
        ", [
            $commentData['comment_text'],
            $id,
            $commentData['user_id']
        ]);
    }

    public function deleteComment($id, $userId) {
        // Check if user owns the comment or has admin rights
        $comment = $this->getCommentById($id);
        
        if ($comment['user_id'] == $userId || $_SESSION['user_role'] === 'admin') {
            return $this->db->query("DELETE FROM comments WHERE id = ?", [$id]);
        }
        
        return false;
    }

    public function getCommentThread($parentId) {
        return $this->db->fetchAll("
            SELECT c.*, u.first_name, u.last_name, u.avatar, u.role
            FROM comments c
            JOIN users u ON c.user_id = u.id
            WHERE c.parent_id = ?
            ORDER BY c.created_at ASC
        ", [$parentId]);
    }

    public function getRecentComments($limit = 10, $projectId = null) {
        $where = "1=1";
        $params = [];

        if ($projectId) {
            $where = "us.project_id = ?";
            $params[] = $projectId;
        }

        $params[] = $limit;

        return $this->db->fetchAll("
            SELECT c.*, u.first_name, u.last_name, us.title as user_story_title, p.name as project_name
            FROM comments c
            JOIN users u ON c.user_id = u.id
            JOIN user_stories us ON c.user_story_id = us.id
            JOIN projects p ON us.project_id = p.id
            WHERE $where
            ORDER BY c.created_at DESC
            LIMIT ?
        ", $params);
    }

    public function processMentions($commentText) {
        // Extract mentions from comment text (@username)
        preg_match_all('/@([a-zA-Z0-9_]+)/', $commentText, $matches);
        
        $mentionedUsernames = $matches[1] ?? [];
        $mentionedUsers = [];

        if (!empty($mentionedUsernames)) {
            $placeholders = str_repeat('?,', count($mentionedUsernames) - 1) . '?';
            $mentionedUsers = $this->db->fetchAll("
                SELECT id, username, email 
                FROM users 
                WHERE username IN ($placeholders) AND is_active = TRUE
            ", $mentionedUsernames);
        }

        return $mentionedUsers;
    }
}
?>