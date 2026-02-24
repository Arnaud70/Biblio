<?php
/**
 * ============================================
 * Point d'entrée principal - index.php
 * ============================================
 * 
 * Bibliothèque en Ligne - Système de Gestion
 * Tous les accès transitent par ce fichier
 */

// Incluire la configuration
require_once __DIR__ . '/config.php';

// Incluire le routeur
require_once __DIR__ . '/router.php';

// Afficher les erreurs seulement en développement
if (!DEBUG_MODE) {
    set_error_handler(function () {
        http_response_code(500);
        echo "Une erreur s'est produite. L'équipe technique a été notifiée.";
        exit;
    });
}

// Dispatcher la requête
try {
    $router = new Router();
    $router->dispatch();
} catch (Exception $e) {
    if (DEBUG_MODE) {
        echo "Erreur: " . $e->getMessage() . "<br>";
        echo "<pre>" . $e->getTraceAsString() . "</pre>";
    } else {
        http_response_code(500);
        echo "Une erreur s'est produite";
    }
}
