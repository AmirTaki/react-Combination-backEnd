<?php
    require_once "../../../functions/pdo_connection.php";
    require_once "../../../functions/configEdit.php"; 
    require_once "../../../functions/check_session.php";


    $method = $_SERVER['REQUEST_METHOD'];

    switch($method){
        case "POST":
            if(
                isset($_POST['title']) and $_POST['title'] !== "" &&
                isset($_POST['body']) and $_POST['body'] !== "" &&
                isset($_POST['price']) and $_POST['price'] >= 0 

            ){
                if(isset($_FILES['image']) and $_FILES['image']['name'] !== "" and $_FILES['image']['error'] == 0 ){
                    print_r('image');
                    break;
                }
                else {
                    // update database not image
                    $response = operationsDatabase("reactCombination", "UPDATE reactCombination.scrollslider SET  title = ?, body = ?, price = ?, updated_at = NOW() WHERE id = ?", $execute = [$_POST['title'], $_POST['body'], $_POST['price'],  $_POST['id']]);
                    echo json_encode($response);
                    break;
                }

            }
            else {
                http_response_code(422); 
                echo json_encode(["message" => "title & body & price is requierd !!"]);
                exit(); 
            }
    }

?>