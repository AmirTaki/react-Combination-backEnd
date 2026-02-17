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
            $user = json_decode(file_get_contents("php://input"));
            if(
                isset($user->emailLogin) and $user->emailLogin !== "" and 
                isset($user->passwordLogin) and $user->passwordLogin !== "" 
            ){
                $checkUser =  readTable ("reactCombination", "SELECT * FROM users WHERE email = ?", $single = true, $execute = [$user->emailLogin]);
                if($checkUser){
                    if(password_verify($user->passwordLogin, $checkUser->password)){
                        if($checkUser->status == 10){
                            print_r('ok');
                        }
                        else {
                           http_response_code(300); // Unprocessable Entity
                            echo json_encode(["message" => "Your account is blocked."]);
                            exit();   
                        }
                    }
                    else {
                        http_response_code(500); // Unprocessable Entity
                        echo json_encode(["message" => "email not password"]);
                        exit();
                    }
                }
                else {
                    http_response_code(500); // Unprocessable Entity
                    echo json_encode(["message" => "email not password"]);
                    exit();
                }
            }

            else {
                http_response_code(422); // Unprocessable Entity
                echo json_encode(["message" => "Invalid data"]);
                exit();
            }

            break;
    }
?>