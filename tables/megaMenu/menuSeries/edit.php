<?php 
    require_once "../../../functions/pdo_connection.php";
    require_once "../../../functions/configEdit.php"; 
    require_once "../../../functions/check_session.php";


    $method = $_SERVER['REQUEST_METHOD'];

    switch($method){
        case "PUT":
            $user = json_decode(file_get_contents("php://input"));
            if(
                isset($user->series) && strlen($user->series) > 0 and
                isset($user->list) && strlen($user->list) > 0 and
                isset($user->title) && strlen($user->title) > 0
            ){
                $checkList = readTable("reactCombination", 'SELECT * FROM reactCombination.menulist  WHERE list = ? ', true, [$user->list]);
                if($checkList){

                    $checkTitle = readTable("reactCombination", 'SELECT * FROM reactCombination.menu  WHERE title = ? ', true, [$user->title]);
                    if($checkTitle){
                        if($user->title === $user-> titleOld && $user->list === $user->listOld && $user->series === $user->seriesOld){
                            $response = operationsDatabase("reactCombination", "UPDATE reactCombination.menuseries SET series = ?, title = ?, list = ?, updated_at = NOW() WHERE id = ?", $execute = [$user->series, $user->title, $user->list, $user->id]);
                            echo json_encode($response);
                            break;
                        }   
                        else {
                            $checkCategory = readTable("reactCombination", 'SELECT * FROM reactCombination.menuseries  WHERE list = ? and title = ? and series = ?', true, [$user->list, $user->title, $user->series]);
                            
                            if(!$checkCategory){
                                $response = operationsDatabase("reactCombination", "UPDATE reactCombination.menuseries SET series = ?, title = ?, list = ?, updated_at = NOW() WHERE id = ?", $execute = [$user->series, $user->title, $user->list, $user->id]);
                                echo json_encode($response);
                                break;
                            }
                            else {
                                http_response_code(415);
                                echo json_encode(["message" => "name series repeat ??? change name series !!!"]);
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
                    http_response_code(405); 
                    echo json_encode(["message" => "warning ??? call back project to panelAdmin login to projects !!"]);
                    exit();  
                }
            }
            else {
                http_response_code(400);
                echo json_encode(['message' => "not series && not list  && not series ????"]);
                break;
            }
    }
?>