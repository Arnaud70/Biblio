<?php
require_once __DIR__ . '/../config.php';
require_once CONTROLLERS_PATH . '/BookController.php';

// Simuler une session admin
$_SESSION['user_id'] = 4;
$_SESSION['role'] = 'admin';
$_SESSION['email'] = 'wizyb@gmail.com';

// Générer un CSRF token valide
generateCSRFToken();
$token = $_SESSION['_csrf_token'];

// Simuler POST data comme le formulaire l'enverrait
$_SERVER['REQUEST_METHOD'] = 'POST';
$_FILES['cover_image'] = ['name' => '', 'tmp_name' => '', 'error' => UPLOAD_ERR_NO_FILE, 'size' => 0, 'type' => ''];
$_FILES['document'] = ['name' => '', 'tmp_name' => '', 'error' => UPLOAD_ERR_NO_FILE, 'size' => 0, 'type' => ''];

$_POST = [
    '_csrf_token' => $token,
    'title' => 'Test Livre Admin',
    'author' => 'Test Auteur',
    'isbn' => 'TEST-ADMIN-' . uniqid(),
    'category_id' => '4', // Biographie
    'description' => 'Test Description',
    'publisher' => 'Test Publisher',
    'publication_year' => '2024',
    'pages' => '250',
    'quantity' => '5'
];

echo "=== Simulation Ajout Livre via formulaire ===\n";
echo "POST Data:\n";
print_r($_POST);
echo "\nTesting CSRF...\n";
$csrf_test = verifyCSRFToken($_POST['_csrf_token']);
echo "CSRF verification: " . ($csrf_test ? "✓ OK" : "✗ FAILED") . "\n";

echo "\nTesting Book Creation with POST data...\n";
try {
    $controller = new BookController();
    // Appeler la méthode store
    ob_start();
    $controller->store();
    $output = ob_get_clean();
    echo "✓ Book creation succeeded\n";
} catch (Exception $e) {
    echo "✗ Exception: " . $e->getMessage() . "\n";
}

echo "\nVérification BD...\n";
$db = getDatabase();
$result = $db->query("SELECT * FROM books ORDER BY id DESC LIMIT 1");
$lastBook = $result->fetch(PDO::FETCH_ASSOC);
if ($lastBook && $lastBook['title'] === 'Test Livre Admin') {
    echo "✓ Livre de test trouvé dans la BD!\n";
    echo "ID: " . $lastBook['id'] . ", Title: " . $lastBook['title'] . "\n";
} else {
    echo "⚠️ Dernier livre: " . ($lastBook['title'] ?? 'N/A') . "\n";
}
