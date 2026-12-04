<?php
require_once __DIR__ . "/Controller.php";
require_once __DIR__ . "/../models/Film.php";
require_once __DIR__ . "/../models/Personnage.php";

class MainController extends Controller
{
    public function index()
    {
        $filmModel = new Film($this->pdo);
        $personnageModel = new Personnage($this->pdo);

        $films = $filmModel->getAll();
        $personnages = $personnageModel->getAll();

        require __DIR__ . "/../views/index.php";
    }
}
