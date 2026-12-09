<?php
try{
    include 'includes/DatabaseConnection.php';
    include 'classes/DatabaseTable.php';
    include 'controllers/JokeController.php';

    $jokesTable = new DatabaseTable($pdo, 'joke', 'id');
    $authorsTable = new DatabaseTable($pdo, 'author', 'id');

    $jokeController = new JokeController($jokesTable, $authorsTable);

    $action = $_GET['action'] ?? 'home';
    $page = $jokeController->$action();

        $title = $page['title'];
        $output = $page['output'];
} catch (PDOException $e){
    $title = 'An error has occured';
    $output = 'Database error '. $e->getMessage();}
include 'templates/layout.html.php';
