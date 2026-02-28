<?php 
    require_once "../../../functions/pdo_connection.php";
    require_once "../../../functions/configEdit.php"; 
    require_once "../../../functions/check_session.php";


     $method = $_SERVER['REQUEST_METHOD'];

        switch($method){
          
            case "PUT": 
                $user = json_decode(file_get_contents("php://input"));
   
                if(isset($user->title) && strlen($user->title) > 0 ){

                    if($user->title !== $user->titleOld){
                
                        $item =  readTable ('asus', "SELECT * FROM asus.menu WHERE title = ?", $single = true, $execute = [$user->titleOld]);
                 
                        if($item){
                            http_response_code(409);
                            echo json_encode(['message' => "repeat title change ????"]);
                            break;
                        }
                    }
                    break;
                }
                else {
                    http_response_code(400);
                    echo json_encode(['message' => "not title ????"]);
                    break;
                }
        }
?>