<?php 

        
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Headers: *");
    header("Access-Control-Allow-Methods: *");
    header('Content-Type: application/json; charset=utf-8');
    header('Content-Type: application/json');

    // header("Access-Control-Allow-Origin: http://localhost:5173"); // آدرس دقیق ری‌اکت
 
    if (isset($_SERVER['HTTP_ORIGIN'])) {
    // گرفتن آدرس فرانت‌بند (مثلا localhost:5173 یا هر دامنه دیگر)
        $origin = $_SERVER['HTTP_ORIGIN'];
        header("Access-Control-Allow-Origin: $origin");
    }

    header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
    header("Access-Control-Allow-Headers: Content-Type, Authorization");
    header("Access-Control-Allow-Credentials: true");

    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit();
    }

    header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
    // session_start();
    ?>