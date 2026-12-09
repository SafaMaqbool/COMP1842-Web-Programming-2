<?php
// Sends the jokes from our database as JSON instead of HTML
$pdo = new PDO('mysql:host=localhost;dbname=ijdb;charset=utf8mb4', 'root', '');

header('Content-Type: application/json');   // the MIME type from Lab 1

$stmt = $pdo->prepare('SELECT joke.id, joketext, jokedate, name
                       FROM joke INNER JOIN author ON joke.authorid = author.id');
$stmt->execute();
$jokes = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($jokes);
