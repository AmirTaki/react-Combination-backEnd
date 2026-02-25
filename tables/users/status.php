<?php 
    
    require_once "../../functions/pdo_connection.php";
    require_once "../../functions/configEdit.php";
    require_once "../../functions/check_session.php";


    $method = $_SERVER['REQUEST_METHOD'];


    switch($method){
        case "PUT":
            // $path = explode('/', $_SERVER['REQUEST_URI']);

            // if(isset($path[6]) && is_numeric($path[6])){
            //     $user = readTable ('reactCombination', 'SELECT * FROM users WHERE id = ?', $single = true, $execute = [$path[6]]);

            //     if($user){
                
            //         $status =  ($user->status == 10) ? 0 : 10;
            //         print_r($status);
            //         operationsDatabase("reactCombination", "UPDATE users SET status = ? WHERE id = ? ", [$status, $path[6]]);
            //     }

            //     break;
            // }

            $input = json_decode(file_get_contents("php://input"));
            
            $user = readTable ('reactCombination', 'SELECT * FROM users WHERE email = ?', $single = true, $execute = [$input->email]);
            if($user){
                $status = $user->status == 10 ? 0 : 10;
                operationsDatabase("reactCombination", "UPDATE users SET status = ? WHERE email = ? ", [$status, $input->email]);
            }
            else {
                http_response_code(150); // Unprocessable Entity
                echo json_encode(["message" => "not found user account"]);
                exit();
            }
            break;


    }

?>
