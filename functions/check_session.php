<?php 

    include "helpers.php";
    include "config.php";
    session_start(); // حتماً در اولین خط باشد
   
    $method = $_SERVER['REQUEST_METHOD'];

    if(!isset($_SESSION['user'])){
        http_response_code(401); 
        echo json_encode([
            "loggedIn" => false
        ]);
    
    }
    else {
        echo json_encode([
            "loggedIn" => true,
            "user" => $_SESSION['user']
        ]);
    }


    // switch($method){
    //     case "GET":
    //         if(isset($_SESSION['user'])){
    //             echo json_encode([
    //                 "loggedIn" => true,
    //                 "user" => $_SESSION['user']
    //             ]);
    //         } 

    //         else {
    //             http_response_code(403);
    //             echo json_encode([
    //                 "loggedIn" => false
    //             ]);
    //         }
    //         break;
    // }


    // if(isset($_SESSION['user'])){

    // }
    // else {
    //     redirect("");
    // }



    // if(isset($_SESSION['user'])){
        
    //      json_encode([
    //         "loggedIn" => true,
    //         "user" => $_SESSION['user']
    //     ]);
    // } else {
    //     redirect("");
    //     echo json_encode([
    //         "loggedIn" => false
    //     ]);
    // }   