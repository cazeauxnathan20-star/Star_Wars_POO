<?php
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../models/Favori.php";
require_once __DIR__ . "/../models/Utilisateur.php";
require_once __DIR__ . "/../models/Personnage.php";

function handleFavori(string $action): void {
    $pdo = getConnexion();
    $favoriModel = new Favori($pdo);

    switch ($action) {
        case 'favoriAjouter':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $favoriModel->create([
                    ':id_user'       => $_POST['id_user'],
                    ':id_personnage' => $_POST['id_personnage']
                ]);
                header('Location: index.php?action=favoriListe');
                exit;
            }
            $utilisateurs = (new Utilisateur($pdo))->getAll();
            $personnages = (new Personnage($pdo))->getAll();
            require __DIR__ . "/../views/favoris/ajouter.php";
            break;

        case 'favoriSupprimer':
            $favoriModel->delete((int) $_GET['id_user'], (int) $_GET['id_personnage']);
            header('Location: index.php?action=favoriListe');
            exit;

        default:
            $favoris = $favoriModel->getAll();
            require __DIR__ . "/../views/favoris/liste.php";
            break;
    }
}
?>