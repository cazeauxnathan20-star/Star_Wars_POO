<?php
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../models/Commentaire.php";
require_once __DIR__ . "/../models/Utilisateur.php";
require_once __DIR__ . "/../models/Personnage.php";

function actionCommentaireIndex() {
    $pdo = getConnexion();
    $commentaires = (new Commentaire($pdo))->getAll();
    require __DIR__ . "/../views/commentaires/liste.php";
}

function actionCommentaireAjouter() {
    $pdo = getConnexion();
    $commentaireModel = new Commentaire($pdo);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $commentaireModel->create([
            ':contenu' => $_POST['contenu'],
            ':id_user' => $_POST['id_user'],
            ':id_personnage' => $_POST['id_personnage']
        ]);
        header('Location: index.php?action=commentaireListe');
        exit;
    }

    $utilisateurs = (new Utilisateur($pdo))->getAll();
    $personnages = (new Personnage($pdo))->getAll();

    require __DIR__ . "/../views/commentaires/ajouter.php";
}

function actionCommentaireSupprimer() {
    $pdo = getConnexion();
    (new Commentaire($pdo))->delete((int) $_GET['id']);
    header('Location: index.php?action=commentaireListe');
    exit;
}

?>
