<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/Config/Env.php';
require_once __DIR__ . '/../src/Database/Connection.php';
require_once __DIR__ . '/../src/Database/Schema.php';

use App\Config\Env;
use App\Database\Connection;
use App\Database\Schema;

if (PHP_SAPI !== 'cli') {
    fwrite(STDERR, "This script must be run from the command line.\n");
    exit(1);
}

Env::load(__DIR__ . '/../.env');
$pdo = Connection::get();
Schema::migrate($pdo);

$username = $argv[1] ?? '';
$displayName = $argv[2] ?? '';

if ($username === '') {
    echo "Staff username (lowercase letters, digits, _ or -): ";
    $username = trim((string) fgets(STDIN));
}
$username = strtolower(trim($username));

if (!preg_match('/^[a-z0-9_-]{3,40}$/', $username)) {
    fwrite(STDERR, "Invalid username. Use 3-40 lowercase letters, digits, underscores, or hyphens.\n");
    exit(1);
}

if ($displayName === '') {
    echo "Display name (e.g., Manager): ";
    $displayName = trim((string) fgets(STDIN));
}
if ($displayName === '') {
    $displayName = $username;
}

echo "Password (min 12 characters): ";
$password = trim((string) fgets(STDIN));
if (mb_strlen($password) < 12) {
    fwrite(STDERR, "Password must be at least 12 characters.\n");
    exit(1);
}

$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare('SELECT id FROM staff_users WHERE username = :username LIMIT 1');
$stmt->execute([':username' => $username]);
$existing = $stmt->fetch();

if ($existing) {
    $upd = $pdo->prepare('UPDATE staff_users SET display_name = :display_name, password_hash = :hash, is_active = 1 WHERE id = :id');
    $upd->execute([
        ':display_name' => $displayName,
        ':hash' => $hash,
        ':id' => (int) $existing['id'],
    ]);
    echo "Updated staff account '{$username}'.\n";
} else {
    $ins = $pdo->prepare('INSERT INTO staff_users (username, display_name, password_hash, is_active) VALUES (:username, :display_name, :hash, 1)');
    $ins->execute([
        ':username' => $username,
        ':display_name' => $displayName,
        ':hash' => $hash,
    ]);
    echo "Created staff account '{$username}'.\n";
}
