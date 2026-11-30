<?php
require_once __DIR__ . "/controllers/RouterControllers.php";

$action = $_GET['action'] ?? 'defaut';
if (!is_string($action)) {
    http_response_code(404);
    echo "<h1>404 - Action introuvable</h1>";
    exit;
}

dispatchAction($action);
