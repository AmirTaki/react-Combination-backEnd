<?php 
    require_once "../../functions/pdo_connection.php";
    require_once "../../functions/configEdit.php";
    
    $method = $_SERVER['REQUEST_METHOD'];

    var_dump('delete');
    switch($method){
        case "DELETE":
            print_r('ok');
    }

?>