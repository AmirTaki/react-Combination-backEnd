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
                isset($_POST['price']) and $_POST['price'] >= 0 

            ){
                if(isset($_FILES['image']) and $_FILES['image']['name'] !== "" and $_FILES['image']['error'] == 0 ){
                    
                    // check security image
                    $checkImg = checkImageMultipart('image');
                    if($checkImg){
                        
                        // upload image
                        $path = uploadImageMultipart('image',"/back-end/tables/session/scrollslider/uploadImage/");
                        if($path){

                            // delete image back 
                            deleteFiles($_POST['backImg']);
                            
                            // update database with image
                            $response = operationsDatabase("reactCombination", "UPDATE reactCombination.scrollslider SET title = ?, body =?, price = ?, image = ?, updated_at = NOW() WHERE id = ?", $execute = [$_POST['title'], $_POST['body'], $_POST['price'], $path, $_POST['id']]);
                            echo json_encode($response);
                            break;
                        }
                        else{
                            http_response_code(404); 
                            echo json_encode(["message" => "warning ??? not upload image"]);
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
                    // update database not image
                    $response = operationsDatabase("reactCombination", "UPDATE reactCombination.scrollslider SET  title = ?, body = ?, price = ?, updated_at = NOW() WHERE id = ?", $execute = [$_POST['title'], $_POST['body'], $_POST['price'],  $_POST['id']]);
                    echo json_encode($response);
                    break;
                }

            }
            else {
                http_response_code(422); 
                echo json_encode(["message" => "title & body & price is requierd !!"]);
                exit(); 
            }
    }

?>