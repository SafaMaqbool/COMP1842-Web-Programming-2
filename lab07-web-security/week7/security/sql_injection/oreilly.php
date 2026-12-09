<?php
include '../db.php';
$name = "O'Reilly";

// 1. Unsafe: the quote in O'Reilly ends the SQL string early
try {
    $pdo->query("INSERT INTO names (name) VALUES ('$name')");
    echo "Unsafe insert worked<br>";
} catch (PDOException $e) {
    echo "Unsafe insert FAILED: " . htmlspecialchars($e->getMessage()) . "<br>";
}

// 2. Safe: prepared statement
$stmt = $pdo->prepare('INSERT INTO names (name) VALUES (:name)');
$stmt->execute(['name' => $name]);
echo "Safe insert worked: " . htmlspecialchars($name) . " was saved";
