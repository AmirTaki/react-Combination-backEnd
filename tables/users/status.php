<?php 
    
    require_once "../../functions/pdo_connection.php";

    if (isset($_SERVER['HTTP_ORIGIN'])) {
        $origin = $_SERVER['HTTP_ORIGIN'];
        header("Access-Control-Allow-Origin: $origin");
    }

    header("Access-Control-Allow-Methods: POST, GET, PUT, DELETE, OPTIONS");
    header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");


    if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
        http_response_code(200);
        exit();
    }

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
