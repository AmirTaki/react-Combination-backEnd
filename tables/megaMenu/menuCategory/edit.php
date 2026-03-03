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