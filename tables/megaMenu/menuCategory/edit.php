<?php 
    require_once "../../../functions/pdo_connection.php";
    require_once "../../../functions/configEdit.php"; 
    require_once "../../../functions/check_session.php";


    $method = $_SERVER['REQUEST_METHOD'];

    switch($method){
        case "PUT":
            $user = json_decode(file_get_contents("php://input"));
            if(
                isset($user->category) && strlen($user->category) > 0 and
                isset($user->list) && strlen($user->list) > 0 and
                isset($user->title) && strlen($user->title) > 0
            ){
                $checkList = readTable("reactCombination", 'SELECT * FROM reactCombination.menulist  WHERE list = ? ', true, [$user->list]);
                if($checkList){

                    $checkTitle = readTable("reactCombination", 'SELECT * FROM reactCombination.menu  WHERE title = ? ', true, [$user->title]);
                    if($checkTitle){
                        if($user->title === $user-> titleOld && $user->list === $user->listOld && $user->category === $user->categoryOld){
                            $response = operationsDatabase("reactCombination", "UPDATE reactCombination.menucategory SET category = ?, title = ?, list = ?, sign = ?, updated_at = NOW() WHERE id = ?", $execute = [$user->category, $user->title, $user->list, $user->sign, $user->id]);
                            echo json_encode($response);
                            break;
                        }   
                        else {
                            $checkCategory = readTable("reactCombination", 'SELECT * FROM reactCombination.menucategory  WHERE list = ? and title = ? and category = ?', true, [$user->list, $user->title, $user->category]);
                            
                            if(!$checkCategory){
                                $response = operationsDatabase("reactCombination", "UPDATE reactCombination.menucategory SET category = ?, title = ?, list = ?, sign = ?, updated_at = NOW() WHERE id = ?", $execute = [$user->category, $user->title, $user->list, $user->sign, $user->id]);
                                echo json_encode($response);
                                break;
                            }
                            else {
                                http_response_code(415);
                                echo json_encode(["message" => "name category repeat ??? change name category !!!"]);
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

                print_r('ok');
                break;
            }
            else {
                http_response_code(400);
                echo json_encode(['message' => "not title && not list  && not category ????"]);
                break;
            }
    }
?>