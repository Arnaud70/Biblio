<?php
require_once __DIR__ . '/../config.php';

$pdo = getDatabase();
try {
    $stmt = $pdo->prepare("SELECT COUNT(*) as cnt FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = 'books' AND COLUMN_NAME = 'document'");
    $stmt->execute([DB_NAME]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row && $row['cnt'] == 0) {
        $pdo->exec("ALTER TABLE books ADD COLUMN document VARCHAR(255) NULL AFTER cover_image");
        echo "Colonne 'document' ajoutée à la table books.\n";
    } else {
        echo "La colonne 'document' existe déjà.\n";
    }
} catch (PDOException $e) {
    echo "Erreur: " . $e->getMessage() . "\n";
    exit(1);
}

// Créer dossier uploads/docs si nécessaire
$docsDir = UPLOADS_PATH . '/docs';
if (!is_dir($docsDir)) {
    if (mkdir($docsDir, 0755, true)) {
        echo "Dossier uploads/docs créé.\n";
    } else {
        echo "Impossible de créer uploads/docs, vérifiez les permissions.\n";
    }
} else {
    echo "Dossier uploads/docs déjà présent.\n";
}
