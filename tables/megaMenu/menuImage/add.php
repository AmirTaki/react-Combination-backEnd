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
                isset($_POST['title']) and $_POST['title'] !== "" && 
                isset($_POST['body']) and $_POST['body'] !== "" && 
                isset($_POST['list']) and $_POST['list'] !== "" 
            ){
                // check list
                $checkList = readTable("reactCombination", 'SELECT * FROM reactCombination.menulist  WHERE list = ? ', true, [$_POST['list']]);
                if($checkList){

                    // check title
                    $checkTitle = readTable("reactCombination", 'SELECT * FROM reactCombination.menu  WHERE title = ? ', true, [$_POST['title']]);
                    if($checkTitle){    
                        
                        // check security image
                        $checkImg = checkImageMultipart('image');
                        if($checkImg){
                            // :\xampp\htdocs\project-react-Combination
                            // /back-end/tables/megaMenu/menuImage/uploadImage/
                            uploadImageMultipart('image',"/back-end/tables/megaMenu/menuImage/uploadImage/");
                            // print_r($_FILES['image']);
                            // print_r($_POST['title']);
                            // print_r($_POST['body']);
                            // print_r($_POST['list']);
                            break;
                        }
                        else {
                            http_response_code(405); 
                            echo json_encode(["message" => "warning ??? call back project to panelAdmin login to projects !!"]);
                            exit();    
                        }

                    }
                    else {
                        http_response_code(405); 
                        echo json_encode(["message" => "warning ??? call back project to panelAdmin login to projects !!"]);
                        exit();    
                    }
                }
                else {
                    http_response_code(405); 
                    echo json_encode(["message" => "warning ??? call back project to panelAdmin login to projects !!"]);
                    exit(); 
                }
            }
            else {
                http_response_code(422); 
                echo json_encode(["message" => "title & list & body & image  is requierd !!"]);
                exit();
            }
    }
    
?>
