<?php 
    require_once "../../../functions/pdo_connection.php";
    require_once "../../../functions/configEdit.php";  
    require_once "../../../functions/check_session.php";


    $method = $_SERVER['REQUEST_METHOD'];

    switch($method){
        case "DELETE":
            $path = explode("/", $_SERVER['REQUEST_URI']);

            if(isset($path[7]) && is_numeric($path[7])){
                $read = readTable ('reactCombination', "SELECT * FROM reactCombination.backgroundslider WHERE id = ?", $single = true, $execute = [$path[7]]);
                if($read){

                    deleteFiles($read->image);
                    $respose =  operationsDatabase('reactCombination', "DELETE FROM reactCombination.backgroundslider WHERE id = ?", $execute = [$path[7]]);
                    echo json_encode($respose);
                }  
                else {
                    http_response_code(404);
                    echo json_encode(['message' => 'not found item to dataBase table']);
                    exit();
                }
            }
    }

?>