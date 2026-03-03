<?php

    require_once "../../../functions/pdo_connection.php"; 
    require_once "../../../functions/config.php"; 
 
    require_once "../../../functions/middleware.php";
    checkAuthentication();

    $method = $_SERVER['REQUEST_METHOD'];

    switch($method){
        case "POST":
            $user = json_decode(file_get_contents('php://input'));

            if(
                isset($user->category) && $user->category !== "" and
                isset($user->list)  && $user->list !== "" and
                isset($user->title) && $user->title !== ""
            ){
                print_r($user);
                break;
            }
            else {
                http_response_code(422); 
                echo json_encode(["message" => "title & list & category  is requierd !!"]);
                exit();
            }

    }
?>