<?php
require_once __DIR__ . "/Controller.php";
require_once __DIR__ . "/../models/Vaisseau.php";

class VaisseauController extends Controller
{
    private $vaisseauModel;

    public function __construct()
    {
        parent::__construct();
        $this->vaisseauModel = new Vaisseau($this->pdo);
    }

    public function liste()
    {
        $vaisseaux = $this->vaisseauModel->getAll();
        require __DIR__ . "/../views/vaisseaux/liste.php";
    }

    public function detail()
    {
        $vaisseau = $this->vaisseauModel->getById((int) $_GET['id']);
        require __DIR__ . "/../views/vaisseaux/detail.php";
    }

    public function ajouter()
    {
        $this->verifierAdmin();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->vaisseauModel->create([
                ':nom'      => $_POST['nom'],
                ':type'     => $_POST['type'],
                ':capacite' => $_POST['capacite'],
                ':image'    => $this->uploadImage('vaisseaux', 'vaisseau')
            ]);
            $this->redirection('vaisseauListe');
        }
        require __DIR__ . "/../views/vaisseaux/ajouter.php";
    }

    public function modifier()
    {
        $this->verifierAdmin();
        $id = (int) $_GET['id'];
        $vaisseau = $this->vaisseauModel->getById($id);

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->vaisseauModel->update([
                ':nom'      => $_POST['nom'],
                ':type'     => $_POST['type'],
                ':capacite' => $_POST['capacite'],
                ':image'    => $this->uploadImage('vaisseaux', 'vaisseau', $vaisseau['image']),
                ':id'       => $id
            ]);
            $this->redirection('vaisseauListe');
        }
        require __DIR__ . "/../views/vaisseaux/modifier.php";
    }

    public function supprimer()
    {
        $this->verifierAdmin();
        $this->vaisseauModel->delete((int) $_GET['id']);
        $this->redirection('vaisseauListe');
    }
}
