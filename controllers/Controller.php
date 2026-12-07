<?php

abstract class Controller
{
    protected function afficher($vue, $donnees = [])
    {
        extract($donnees);

        $estConnecte = $this->estConnecte();
        $estAdmin = $this->estAdmin();
        $pseudoConnecte = $estConnecte ? $_SESSION['utilisateur']['pseudo'] : null;

        require __DIR__ . "/../views/" . $vue . ".php";
    }

    protected function redirection($action)
    {
        header('Location: index.php?action=' . $action);
        exit;
    }

    protected function pageIntrouvable()
    {
        http_response_code(404);
        echo "<h1>404 - Page introuvable</h1>";
        exit;
    }

    protected function estConnecte()
    {
        return isset($_SESSION['utilisateur']);
    }

    protected function estAdmin()
    {
        return $this->estConnecte() && $_SESSION['utilisateur']['role'] == 'admin';
    }

    protected function getIdUtilisateurConnecte()
    {
        return $_SESSION['utilisateur']['id_user'];
    }

    protected function verifierConnexion()
    {
        if (!$this->estConnecte()) {
            $this->redirection('connexion');
        }
    }

    protected function verifierAdmin()
    {
        if (!$this->estAdmin()) {
            http_response_code(403);
            $this->afficher('acces_refuse');
            exit;
        }
    }

    protected function champ($nom)
    {
        if (!isset($_POST[$nom]) || trim($_POST[$nom]) === '') {
            return null;
        }
        return trim($_POST[$nom]);
    }

    protected function uploadImage($dossier, $prefixe, $ancienneImage = null)
    {
        if (empty($_FILES['image']['name'])) {
            return $ancienneImage;
        }

        $extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $extensionsAutorisees = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (!in_array($extension, $extensionsAutorisees)) {
            return $ancienneImage;
        }

        $dossierUpload = __DIR__ . '/../public/uploads/' . $dossier . '/';
        if (!is_dir($dossierUpload)) {
            mkdir($dossierUpload, 0777, true);
        }

        $nomFichier = uniqid($prefixe . '_') . '.' . $extension;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $dossierUpload . $nomFichier)) {
            return $nomFichier;
        }
        return $ancienneImage;
    }
}
