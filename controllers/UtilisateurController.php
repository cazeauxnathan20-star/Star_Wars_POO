<?php
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../models/Utilisateur.php";

function handleUtilisateur(string $action): void {
    $pdo = getConnexion();
    $utilisateurModel = new Utilisateur($pdo);

    switch ($action) {
        case 'utilisateurDetail':
            $utilisateur = $utilisateurModel->getById((int) $_GET['id']);
            require __DIR__ . "/../views/utilisateurs/detail.php";
            break;

        case 'utilisateurAjouter':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $utilisateurModel->create([
                    ':pseudo'       => $_POST['pseudo'],
                    ':email'        => $_POST['email'],
                    ':mot_de_passe' => $_POST['mot_de_passe']
                ]);
                header('Location: index.php?action=utilisateurListe');
                exit;
            }
            require __DIR__ . "/../views/utilisateurs/ajouter.php";
            break;

        case 'utilisateurModifier':
            $utilisateur = $utilisateurModel->getById((int) $_GET['id']);
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $utilisateurModel->update([
                    ':pseudo'       => $_POST['pseudo'],
                    ':email'        => $_POST['email'],
                    ':mot_de_passe' => $_POST['mot_de_passe'],
                    ':id'           => $_GET['id']
                ]);
                header('Location: index.php?action=utilisateurListe');
                exit;
            }
            require __DIR__ . "/../views/utilisateurs/modifier.php";
            break;

        case 'utilisateurSupprimer':
            $utilisateurModel->delete((int) $_GET['id']);
            header('Location: index.php?action=utilisateurListe');
            exit;

        default:
            $utilisateurs = $utilisateurModel->getAll();
            require __DIR__ . "/../views/utilisateurs/liste.php";
            break;
    }
}
?>