<?php 
    require_once "..//functions//pdo_connection.php";

    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Headers: *");
    header("Access-Control-Allow-Methods: *");
    header('Content-Type: application/json; charset=utf-8');
    header('Content-Type: application/json');
  
    $method = $_SERVER['REQUEST_METHOD'];
    var_dump('ok');
    switch($method){
        case "POST":
            createdUserTable('reactCombination');
            $user = json_decode(file_get_contents("php://input"));
            $respose =  RegisterUser($user->username, $user->email, $user->password, "reactcombination", "users");
            echo json_encode($respose);
            break;
        }
?>