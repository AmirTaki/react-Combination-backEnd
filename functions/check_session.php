<?php 

    require_once "./config.php";



    // print_r($_SESSION['user']);
    session_start(); // حتماً در اولین خط باشد
    if(isset($_SESSION['user'])){
        print_r($_SESSION['user']);
        echo json_encode(["status" => "logged_in", "user" => $_SESSION['user']]);
    }
    else {
        http_response_code(401);
        echo json_encode(["message" => "عدم دسترسی"]);
    }

    // $method = $_SERVER['REQUEST_METHOD'];
    // switch($method){
    //     case "GET": 
    //        print_r($_SESSION);
    //         if(isset($_SESSION['user'])){
    //             $user = $_SESSION['user'];
    //             print_r($user);
    //             echo json_encode(true);
    //         }
    //         else {
    //             print_r('not user');
    //             echo json_encode(false);
    //         }
        
    //         exit;
            
    //         }
            
        
            // // بررسی وجود کلید user برای جلوگیری از Warning
            // if (isset($_SESSION['user'])) {
            //     $user = $_SESSION['user'];
            //     print_r($user);
            //     // کد مربوط به زمانی که کاربر لاگین است
            //     echo json_encode(["status" => "success", "user" => $user]);
            // } else {
            //     // کد مربوط به زمانی که کاربر لاگین نیست
            //     // به جای وارنینگ، یک پاسخ منطقی به ری‌اکت بفرستید
            //     echo json_encode(["status" => "error", "message" => "User not logged in"]);
            // }
            // exit;

    ?>