<?php
require_once __DIR__ . "/Controller.php";
require_once __DIR__ . "/MainController.php";
require_once __DIR__ . "/AuthController.php";
require_once __DIR__ . "/FilmController.php";
require_once __DIR__ . "/PersonnageController.php";
require_once __DIR__ . "/UtilisateurController.php";
require_once __DIR__ . "/VaisseauController.php";
require_once __DIR__ . "/FavoriController.php";
require_once __DIR__ . "/PlaneteController.php";
require_once __DIR__ . "/EspeceController.php";
require_once __DIR__ . "/AffiliationController.php";
require_once __DIR__ . "/CommentaireController.php";

class Router
{
    public function executer($action)
    {
        switch ($action) {
            case 'accueil':
            case 'defaut':
                $controller = new MainController();
                $controller->index();
                break;

            case 'connexion':
                $controller = new AuthController();
                $controller->connexion();
                break;
            case 'inscription':
                $controller = new AuthController();
                $controller->inscription();
                break;
            case 'deconnexion':
                $controller = new AuthController();
                $controller->deconnexion();
                break;

            case 'filmListe':
                $controller = new FilmController();
                $controller->liste();
                break;
            case 'filmDetail':
                $controller = new FilmController();
                $controller->detail();
                break;
            case 'filmAjouter':
                $controller = new FilmController();
                $controller->ajouter();
                break;
            case 'filmModifier':
                $controller = new FilmController();
                $controller->modifier();
                break;
            case 'filmSupprimer':
                $controller = new FilmController();
                $controller->supprimer();
                break;

            case 'personnageListe':
                $controller = new PersonnageController();
                $controller->liste();
                break;
            case 'personnageDetail':
                $controller = new PersonnageController();
                $controller->detail();
                break;
            case 'personnageAjouter':
                $controller = new PersonnageController();
                $controller->ajouter();
                break;
            case 'personnageModifier':
                $controller = new PersonnageController();
                $controller->modifier();
                break;
            case 'personnageSupprimer':
                $controller = new PersonnageController();
                $controller->supprimer();
                break;

            case 'vaisseauListe':
                $controller = new VaisseauController();
                $controller->liste();
                break;
            case 'vaisseauDetail':
                $controller = new VaisseauController();
                $controller->detail();
                break;
            case 'vaisseauAjouter':
                $controller = new VaisseauController();
                $controller->ajouter();
                break;
            case 'vaisseauModifier':
                $controller = new VaisseauController();
                $controller->modifier();
                break;
            case 'vaisseauSupprimer':
                $controller = new VaisseauController();
                $controller->supprimer();
                break;

            case 'planeteListe':
                $controller = new PlaneteController();
                $controller->liste();
                break;
            case 'planeteDetail':
                $controller = new PlaneteController();
                $controller->detail();
                break;
            case 'planeteAjouter':
                $controller = new PlaneteController();
                $controller->ajouter();
                break;
            case 'planeteModifier':
                $controller = new PlaneteController();
                $controller->modifier();
                break;
            case 'planeteSupprimer':
                $controller = new PlaneteController();
                $controller->supprimer();
                break;

            case 'especeListe':
                $controller = new EspeceController();
                $controller->liste();
                break;
            case 'especeDetail':
                $controller = new EspeceController();
                $controller->detail();
                break;
            case 'especeAjouter':
                $controller = new EspeceController();
                $controller->ajouter();
                break;
            case 'especeModifier':
                $controller = new EspeceController();
                $controller->modifier();
                break;
            case 'especeSupprimer':
                $controller = new EspeceController();
                $controller->supprimer();
                break;

            case 'affiliationListe':
                $controller = new AffiliationController();
                $controller->liste();
                break;
            case 'affiliationDetail':
                $controller = new AffiliationController();
                $controller->detail();
                break;
            case 'affiliationAjouter':
                $controller = new AffiliationController();
                $controller->ajouter();
                break;
            case 'affiliationModifier':
                $controller = new AffiliationController();
                $controller->modifier();
                break;
            case 'affiliationSupprimer':
                $controller = new AffiliationController();
                $controller->supprimer();
                break;

            case 'utilisateurListe':
                $controller = new UtilisateurController();
                $controller->liste();
                break;
            case 'utilisateurDetail':
                $controller = new UtilisateurController();
                $controller->detail();
                break;
            case 'utilisateurAjouter':
                $controller = new UtilisateurController();
                $controller->ajouter();
                break;
            case 'utilisateurModifier':
                $controller = new UtilisateurController();
                $controller->modifier();
                break;
            case 'utilisateurSupprimer':
                $controller = new UtilisateurController();
                $controller->supprimer();
                break;

            case 'favoriListe':
                $controller = new FavoriController();
                $controller->liste();
                break;
            case 'favoriAjouter':
                $controller = new FavoriController();
                $controller->ajouter();
                break;
            case 'favoriSupprimer':
                $controller = new FavoriController();
                $controller->supprimer();
                break;

            case 'commentaireListe':
                $controller = new CommentaireController();
                $controller->liste();
                break;
            case 'commentaireAjouter':
                $controller = new CommentaireController();
                $controller->ajouter();
                break;
            case 'commentaireSupprimer':
                $controller = new CommentaireController();
                $controller->supprimer();
                break;

            default:
                http_response_code(404);
                echo "<h1>404 - Page introuvable</h1>";
                break;
        }
    }
}
