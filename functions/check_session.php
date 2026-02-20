<?php 

    require_once "./config.php";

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
                echo json_encode([
                    "loggedIn" => false
                ]);
            }
            break;
    }




    // if(isset($_SESSION['user'])){
    
    //     echo json_encode([
    //         "loggedIn" => true,
    //         "user" => $_SESSION['user']
    //     ]);
    // } else {
    //     echo json_encode([
    //         "loggedIn" => false
    //     ]);
    // }