<?php 
    require_once "../../../functions/pdo_connection.php";
    require_once "../../../functions/configEdit.php"; 
    require_once "../../../functions/check_session.php";


    $method = $_SERVER['REQUEST_METHOD'];

    switch($method){
        case "PUT":
            $user = json_decode(file_get_contents("php://input"));
            if(
                isset($user->list) && strlen($user->list) > 0 and
                isset($user->title) && strlen($user->title) > 0
            ){
                $checkTitle = readTable("reactCombination", 'SELECT * FROM reactCombination.menu  WHERE title = ?', true, [$user->title]);
                if($checkTitle){

                    if($user->title === $user->titleOld && $user->list === $user->listOld){
                        $response =  operationsDatabase('reactCombination', "UPDATE reactCombination.menulist SET title = ?, list = ? ,updated_at = NOW() WHERE id = ?", $execute = [$user->title, $user->list, $user->id]);
                        echo json_encode($response);
                        break;
                    }
                    else {
                        $checkList = readTable("reactCombination", 'SELECT * FROM reactCombination.menulist  WHERE list = ? and title = ?', true, [$user->list, $user->title]);
                        if(!$checkList){
                            $response =  operationsDatabase('reactCombination', "UPDATE reactCombination.menulist SET title = ?, list = ? ,updated_at = NOW() WHERE id = ?", $execute = [$user->title, $user->list, $user->id]);
                            echo json_encode($response);
                            break;
                        }
                        else {
                            http_response_code(415);
                            echo json_encode(["message" => "name list repeat ??? change name list !!!"]);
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
                echo json_encode(['message' => "not title && not list ????"]);
                break;
            }

    }

?>