<?php 
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
   
    require_once "../../functions/pdo_connection.php"; 
    
    require_once "../../functions/configEdit.php"; 
    
    require_once "../../functions/check_session.php"; 
    

    $method = $_SERVER['REQUEST_METHOD'];

        switch($method){
          
            case "PUT": 
                $user = json_decode(file_get_contents("php://input"));
                 
                    
                    if($user->editPassword == true){
                        if(
                            isset($user->username) and preg_match("/^[A-Za-z]*\s{1}[A-Za-z]*$/", $user->username) and 
                            isset($user->email) and preg_match("/^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/", $user->email)
                        ){
                            print_r('ok');
                            break;
                        }
                        else {
                            http_response_code(400); // Unprocessable Entity
                            echo json_encode(["message" => "invalid email & username"]);
                            exit();
                        }
                    }
                    else {
                        if(
                            isset($user->username) and preg_match("/^[A-Za-z]*\s{1}[A-Za-z]*$/", $user->username) and 
                            isset($user->email) and preg_match("/^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/", $user->email) and
                            isset($user->password) and preg_match("/^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*#?&])[A-Za-z\d@$!%*#?&]{8,}$/", $user->password)                 
                        ){
                         
                            break;
                        }
                        else {
                            http_response_code(300); // Unprocessable Entity
                            echo json_encode(["message" => "invalid data"]);
                            exit();
                        }
                    }


                    
                    // if($user->editPassword === true){
                    //     if(
                    //         isset($user->username) and preg_match("/^[A-Za-z]*\s{1}[A-Za-z]*$/", $user->username) and 
                    //         isset($user->email) and preg_match("/^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/", $user->email)
                    //     ){

                    //     }
                    //     else {
                    //         http_response_code(300); // Unprocessable Entity
                    //         echo json_encode(["message" => "invalidData"]);
                    //         exit();
                    //     }
                    // }
                
                    // if(
                    //     isset($user->username) and preg_match("/^[A-Za-z]*\s{1}[A-Za-z]*$/", $user->username) and 
                    //     isset($user->email) and preg_match("/^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/", $user->email) and
                    //     isset($user->password) and preg_match("/^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*#?&])[A-Za-z\d@$!%*#?&]{8,}$/", $user->password)                 
                    // ){
                    //     print_r('ok');
                    // }
                    // else {
                    //     http_response_code(100); // Unprocessable Entity
                    //     echo json_encode(["message" => "invalidData"]);
                    //     exit();
                    // }
                   
                    
        }
?>