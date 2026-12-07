<?php

class PersonnageController extends Controller
{
    private $personnageManager;

    public function __construct()
    {
        $this->personnageManager = new PersonnageManager();
    }

    public function liste()
    {
        $searchTerm = "";
        if (isset($_GET['search'])) {
            $searchTerm = trim($_GET['search']);
        }

        if ($searchTerm != "") {
            $personnages = $this->personnageManager->search($searchTerm);
        } else {
            $personnages = $this->personnageManager->getAll();
        }

        $this->afficher('personnages/liste', [
            'personnages' => $personnages,
            'searchTerm'  => $searchTerm
        ]);
    }

    public function detail()
    {
        $personnage = $this->personnageManager->getById((int) ($_GET['id'] ?? 0));
        if (!$personnage) {
            $this->pageIntrouvable();
        }
        $this->afficher('personnages/detail', ['personnage' => $personnage]);
    }

    public function ajouter()
    {
        $this->verifierAdmin();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $personnage = new Personnage();
            $this->remplirPersonnage($personnage);
            $this->personnageManager->create($personnage);
            $this->redirection('personnageListe');
        }

        $this->afficher('personnages/ajouter', $this->listesDeroulantes());
    }

    public function modifier()
    {
        $this->verifierAdmin();

        $personnage = $this->personnageManager->getById((int) ($_GET['id'] ?? 0));
        if (!$personnage) {
            $this->pageIntrouvable();
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->remplirPersonnage($personnage);
            $this->personnageManager->update($personnage);
            $this->redirection('personnageListe');
        }

        $donnees = $this->listesDeroulantes();
        $donnees['personnage'] = $personnage;
        $this->afficher('personnages/modifier', $donnees);
    }

    public function supprimer()
    {
        $this->verifierAdmin();
        $this->personnageManager->delete((int) ($_GET['id'] ?? 0));
        $this->redirection('personnageListe');
    }

    private function remplirPersonnage(Personnage $personnage)
    {
        $personnage->setNom($this->champ('nom'));
        $personnage->setPrenom($this->champ('prenom'));
        $personnage->setDateNaissance($this->champ('date_naissance'));
        $personnage->setIdEspece($this->champ('id_espece'));
        $personnage->setIdPlanete($this->champ('id_planete'));
        $personnage->setImage($this->uploadImage('personnages', 'perso', $personnage->getImage()));
    }

    private function listesDeroulantes()
    {
        $especeManager = new EspeceManager();
        $planeteManager = new PlaneteManager();

        return [
            'especes'  => $especeManager->getAll(),
            'planetes' => $planeteManager->getAll()
        ];
    }
}
