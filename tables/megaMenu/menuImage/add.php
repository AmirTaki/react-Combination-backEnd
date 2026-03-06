<?php

    require_once "../../../functions/pdo_connection.php"; 
    require_once "../../../functions/config.php"; 
 
    require_once "../../../functions/middleware.php";
    checkAuthentication();

    $method = $_SERVER['REQUEST_METHOD'];

    switch($method){
        case "POST":
    
            $user = json_decode(file_get_contents("php://input"));
            if(
                isset($user->title) && $user->title !== "" and
                isset($user->list)  && $user->list !== "" and
                isset($user->body) && $user->body !== "" and 
                isset($user->image) && $user->image !== "" 
            ){
                $img =  $user->check;

                $data = explode(',', $img);

                $imgData = base64_decode($data[1]);
                print_r($imgData);
                break;
            }
            else {
                http_response_code(422); 
                echo json_encode(["message" => "title & list & body & image  is requierd !!"]);
                exit();
            }

    }

?>