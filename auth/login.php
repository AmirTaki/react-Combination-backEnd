<?php 
    require_once "..//functions//pdo_connection.php";
    require_once "..//functions//helpers.php";

    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Headers: *");
    header("Access-Control-Allow-Methods: *");
    header('Content-Type: application/json; charset=utf-8');
    header('Content-Type: application/json');
    header("Access-Control-Allow-Origin: *"); // آدرس دقیق ری‌اکت
    header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
    header("Access-Control-Allow-Headers: Content-Type, Authorization");

    $method = $_SERVER['REQUEST_METHOD'];

    switch($method){
        case "POST": 
            print_r('ok');

            break;
    }
?>