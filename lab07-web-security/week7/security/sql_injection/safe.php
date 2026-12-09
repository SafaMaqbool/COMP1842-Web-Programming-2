<?php
// SAFE - a prepared statement sends the query and the values separately.
include '../db.php';

$sql = 'SELECT * FROM customers WHERE username = :username AND password = :password';
echo '<p>The SQL that was prepared:<br><code>' . htmlspecialchars($sql) . '</code></p>';

$stmt = $pdo->prepare($sql);
$stmt->execute([
    'username' => $_POST['username'],
    'password' => $_POST['password']
]);
$rows = $stmt->fetchAll();

echo '<p>' . count($rows) . ' customer(s) found:</p>';
foreach ($rows as $row) {
    echo htmlspecialchars($row['username'] . ' - card: ' . $row['card']) . '<br>';
}
echo '<p><a href="form.html">Back</a></p>';
