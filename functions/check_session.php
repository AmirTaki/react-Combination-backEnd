<?php 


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
header("Access-Control-Allow-Credentials: true");


    // print_r($_SESSION['user']);

    // $method = $_SERVER['REQUEST_METHOD'];
    // switch($method){
    //     case "GET": 
    //         print_r($_SESSION['user']);
    //         // if(!isset($_SESSION['user'])){
    //         //     echo json_encode(false);
    //         //     break;
    //         // }
    //         // else {
    //         //     echo json_encode(true);
    //         //     break;
    //         // }

    // }

    session_start(); // حتماً در اولین خط باشد

    // بررسی وجود کلید user برای جلوگیری از Warning
    if (isset($_SESSION['user'])) {
        $user = $_SESSION['user'];
        print_r($user);
        // کد مربوط به زمانی که کاربر لاگین است
        echo json_encode(["status" => "success", "user" => $user]);
    } else {
        // کد مربوط به زمانی که کاربر لاگین نیست
        // به جای وارنینگ، یک پاسخ منطقی به ری‌اکت بفرستید
        echo json_encode(["status" => "error", "message" => "User not logged in"]);
    }
    exit;

    ?>