<?php 
    
    require_once "config.php";
    require_once "helpers.php";
    
    $method = $_SERVER['REQUEST_METHOD'];
    switch($method){
        case "GET":
            if(isset($_SESSION['user'])){
                echo json_encode([
                    "loggedIn" => true,
                    "user" => $_SESSION['user']
                ]);
            } 

            else {
                http_response_code(403);
                echo json_encode([
                    "loggedIn" => false
                ]);
                redirect('/');
                exit();
            }
            break;
    }


    