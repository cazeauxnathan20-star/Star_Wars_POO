<?php

class AuthController extends Controller
{
    private $utilisateurManager;

    public function __construct()
    {
        $this->utilisateurManager = new UtilisateurManager();
    }

    public function connexion()
    {
        $erreur = "";

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $utilisateur = $this->utilisateurManager->getByPseudo(trim($_POST['pseudo']));

            if ($utilisateur && $utilisateur->verifierMotDePasse($_POST['mot_de_passe'])) {
                $_SESSION['utilisateur'] = [
                    'id_user' => $utilisateur->getIdUser(),
                    'pseudo'  => $utilisateur->getPseudo(),
                    'role'    => $utilisateur->getRole()
                ];
                $this->redirection('accueil');
            } else {
                $erreur = "Pseudo ou mot de passe incorrect.";
            }
        }

        $this->afficher('auth/connexion', ['erreur' => $erreur]);
    }

    public function inscription()
    {
        $erreur = "";

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $pseudo = trim($_POST['pseudo']);
            $email = trim($_POST['email']);
            $motDePasse = $_POST['mot_de_passe'];
            $confirmation = $_POST['confirmation'];

            if ($pseudo == "" || $email == "" || $motDePasse == "") {
                $erreur = "Tous les champs sont obligatoires.";
            } elseif ($motDePasse != $confirmation) {
                $erreur = "Les deux mots de passe ne sont pas identiques.";
            } elseif ($this->utilisateurManager->getByPseudo($pseudo)) {
                $erreur = "Ce pseudo est déjà utilisé.";
            } else {
                $utilisateur = new Utilisateur();
                $utilisateur->setPseudo($pseudo);
                $utilisateur->setEmail($email);
                $utilisateur->setMotDePasse(password_hash($motDePasse, PASSWORD_DEFAULT));
                $utilisateur->setRole('user');

                $this->utilisateurManager->create($utilisateur);
                $this->redirection('connexion');
            }
        }

        $this->afficher('auth/inscription', ['erreur' => $erreur]);
    }

    public function deconnexion()
    {
        session_destroy();
        $this->redirection('accueil');
    }
}
