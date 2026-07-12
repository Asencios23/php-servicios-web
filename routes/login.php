<?php

require_once __DIR__ . "/../controllers/logincontroller.php";

$metodo = $_SERVER["REQUEST_METHOD"];

switch($metodo){

    case "POST":

        LoginController::login();

    break;

}