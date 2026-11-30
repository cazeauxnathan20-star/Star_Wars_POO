<?php
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../models/Planete.php";

function actionPlaneteIndex(): void {
    $pdo = getConnexion();
    $planetes = (new Planete($pdo))->getAll();
    require __DIR__ . "/../views/planetes/liste.php";
}

function actionPlaneteDetail() {
    $pdo = getConnexion();
    $planete = (new Planete($pdo))->getById((int) $_GET['id']);
    require __DIR__ . "/../views/planetes/detail.php";
}

function actionPlaneteAjouter() {
    $pdo = getConnexion();
    $planeteModel = new Planete($pdo);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $imageFilename = null;

        if (isset($_FILES['image']) && is_array($_FILES['image']) && !empty($_FILES['image']['name'])) {
            $uploadDir = __DIR__ . '/../public/uploads/planetes/';
            if (!is_dir($uploadDir)) {
                @mkdir($uploadDir, 0777, true);
            }

            $originalName = $_FILES['image']['name'];
            $tmpName = $_FILES['image']['tmp_name'];
            $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            if (in_array($ext, $allowed, true) && is_uploaded_file($tmpName)) {
                $imageFilename = uniqid('planete_', true) . '.' . $ext;
                move_uploaded_file($tmpName, $uploadDir . $imageFilename);
            }
        }

        $planeteModel->create([
            ':nom' => $_POST['nom'],
            ':climat' => $_POST['climat'],
            ':population' => $_POST['population'],
            ':image' => $imageFilename
        ]);
        header('Location: index.php?action=planeteListe');
        exit;
    }

    require __DIR__ . "/../views/planetes/ajouter.php";
}


function actionPlaneteModifier() {
    $pdo = getConnexion();
    $planeteModel = new Planete($pdo);
    $planete = $planeteModel->getById((int) $_GET['id']);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $imageFilename = $planete['image'] ?? null;

        if (isset($_FILES['image']) && is_array($_FILES['image']) && !empty($_FILES['image']['name'])) {
            $uploadDir = __DIR__ . '/../public/uploads/planetes/';
            if (!is_dir($uploadDir)) {
                @mkdir($uploadDir, 0777, true);
            }

            $originalName = $_FILES['image']['name'];
            $tmpName = $_FILES['image']['tmp_name'];
            $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            if (in_array($ext, $allowed, true) && is_uploaded_file($tmpName)) {
                $imageFilename = uniqid('planete_', true) . '.' . $ext;
                move_uploaded_file($tmpName, $uploadDir . $imageFilename);
            }
        }

        $planeteModel->update([
            ':nom' => $_POST['nom'],
            ':climat' => $_POST['climat'],
            ':population' => $_POST['population'],
            ':image' => $imageFilename,
            ':id' => $_GET['id']
        ]);
        header('Location: index.php?action=planeteListe');
        exit;
    }

    require __DIR__ . "/../views/planetes/modifier.php";
}


function actionPlaneteSupprimer() {
    $pdo = getConnexion();
    (new Planete($pdo))->delete((int) $_GET['id']);
    header('Location: index.php?action=planeteListe');
    exit;
}
?>