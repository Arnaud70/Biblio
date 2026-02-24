<?php
/**
 * ============================================
 * Modèle Book
 * ============================================
 * 
 * Gestion complète des livres
 * CRUD, recherche, filtrage
 */

// Importer la classe Database
require_once __DIR__ . '/Database.php';

class Book extends Database {
    
    /**
     * Obtenir tous les livres (paginé)
     */
    public function getAll($limit = 20, $offset = 0) {
        $sql = "SELECT b.*, c.name as category_name 
                FROM books b 
                LEFT JOIN categories c ON b.category_id = c.id 
                WHERE b.status != ? 
                ORDER BY b.created_at DESC 
                LIMIT ? OFFSET ?";
        
        return $this->fetchAll($sql, [BOOK_STATUS_ARCHIVED, $limit, $offset]);
    }
    
    /**
     * Obtenir un livre par ID
     */
    public function findById($id) {
        $sql = "SELECT b.*, c.name as category_name 
                FROM books b 
                LEFT JOIN categories c ON b.category_id = c.id 
                WHERE b.id = ?";
        
        return $this->fetchOne($sql, [$id]);
    }
    
    /**
     * Créer un nouveau livre
     */
    public function create($data) {
        $sql = "INSERT INTO books 
                (title, author, isbn, description, category_id, publisher, publication_year, pages, quantity, available_quantity, cover_image, document, status, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";
        
        return $this->insert($sql, [
            $data['title'],
            $data['author'],
            $data['isbn'] ?? null,
            $data['description'] ?? null,
            $data['category_id'],
            $data['publisher'] ?? null,
            $data['publication_year'] ?? null,
            $data['pages'] ?? null,
            $data['quantity'] ?? 1,
            $data['quantity'] ?? 1,
            $data['cover_image'] ?? null,
            $data['document'] ?? null,
            BOOK_STATUS_AVAILABLE
        ]);
    }
    
    /**
     * Mettre à jour un livre
     */
    public function update($id, $data) {
        $updates = [];
        $params = [];
        
        $allowedFields = ['title', 'author', 'isbn', 'description', 'category_id', 'publisher', 
                         'publication_year', 'pages', 'quantity', 'available_quantity', 'cover_image', 'document', 'status'];
        
        foreach ($data as $key => $value) {
            if (in_array($key, $allowedFields)) {
                $updates[] = "$key = ?";
                $params[] = $value;
            }
        }
        
        if (empty($updates)) {
            return 0;
        }
        
        $params[] = $id;
        $sql = "UPDATE books SET " . implode(', ', $updates) . ", updated_at = NOW() WHERE id = ?";
        
        return $this->modify($sql, $params);
    }
    
    /**
     * Supprimer un livre (soft delete)
     */
    public function delete($id) {
        $sql = "UPDATE books SET status = ?, updated_at = NOW() WHERE id = ?";
        return $this->modify($sql, [BOOK_STATUS_ARCHIVED, $id]) > 0;
    }
    
    /**
     * Recherche multicritère
     */
    public function search($criteria) {
        $conditions = [];
        $params = [];
        
        $sql = "SELECT b.*, c.name as category_name 
                FROM books b 
                LEFT JOIN categories c ON b.category_id = c.id 
                WHERE b.status != ? ";
        
        $params[] = BOOK_STATUS_ARCHIVED;
        
        // Titre
        if (!empty($criteria['title'])) {
            $conditions[] = "b.title LIKE ?";
            $params[] = '%' . $criteria['title'] . '%';
        }
        
        // Auteur
        if (!empty($criteria['author'])) {
            $conditions[] = "b.author LIKE ?";
            $params[] = '%' . $criteria['author'] . '%';
        }
        
        // Catégorie
        if (!empty($criteria['category_id'])) {
            $conditions[] = "b.category_id = ?";
            $params[] = $criteria['category_id'];
        }
        
        // ISBN
        if (!empty($criteria['isbn'])) {
            $conditions[] = "b.isbn = ?";
            $params[] = $criteria['isbn'];
        }
        
        // Disponibilité
        if (isset($criteria['available']) && $criteria['available'] == 1) {
            $conditions[] = "b.available_quantity > 0";
        }
        
        if (!empty($conditions)) {
            $sql .= " AND (" . implode(' OR ', $conditions) . ")";
        }
        
        $sql .= " ORDER BY b.title ASC";
        
        return $this->fetchAll($sql, $params);
    }
    
    /**
     * Obtenir les livres d'une catégorie
     */
    public function getByCategory($categoryId, $limit = 20) {
        $sql = "SELECT b.*, c.name as category_name 
                FROM books b 
                LEFT JOIN categories c ON b.category_id = c.id 
                WHERE b.category_id = ? AND b.status != ? 
                ORDER BY b.title ASC 
                LIMIT ?";
        
        return $this->fetchAll($sql, [$categoryId, BOOK_STATUS_ARCHIVED, $limit]);
    }
    
    /**
     * Compter les livres
     */
    public function countAll() {
        $sql = "SELECT COUNT(*) as total FROM books WHERE status != ?";
        return $this->count($sql, [BOOK_STATUS_ARCHIVED]);
    }
    
    /**
     * Compter les livres disponibles
     */
    public function countAvailable() {
        $sql = "SELECT COUNT(*) as total FROM books WHERE available_quantity > 0 AND status != ?";
        return $this->count($sql, [BOOK_STATUS_ARCHIVED]);
    }
    
    /**
     * Obtenir les livres populaires (les plus réservés)
     */
    public function getPopular($limit = 10) {
        $sql = "SELECT b.*, c.name as category_name, COUNT(r.id) as reservation_count 
                FROM books b 
                LEFT JOIN categories c ON b.category_id = c.id 
                LEFT JOIN reservations r ON b.id = r.book_id 
                WHERE b.status != ? 
                GROUP BY b.id 
                ORDER BY reservation_count DESC, b.created_at DESC 
                LIMIT ?";
        
        return $this->fetchAll($sql, [BOOK_STATUS_ARCHIVED, $limit]);
    }
    
    /**
     * Mettre à jour la quantité disponible après réservation
     */
    public function decreaseAvailableQuantity($id, $amount = 1) {
        $sql = "UPDATE books SET available_quantity = available_quantity - ? WHERE id = ? AND available_quantity >= ?";
        return $this->modify($sql, [$amount, $id, $amount]) > 0;
    }
    
    /**
     * Augmenter la quantité disponible (retour)
     */
    public function increaseAvailableQuantity($id, $amount = 1) {
        $sql = "UPDATE books SET available_quantity = available_quantity + ? WHERE id = ?";
        return $this->modify($sql, [$amount, $id]) > 0;
    }
    
    /**
     * Vérifier si un ISBN existe déjà
     */
    public function isbnExists($isbn, $excludeId = null) {
        $sql = "SELECT id FROM books WHERE isbn = ?";
        $params = [$isbn];
        
        if ($excludeId) {
            $sql .= " AND id != ?";
            $params[] = $excludeId;
        }
        
        return $this->exists($sql, $params);
    }
}
