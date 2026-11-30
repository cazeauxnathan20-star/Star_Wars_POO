<?php
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../models/Affiliation.php";

function actionAffiliationIndex() {
    $pdo = getConnexion();
    $affiliations = (new Affiliation($pdo))->getAll();
    require __DIR__ . "/../views/affiliations/liste.php";
}

function actionAffiliationDetail() {
    $pdo = getConnexion();
    $affiliation = (new Affiliation($pdo))->getById((int) $_GET['id']);
    require __DIR__ . "/../views/affiliations/detail.php";
}

function actionAffiliationAjouter() {
    $pdo = getConnexion();
    $affiliationModel = new Affiliation($pdo);
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $affiliationModel->create([':nom' => $_POST['nom']]);
        header('Location: index.php?action=affiliationListe');
        exit;
    }
    require __DIR__ . "/../views/affiliations/ajouter.php";
}

function actionAffiliationModifier() {
    $pdo = getConnexion();
    $affiliationModel = new Affiliation($pdo);
    $affiliation = $affiliationModel->getById((int) $_GET['id']);
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $affiliationModel->update([
            ':nom' => $_POST['nom'],
            ':id' => $_GET['id']
        ]);
        header('Location: index.php?action=affiliationListe');
        exit;
    }
    require __DIR__ . "/../views/affiliations/modifier.php";
}

function actionAffiliationSupprimer() {
    $pdo = getConnexion();
    (new Affiliation($pdo))->delete((int) $_GET['id']);
    header('Location: index.php?action=affiliationListe');
    exit;
}
?>