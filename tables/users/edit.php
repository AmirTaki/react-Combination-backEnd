<?php 

    require_once "../../functions/pdo_connection.php"; 
    require_once "../../functions/config.php"; 
 
    require_once "../../functions/middleware.php";
    checkAuthentication();


    $method = $_SERVER['REQUEST_METHOD'];

        switch($method){
            case "GET": 
                $path = explode("/", $_SERVER['REQUEST_URI']);


                print_r($_path);
        }
?>