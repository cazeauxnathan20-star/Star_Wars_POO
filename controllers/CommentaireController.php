<?php

class CommentaireController extends Controller
{
    private $commentaireManager;

    public function __construct()
    {
        $this->commentaireManager = new CommentaireManager();
    }

    public function liste()
    {
        $commentaires = $this->commentaireManager->getAll();
        $this->afficher('commentaires/liste', ['commentaires' => $commentaires]);
    }

    public function ajouter()
    {
        $this->verifierConnexion();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $commentaire = new Commentaire();
            $commentaire->setContenu($this->champ('contenu'));
            $commentaire->setIdUser($this->getIdUtilisateurConnecte());
            $commentaire->setIdPersonnage((int) $_POST['id_personnage']);

            $this->commentaireManager->create($commentaire);
            $this->redirection('commentaireListe');
        }

        $personnageManager = new PersonnageManager();
        $this->afficher('commentaires/ajouter', ['personnages' => $personnageManager->getAll()]);
    }

    public function supprimer()
    {
        $this->verifierAdmin();
        $this->commentaireManager->delete((int) ($_GET['id'] ?? 0));
        $this->redirection('commentaireListe');
    }
}
