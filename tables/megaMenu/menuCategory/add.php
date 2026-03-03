<?php

    require_once "../../../functions/pdo_connection.php"; 
    require_once "../../../functions/config.php"; 
 
    require_once "../../../functions/middleware.php";
    checkAuthentication();

    $method = $_SERVER['REQUEST_METHOD'];

    switch($method){
        case "POST":
            $user = json_decode(file_get_contents('php://input'));

            if(
                isset($user->category) && $user->category !== "" and
                isset($user->list)  && $user->list !== "" and
                isset($user->title) && $user->title !== ""
            ){
                $checkList = readTable("reactCombination", 'SELECT * FROM reactCombination.menulist  WHERE list = ? ', true, [$user->list]);
                if($checkList){

                    $checkTitle = readTable("reactCombination", 'SELECT * FROM reactCombination.menu  WHERE title = ? ', true, [$user->title]);
                    if($checkTitle){

                        $checkCategory = readTable("reactCombination", 'SELECT * FROM reactCombination.menucategory  WHERE list = ? and title = ? and category = ?', true, [$user->list, $user->title, $user->category]);
                        if(!$checkCategory){
                            $response =  operationsDatabase("reactCombination", "INSERT INTO reactCombination.menucategory SET title = ?, list = ?, category = ?,sign = ?, created_at = NOW();", $execute = [$user->title, $user->list, $user->category, $user->sign]);
                            echo json_encode($response);
                            break;
                        }
                        else {
                            http_response_code(415);
                            echo json_encode(["message" => "name category repeat ??? change name category !!!"]);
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
                echo json_encode(["message" => "title & list & category  is requierd !!"]);
                exit();
            }

    }
?>