<?php 

    require_once "../../../functions/pdo_connection.php"; 
    require_once "../../../functions/config.php"; 
 
    require_once "../../../functions/middleware.php";
    checkAuthentication();

    $method = $_SERVER['REQUEST_METHOD'];
    switch($method){
        case "POST" : 
            $user = json_decode(file_get_contents("php://input"));
            print_r($user);
            $readAccount = readTable("reactCombination", 'SELECT * FROM reactCombination.menu WHERE title = ?', true, [$user->title]);  
            if(!$readAccount){
               $response =  operationsDatabase("reactCombination", "INSERT INTO reactCombination.menu SET Title = ?, created_at = NOW()", $execute = [$user->title]);
                echo json_encode($response);
                break;
            }   
            else {
                http_response_code(409); // email repeat
                echo json_encode(["message" => "title repeat!!"]);
                exit();
            }  
    }



?>