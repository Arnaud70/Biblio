<?php
/**
 * ============================================
 * Modèle Category
 * ============================================
 * 
 * Gestion des catégories de livres
 */

// Importer la classe Database
require_once __DIR__ . '/Database.php';

class Category extends Database {
    
    /**
     * Obtenir toutes les catégories
     */
    public function getAll() {
        $sql = "SELECT * FROM categories ORDER BY name ASC";
        return $this->fetchAll($sql);
    }
    
    /**
     * Obtenir une catégorie par ID
     */
    public function findById($id) {
        $sql = "SELECT * FROM categories WHERE id = ?";
        return $this->fetchOne($sql, [$id]);
    }
    
    /**
     * Créer une catégorie
     */
    public function create($data) {
        $sql = "INSERT INTO categories (name, description, created_at) VALUES (?, ?, NOW())";
        return $this->insert($sql, [$data['name'], $data['description'] ?? null]);
    }
    
    /**
     * Mettre à jour une catégorie
     */
    public function update($id, $data) {
        $sql = "UPDATE categories SET name = ?, description = ?, updated_at = NOW() WHERE id = ?";
        return $this->modify($sql, [$data['name'], $data['description'] ?? null, $id]);
    }
    
    /**
     * Supprimer une catégorie
     */
    public function delete($id) {
        $sql = "DELETE FROM categories WHERE id = ?";
        return $this->modify($sql, [$id]) > 0;
    }
    
    /**
     * Compter les livres dans une catégorie
     */
    public function countBooks($categoryId) {
        $sql = "SELECT COUNT(*) as total FROM books WHERE category_id = ? AND status != ?";
        return $this->count($sql, [$categoryId, BOOK_STATUS_ARCHIVED]);
    }
}
