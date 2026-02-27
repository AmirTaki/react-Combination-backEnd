<?php 
   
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
                            
                            if($user->emailOld === $user->email){
                                $response = operationsDatabase("reactCombination", "UPDATE users SET name = ? WHERE email = ?", $execute = [$user->username,  $user->emailOld]);
                                echo json_encode($response);
                                break;
                            }   
                            else {
                                $readAccount = readTable("reactCombination", 'SELECT * FROM users WHERE email = ?', true, [$user->email]);  
                                if(!$readAccount){
                                    $response = operationsDatabase("reactCombination", "UPDATE users SET name = ?, email = ? WHERE email = ?", $execute = [$user->username, $user->email, $user->emailOld]);
                                    echo json_encode($response);
                                    break;
                                }
                                else {
                                    http_response_code(409); // Unprocessable Entity
                                    echo json_encode(["message" => "email repeat"]);
                                    exit();
                                }
                            }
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
                            $passowrdHash =  password_hash($user->password, PASSWORD_DEFAULT);
                            if($user->emailOld === $user->email){
                                $response = operationsDatabase("reactCombination", "UPDATE users SET name = ?, password = ? WHERE email = ?", $execute = [$user->username, $passowrdHash, $user->emailOld]);
                                echo json_encode($response);
                                break;
                            }   
                            else {
                                $readAccount = readTable("reactCombination", 'SELECT * FROM users WHERE email = ?', true, [$user->email]);  
                                if(!$readAccount){
                                    $response = operationsDatabase("reactCombination", "UPDATE users SET name = ?, email = ?, password = ? WHERE email = ?", $execute = [$user->username, $user->email, $passowrdHash, $user->emailOld]);
                                    echo json_encode($response);
                                    break;
                                }
                                else {
                                    http_response_code(409); // Unprocessable Entity
                                    echo json_encode(["message" => "email repeat"]);
                                    exit();
                                }
                            }
                        }
                        else {
                            http_response_code(300); // Unprocessable Entity
                            echo json_encode(["message" => "invalid data"]);
                            exit();
                        }
                    }             
                    
        }
?>