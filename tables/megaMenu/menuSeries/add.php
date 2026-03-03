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
                isset($user->series) && $user->series !== "" and
                isset($user->list)  && $user->list !== "" and
                isset($user->title) && $user->title !== ""
            ){
                $checkList = readTable("reactCombination", 'SELECT * FROM reactCombination.menulist  WHERE list = ? ', true, [$user->list]);
                if($checkList){

                    $checkTitle = readTable("reactCombination", 'SELECT * FROM reactCombination.menu  WHERE title = ? ', true, [$user->title]);
                    if($checkTitle){

                        $checkSeries = readTable("reactCombination", 'SELECT * FROM reactCombination.menuseries  WHERE list = ? and title = ? and series = ?', true, [$user->list, $user->title, $user->series]);
                        if(!$checkSeries){
                            $response =  operationsDatabase("reactCombination", "INSERT INTO reactCombination.menuseries SET title = ?, list = ?, series = ?, created_at = NOW();", $execute = [$user->title, $user->list, $user->series]);
                            echo json_encode($response);
                            break;
                        }
                        else {
                            http_response_code(415);
                            echo json_encode(["message" => "name series repeat ??? change name series !!!"]);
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
                echo json_encode(["message" => "title & list & series  is requierd !!"]);
                exit();
            }

    }
?>