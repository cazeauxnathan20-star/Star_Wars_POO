<?php

class AffiliationController extends Controller
{
    private $affiliationManager;

    public function __construct()
    {
        $this->affiliationManager = new AffiliationManager();
    }

    public function liste()
    {
        $affiliations = $this->affiliationManager->getAll();
        $this->afficher('affiliations/liste', ['affiliations' => $affiliations]);
    }

    public function detail()
    {
        $affiliation = $this->affiliationManager->getById((int) ($_GET['id'] ?? 0));
        if (!$affiliation) {
            $this->pageIntrouvable();
        }
        $this->afficher('affiliations/detail', ['affiliation' => $affiliation]);
    }

    public function ajouter()
    {
        $this->verifierAdmin();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $affiliation = new Affiliation();
            $affiliation->setNom($this->champ('nom'));
            $this->affiliationManager->create($affiliation);
            $this->redirection('affiliationListe');
        }

        $this->afficher('affiliations/ajouter');
    }

    public function modifier()
    {
        $this->verifierAdmin();

        $affiliation = $this->affiliationManager->getById((int) ($_GET['id'] ?? 0));
        if (!$affiliation) {
            $this->pageIntrouvable();
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $affiliation->setNom($this->champ('nom'));
            $this->affiliationManager->update($affiliation);
            $this->redirection('affiliationListe');
        }

        $this->afficher('affiliations/modifier', ['affiliation' => $affiliation]);
    }

    public function supprimer()
    {
        $this->verifierAdmin();
        $this->affiliationManager->delete((int) ($_GET['id'] ?? 0));
        $this->redirection('affiliationListe');
    }
}
