<?php 
    
    include "config.php";
    include "helpers.php";

    session_start(); // حتماً در اولین خط باشد
   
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
                exit();
            }
            break;
    }


    