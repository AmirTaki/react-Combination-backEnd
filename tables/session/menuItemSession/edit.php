<?php 
    require_once "../../../functions/pdo_connection.php";
    require_once "../../../functions/configEdit.php"; 
    require_once "../../../functions/check_session.php";


    $method = $_SERVER['REQUEST_METHOD'];

    switch($method){
        case "PUT":
            $user = json_decode(file_get_contents("php://input"));
            if(
                isset($user->item) && strlen($user->item) > 0 and
                isset($user->title) && strlen($user->title) > 0
            ){
                $checkTitle = readTable("reactCombination", 'SELECT * FROM reactCombination.menusession  WHERE title = ?', true, [$user->title]);
                if($checkTitle){

                    if($user->title === $user->titleOld && $user->item === $user->itemOld){
                        $response =  operationsDatabase('reactCombination', "UPDATE reactCombination.menuItemSession SET title = ?, item = ? ,updated_at = NOW() WHERE id = ?", $execute = [$user->title, $user->item, $user->id]);
                        echo json_encode($response);
                        break;
                    }
                    else {
                        $checkList = readTable("reactCombination", 'SELECT * FROM reactCombination.menuItemSession  WHERE item = ? and title = ?', true, [$user->item, $user->title]);
                        if(!$checkList){
                            $response =  operationsDatabase('reactCombination', "UPDATE reactCombination.menuItemSession SET title = ?, item = ? ,updated_at = NOW() WHERE id = ?", $execute = [$user->title, $user->item, $user->id]);
                            echo json_encode($response);
                            break;
                        }
                        else {
                            http_response_code(415);
                            echo json_encode(["message" => "name item repeat ??? change name item !!!"]);
                            exit();
                        }
                    }
                }
                else {
                    http_response_code(405); 
                    echo json_encode(["message" => "warning ??? call back project to panelAdmin login to projects !!"]);
                    exit(); 
                }
            }
            else {
                http_response_code(400);
                echo json_encode(['message' => "not title && not item ????"]);
                break;
            }

    }

?>