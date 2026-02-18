<?php 


    session_start();


    if(!isset($_SESSION['user'])){
        http_response_code(3000); // Unprocessable Entity
        echo json_encode(["login" => "not login user"]);
        exit();
    }