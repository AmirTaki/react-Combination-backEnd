<?php 
    require_once "../../../functions/pdo_connection.php";
    require_once "../../../functions/configEdit.php"; 
    require_once "../../../functions/check_session.php";


    $method = $_SERVER['REQUEST_METHOD'];

        switch($method){
          
            case "PUT": 
                $user = json_decode(file_get_contents("php://input"));
   
                if(
                    isset($user->title) && strlen($user->title) > 0 and
                    isset($user->body) && strlen($user->body) > 0 and
                    isset($user->description) && strlen($user->description) > 0 

                ){
                    $path = explode("/", $_SERVER['REQUEST_URI']);
                    if(isset($path[7]) && is_numeric($path[7])){
                        $response =  operationsDatabase('reactCombination', "UPDATE reactCombination.advertBoard SET title = ?, body = ?, description = ?, updated_at = NOW() WHERE id = ?", $execute = [$user->title, $user->body, $user->description, $path[7] ]);
                        echo json_encode($response);
                        break;  
                    }
                    else {
                        http_response_code(405);
                        echo json_encode(['message' => "callBack to panelAdmin !!!??"]);
                        break;
                    }
            
                }
                else {
                    http_response_code(400);
                    echo json_encode(['message' => "not title & not body & not description ????"]);
                    break;
                }
        }
?>