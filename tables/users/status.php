<?php 
    require_once "../../functions/config.php";
    require_once "../../functions/pdo_connection.php";

    $method = $_SERVER['REQUEST_METHOD'];

    switch($method){
        case "GET":
            $path = explode('/', $_SERVER['REQUEST_URI']);

            if(isset($path[6]) && is_numeric($path[6])){
                $user = readTable ('reactCombination', 'SELECT * FROM users WHERE id = ?', $single = true, $execute = [$path[6]]);
                print_r($user);

                if($user){
                    $status =  ($table->status == 10) ? 0 : 10;
                }


                break;
            }

    }

?>
