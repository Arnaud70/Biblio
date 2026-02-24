<?php
/**
 * ============================================
 * Modèle User
 * ============================================
 * 
 * Gestion des utilisateurs
 * Authentification et profil
 */

// Importer la classe Database
require_once __DIR__ . '/Database.php';

class User extends Database {
    
    /**
     * Trouver un utilisateur par email
     */
    public function findByEmail($email) {
        $sql = "SELECT * FROM users WHERE email = ? AND status != ?";
        return $this->fetchOne($sql, [$email, USER_STATUS_DELETED]);
    }
    
    /**
     * Trouver un utilisateur par ID
     */
    public function findById($id) {
        $sql = "SELECT * FROM users WHERE id = ? AND status != ?";
        return $this->fetchOne($sql, [$id, USER_STATUS_DELETED]);
    }
    
    /**
     * Créer un nouvel utilisateur
     */
    public function create($data) {
        $sql = "INSERT INTO users 
                (firstname, lastname, email, password, role, status, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, NOW())";
        
        $password = password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => BCRYPT_COST]);
        
        return $this->insert($sql, [
            $data['firstname'],
            $data['lastname'],
            $data['email'],
            $password,
            $data['role'] ?? ROLE_USER,
            USER_STATUS_ACTIVE
        ]);
    }
    
    /**
     * Mettre à jour un utilisateur
     */
    public function update($id, $data) {
        $updates = [];
        $params = [];
        
        $allowedFields = ['firstname', 'lastname', 'email', 'phone', 'address', 'city', 'postal_code', 'profile_image', 'status'];
        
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
        $sql = "UPDATE users SET " . implode(', ', $updates) . " WHERE id = ?";
        
        return $this->modify($sql, $params);
    }
    
    /**
     * Mettre à jour le mot de passe
     */
    public function updatePassword($id, $password) {
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT, ['cost' => BCRYPT_COST]);
        $sql = "UPDATE users SET password = ? WHERE id = ?";
        return $this->modify($sql, [$hashedPassword, $id]) > 0;
    }
    
    /**
     * Vérifier le mot de passe
     */
    public function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }
    
    /**
     * Obtenir tous les utilisateurs
     */
    public function getAll($limit = 50, $offset = 0) {
        $sql = "SELECT id, firstname, lastname, email, role, status, created_at 
                FROM users 
                WHERE status != ? 
                ORDER BY created_at DESC 
                LIMIT ? OFFSET ?";
        return $this->fetchAll($sql, [USER_STATUS_DELETED, $limit, $offset]);
    }
    
    /**
     * Compter les utilisateurs actifs
     */
    public function countActive() {
        $sql = "SELECT COUNT(*) as total FROM users WHERE status = ?";
        return $this->count($sql, [USER_STATUS_ACTIVE]);
    }
    
    /**
     * Compter tous les utilisateurs
     */
    public function countAll() {
        $sql = "SELECT COUNT(*) as total FROM users WHERE status != ?";
        return $this->count($sql, [USER_STATUS_DELETED]);
    }
    
    /**
     * Supprimer un utilisateur (soft delete)
     */
    public function delete($id) {
        $sql = "UPDATE users SET status = ? WHERE id = ?";
        return $this->modify($sql, [USER_STATUS_DELETED, $id]) > 0;
    }
    
    /**
     * Chercher des utilisateurs
     */
    public function search($keyword) {
        $sql = "SELECT id, firstname, lastname, email, role, status, created_at 
                FROM users 
                WHERE status != ? AND (firstname LIKE ? OR lastname LIKE ? OR email LIKE ?)
                ORDER BY firstname ASC";
        
        $pattern = '%' . $keyword . '%';
        return $this->fetchAll($sql, [USER_STATUS_DELETED, $pattern, $pattern, $pattern]);
    }
    
    /**
     * Obtenir les utilisateurs par rôle
     */
    public function getByRole($role) {
        $sql = "SELECT id, firstname, lastname, email, status, created_at 
                FROM users 
                WHERE role = ? AND status != ? 
                ORDER BY firstname ASC";
        return $this->fetchAll($sql, [$role, USER_STATUS_DELETED]);
    }
    
    /**
     * Changer le statut d'un utilisateur
     */
    public function updateStatus($id, $status) {
        $sql = "UPDATE users SET status = ? WHERE id = ?";
        return $this->modify($sql, [$status, $id]) > 0;
    }
}
