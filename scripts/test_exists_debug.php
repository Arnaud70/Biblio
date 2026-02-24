<?php
require_once __DIR__ . '/../config.php';
require_once MODELS_PATH . '/Database.php';

// Créer une classe de test qui expose les méthodes protégées
class TestBook extends Database {
    public function testFetchOne($sql, $params = []) {
        echo "   SQL: " . $sql . "\n";
        echo "   Params: " . json_encode($params) . "\n";
        $result = $this->fetchOne($sql, $params);
        echo "   FetchOne résultat: " . ($result ? json_encode($result) : "null/false") . "\n";
        echo "   Type: " . gettype($result) . "\n";
        return $result;
    }
    
    public function testExists($sql, $params = []) {
        echo "   SQL: " . $sql . "\n";
        echo "   Params: " . json_encode($params) . "\n";
        $result = $this->fetchOne($sql, $params);
        echo "   FetchOne résultat: " . ($result ? json_encode($result) : "null/false") . "\n";
        echo "   Retour de exists(): " . ($result !== null ? "true" : "false") . "\n";
        return $result !== null;
    }
}

$test = new TestBook();

echo "=== Débogage exists() ===\n";

echo "\n1. Test fetchOne avec SELECT id FROM books WHERE isbn = 'TEST-NONEXIST':\n";
$result = $test->testFetchOne("SELECT id FROM books WHERE isbn = ?", ["TEST-NONEXISTENT-12345"]);

echo "\n2. Test exists avec SELECT id FROM books WHERE isbn = 'TEST-NONEXIST':\n";
$result = $test->testExists("SELECT id FROM books WHERE isbn = ?", ["TEST-NONEXISTENT-12345"]);

echo "\n3. Test exists avec ISBN vide '':\n";
$result = $test->testExists("SELECT id FROM books WHERE isbn = ?", [""]);

echo "\n4. Test exists avec SELECT 1 (toujours true):\n";
$result = $test->testExists("SELECT 1", []);

echo "\n=== Test terminé ===\n";
