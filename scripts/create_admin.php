<?php
require_once __DIR__ . '/../config.php';

// Usage: php scripts/create_admin.php email password [firstname] [lastname]

$argvEmail = $argv[1] ?? null;
$argvPassword = $argv[2] ?? null;
$firstname = $argv[3] ?? 'Admin';
$lastname = $argv[4] ?? 'Local';

if (php_sapi_name() !== 'cli') {
    echo "This script must be run from CLI\n";
    exit(1);
}

if (!$argvEmail) {
    fwrite(STDOUT, "Email: ");
    $argvEmail = trim(fgets(STDIN));
}

if (!$argvPassword) {
    // Hide input is not portable; ask plainly
    fwrite(STDOUT, "Password: ");
    $argvPassword = trim(fgets(STDIN));
}

if (!filter_var($argvEmail, FILTER_VALIDATE_EMAIL)) {
    fwrite(STDERR, "Invalid email address\n");
    exit(1);
}

if (strlen($argvPassword) < 6) {
    fwrite(STDERR, "Password must be at least 6 characters\n");
    exit(1);
}

try {
    $db = getDatabase();

    $hash = password_hash($argvPassword, PASSWORD_BCRYPT, ['cost' => BCRYPT_COST]);

    // Check if user exists
    $stmt = $db->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
    $stmt->execute([$argvEmail]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row) {
        // Update existing user to admin
        $uid = $row['id'];
        $update = $db->prepare("UPDATE users SET password = ?, role = ?, status = ? WHERE id = ?");
        $update->execute([$hash, ROLE_ADMIN, USER_STATUS_ACTIVE, $uid]);
        echo "Updated existing user (ID: $uid) to admin.\n";
    } else {
        // Insert new admin
        $insert = $db->prepare("INSERT INTO users (firstname, lastname, email, password, role, status, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
        $insert->execute([$firstname, $lastname, $argvEmail, $hash, ROLE_ADMIN, USER_STATUS_ACTIVE]);
        $uid = $db->lastInsertId();
        echo "Created new admin user (ID: $uid).\n";
    }

    echo "Email: $argvEmail\n";
    echo "Password: (hidden)\n";
    echo "You can now login at " . APP_URL . "/index.php?page=login\n";

} catch (Exception $e) {
    fwrite(STDERR, "Error: " . $e->getMessage() . "\n");
    exit(1);
}
