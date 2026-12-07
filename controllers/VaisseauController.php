<?php

class VaisseauController extends Controller
{
    private $vaisseauManager;

    public function __construct()
    {
        $this->vaisseauManager = new VaisseauManager();
    }

    public function liste()
    {
        $vaisseaux = $this->vaisseauManager->getAll();
        $this->afficher('vaisseaux/liste', ['vaisseaux' => $vaisseaux]);
    }

    public function detail()
    {
        $vaisseau = $this->vaisseauManager->getById((int) ($_GET['id'] ?? 0));
        if (!$vaisseau) {
            $this->pageIntrouvable();
        }
        $this->afficher('vaisseaux/detail', ['vaisseau' => $vaisseau]);
    }

    public function ajouter()
    {
        $this->verifierAdmin();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $vaisseau = new Vaisseau();
            $this->remplirVaisseau($vaisseau);
            $this->vaisseauManager->create($vaisseau);
            $this->redirection('vaisseauListe');
        }

        $this->afficher('vaisseaux/ajouter');
    }

    public function modifier()
    {
        $this->verifierAdmin();

        $vaisseau = $this->vaisseauManager->getById((int) ($_GET['id'] ?? 0));
        if (!$vaisseau) {
            $this->pageIntrouvable();
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->remplirVaisseau($vaisseau);
            $this->vaisseauManager->update($vaisseau);
            $this->redirection('vaisseauListe');
        }

        $this->afficher('vaisseaux/modifier', ['vaisseau' => $vaisseau]);
    }

    public function supprimer()
    {
        $this->verifierAdmin();
        $this->vaisseauManager->delete((int) ($_GET['id'] ?? 0));
        $this->redirection('vaisseauListe');
    }

    private function remplirVaisseau(Vaisseau $vaisseau)
    {
        $vaisseau->setNom($this->champ('nom'));
        $vaisseau->setType($this->champ('type'));
        $vaisseau->setCapacite($this->champ('capacite'));
        $vaisseau->setImage($this->uploadImage('vaisseaux', 'vaisseau', $vaisseau->getImage()));
    }
}
