<?php 


    require_once "../../functions/pdo_connection.php"; 
    require_once "../../functions/config.php"; 
 
    require_once "../../functions/middleware.php";
    checkAuthentication();

    
   
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit();
    }
        

    $method = $_SERVER['REQUEST_METHOD'];
        switch($method){
            case "GET":
                $users =  ReadTable('reactCombination', "SELECT * FROM users", $single = false, $execute = null);    
                echo json_encode($users);
                break;
    }    

   


     

    
?>
