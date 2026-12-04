<?php
require_once __DIR__ . "/Controller.php";
require_once __DIR__ . "/../models/Utilisateur.php";

class AuthController extends Controller
{
    public function connexion()
    {
        $erreur = "";

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $pseudo = trim($_POST['pseudo']);
            $motDePasse = $_POST['mot_de_passe'];

            $utilisateurModel = new Utilisateur($this->pdo);
            $utilisateur = $utilisateurModel->getByPseudo($pseudo);

            if ($utilisateur && password_verify($motDePasse, $utilisateur['mot_de_passe'])) {
                $_SESSION['utilisateur'] = [
                    'id_user' => $utilisateur['id_user'],
                    'pseudo'  => $utilisateur['pseudo'],
                    'role'    => $utilisateur['role']
                ];
                $this->redirection('accueil');
            } else {
                $erreur = "Pseudo ou mot de passe incorrect.";
            }
        }

        require __DIR__ . "/../views/auth/connexion.php";
    }

    public function inscription()
    {
        $erreur = "";

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $pseudo = trim($_POST['pseudo']);
            $email = trim($_POST['email']);
            $motDePasse = $_POST['mot_de_passe'];
            $confirmation = $_POST['confirmation'];

            $utilisateurModel = new Utilisateur($this->pdo);

            if ($pseudo == "" || $email == "" || $motDePasse == "") {
                $erreur = "Tous les champs sont obligatoires.";
            } elseif ($motDePasse != $confirmation) {
                $erreur = "Les deux mots de passe ne sont pas identiques.";
            } elseif ($utilisateurModel->getByPseudo($pseudo)) {
                $erreur = "Ce pseudo est déjà utilisé.";
            } else {
                $utilisateurModel->create($pseudo, $email, $motDePasse, 'user');
                $this->redirection('connexion');
            }
        }

        require __DIR__ . "/../views/auth/inscription.php";
    }

    public function deconnexion()
    {
        session_destroy();
        $this->redirection('accueil');
    }
}
