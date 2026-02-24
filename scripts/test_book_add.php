<?php
require_once __DIR__ . '/../config.php';
require_once MODELS_PATH . '/Book.php';
require_once MODELS_PATH . '/Category.php';

// Test 1: Vérifier la connexion BD
echo "=== Test 1: Connexion BD ===\n";
try {
    $db = getDatabase();
    $result = $db->query("SELECT 1");
    echo "✓ Connexion OK\n";
} catch (Exception $e) {
    echo "✗ Erreur: " . $e->getMessage() . "\n";
    exit(1);
}

// Test 2: Vérifier catégories
echo "\n=== Test 2: Catégories ===\n";
try {
    $cat = new Category();
    $categories = $cat->getAll();
    echo "Nombre de catégories: " . count($categories) . "\n";
    if (count($categories) > 0) {
        echo "Première catégorie: " . $categories[0]['name'] . " (ID: " . $categories[0]['id'] . ")\n";
    } else {
        echo "⚠️ Aucune catégorie trouvée!\n";
    }
} catch (Exception $e) {
    echo "✗ Erreur: " . $e->getMessage() . "\n";
}

// Test 3: Vérifier la structure de la table books
echo "\n=== Test 3: Structure table books ===\n";
try {
    $pdo = getDatabase();
    $result = $pdo->query("DESCRIBE books");
    $columns = $result->fetchAll(PDO::FETCH_COLUMN, 0);
    echo "Colonnes: " . implode(', ', $columns) . "\n";
    if (in_array('document', $columns)) {
        echo "✓ Colonne 'document' présente\n";
    } else {
        echo "✗ Colonne 'document' manquante\n";
    }
} catch (Exception $e) {
    echo "✗ Erreur: " . $e->getMessage() . "\n";
}

// Test 4: Tenter une insertion de test
echo "\n=== Test 4: Tentative insertion (test) ===\n";
try {
    $book = new Book();
    $testId = $book->create([
        'title' => 'Test Livre ' . date('Y-m-d H:i:s'),
        'author' => 'Test Auteur',
        'isbn' => 'TEST-' . uniqid(),
        'category_id' => $categories[0]['id'] ?? 1,
        'description' => 'Description test',
        'publisher' => 'Test Publisher',
        'publication_year' => date('Y'),
        'pages' => 100,
        'quantity' => 5,
        'cover_image' => null,
        'document' => null
    ]);
    echo "✓ Livre créé avec succès! ID: $testId\n";
} catch (Exception $e) {
    echo "✗ Erreur lors de l'insertion: " . $e->getMessage() . "\n";
    echo "Code SQL: " . $e->getSQLState() ?? 'N/A' . "\n";
}

echo "\n=== Diagnostic terminé ===\n";
