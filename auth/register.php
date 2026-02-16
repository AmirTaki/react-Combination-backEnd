<?php 
    require_once "..//functions//pdo_connection.php";
    require_once "..//functions//helpers.php";

    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Headers: *");
    header("Access-Control-Allow-Methods: *");
    header('Content-Type: application/json; charset=utf-8');
    header('Content-Type: application/json');
    header("Access-Control-Allow-Origin: *"); // آدرس دقیق ری‌اکت
    header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
    header("Access-Control-Allow-Headers: Content-Type, Authorization");
  
    $method = $_SERVER['REQUEST_METHOD'];

    switch($method){
        case "POST":
            // create table users in database
            createdUserTable('reactCombination');
            print_r('ok');
            $user = json_decode(file_get_contents("php://input"));
            if(
                isset($user->username) and preg_match("/^[A-Za-z]*\s{1}[A-Za-z]*$/", $user->username) and 
                isset($user->email) and preg_match("/^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/", $user->email) and
                isset($user->password) and preg_match("/^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*#?&])[A-Za-z\d@$!%*#?&]{8,}$/", $user->password)
            )
                {
                    $readAccount = readTable("reactCombination", 'SELECT * FROM users WHERE email = ?', true, [$user->email]);       
                 
                    if(!$readAccount){
                        $passwordHash =  password_hash($user->password, PASSWORD_DEFAULT);
                        $respose =  RegisterUser($user->username, $user->email, $passwordHash, "reactcombination", "users");
                        echo json_encode($respose);
                        break;
                    }
                 
                    else {
                        http_response_code(500); // email repeat
                        echo json_encode(["message" => "email warning"]);
                        exit();
                    }

                }
            else {    
                http_response_code(422); // Unprocessable Entity
                echo json_encode(["message" => "Invalid data"]);
                exit();
            }
    }
?>