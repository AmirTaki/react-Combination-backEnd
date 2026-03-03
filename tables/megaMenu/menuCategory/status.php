<?php


?><?php 
   require_once "../../../functions/pdo_connection.php";
    require_once "../../../functions/configEdit.php";
    require_once "../../../functions/check_session.php";

    $method = $_SERVER['REQUEST_METHOD'];

   
    switch($method){
        case "GET":
            $path = explode('/', $_SERVER['REQUEST_URI']);
            if(isset($path[7]) && is_numeric($path[7])){
                $user = readTable ('reactCombination', 'SELECT * FROM reactCombination.menucategory WHERE id = ?', $single = true, $execute = [$path[7]]);

                if($user){
                    $status =  ($user->status == 10) ? 0 : 10;
                    operationsDatabase("reactCombination", "UPDATE reactCombination.menucategory SET status = ? WHERE id = ? ", [$status, $path[7]]);
                    break;
                }
                break;
            }
            else {
                http_response_code(150); // Unprocessable Entity
                echo json_encode(["message" => "not found user account"]);
                exit();
            }
            break;


    }

?>