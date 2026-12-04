<?php
require_once __DIR__ . "/Controller.php";
require_once __DIR__ . "/../models/Personnage.php";
require_once __DIR__ . "/../models/Espece.php";
require_once __DIR__ . "/../models/Planete.php";

class PersonnageController extends Controller
{
    private $personnageModel;

    public function __construct()
    {
        parent::__construct();
        $this->personnageModel = new Personnage($this->pdo);
    }

    public function liste()
    {
        $searchTerm = "";
        if (isset($_GET['search'])) {
            $searchTerm = trim($_GET['search']);
        }

        if ($searchTerm != "") {
            $personnages = $this->personnageModel->search($searchTerm);
        } else {
            $personnages = $this->personnageModel->getAll();
        }

        require __DIR__ . "/../views/personnages/liste.php";
    }

    public function detail()
    {
        $personnage = $this->personnageModel->getById((int) $_GET['id']);
        require __DIR__ . "/../views/personnages/detail.php";
    }

    public function ajouter()
    {
        $this->verifierAdmin();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $image = $this->uploadImage('personnages', 'perso');

            $this->personnageModel->create([
                ':nom'            => $_POST['nom'],
                ':prenom'         => $_POST['prenom'],
                ':date_naissance' => $_POST['date_naissance'],
                ':id_espece'      => $_POST['id_espece'],
                ':id_planete'     => $_POST['id_planete'],
                ':image'          => $image
            ]);
            $this->redirection('personnageListe');
        }

        $especeModel = new Espece($this->pdo);
        $planeteModel = new Planete($this->pdo);
        $especes = $especeModel->getAll();
        $planetes = $planeteModel->getAll();

        require __DIR__ . "/../views/personnages/ajouter.php";
    }

    public function modifier()
    {
        $this->verifierAdmin();
        $id = (int) $_GET['id'];
        $personnage = $this->personnageModel->getById($id);

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $image = $this->uploadImage('personnages', 'perso', $personnage['image']);

            $this->personnageModel->update([
                ':nom'            => $_POST['nom'],
                ':prenom'         => $_POST['prenom'],
                ':date_naissance' => $_POST['date_naissance'],
                ':id_espece'      => $_POST['id_espece'],
                ':id_planete'     => $_POST['id_planete'],
                ':image'          => $image,
                ':id'             => $id
            ]);
            $this->redirection('personnageListe');
        }

        $especeModel = new Espece($this->pdo);
        $planeteModel = new Planete($this->pdo);
        $especes = $especeModel->getAll();
        $planetes = $planeteModel->getAll();

        require __DIR__ . "/../views/personnages/modifier.php";
    }

    public function supprimer()
    {
        $this->verifierAdmin();
        $this->personnageModel->delete((int) $_GET['id']);
        $this->redirection('personnageListe');
    }
}
