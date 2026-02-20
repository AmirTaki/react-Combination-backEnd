<?php 
    require_once "..//functions/config.php";

    session_start();

    if (session_status() === PHP_SESSION_ACTIVE) {
        $_SESSION = [];
        session_destroy();
    }

    echo json_encode([
        "status" => "logged out"
    ]);

?>