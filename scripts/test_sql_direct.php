<?php
require_once __DIR__ . '/../config.php';

$db = getDatabase();

echo "=== Test SQL direct ===\n";

// Test 1: Requête avec string vide
echo "\n1. Requête: SELECT id FROM books WHERE isbn = '':\n";
$stmt = $db->prepare("SELECT id FROM books WHERE isbn = ?");
$stmt->execute(['']);
$result = $stmt->fetch(PDO::FETCH_ASSOC);
echo "   Résultat: " . ($result ? json_encode($result) : "null/false") . "\n";
echo "   Type: " . gettype($result) . "\n";

// Test 2: Requête avec NULL
echo "\n2. Requête: SELECT id FROM books WHERE isbn = NULL:\n";
$stmt = $db->prepare("SELECT id FROM books WHERE isbn = ?");
$stmt->execute([null]);
$result = $stmt->fetch(PDO::FETCH_ASSOC);
echo "   Résultat: " . ($result ? json_encode($result) : "null/false") . "\n";
echo "   Type: " . gettype($result) . "\n";

// Test 3: Vérifier exists() de plus près
echo "\n3. Test exists() directement:\n";
require_once MODELS_PATH . '/Book.php';
$book = new Book();

// Tester fetchOne directement
echo "\n   a) fetchOne avec '':\n";
$result = $book->findById(1);
echo "      Résultat: " . ($result ? "Book found" : "null") . "\n";

// Testons isbnExists avec le débogage
echo "\n   b) isbnExists('TEST-NONEXISTENT'):\n";
$exists = $book->isbnExists('TEST-NONEXISTENT-12345');
echo "      Résultat: " . ($exists ? "true" : "false") . "\n";

echo "\n=== Test terminé ===\n";
