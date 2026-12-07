<?php

class EspeceController extends Controller
{
    private $especeManager;

    public function __construct()
    {
        $this->especeManager = new EspeceManager();
    }

    public function liste()
    {
        $especes = $this->especeManager->getAll();
        $this->afficher('especes/liste', ['especes' => $especes]);
    }

    public function detail()
    {
        $espece = $this->especeManager->getById((int) ($_GET['id'] ?? 0));
        if (!$espece) {
            $this->pageIntrouvable();
        }
        $this->afficher('especes/detail', ['espece' => $espece]);
    }

    public function ajouter()
    {
        $this->verifierAdmin();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $espece = new Espece();
            $this->remplirEspece($espece);
            $this->especeManager->create($espece);
            $this->redirection('especeListe');
        }

        $this->afficher('especes/ajouter');
    }

    public function modifier()
    {
        $this->verifierAdmin();

        $espece = $this->especeManager->getById((int) ($_GET['id'] ?? 0));
        if (!$espece) {
            $this->pageIntrouvable();
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->remplirEspece($espece);
            $this->especeManager->update($espece);
            $this->redirection('especeListe');
        }

        $this->afficher('especes/modifier', ['espece' => $espece]);
    }

    public function supprimer()
    {
        $this->verifierAdmin();
        $this->especeManager->delete((int) ($_GET['id'] ?? 0));
        $this->redirection('especeListe');
    }

    private function remplirEspece(Espece $espece)
    {
        $espece->setNom($this->champ('nom'));
        $espece->setDescription($this->champ('description'));
        $espece->setImage($this->uploadImage('especes', 'espece', $espece->getImage()));
    }
}
