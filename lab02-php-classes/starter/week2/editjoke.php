<?php
    try{
        include 'includes/DatabaseConnection.php';
        include 'includes/DatabaseFunctions.php';

        if (isset($_POST['joke'])){
        $joke = $_POST['joke'];
        $joke['jokedate'] = date('Y-m-d');
        $joke['authorId'] =1;

            save($pdo, 'joke', 'id', $joke);

            header('location: jokes.php');
        } else{
            if (isset($_GET['id'])){
             $joke = find($pdo, 'joke', 'id', $_GET['id'])[0] ?? null;
            }
            else{
                $joke = null;
            }
            $title = 'Edit Joke';

            ob_start();
            include 'templates/editjoke.html.php';
            $output = ob_get_clean();
        }
    } catch (PDOException $e){
        $title = 'An error has occured';
        $output = 'Database error ' . $e->getMessage();
    }
    include 'templates/layout.html.php';
