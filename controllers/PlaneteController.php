<?php
require_once __DIR__ . "/Controller.php";
require_once __DIR__ . "/../models/Planete.php";

class PlaneteController extends Controller
{
    private $planeteModel;

    public function __construct()
    {
        parent::__construct();
        $this->planeteModel = new Planete($this->pdo);
    }

    public function liste()
    {
        $planetes = $this->planeteModel->getAll();
        require __DIR__ . "/../views/planetes/liste.php";
    }

    public function detail()
    {
        $planete = $this->planeteModel->getById((int) $_GET['id']);
        require __DIR__ . "/../views/planetes/detail.php";
    }

    public function ajouter()
    {
        $this->verifierAdmin();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->planeteModel->create([
                ':nom'        => $_POST['nom'],
                ':climat'     => $_POST['climat'],
                ':population' => $_POST['population'],
                ':image'      => $this->uploadImage('planetes', 'planete')
            ]);
            $this->redirection('planeteListe');
        }
        require __DIR__ . "/../views/planetes/ajouter.php";
    }

    public function modifier()
    {
        $this->verifierAdmin();
        $id = (int) $_GET['id'];
        $planete = $this->planeteModel->getById($id);

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->planeteModel->update([
                ':nom'        => $_POST['nom'],
                ':climat'     => $_POST['climat'],
                ':population' => $_POST['population'],
                ':image'      => $this->uploadImage('planetes', 'planete', $planete['image']),
                ':id'         => $id
            ]);
            $this->redirection('planeteListe');
        }
        require __DIR__ . "/../views/planetes/modifier.php";
    }

    public function supprimer()
    {
        $this->verifierAdmin();
        $this->planeteModel->delete((int) $_GET['id']);
        $this->redirection('planeteListe');
    }
}
