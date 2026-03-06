<?php

    require_once "../../../functions/pdo_connection.php"; 
    require_once "../../../functions/config.php"; 
 
    require_once "../../../functions/middleware.php";
    checkAuthentication();

    $method = $_SERVER['REQUEST_METHOD'];

    switch($method){
        case "POST":
    
            $user = json_decode(file_get_contents("php://input"));

            $base64Data =  $user->image;
         

            if(!is_string($base64Data)){
                echo "خطا داده نا معتبر";
                exit;
            }

            $data = explode (',', $base64Data);
            if(count($data) < 2){
                echo "خطا داده نامعتبر";
                exit;
            }

            $imageData = base64_decode($data[1]);
        
            if($imageData === false){
                echo "خطا خطای decode";
                exit;
            }
      
            print_r(saveImages($imageData, "\back-end\\tables\megaMenu\menuImage\uploadImage\\"));


         
        }

            
                    

    

?>