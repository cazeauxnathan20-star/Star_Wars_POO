<?php
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../models/Personnage.php";
require_once __DIR__ . "/../models/Espece.php";
require_once __DIR__ . "/../models/Planete.php";

function handlePersonnage(string $action): void {
    switch ($action) {
        case 'personnageDetail':
            actionPersonnageDetail();
            break;

        case 'personnageAjouter':
            actionPersonnageAjouter();
            break;

        case 'personnageModifier':
            actionPersonnageModifier();
            break;

        case 'personnageSupprimer':
            actionPersonnageSupprimer();
            break;

        default:
            actionPersonnageIndex();
            break;
    }
}

function actionPersonnageIndex() {
    $pdo = getConnexion();
    $personnageModel = new Personnage($pdo);

    
    $searchTerm = $_GET['search'] ?? '';
    if (!is_string($searchTerm)) {
        $searchTerm = '';
    }
    $searchTerm = trim($searchTerm);

    if ($searchTerm !== '') {
        $personnages = $personnageModel->search($searchTerm);
    } else {
        $personnages = $personnageModel->getAll();
    }

    require __DIR__ . "/../views/personnages/liste.php";
}

function actionPersonnageDetail() {
    $pdo = getConnexion();
    $personnageModel = new Personnage($pdo);
    $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
    $personnage = $personnageModel->getById($id);
    require __DIR__ . "/../views/personnages/detail.php";
}

function actionPersonnageAjouter() {
    $pdo = getConnexion();
    $personnageModel = new Personnage($pdo);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $imageFilename = null;

       
        if (isset($_FILES['image']) && is_array($_FILES['image']) && !empty($_FILES['image']['name'])) {
            $uploadDir = __DIR__ . '/../public/uploads/personnages/';
            if (!is_dir($uploadDir)) {
                @mkdir($uploadDir, 0777, true);
            }

            $originalName = $_FILES['image']['name'];
            $tmpName = $_FILES['image']['tmp_name'];
            $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

            // Limite extension simple
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            if (in_array($ext, $allowed, true) && is_uploaded_file($tmpName)) {
                $imageFilename = uniqid('perso_', true) . '.' . $ext;
                move_uploaded_file($tmpName, $uploadDir . $imageFilename);
            }

        }

       
        if ($imageFilename === null) {
            $imageFilename = null;
        }

        $personnageModel->create([

            ':nom' => $_POST['nom'],
            ':prenom' => $_POST['prenom'],
            ':date_naissance' => $_POST['date_naissance'],
            ':id_espece' => $_POST['id_espece'],
            ':id_planete' => $_POST['id_planete'],
            ':image' => $imageFilename
        ]);

        header('Location: index.php?action=personnageListe');
        exit;
    }

    $especes = (new Espece($pdo))->getAll();
    $planetes = (new Planete($pdo))->getAll();
    require __DIR__ . "/../views/personnages/ajouter.php";
}

function actionPersonnageModifier() {
    $pdo = getConnexion();
    $personnageModel = new Personnage($pdo);
    $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
    $personnage = $personnageModel->getById($id);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $imageFilename = $personnage['image'] ?? null;

        
        if (isset($_FILES['image']) && is_array($_FILES['image']) && !empty($_FILES['image']['name'])) {
            $uploadDir = __DIR__ . '/../public/uploads/personnages/';
            if (!is_dir($uploadDir)) {
                @mkdir($uploadDir, 0777, true);
            }

            $originalName = $_FILES['image']['name'];
            $tmpName = $_FILES['image']['tmp_name'];
            $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            if (in_array($ext, $allowed, true) && is_uploaded_file($tmpName)) {
                $imageFilename = uniqid('perso_', true) . '.' . $ext;
                move_uploaded_file($tmpName, $uploadDir . $imageFilename);
            }
        }

        $personnageModel->update([
            ':nom' => $_POST['nom'],
            ':prenom' => $_POST['prenom'],
            ':date_naissance' => $_POST['date_naissance'],
            ':id_espece' => $_POST['id_espece'],
            ':id_planete' => $_POST['id_planete'],
            ':image' => $imageFilename,
            ':id' => $id
        ]);

        header('Location: index.php?action=personnageListe');
        exit;
    }

    $especes = (new Espece($pdo))->getAll();
    $planetes = (new Planete($pdo))->getAll();
    require __DIR__ . "/../views/personnages/modifier.php";
}

function actionPersonnageSupprimer() {
    $pdo = getConnexion();
    $personnageModel = new Personnage($pdo);
    $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

    $personnageModel->delete($id);
    header('Location: index.php?action=personnageListe');
    exit;
}
?>