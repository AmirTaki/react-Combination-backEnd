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
                    print_r($user);
                    break;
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