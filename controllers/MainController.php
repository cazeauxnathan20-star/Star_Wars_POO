<?php
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../models/Film.php";
require_once __DIR__ . "/../models/Personnage.php";

class MainController
{
    public function index(): void
    {
        $pdo = getConnexion();
        $films = (new Film($pdo))->getAll();
        $personnages = (new Personnage($pdo))->getAll();

        require __DIR__ . "/../views/index.php";
    }
}
