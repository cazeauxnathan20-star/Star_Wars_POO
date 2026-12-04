<?php
require_once __DIR__ . "/Controller.php";
require_once __DIR__ . "/../models/Utilisateur.php";

class UtilisateurController extends Controller
{
    private $utilisateurModel;

    public function __construct()
    {
        parent::__construct();
        $this->utilisateurModel = new Utilisateur($this->pdo);
    }

    public function liste()
    {
        $this->verifierAdmin();
        $utilisateurs = $this->utilisateurModel->getAll();
        require __DIR__ . "/../views/utilisateurs/liste.php";
    }

    public function detail()
    {
        $this->verifierAdmin();
        $utilisateur = $this->utilisateurModel->getById((int) $_GET['id']);
        require __DIR__ . "/../views/utilisateurs/detail.php";
    }

    public function ajouter()
    {
        $this->verifierAdmin();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->utilisateurModel->create($_POST['pseudo'], $_POST['email'], $_POST['mot_de_passe'], $_POST['role']);
            $this->redirection('utilisateurListe');
        }
        require __DIR__ . "/../views/utilisateurs/ajouter.php";
    }

    public function modifier()
    {
        $this->verifierAdmin();
        $id = (int) $_GET['id'];

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->utilisateurModel->update($id, $_POST['pseudo'], $_POST['email'], $_POST['role']);

            if ($_POST['mot_de_passe'] != "") {
                $this->utilisateurModel->updateMotDePasse($id, $_POST['mot_de_passe']);
            }
            $this->redirection('utilisateurListe');
        }

        $utilisateur = $this->utilisateurModel->getById($id);
        require __DIR__ . "/../views/utilisateurs/modifier.php";
    }

    public function supprimer()
    {
        $this->verifierAdmin();
        $this->utilisateurModel->delete((int) $_GET['id']);
        $this->redirection('utilisateurListe');
    }
}
