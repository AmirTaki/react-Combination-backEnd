<?php 

$address = "http://localhost/project-react-Combination/"
define("BASE_URL", $address);

// --------------------------------------------------------------------------------------------------------------

// function redirect


function redirect($url){
    header('Location:'. trim(BASE_URL,'/ '). '/' . trim($url, '/ '));
    exit;

}

// --------------------------------------------------------------------------------------------------------------

// function asset

function asset($file){
    return trim (BASE_URL, '/ ') . '/' . trim($file, '/ ');
}

// --------------------------------------------------------------------------------------------------------------

// function url

function url($url){
    return trim (BASE_URL, '/ ') . '/' . trim($url, '/ ');
}

// --------------------------------------------------------------------------------------------------------------

// function view

function dd($var){

    echo '<pre>';
    
    var_dump ($var);
    
    exit;
}