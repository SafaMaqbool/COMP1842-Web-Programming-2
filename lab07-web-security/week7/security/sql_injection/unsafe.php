<?php
// UNSAFE - never do this! The user's input is glued straight into the SQL.
include '../db.php';

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM customers WHERE username = '$username' AND password = '$password'";
echo '<p>The SQL that was run:<br><code>' . htmlspecialchars($sql) . '</code></p>';

try {
    $result = $pdo->query($sql);
    $rows = $result->fetchAll();
    echo '<p>' . count($rows) . ' customer(s) found:</p>';
    foreach ($rows as $row) {
        echo htmlspecialchars($row['username'] . ' - card: ' . $row['card']) . '<br>';
    }
} catch (PDOException $e) {
    echo '<p>SQL error: ' . htmlspecialchars($e->getMessage()) . '</p>';
}
echo '<p><a href="form.html">Back</a></p>';
