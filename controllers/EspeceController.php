<?php
require_once __DIR__ . "/Controller.php";
require_once __DIR__ . "/../models/Espece.php";

class EspeceController extends Controller
{
    private $especeModel;

    public function __construct()
    {
        parent::__construct();
        $this->especeModel = new Espece($this->pdo);
    }

    public function liste()
    {
        $especes = $this->especeModel->getAll();
        require __DIR__ . "/../views/especes/liste.php";
    }

    public function detail()
    {
        $espece = $this->especeModel->getById((int) $_GET['id']);
        require __DIR__ . "/../views/especes/detail.php";
    }

    public function ajouter()
    {
        $this->verifierAdmin();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->especeModel->create([
                ':nom'         => $_POST['nom'],
                ':description' => $_POST['description'],
                ':image'       => $this->uploadImage('especes', 'espece')
            ]);
            $this->redirection('especeListe');
        }
        require __DIR__ . "/../views/especes/ajouter.php";
    }

    public function modifier()
    {
        $this->verifierAdmin();
        $id = (int) $_GET['id'];
        $espece = $this->especeModel->getById($id);

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->especeModel->update([
                ':nom'         => $_POST['nom'],
                ':description' => $_POST['description'],
                ':image'       => $this->uploadImage('especes', 'espece', $espece['image']),
                ':id'          => $id
            ]);
            $this->redirection('especeListe');
        }
        require __DIR__ . "/../views/especes/modifier.php";
    }

    public function supprimer()
    {
        $this->verifierAdmin();
        $this->especeModel->delete((int) $_GET['id']);
        $this->redirection('especeListe');
    }
}
