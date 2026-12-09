<?php
try{
    include 'includes/DatabaseConnection.php';
    include 'includes/DatabaseFunctions.php';

    $result = findAll($pdo, 'joke');
    $jokes = [];
    foreach($result as $joke){
        $author = find($pdo, 'author', 'id', $joke['authorid'])[0];
        $jokes[] = [
            'id' => $joke['id'],
            'joketext' => $joke['joketext'],
            'jokedate' => $joke['jokedate'],
            'name' => $author['name'],
            'email' => $author['email']
        ];
    }

    $title = 'Joke list';
    $totalJokes = total($pdo, 'joke');

    ob_start();
    include 'templates/jokes.html.php';
    $output = ob_get_clean();
} catch (PDOException $e){
    $title = 'An error has occured';
    $output = 'Database error ' . $e->getMessage();
}
include 'templates/layout.html.php';
