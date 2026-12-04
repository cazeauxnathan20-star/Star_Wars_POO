<?php
require_once __DIR__ . "/../config/database.php";

class Controller
{
    protected $pdo;

    public function __construct()
    {
        $database = new Database();
        $this->pdo = $database->getConnexion();
    }

    protected function redirection($action)
    {
        header('Location: index.php?action=' . $action);
        exit;
    }

    protected function estConnecte()
    {
        return isset($_SESSION['utilisateur']);
    }

    protected function estAdmin()
    {
        return isset($_SESSION['utilisateur']) && $_SESSION['utilisateur']['role'] == 'admin';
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
            require __DIR__ . "/../views/acces_refuse.php";
            exit;
        }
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
