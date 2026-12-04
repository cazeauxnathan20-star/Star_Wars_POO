<?php
require_once __DIR__ . "/Controller.php";
require_once __DIR__ . "/../models/Affiliation.php";

class AffiliationController extends Controller
{
    private $affiliationModel;

    public function __construct()
    {
        parent::__construct();
        $this->affiliationModel = new Affiliation($this->pdo);
    }

    public function liste()
    {
        $affiliations = $this->affiliationModel->getAll();
        require __DIR__ . "/../views/affiliations/liste.php";
    }

    public function detail()
    {
        $affiliation = $this->affiliationModel->getById((int) $_GET['id']);
        require __DIR__ . "/../views/affiliations/detail.php";
    }

    public function ajouter()
    {
        $this->verifierAdmin();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->affiliationModel->create([':nom' => $_POST['nom']]);
            $this->redirection('affiliationListe');
        }
        require __DIR__ . "/../views/affiliations/ajouter.php";
    }

    public function modifier()
    {
        $this->verifierAdmin();
        $id = (int) $_GET['id'];

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->affiliationModel->update([
                ':nom' => $_POST['nom'],
                ':id'  => $id
            ]);
            $this->redirection('affiliationListe');
        }

        $affiliation = $this->affiliationModel->getById($id);
        require __DIR__ . "/../views/affiliations/modifier.php";
    }

    public function supprimer()
    {
        $this->verifierAdmin();
        $this->affiliationModel->delete((int) $_GET['id']);
        $this->redirection('affiliationListe');
    }
}
