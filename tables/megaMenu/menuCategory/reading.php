<?php

    require_once "../../../functions/pdo_connection.php"; 
    require_once "../../../functions/config.php"; 
    
    $method = $_SERVER['REQUEST_METHOD'];
        switch($method){
            case "GET":
                $users =  readTable('reactCombination', "SELECT * FROM reactCombination.menucategory WHERE status = 10", $single = false, $execute = null);    
                echo json_encode($users);
                break;

                // $path = explode('/', $_SERVER['REQUEST_URI']);
                // if(isset($path[6])  && is_numeric($path[6])){ 
                //     $user =  readTable ("reactCombination", 'SELECT * FROM reactCombination.menulist WHERE id = ? ', $single = true, $execute = [$path[6]]);
                //     echo json_encode($user);                
                //     break;  
                // }
                // else {
                  
                // }
        }    


?>

<!-- http://localhost/project-react-Combination/back-end/tables/megaMenu/menuCategory/reading.php -->