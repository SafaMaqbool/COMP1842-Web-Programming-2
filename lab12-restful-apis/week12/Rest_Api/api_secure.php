<?php
// The same API as api.php, but every query is a PREPARED STATEMENT (Lab 7)
// and the input is checked before it is used.
include 'connect.php';
header('Access-Control-Allow-Origin: *');
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    header("Access-Control-Allow-Methods: GET, POST, PUT, OPTIONS, DELETE");
    header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
    http_response_code(200);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);
$id = isset($_GET['id']) ? (int) $_GET['id'] : null;   // force the id to be a whole number

// check the data sent for POST and PUT
function validUser($input) {
    return isset($input['name'], $input['email'], $input['age'])
        && trim($input['name']) !== ''
        && filter_var($input['email'], FILTER_VALIDATE_EMAIL)
        && is_numeric($input['age']);
}

switch ($method) {
    case 'GET':
        if ($id) {
            $stmt = $pdo->prepare('SELECT * FROM users WHERE id = :id');
            $stmt->execute(['id' => $id]);
            $data = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$data) {
                http_response_code(404);
                $data = ["message" => "User not found"];
            }
            echo json_encode($data);
        } else {
            $stmt = $pdo->query('SELECT * FROM users');
            echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        }
        break;

    case 'POST':
        if (!validUser($input)) {
            http_response_code(400);   // Bad Request
            echo json_encode(["message" => "Name, a valid email and a numeric age are required"]);
            break;
        }
        $stmt = $pdo->prepare('INSERT INTO users (name, email, age) VALUES (:name, :email, :age)');
        $stmt->execute(['name' => $input['name'], 'email' => $input['email'], 'age' => $input['age']]);
        http_response_code(201);       // Created
        echo json_encode(["message" => "User added successfully", "id" => $pdo->lastInsertId()]);
        break;

    case 'PUT':
        if (!$id || !validUser($input)) {
            http_response_code(400);
            echo json_encode(["message" => "An id, name, valid email and numeric age are required"]);
            break;
        }
        $stmt = $pdo->prepare('UPDATE users SET name = :name, email = :email, age = :age WHERE id = :id');
        $stmt->execute(['name' => $input['name'], 'email' => $input['email'], 'age' => $input['age'], 'id' => $id]);
        echo json_encode(["message" => "User updated successfully"]);
        break;

    case 'DELETE':
        $stmt = $pdo->prepare('DELETE FROM users WHERE id = :id');
        $stmt->execute(['id' => $id]);
        echo json_encode(["message" => "User deleted successfully"]);
        break;

    default:
        http_response_code(405);       // Method Not Allowed
        echo json_encode(["message" => "Invalid request method"]);
        break;
}
