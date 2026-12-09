<?php
function loadTemplate($templateFileName, $variables=[]){
    extract($variables);
    ob_start();
    include 'templates/' . $templateFileName;
    return ob_get_clean();
}
try{
    include 'includes/DatabaseConnection.php';
    include 'classes/DatabaseTable.php';
    include 'classes/Authentication.php';
    include 'controllers/JokeController.php';
    include 'controllers/AuthorController.php';
    include 'controllers/Login.php';

    $jokesTable = new DatabaseTable($pdo, 'joke', 'id');
    $authorsTable = new DatabaseTable($pdo, 'author', 'id');
    $authentication = new Authentication($authorsTable, 'email', 'password');

    $action = $_GET['action'] ?? 'home';
    $controllerName = $_GET['controller'] ?? 'joke';

    if ($controllerName === 'joke') {
        $controller = new JokeController($jokesTable, $authorsTable, $authentication);
        }
        else if ($controllerName === 'author') {
            $controller = new AuthorController($authorsTable);
        }
        else if ($controllerName === 'login') {
            $controller = new Login($authentication);
        }
    // if ($action == strtolower($action) && $controllerName ==
    //strtolower($controllerName)) {
    //     $page = $controller->$action();
    // } else {
    // http_response_code(301);
    //     header('location: index.php?controller=' . strtolower($controllerName)
    // .'&action=' . strtolower($action));
    //     exit;
    // }
    $page = $controller->$action();
    $title = $page['title'];
    $loggedin = $authentication->isLoggedIn();
    $variables = $page['variables'] ?? [];
    $output = loadTemplate($page['template'], $variables);

} catch (PDOException $e){
    $title = 'An error has occured';
    $output = 'Database error '. $e->getMessage();}
include 'templates/layout.html.php';
