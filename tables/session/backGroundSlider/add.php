<?php  
    require_once "../../../functions/pdo_connection.php"; 
    require_once "../../../functions/config.php"; 
 
    require_once "../../../functions/middleware.php";
    checkAuthentication();


    $method = $_SERVER['REQUEST_METHOD'];

    switch($method){
        case "POST":
            if(
                isset($_FILES['image']) and $_FILES['image']['name'] !== "" and $_FILES['image']['error'] == 0 &&
                isset($_POST['title']) and $_POST['title'] !== ""
            ){

                // check security image
                $checkImg = checkImageMultipart('image');
                if($checkImg){
                    print_r($_FILES['image']);
                    print_r($_POST['title']);
                    break;
                }
                else {
                    http_response_code(405); 
                    echo json_encode(["message" => "warning ??? call back project to panelAdmin login to projects !!"]);
                    exit();    
                }
            }
            else {
                http_response_code(422); 
                echo json_encode(["message" => "title & image  is requierd !!"]);
                exit(); 
            }
    }