<?php
/**
 * ============================================
 * Classe Database - Gestion PDO
 * ============================================
 * 
 * Classe abstraite pour l'accès à la base de données
 * Utilise PDO pour les requêtes préparées
 */

abstract class Database {
    
    protected $pdo;
    
    /**
     * Constructeur - Initialiser la connexion PDO
     */
    public function __construct() {
        $this->pdo = getDatabase();
    }
    
    /**
     * Exécuter une requête préparée
     */
    protected function execute($sql, $params = []) {
        try {
            $stmt = $this->pdo->prepare($sql);
            if (!$stmt) {
                throw new Exception("Prepare failed: " . json_encode($this->pdo->errorInfo()));
            }
            $stmt->execute($params);
            return $stmt;
        } catch (Exception $e) {
            if (DEBUG_MODE) {
                throw $e;
            }
            return null;
        }
    }
    
    /**
     * Récupérer une seule ligne
     */
    protected function fetchOne($sql, $params = []) {
        $stmt = $this->execute($sql, $params);
        if ($stmt) {
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
        return null;
    }
    
    /**
     * Récupérer multiple lignes
     */
    protected function fetchAll($sql, $params = []) {
        $stmt = $this->execute($sql, $params);
        if ($stmt) {
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    }
    
    /**
     * Insérer une ligne
     */
    protected function insert($sql, $params = []) {
        $stmt = $this->execute($sql, $params);
        return $this->pdo->lastInsertId();
    }
    
    /**
     * Mettre à jour ou supprimer
     */
    protected function modify($sql, $params = []) {
        $stmt = $this->execute($sql, $params);
        if ($stmt) {
            return $stmt->rowCount();
        }
        return 0;
    }
    
    /**
     * Compter les lignes
     */
    protected function count($sql, $params = []) {
        $stmt = $this->execute($sql, $params);
        if ($stmt) {
            $result = $stmt->fetch();
            return $result['total'] ?? 0;
        }
        return 0;
    }
    
    /**
     * Vérifier si un enregistrement existe
     */
    protected function exists($sql, $params = []) {
        $result = $this->fetchOne($sql, $params);
        return $result !== false && $result !== null;
    }
}
