<?php
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../models/Film.php";

function handleFilm(string $action): void {
    $pdo = getConnexion();
    $filmModel = new Film($pdo);

    switch ($action) {
        case 'filmDetail':
            $film = $filmModel->getById((int) $_GET['id']);
            require __DIR__ . "/../views/films/detail.php";
            break;

        case 'filmAjouter':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $filmModel->create([
                    ':titre'       => $_POST['titre'],
                    ':date_sortie' => $_POST['date_sortie'],
                    ':episode'     => $_POST['episode'],
                    ':image_url'  => $_POST['image_url']
                ]);
                header('Location: index.php?action=filmListe');
                exit;
            }
            require __DIR__ . "/../views/films/ajouter.php";
            break;

        case 'filmModifier':
            $film = $filmModel->getById((int) $_GET['id']);
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $filmModel->update([
                    ':titre'       => $_POST['titre'],
                    ':date_sortie' => $_POST['date_sortie'],
                    ':episode'     => $_POST['episode'],
                    ':image_url'  => $_POST['image_url'],
                    ':id'          => $_GET['id']
                ]);
                header('Location: index.php?action=filmListe');
                exit;
            }
            require __DIR__ . "/../views/films/modifier.php";
            break;

        case 'filmSupprimer':
            $filmModel->delete((int) $_GET['id']);
            header('Location: index.php?action=filmListe');
            exit;

        default:
            $films = $filmModel->getAll();
            require __DIR__ . "/../views/films/liste.php";
            break;
    }
}
?>