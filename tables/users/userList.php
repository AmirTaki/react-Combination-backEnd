<?php 
    include "../../functions/config.php";
    include "../../functions/pdo_connection.php"; 

    $method = $_SERVER['REQUEST_METHOD'];
  
        switch($method){
            case "GET":
                $users =  ReadTable('reactCombination', "SELECT * FROM users", $single = false, $execute = null);    
                echo json_encode($users);
                break;
        }
    
     

    
?>
