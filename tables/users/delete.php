<?php 
    require_once "../../functions/pdo_connection.php";
    require_once "../../functions/configEdit.php";
    
    $method = $_SERVER['REQUEST_METHOD'];
var_dump('del');
    switch($method){
        case "DELETE":
            $path = explode('/', $_SERVER['REQUEST_URI']);

            if(isset($path[6]) && is_numeric($path[6])){
                $read =  readTable ("reactCombination", "SELECT * FROM users WHERE id = ?", $single = true, $execute = [$path[6]]);
                if($read){
                    $response = operationsDatabase("reactCombination", "DELETE FROM users WHERE id = ?", $execute = [$path[6]]);
                    echo json_encode($response);
                }
                else {
                    http_response_code(150); // Unprocessable Entity
                    echo json_encode(["message" => "not found user account"]);
                    exit();
                }

                break;
            }
    }

?>