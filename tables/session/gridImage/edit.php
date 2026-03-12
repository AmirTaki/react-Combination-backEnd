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
                isset($_POST['link']) and $_POST['link'] !== "" 

            ){
                if(isset($_FILES['image']) and $_FILES['image']['name'] !== "" and $_FILES['image']['error'] == 0 ){
                    
                    // check security image
                    $checkImg = checkImageMultipart('image');
                    if($checkImg){
                        
                        // upload image
                        $path = uploadImageMultipart('image',"/back-end/tables/session/gridImage/uploadImage/");
                        if($path){

                            // delete image back 
                            deleteFiles($_POST['backImg']);
                            
                            // update database with image
                            $response = operationsDatabase("reactCombination", "UPDATE reactCombination.gridImage SET title = ?, body =?, link = ?, image = ?, updated_at = NOW() WHERE id = ?", $execute = [$_POST['title'], $_POST['body'], $_POST['link'], $path, $_POST['id']]);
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
                    $response = operationsDatabase("reactCombination", "UPDATE reactCombination.gridImage SET  title = ?, body = ?, link = ?, updated_at = NOW() WHERE id = ?", $execute = [$_POST['title'], $_POST['body'], $_POST['link'],  $_POST['id']]);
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