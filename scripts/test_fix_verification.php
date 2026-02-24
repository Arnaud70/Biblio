<?php
require_once __DIR__ . '/../config.php';
require_once MODELS_PATH . '/Book.php';

$book = new Book();

echo "=== Test isbnExists après correction ===\n";

echo "\n1. isbnExists('TEST-NONEXISTENT-NEW'):\n";
$result = $book->isbnExists('TEST-NONEXISTENT-NEW-' . uniqid());
echo "   Résultat: " . ($result ? "true ✗" : "false ✓") . "\n";

echo "\n2. isbnExists('') [ISBN vide]:\n";
$result = $book->isbnExists('');
echo "   Résultat: " . ($result ? "true ✗" : "false ✓") . "\n";

echo "\n3. Vérifier qu'un ISBN existant retourne true:\n";
$db = getDatabase();
$stmt = $db->query("SELECT isbn FROM books WHERE isbn IS NOT NULL AND isbn != '' LIMIT 1");
$row = $stmt->fetch(PDO::FETCH_ASSOC);
if ($row) {
    $existingIsbn = $row['isbn'];
    echo "   ISBN existant: $existingIsbn\n";
    $result = $book->isbnExists($existingIsbn);
    echo "   Résultat: " . ($result ? "true ✓" : "false ✗") . "\n";
} else {
    echo "   Aucun ISBN existant trouvé\n";
}

echo "\n=== Test terminé ===\n";
