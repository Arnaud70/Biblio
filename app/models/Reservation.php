<?php
/**
 * ============================================
 * Modèle Reservation
 * ============================================
 * 
 * Gestion des réservations de livres
 */

// Importer la classe Database
require_once __DIR__ . '/Database.php';

class Reservation extends Database {
    
    /**
     * Obtenir toutes les réservations (admin)
     */
    public function getAll($limit = 20, $offset = 0) {
        $sql = "SELECT r.*, b.title as book_title, u.firstname, u.lastname, u.email 
                FROM reservations r 
                LEFT JOIN books b ON r.book_id = b.id 
                LEFT JOIN users u ON r.user_id = u.id 
                ORDER BY r.reservation_date DESC 
                LIMIT ? OFFSET ?";
        
        return $this->fetchAll($sql, [$limit, $offset]);
    }
    
    /**
     * Obtenir les réservations d'un utilisateur
     */
    public function getByUser($userId, $limit = 20) {
        $sql = "SELECT r.*, b.title as book_title, b.author, b.cover_image, c.name as category_name 
                FROM reservations r 
                LEFT JOIN books b ON r.book_id = b.id 
                LEFT JOIN categories c ON b.category_id = c.id 
                WHERE r.user_id = ? 
                ORDER BY r.reservation_date DESC 
                LIMIT ?";
        
        return $this->fetchAll($sql, [$userId, $limit]);
    }
    
    /**
     * Obtenir une réservation par ID
     */
    public function findById($id) {
        $sql = "SELECT r.*, b.title as book_title, b.author, u.firstname, u.lastname, u.email 
                FROM reservations r 
                LEFT JOIN books b ON r.book_id = b.id 
                LEFT JOIN users u ON r.user_id = u.id 
                WHERE r.id = ?";
        
        return $this->fetchOne($sql, [$id]);
    }
    
    /**
     * Créer une nouvelle réservation
     */
    public function create($data) {
        $sql = "INSERT INTO reservations 
                (user_id, book_id, start_date, end_date, status, notes, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, NOW())";
        
        return $this->insert($sql, [
            $data['user_id'],
            $data['book_id'],
            $data['start_date'],
            $data['end_date'],
            'pending',
            $data['notes'] ?? null
        ]);
    }
    
    /**
     * Mettre à jour le statut d'une réservation
     */
    public function updateStatus($id, $status) {
        $sql = "UPDATE reservations SET status = ?, updated_at = NOW() WHERE id = ?";
        return $this->modify($sql, [$status, $id]) > 0;
    }
    
    /**
     * Marquer une réservation comme retournée
     */
    public function markAsReturned($id) {
        $sql = "UPDATE reservations SET status = ?, return_date = NOW(), updated_at = NOW() WHERE id = ?";
        return $this->modify($sql, ['returned', $id]) > 0;
    }
    
    /**
     * Valider une réservation
     */
    public function confirm($id) {
        return $this->updateStatus($id, 'confirmed');
    }
    
    /**
     * Refuser une réservation
     */
    public function reject($id) {
        return $this->updateStatus($id, 'cancelled');
    }
    
    /**
     * Compter les réservations en attente
     */
    public function countPending() {
        $sql = "SELECT COUNT(*) as total FROM reservations WHERE status = ?";
        return $this->count($sql, ['pending']);
    }
    
    /**
     * Compter les réservations actives
     */
    public function countActive() {
        $sql = "SELECT COUNT(*) as total FROM reservations WHERE status IN (?, ?)";
        return $this->count($sql, ['confirmed', 'in_progress']);
    }
    
    /**
     * Compter toutes les réservations
     */
    public function countAll() {
        $sql = "SELECT COUNT(*) as total FROM reservations";
        return $this->count($sql);
    }
    
    /**
     * Obtenir les réservations par statut
     */
    public function getByStatus($status, $limit = 50) {
        $sql = "SELECT r.*, b.title as book_title, u.firstname, u.lastname 
                FROM reservations r 
                LEFT JOIN books b ON r.book_id = b.id 
                LEFT JOIN users u ON r.user_id = u.id 
                WHERE r.status = ? 
                ORDER BY r.reservation_date DESC 
                LIMIT ?";
        
        return $this->fetchAll($sql, [$status, $limit]);
    }
    
    /**
     * Statistiques des réservations par mois
     */
    public function getMonthlyStats($limit = 12) {
        $sql = "SELECT 
                    DATE_TRUNC(reservation_date, MONTH) as month,
                    COUNT(*) as total,
                    SUM(CASE WHEN status = 'confirmed' THEN 1 ELSE 0 END) as confirmed,
                    SUM(CASE WHEN status = 'returned' THEN 1 ELSE 0 END) as returned
                FROM reservations
                WHERE reservation_date >= DATE_SUB(NOW(), INTERVAL ? MONTH)
                GROUP BY DATE_TRUNC(reservation_date, MONTH)
                ORDER BY month DESC";
        
        return $this->fetchAll($sql, [$limit]);
    }
    
    /**
     * Vérifier si un utilisateur peut réserver
     */
    public function canUserReserve($userId) {
        // Vérifier les conditions : pas plus de 5 réservations actives
        $sql = "SELECT COUNT(*) as total FROM reservations 
                WHERE user_id = ? AND status IN (?, ?)";
        
        $count = $this->count($sql, [$userId, 'confirmed', 'in_progress']);
        return $count < 5;
    }
    
    /**
     * Obtenir les réservations qui devraient être retournées (date dépassée)
     */
    public function getOverdue() {
        $sql = "SELECT r.*, b.title as book_title, u.firstname, u.lastname, u.email 
                FROM reservations r 
                LEFT JOIN books b ON r.book_id = b.id 
                LEFT JOIN users u ON r.user_id = u.id 
                WHERE r.status = ? AND r.end_date < NOW()";
        
        return $this->fetchAll($sql, ['in_progress']);
    }
}
