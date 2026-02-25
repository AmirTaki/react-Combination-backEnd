<?php 
    require_once "..//functions/config.php";
    require_once "..//functions/middleware.php";

    checkAuthentication();

    if (session_status() === PHP_SESSION_ACTIVE) {
        $_SESSION = [];
        session_destroy();
    }

    echo json_encode([
        "status" => "logged out"
    ]);
?>