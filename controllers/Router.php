<?php

class Router
{
    private $routes = [
        'accueil' => ['MainController', 'index'],
        'defaut'  => ['MainController', 'index'],

        'connexion'   => ['AuthController', 'connexion'],
        'inscription' => ['AuthController', 'inscription'],
        'deconnexion' => ['AuthController', 'deconnexion'],

        'filmListe'     => ['FilmController', 'liste'],
        'filmDetail'    => ['FilmController', 'detail'],
        'filmAjouter'   => ['FilmController', 'ajouter'],
        'filmModifier'  => ['FilmController', 'modifier'],
        'filmSupprimer' => ['FilmController', 'supprimer'],

        'personnageListe'     => ['PersonnageController', 'liste'],
        'personnageDetail'    => ['PersonnageController', 'detail'],
        'personnageAjouter'   => ['PersonnageController', 'ajouter'],
        'personnageModifier'  => ['PersonnageController', 'modifier'],
        'personnageSupprimer' => ['PersonnageController', 'supprimer'],

        'vaisseauListe'     => ['VaisseauController', 'liste'],
        'vaisseauDetail'    => ['VaisseauController', 'detail'],
        'vaisseauAjouter'   => ['VaisseauController', 'ajouter'],
        'vaisseauModifier'  => ['VaisseauController', 'modifier'],
        'vaisseauSupprimer' => ['VaisseauController', 'supprimer'],

        'planeteListe'     => ['PlaneteController', 'liste'],
        'planeteDetail'    => ['PlaneteController', 'detail'],
        'planeteAjouter'   => ['PlaneteController', 'ajouter'],
        'planeteModifier'  => ['PlaneteController', 'modifier'],
        'planeteSupprimer' => ['PlaneteController', 'supprimer'],

        'especeListe'     => ['EspeceController', 'liste'],
        'especeDetail'    => ['EspeceController', 'detail'],
        'especeAjouter'   => ['EspeceController', 'ajouter'],
        'especeModifier'  => ['EspeceController', 'modifier'],
        'especeSupprimer' => ['EspeceController', 'supprimer'],

        'affiliationListe'     => ['AffiliationController', 'liste'],
        'affiliationDetail'    => ['AffiliationController', 'detail'],
        'affiliationAjouter'   => ['AffiliationController', 'ajouter'],
        'affiliationModifier'  => ['AffiliationController', 'modifier'],
        'affiliationSupprimer' => ['AffiliationController', 'supprimer'],

        'utilisateurListe'     => ['UtilisateurController', 'liste'],
        'utilisateurDetail'    => ['UtilisateurController', 'detail'],
        'utilisateurAjouter'   => ['UtilisateurController', 'ajouter'],
        'utilisateurModifier'  => ['UtilisateurController', 'modifier'],
        'utilisateurSupprimer' => ['UtilisateurController', 'supprimer'],

        'favoriListe'     => ['FavoriController', 'liste'],
        'favoriAjouter'   => ['FavoriController', 'ajouter'],
        'favoriSupprimer' => ['FavoriController', 'supprimer'],

        'commentaireListe'     => ['CommentaireController', 'liste'],
        'commentaireAjouter'   => ['CommentaireController', 'ajouter'],
        'commentaireSupprimer' => ['CommentaireController', 'supprimer'],
    ];

    public function executer($action)
    {
        if (!isset($this->routes[$action])) {
            http_response_code(404);
            echo "<h1>404 - Page introuvable</h1>";
            return;
        }

        $nomControleur = $this->routes[$action][0];
        $methode = $this->routes[$action][1];

        $controleur = new $nomControleur();
        $controleur->$methode();
    }
}
