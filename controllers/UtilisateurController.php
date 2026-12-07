<?php

class UtilisateurController extends Controller
{
    private $utilisateurManager;

    public function __construct()
    {
        $this->utilisateurManager = new UtilisateurManager();
    }

    public function liste()
    {
        $this->verifierAdmin();
        $utilisateurs = $this->utilisateurManager->getAll();
        $this->afficher('utilisateurs/liste', ['utilisateurs' => $utilisateurs]);
    }

    public function detail()
    {
        $this->verifierAdmin();
        $utilisateur = $this->utilisateurManager->getById((int) ($_GET['id'] ?? 0));
        if (!$utilisateur) {
            $this->pageIntrouvable();
        }
        $this->afficher('utilisateurs/detail', ['utilisateur' => $utilisateur]);
    }

    public function ajouter()
    {
        $this->verifierAdmin();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $utilisateur = new Utilisateur();
            $utilisateur->setPseudo($this->champ('pseudo'));
            $utilisateur->setEmail($this->champ('email'));
            $utilisateur->setRole($this->champ('role'));
            $utilisateur->setMotDePasse(password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT));

            $this->utilisateurManager->create($utilisateur);
            $this->redirection('utilisateurListe');
        }

        $this->afficher('utilisateurs/ajouter');
    }

    public function modifier()
    {
        $this->verifierAdmin();

        $utilisateur = $this->utilisateurManager->getById((int) ($_GET['id'] ?? 0));
        if (!$utilisateur) {
            $this->pageIntrouvable();
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $utilisateur->setPseudo($this->champ('pseudo'));
            $utilisateur->setEmail($this->champ('email'));
            $utilisateur->setRole($this->champ('role'));
            $this->utilisateurManager->update($utilisateur);

            if ($_POST['mot_de_passe'] != "") {
                $this->utilisateurManager->updateMotDePasse($utilisateur->getIdUser(), $_POST['mot_de_passe']);
            }
            $this->redirection('utilisateurListe');
        }

        $this->afficher('utilisateurs/modifier', ['utilisateur' => $utilisateur]);
    }

    public function supprimer()
    {
        $this->verifierAdmin();
        $this->utilisateurManager->delete((int) ($_GET['id'] ?? 0));
        $this->redirection('utilisateurListe');
    }
}
