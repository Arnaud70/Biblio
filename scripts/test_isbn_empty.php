<?php
require_once __DIR__ . '/../config.php';
require_once MODELS_PATH . '/Book.php';
require_once MODELS_PATH . '/Category.php';

// Tester avec ISBN vide
echo "=== Test avec ISBN vide ===\n";

$book = new Book();

// Test 1: isbnExists avec string vide
echo "\n1. isbnExists(''):\n";
$result = $book->isbnExists('');
echo "   Résultat: " . ($result ? "true" : "false") . "\n";

// Test 2: isbnExists avec NULL
echo "\n2. isbnExists(null):\n";
$result = $book->isbnExists(null);
echo "   Résultat: " . ($result ? "true" : "false") . "\n";

// Test 3: Vérifier les ISBNs NULL/vides dans la BD
echo "\n3. Compter les livres avec ISBN NULL:\n";
$db = getDatabase();
$stmt = $db->query("SELECT COUNT(*) as cnt FROM books WHERE isbn IS NULL OR isbn = ''");
$row = $stmt->fetch(PDO::FETCH_ASSOC);
echo "   Nombre de livres: " . $row['cnt'] . "\n";

// Test 4: Voir les ISBNs actuels
echo "\n4. ISBNs actuels dans la BD:\n";
$stmt = $db->query("SELECT id, title, isbn FROM books WHERE isbn IS NULL OR isbn = '' LIMIT 5");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach ($rows as $row) {
    echo "   ID " . $row['id'] . ": " . $row['title'] . " → ISBN: '" . ($row['isbn'] ?? 'NULL') . "'\n";
}

// Test 5: Controllers POST validation avec ISBN vide
echo "\n5. Tester validation controller avec ISBN vide:\n";
$_SESSION['user_id'] = 4;
$_SESSION['role'] = 'admin';
generateCSRFToken();

$_POST = [
    '_csrf_token' => $_SESSION['_csrf_token'],
    'title' => 'Livre Sans ISBN',
    'author' => 'Auteur Test',
    'isbn' => '', // ISBN VIDE!
    'category_id' => '4',
    'description' => '',
    'publisher' => '',
    'publication_year' => '',
    'pages' => '',
    'quantity' => '1'
];

// Valider ISBN
$isbn = $_POST['isbn'] ?? '';
echo "   ISBN from POST: '" . $isbn . "'\n";
echo "   Condition: isbn && isbnExists(isbn) → " . ($isbn && $book->isbnExists($isbn) ? "true" : "false") . "\n";
echo "   → ISBN vide = SKIP check ✓\n";

echo "\n=== Test terminé ===\n";
