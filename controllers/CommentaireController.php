<?php
require_once __DIR__ . "/Controller.php";
require_once __DIR__ . "/../models/Commentaire.php";
require_once __DIR__ . "/../models/Personnage.php";

class CommentaireController extends Controller
{
    private $commentaireModel;

    public function __construct()
    {
        parent::__construct();
        $this->commentaireModel = new Commentaire($this->pdo);
    }

    public function liste()
    {
        $commentaires = $this->commentaireModel->getAll();
        require __DIR__ . "/../views/commentaires/liste.php";
    }

    public function ajouter()
    {
        $this->verifierConnexion();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->commentaireModel->create([
                ':contenu'       => trim($_POST['contenu']),
                ':id_user'       => $_SESSION['utilisateur']['id_user'],
                ':id_personnage' => (int) $_POST['id_personnage']
            ]);
            $this->redirection('commentaireListe');
        }

        $personnageModel = new Personnage($this->pdo);
        $personnages = $personnageModel->getAll();

        require __DIR__ . "/../views/commentaires/ajouter.php";
    }

    public function supprimer()
    {
        $this->verifierAdmin();
        $this->commentaireModel->delete((int) $_GET['id']);
        $this->redirection('commentaireListe');
    }
}
