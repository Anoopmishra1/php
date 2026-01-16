<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, GET, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers");

include_once '../config/database.php';
include_once '../includes/User.php';

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'GET':
        $stmt = $user->read();
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($users);
        break;
        
    case 'POST':
        $data = json_decode(file_get_contents("php://input"));
        $user->name = $data->name;
        $user->email = $data->email;
        
        if($user->create()) {
            echo json_encode(array("message" => "User created successfully"));
        } else {
            echo json_encode(array("message" => "Unable to create user"));
        }
        break;
        
    case 'DELETE':
        $data = json_decode(file_get_contents("php://input"));
        $user->id = $data->id;
        
        if($user->delete()) {
            echo json_encode(array("message" => "User deleted successfully"));
        } else {
            echo json_encode(array("message" => "Unable to delete user"));
        }
        break;
}
?>