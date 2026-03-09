<?php
    require_once "../../../functions/pdo_connection.php";
    require_once "../../../functions/configEdit.php"; 
    require_once "../../../functions/check_session.php";


    $method = $_SERVER['REQUEST_METHOD'];

    switch($method){
        case "POST":
              if(  
                isset($_POST['title']) and $_POST['title'] !== "" && 
                isset($_POST['body']) and $_POST['body'] !== "" && 
                isset($_POST['list']) and $_POST['list'] !== "" 
                ){
                    print_r('ok');
              }
              else {
                   http_response_code(422); 
                    echo json_encode(["message" => "title & list & body   is requierd !!"]);
                    exit();
              }
            }
       
?>