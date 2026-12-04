<?php
require_once __DIR__ . "/Controller.php";
require_once __DIR__ . "/../models/Film.php";

class FilmController extends Controller
{
    private $filmModel;

    public function __construct()
    {
        parent::__construct();
        $this->filmModel = new Film($this->pdo);
    }

    public function liste()
    {
        $films = $this->filmModel->getAll();
        require __DIR__ . "/../views/films/liste.php";
    }

    public function detail()
    {
        $film = $this->filmModel->getById((int) $_GET['id']);
        require __DIR__ . "/../views/films/detail.php";
    }

    public function ajouter()
    {
        $this->verifierAdmin();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->filmModel->create([
                ':titre'       => $_POST['titre'],
                ':date_sortie' => $_POST['date_sortie'],
                ':episode'     => $_POST['episode'],
                ':image_url'   => $_POST['image_url']
            ]);
            $this->redirection('filmListe');
        }
        require __DIR__ . "/../views/films/ajouter.php";
    }

    public function modifier()
    {
        $this->verifierAdmin();
        $id = (int) $_GET['id'];

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->filmModel->update([
                ':titre'       => $_POST['titre'],
                ':date_sortie' => $_POST['date_sortie'],
                ':episode'     => $_POST['episode'],
                ':image_url'   => $_POST['image_url'],
                ':id'          => $id
            ]);
            $this->redirection('filmListe');
        }

        $film = $this->filmModel->getById($id);
        require __DIR__ . "/../views/films/modifier.php";
    }

    public function supprimer()
    {
        $this->verifierAdmin();
        $this->filmModel->delete((int) $_GET['id']);
        $this->redirection('filmListe');
    }
}
