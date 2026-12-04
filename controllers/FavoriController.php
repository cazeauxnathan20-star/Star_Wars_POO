<?php
require_once __DIR__ . "/Controller.php";
require_once __DIR__ . "/../models/Favori.php";
require_once __DIR__ . "/../models/Personnage.php";

class FavoriController extends Controller
{
    private $favoriModel;

    public function __construct()
    {
        parent::__construct();
        $this->favoriModel = new Favori($this->pdo);
    }

    public function liste()
    {
        $this->verifierConnexion();

        if ($this->estAdmin()) {
            $favoris = $this->favoriModel->getAll();
        } else {
            $favoris = $this->favoriModel->getByUtilisateur($_SESSION['utilisateur']['id_user']);
        }

        require __DIR__ . "/../views/favoris/liste.php";
    }

    public function ajouter()
    {
        $this->verifierConnexion();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $idUser = $_SESSION['utilisateur']['id_user'];
            $idPersonnage = (int) $_POST['id_personnage'];

            if (!$this->favoriModel->existe($idUser, $idPersonnage)) {
                $this->favoriModel->create([
                    ':id_user'       => $idUser,
                    ':id_personnage' => $idPersonnage
                ]);
            }
            $this->redirection('favoriListe');
        }

        $personnageModel = new Personnage($this->pdo);
        $personnages = $personnageModel->getAll();

        require __DIR__ . "/../views/favoris/ajouter.php";
    }

    public function supprimer()
    {
        $this->verifierConnexion();
        $idUser = (int) $_GET['id_user'];

        if ($idUser != $_SESSION['utilisateur']['id_user']) {
            $this->verifierAdmin();
        }

        $this->favoriModel->delete($idUser, (int) $_GET['id_personnage']);
        $this->redirection('favoriListe');
    }
}
