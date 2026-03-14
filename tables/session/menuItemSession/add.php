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
                isset($user->item) && $user->item !== ""
            ){
                $checkTitle = readTable("reactCombination", 'SELECT * FROM reactCombination.menusession  WHERE title = ?', true, [$user->title]);
                if($checkTitle){
                    $checkList = readTable("reactCombination", 'SELECT * FROM reactCombination.menuItemSession  WHERE item = ? and title = ?', true, [$user->item, $user->title]);
                    if(!$checkList){
                        $response =  operationsDatabase("reactCombination", "INSERT INTO reactCombination.menuItemSession SET title = ?, item = ?, created_at = NOW();", $execute = [$user->title, $user->item]);
                        echo json_encode($response);
                        break;
                    }
                    else {
                        http_response_code(415);
                        echo json_encode(["message" => "name item repeat ??? change name list !!!"]);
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
                echo json_encode(["message" => "title &  item is requierd !!"]);
                exit();
            }
    }
?>
