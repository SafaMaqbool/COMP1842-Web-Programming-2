<?php
try{
    include 'includes/DatabaseConnection.php';
    include 'includes/DatabaseFunctions.php';

    delete($pdo, 'joke', 'id', $_POST['id']);
    header('location: jokes.php');
}catch(PDOException $e){
    $title = 'An error has occured';
    $output = 'Database error ' . $e->getMessage();
    include 'templates/layout.html.php';
}
