<?php
require_once __DIR__ . '/../config.php';
require_once MODELS_PATH . '/Book.php';
require_once MODELS_PATH . '/Category.php';

// Tester chaque étape de la validation
$_SESSION['user_id'] = 4;
$_SESSION['role'] = 'admin';

generateCSRFToken();

$_POST = [
    '_csrf_token' => $_SESSION['_csrf_token'],
    'title' => 'Test Livre',
    'author' => 'Test Auteur',
    'isbn' => 'TEST-' . uniqid(),
    'category_id' => '4',
    'description' => 'Description',
    'publisher' => 'Publisher',
    'publication_year' => '2024',
    'pages' => '250',
    'quantity' => '5'
];

echo "=== Vérification étape par étape ===\n";

// Étape 1: Vérifier CSRF
echo "\n1. CSRF Token:\n";
$csrf_ok = verifyCSRFToken($_POST['_csrf_token']);
echo "   Résultat: " . ($csrf_ok ? "✓" : "✗") . "\n";
if (!$csrf_ok) echo "   Token ne correspond pas!\n";

// Étape 2: Vérifier les champs requis
echo "\n2. Champs requis (title, author, category_id):\n";
echo "   Title: '" . trim($_POST['title'] ?? '') . "' → " . (trim($_POST['title'] ?? '') ? "✓" : "✗") . "\n";
echo "   Author: '" . trim($_POST['author'] ?? '') . "' → " . (trim($_POST['author'] ?? '') ? "✓" : "✗") . "\n";
echo "   Category ID: '" . ($_POST['category_id'] ?? 'NULL') . "' → " . (($_POST['category_id'] ?? null) ? "✓" : "✗") . "\n";

// Étape 3: Vérifier ISBN unique
echo "\n3. ISBN unique:\n";
$book = new Book();
$isbn = $_POST['isbn'] ?? '';
$exists = $book->isbnExists($isbn);
echo "   ISBN: $isbn\n";
echo "   Déjà existe: " . ($exists ? "✓ (problème!)" : "✗ (ok)") . "\n";

// Étape 4: Upload d'image (simulations)
echo "\n4. Uploads fichiers:\n";
echo "   Cover image: " . (empty($_FILES['cover_image']['name']) ? "pas de fichier (ok)" : "fichier envoyé") . "\n";
echo "   Document: " . (empty($_FILES['document']['name']) ? "pas de fichier (ok)" : "fichier envoyé") . "\n";

// Étape 5: Essayer l'insertion via le modèle
echo "\n5. Insertion directe (sans validations du controller):\n";
try {
    $id = $book->create([
        'title' => $_POST['title'],
        'author' => $_POST['author'],
        'isbn' => $_POST['isbn'],
        'category_id' => $_POST['category_id'],
        'description' => $_POST['description'] ?? null,
        'publisher' => $_POST['publisher'] ?? null,
        'publication_year' => $_POST['publication_year'] ?? null,
        'pages' => $_POST['pages'] ?? null,
        'quantity' => $_POST['quantity'] ?? 1,
        'cover_image' => null,
        'document' => null
    ]);
    echo "   ✓ Livre créé: ID $id\n";
} catch (Exception $e) {
    echo "   ✗ Erreur: " . $e->getMessage() . "\n";
}

echo "\n=== Test terminé ===\n";
