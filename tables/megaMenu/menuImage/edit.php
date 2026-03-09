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
                // check list
                $checkList = readTable("reactCombination", 'SELECT * FROM reactCombination.menulist  WHERE list = ? ', true, [$_POST['list']]);
                if($checkList){
                    
                    // check title
                    $checkTitle = readTable("reactCombination", 'SELECT * FROM reactCombination.menu  WHERE title = ? ', true, [$_POST['title']]);
                    if($checkTitle){  

                        // isset image 
                        if(isset($_FILES['image']) and $_FILES['image']['name'] !== "" and $_FILES['image']['error'] == 0 ){
                            
                            // check security image
                            $checkImg = checkImageMultipart('image');
                            if($checkImg){

                                // upload image
                                $path = uploadImageMultipart('image',"/back-end/tables/megaMenu/menuImage/uploadImage/");
                                if($path){

                                    // delete image back 
                                    deleteFiles($_POST['backImage']);

                                    // update database not image
                                    $response = operationsDatabase("reactCombination", "UPDATE reactCombination.menuimage SET body = ?, title = ?, list = ?,  image = ?, updated_at = NOW() WHERE id = ?", $execute = [$_POST['body'], $_POST['title'], $_POST['list'], $path, $_POST['id']]);
                                    echo json_encode($response);
                                    break;
                                }
                                else {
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
                            $response = operationsDatabase("reactCombination", "UPDATE reactCombination.menuimage SET body = ?, title = ?, list = ?, updated_at = NOW() WHERE id = ?", $execute = [$_POST['body'], $_POST['title'], $_POST['list'], $_POST['id']]);
                            echo json_encode($response);
                            break;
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
                echo json_encode(["message" => "title & list & body   is requierd !!"]);
                exit();
            }
        }
       
?>