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
                isset($user->title) && $user->title !== "" and
                isset($user->list) && $user->list !== ""
            ){
                $checkTitle = readTable("reactCombination", 'SELECT * FROM reactCombination.menu  WHERE title = ?', true, [$user->title]);
                if($checkTitle){
                    $checkList = readTable("reactCombination", 'SELECT * FROM reactCombination.menulist  WHERE list = ? and title = ?', true, [$user->list, $user->title]);
                    if(!$checkList){
                        $response =  operationsDatabase("reactCombination", "INSERT INTO reactCombination.menulist SET title = ?, list = ?, created_at = NOW();", $execute = [$user->title, $user->list]);
                        echo json_encode($response);
                        break;
                    }
                    else {
                        http_response_code(415);
                        echo json_encode(["message" => "name list repeat ??? change name list !!!"]);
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
                echo json_encode(["message" => "title & list  is requierd !!"]);
                exit();
            }
    }
?>


         <!-- $readAccount = readTable("reactCombination", 'SELECT * FROM reactCombination.menulist  WHERE title = ?', true, [$user->title]);
                if($readAccount){
                    $check = readTable('reactCombination', 'SELECT * FROM reactCombination.menulist WHERE list = ?', true , [$user->list]); 
                    
                    if(!$check){
                        $response =  operationsDatabase("reactCombination", "INSERT INTO reactCombination.menulist SET title = ?, list = ?, created_at = NOW();", $execute = [$user->title, $user->list]);
                        echo json_encode($response);
                        break;
                    }
                    else {
                        http_response_code(415); // email repeat
                        echo json_encode(["message" => "name list repeat ??? change name list !!!"]);
                        exit();
                    }
                }
                else {
               
                } -->