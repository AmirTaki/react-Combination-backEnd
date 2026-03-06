<?php

    require_once "../../../functions/pdo_connection.php"; 
    require_once "../../../functions/config.php"; 
 
    require_once "../../../functions/middleware.php";
    checkAuthentication();


    $method = $_SERVER['REQUEST_METHOD'];

    switch($method){
        case "POST":
    
            $user = json_decode(file_get_contents("php://input"));
            if(
                isset($user->title) && $user->title !== "" and
                isset($user->list)  && $user->list !== "" and
                isset($user->body) && $user->body !== "" and 
                isset($user->image) && $user->image !== "" 
            ){
                // check list in menuList
                $checkList = readTable("reactCombination", 'SELECT * FROM reactCombination.menulist  WHERE list = ? ', true, [$user->list]);
                if($checkList){

                    // check title in menu
                    $checkTitle = readTable("reactCombination", 'SELECT * FROM reactCombination.menu  WHERE title = ? ', true, [$user->title]);
                    if($checkTitle){

                        $base64Data = $user->image;
                     
                        // check security image
                        $checkImage = checkFileImage($base64Data);
                        if($checkImage){
                          
                            // upload image 
                            $path = uploadImage($base64Data, "");
                          
                            // save to database
                            $response = operationsDatabase("reactCombination", "INSERT INTO reactCombination.menuimage SET title = ?, list = ?, body = ?, image = ?, created_at = NOW();", $execute = [$user->title, $user->list, $user->body, $path]);
                            echo json_encode($response);

                            // createToDataBase
                            break;    
                        }
                        else {
                            // http_response_code(405); 
                            // echo json_encode(["message" => "warning ??? call back project to panelAdmin login to projects !!"]);
                            // exit(); 
                        }
                        
                      
                        // print_r($checkImage);
                        // check security image:
                       
                     
                            // upload image   
                            // $path = uploadImage($base64Data, "");
                            // print_r($path);
                            // save to database
                            // $response = operationsDatabase("reactCombination", "INSERT INTO reactCombination.menuimage SET title = ?, list = ?, body = ?, image = ?, created_at = NOW();", $execute = [$user->title, $user->list, $user->body, $path]);
                            // echo json_encode($response);
                                       
                            
                        
                            
                
                            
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