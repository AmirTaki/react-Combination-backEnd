<?php 

    require_once "config.php";
    require_once "middleware.php";

    checkAuthentication();

    echo json_encode ([
        "loggedIn" => true,
        "user" => $_SESSION['user']
    ]);
?>