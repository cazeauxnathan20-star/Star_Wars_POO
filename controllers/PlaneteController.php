<?php

class PlaneteController extends Controller
{
    private $planeteManager;

    public function __construct()
    {
        $this->planeteManager = new PlaneteManager();
    }

    public function liste()
    {
        $planetes = $this->planeteManager->getAll();
        $this->afficher('planetes/liste', ['planetes' => $planetes]);
    }

    public function detail()
    {
        $planete = $this->planeteManager->getById((int) ($_GET['id'] ?? 0));
        if (!$planete) {
            $this->pageIntrouvable();
        }
        $this->afficher('planetes/detail', ['planete' => $planete]);
    }

    public function ajouter()
    {
        $this->verifierAdmin();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $planete = new Planete();
            $this->remplirPlanete($planete);
            $this->planeteManager->create($planete);
            $this->redirection('planeteListe');
        }

        $this->afficher('planetes/ajouter');
    }

    public function modifier()
    {
        $this->verifierAdmin();

        $planete = $this->planeteManager->getById((int) ($_GET['id'] ?? 0));
        if (!$planete) {
            $this->pageIntrouvable();
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->remplirPlanete($planete);
            $this->planeteManager->update($planete);
            $this->redirection('planeteListe');
        }

        $this->afficher('planetes/modifier', ['planete' => $planete]);
    }

    public function supprimer()
    {
        $this->verifierAdmin();
        $this->planeteManager->delete((int) ($_GET['id'] ?? 0));
        $this->redirection('planeteListe');
    }

    private function remplirPlanete(Planete $planete)
    {
        $planete->setNom($this->champ('nom'));
        $planete->setClimat($this->champ('climat'));
        $planete->setPopulation($this->champ('population'));
        $planete->setImage($this->uploadImage('planetes', 'planete', $planete->getImage()));
    }
}
