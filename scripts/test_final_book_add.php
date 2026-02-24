<?php
require_once __DIR__ . '/../config.php';
require_once CONTROLLERS_PATH . '/BookController.php';

// Simuler une session admin
$_SESSION['user_id'] = 4;
$_SESSION['role'] = 'admin';
$_SESSION['email'] = 'wizyb@gmail.com';

// Générer CSRF token
generateCSRFToken();
$token = $_SESSION['_csrf_token'];

// Simuler POST
$_SERVER['REQUEST_METHOD'] = 'POST';
$_FILES['cover_image'] = ['name' => '', 'tmp_name' => '', 'error' => UPLOAD_ERR_NO_FILE, 'size' => 0, 'type' => ''];
$_FILES['document'] = ['name' => '', 'tmp_name' => '', 'error' => UPLOAD_ERR_NO_FILE, 'size' => 0, 'type' => ''];

$_POST = [
    '_csrf_token' => $token,
    'title' => 'Nouveau Livre Test ' . date('H:i:s'),
    'author' => 'Auteur Test',
    'isbn' => 'ISBN-TEST-' . uniqid(),
    'category_id' => '4',
    'description' => 'Description test',
    'publisher' => 'Editeur',
    'publication_year' => '2024',
    'pages' => '300',
    'quantity' => '5'
];

echo "=== Test Ajout Livre (Simulation Formulaire) ===\n";
echo "POST:\n";
echo "  Title: " . $_POST['title'] . "\n";
echo "  ISBN: " . $_POST['isbn'] . "\n";
echo "  Category: " . $_POST['category_id'] . "\n\n";

// Vérifier que CSRF est ok
if (!verifyCSRFToken($_POST['_csrf_token'])) {
    echo "✗ CSRF token invalid\n";
    exit(1);
}
echo "✓ CSRF token valide\n";

// Essayer créer le livre
try {
    $book = new Book();
    $id = $book->create([
        'title' => $_POST['title'],
        'author' => $_POST['author'],
        'isbn' => $_POST['isbn'],
        'category_id' => $_POST['category_id'],
        'description' => $_POST['description'],
        'publisher' => $_POST['publisher'],
        'publication_year' => $_POST['publication_year'],
        'pages' => $_POST['pages'],
        'quantity' => $_POST['quantity'],
        'cover_image' => null,
        'document' => null
    ]);
    
    echo "✓ Livre créé avec succès! ID: $id\n";
    
    // Vérifier en base
    $created = $book->findById($id);
    if ($created) {
        echo "✓ Livre trouvé en BD: " . $created['title'] . "\n";
    }
} catch (Exception $e) {
    echo "✗ Erreur: " . $e->getMessage() . "\n";
}

echo "\n=== Test terminé ===\n";
