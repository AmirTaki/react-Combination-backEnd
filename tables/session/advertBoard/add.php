<?php 

    require_once "../../../functions/pdo_connection.php"; 
    require_once "../../../functions/config.php"; 
 
    require_once "../../../functions/middleware.php";
    checkAuthentication();

    $method = $_SERVER['REQUEST_METHOD'];
    switch($method){
        case "POST" : 
            $user = json_decode(file_get_contents("php://input"));
            if($user->title !== ""  && $user->body !== "" && $user->description !== ""){
                $response =  operationsDatabase("reactCombination", "INSERT INTO reactCombination.advertBoard SET title = ?, body = ?, description = ?, created_at = NOW()", $execute = [$user->title, $user->body, $user->description]);
                echo json_encode($response);
                break;
            }
            else {
                http_response_code(422); 
                echo json_encode(["message" => "title  & body & description is requierd !!"]);
                exit(); 
            }
    }



?>