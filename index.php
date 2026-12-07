<?php
session_start();

require_once __DIR__ . "/config/Autoloader.php";
Autoloader::register();

if (isset($_GET['action']) && $_GET['action'] != '') {
    $action = $_GET['action'];
} else {
    $action = 'accueil';
}

$router = new Router();
$router->executer($action);
