<?php

class FavoriController extends Controller
{
    private $favoriManager;

    public function __construct()
    {
        $this->favoriManager = new FavoriManager();
    }

    public function liste()
    {
        $this->verifierConnexion();

        if ($this->estAdmin()) {
            $favoris = $this->favoriManager->getAll();
        } else {
            $favoris = $this->favoriManager->getByUtilisateur($this->getIdUtilisateurConnecte());
        }

        $this->afficher('favoris/liste', ['favoris' => $favoris]);
    }

    public function ajouter()
    {
        $this->verifierConnexion();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $favori = new Favori();
            $favori->setIdUser($this->getIdUtilisateurConnecte());
            $favori->setIdPersonnage((int) $_POST['id_personnage']);

            if (!$this->favoriManager->existe($favori->getIdUser(), $favori->getIdPersonnage())) {
                $this->favoriManager->create($favori);
            }
            $this->redirection('favoriListe');
        }

        $personnageManager = new PersonnageManager();
        $this->afficher('favoris/ajouter', ['personnages' => $personnageManager->getAll()]);
    }

    public function supprimer()
    {
        $this->verifierConnexion();
        $idUser = (int) $_GET['id_user'];

        if ($idUser != $this->getIdUtilisateurConnecte()) {
            $this->verifierAdmin();
        }

        $this->favoriManager->delete($idUser, (int) $_GET['id_personnage']);
        $this->redirection('favoriListe');
    }
}
