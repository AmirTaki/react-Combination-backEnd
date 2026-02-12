<?php 
// create dataBase

function createDataBase ($name) {
    $serverName = "localhost";
    $userName = 'root';
    $password: '';
    try{
        $options = array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ);
        $connection = new PDO ("mysql:host=$serverName", $userName, $password, $options);
        $sql = "CREATE DATABASE  $name";
        $connection->exec($sql);   
    }
    catch(PDOException $error){
        return "warning: ". $error->getMessage();
    }
}

?>