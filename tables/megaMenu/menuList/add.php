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
                isset($user->list) && $user->list !== ""
            ){
                $readAccount = readTable("reactCombination", 'SELECT * FROM reactCombination.menulist  WHERE title = ?', true, [$user->title]);
                if($readAccount){
                    print_r('ok');
                    break;
                }
                else {
                    // print_r('o');
                    $response =  operationsDatabase("reactCombination", "INSERT INTO reactCombination.menulist SET title = ?, list = ?, created_at = NOW();", $execute = [$user->title, $user->list]);
                    echo json_encode($response);
                    break;
                }

            }

            else {
                http_response_code(422); // email repeat
                echo json_encode(["message" => "title & list  is requierd !!"]);
                exit();
            }
    }
?>