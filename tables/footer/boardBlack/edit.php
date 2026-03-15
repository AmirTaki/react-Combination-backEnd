<?php 
    require_once "../../../functions/pdo_connection.php";
    require_once "../../../functions/configEdit.php"; 
    require_once "../../../functions/check_session.php";


    $method = $_SERVER['REQUEST_METHOD'];

        switch($method){
          
            case "PUT": 
                $user = json_decode(file_get_contents("php://input"));
   
                if(isset($user->title) && strlen($user->title) > 0 ){
                  
                    if($user->title === $user->titleOld){
                        $response =  operationsDatabase('reactCombination', "UPDATE reactCombination.boardBlackFooter SET title = ?, updated_at = NOW() WHERE title = ?", $execute = [$user->title, $user->titleOld]);
                        echo json_encode($response);
                        break;  
                    }
                    
                    else {
                        $item =  readTable ('reactCombination', "SELECT * FROM reactCombination.boardBlackFooter WHERE title = ?", $single = true, $execute = [$user->title]);
                        if(!$item){
                            $response =  operationsDatabase('reactCombination', "UPDATE reactCombination.boardBlackFooter SET title = ?, updated_at = NOW() WHERE title = ?", $execute = [$user->title, $user->titleOld]);
                            echo json_encode($response);
                            break;
                        }
                        else {
                            http_response_code(409);
                            echo json_encode(['message' => "repeat title change ????"]);
                            break;
                        }
                    }

                }
                else {
                    http_response_code(400);
                    echo json_encode(['message' => "not title ????"]);
                    break;
                }
        }
?>