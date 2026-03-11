<?php  
    require_once "../../../functions/pdo_connection.php"; 
    require_once "../../../functions/config.php"; 
 
    require_once "../../../functions/middleware.php";
    checkAuthentication();


    $method = $_SERVER['REQUEST_METHOD'];

    switch($method){
        case "POST":
            if(
                isset($_FILES['image']) and $_FILES['image']['name'] !== "" and $_FILES['image']['error'] == 0 &&
                isset($_POST['title']) and $_POST['title'] !== "" &&
                isset($_POST['body']) and $_POST['body'] !== "" &&
                isset($_POST['price']) and $_POST['price'] >= 0

            ){
                // check security image
                $checkImg = checkImageMultipart('image');
                if($checkImg){

                    // upload image
                    $path = uploadImageMultipart('image',"/back-end/tables/session/scrollSlider/uploadImage/");
                    if($path){
                     
                        // add to database
                        $response = operationsDatabase('reactCombination', "  INSERT INTO reactCombination.scrollslider SET title = ?, body = ?, price = ?, image = ?, created_at = NOW();", $execute = [$_POST['title'], $_POST['body'], $_POST['price'], $path]);
                        echo json_encode($response);
                        break;
                     
                    }
                    else {
                        http_response_code(404); 
                        echo json_encode(["message" => "warning ??? not upload image"]);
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
                http_response_code(422); 
                echo json_encode(["message" => "title & image & body & price is requierd !!"]);
                exit(); 
            }
    }