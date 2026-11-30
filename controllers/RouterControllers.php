<?php
require_once __DIR__ . "/MainController.php";
require_once __DIR__ . "/FilmController.php";
require_once __DIR__ . "/PersonnageController.php";
require_once __DIR__ . "/UtilisateurController.php";
require_once __DIR__ . "/VaisseauController.php";
require_once __DIR__ . "/FavoriController.php";
require_once __DIR__ . "/PlaneteController.php";
require_once __DIR__ . "/EspeceController.php";
require_once __DIR__ . "/AffiliationController.php";
require_once __DIR__ . "/CommentaireController.php";

function dispatchAction(string $action): void
{
    if ($action === 'defaut') {
        (new MainController())->index();
        return;
    }

    $modules = [
        'film' => 'handleFilm',
        'personnage' => 'handlePersonnage',
        'utilisateur' => 'handleUtilisateur',
        'vaisseau' => 'handleVaisseau',
        'favori' => 'handleFavori',
        'planete' => 'actionPlaneteRouter',
        'espece' => 'actionEspeceRouter',
        'affiliation' => 'actionAffiliationRouter',
        'commentaire' => 'actionCommentaireRouter'
    ];

    $actionsParDefaut = ['Liste', 'Detail', 'Ajouter', 'Modifier', 'Supprimer'];
    $actionsSpecifiques = [
        'favori' => ['Liste', 'Ajouter', 'Supprimer'],
        'commentaire' => ['Liste', 'Ajouter', 'Supprimer']
    ];

    foreach ($modules as $module => $controllerAction) {
        if (!str_starts_with($action, $module)) {
            continue;
        }

        $actionDemandee = substr($action, strlen($module));
        $actionsAutorisees = $actionsSpecifiques[$module] ?? $actionsParDefaut;

        if (in_array($actionDemandee, $actionsAutorisees, true)) {
            $controllerAction($action);
            return;
        }

        break;
    }

    http_response_code(404);
    echo "<h1>404 - Action introuvable</h1>";
}
