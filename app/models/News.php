<?php
/**
 * ============================================
 * Modèle News
 * ============================================
 * 
 * Gestion des actualités
 */

// Importer la classe Database
require_once __DIR__ . '/Database.php';

class News extends Database {
    
    /**
     * Obtenir toutes les actualités publiées
     */
    public function getPublished($limit = 10, $offset = 0) {
        $sql = "SELECT n.*, u.firstname, u.lastname 
                FROM news n 
                LEFT JOIN users u ON n.author_id = u.id 
                WHERE n.status = ? 
                ORDER BY n.published_at DESC 
                LIMIT ? OFFSET ?";
        
        return $this->fetchAll($sql, ['published', $limit, $offset]);
    }
    
    /**
     * Obtenir une actualité par ID
     */
    public function findById($id) {
        $sql = "SELECT n.*, u.firstname, u.lastname, u.email 
                FROM news n 
                LEFT JOIN users u ON n.author_id = u.id 
                WHERE n.id = ?";
        
        return $this->fetchOne($sql, [$id]);
    }
    
    /**
     * Obtenir toutes les actualités (admin)
     */
    public function getAll($limit = 20, $offset = 0) {
        $sql = "SELECT n.*, u.firstname, u.lastname 
                FROM news n 
                LEFT JOIN users u ON n.author_id = u.id 
                ORDER BY n.published_at DESC 
                LIMIT ? OFFSET ?";
        
        return $this->fetchAll($sql, [$limit, $offset]);
    }
    
    /**
     * Créer une actualité
     */
    public function create($data) {
        $sql = "INSERT INTO news 
                (title, content, author_id, thumbnail, status, published_at, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, NOW())";
        
        $publishedAt = ($data['status'] == 'published') ? date('Y-m-d H:i:s') : null;
        
        return $this->insert($sql, [
            $data['title'],
            $data['content'],
            $data['author_id'],
            $data['thumbnail'] ?? null,
            $data['status'] ?? 'draft',
            $publishedAt
        ]);
    }
    
    /**
     * Mettre à jour une actualité
     */
    public function update($id, $data) {
        $updates = [];
        $params = [];
        
        $allowedFields = ['title', 'content', 'thumbnail', 'status'];
        
        foreach ($data as $key => $value) {
            if (in_array($key, $allowedFields)) {
                $updates[] = "$key = ?";
                $params[] = $value;
            }
        }
        
        // Si changement de statut à published
        if (!empty($data['status']) && $data['status'] == 'published') {
            $updates[] = "published_at = ?";
            $params[] = date('Y-m-d H:i:s');
        }
        
        if (empty($updates)) {
            return 0;
        }
        
        $updates[] = "updated_at = NOW()";
        $params[] = $id;
        
        $sql = "UPDATE news SET " . implode(', ', $updates) . " WHERE id = ?";
        
        return $this->modify($sql, $params);
    }
    
    /**
     * Supprimer une actualité
     */
    public function delete($id) {
        $sql = "DELETE FROM news WHERE id = ?";
        return $this->modify($sql, [$id]) > 0;
    }
    
    /**
     * Compter les actualités publiées
     */
    public function countPublished() {
        $sql = "SELECT COUNT(*) as total FROM news WHERE status = ?";
        return $this->count($sql, ['published']);
    }
    
    /**
     * Compter les brouillons
     */
    public function countDrafts() {
        $sql = "SELECT COUNT(*) as total FROM news WHERE status = ?";
        return $this->count($sql, ['draft']);
    }
    
    /**
     * Obtenir les actualités récentes (pour homepage)
     */
    public function getRecent($limit = 5) {
        $sql = "SELECT n.*, u.firstname, u.lastname 
                FROM news n 
                LEFT JOIN users u ON n.author_id = u.id 
                WHERE n.status = ? 
                ORDER BY n.published_at DESC 
                LIMIT ?";
        
        return $this->fetchAll($sql, ['published', $limit]);
    }
}
