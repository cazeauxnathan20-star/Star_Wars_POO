<?php

class FilmController extends Controller
{
    private $filmManager;

    public function __construct()
    {
        $this->filmManager = new FilmManager();
    }

    public function liste()
    {
        $films = $this->filmManager->getAll();
        $this->afficher('films/liste', ['films' => $films]);
    }

    public function detail()
    {
        $film = $this->filmManager->getById((int) ($_GET['id'] ?? 0));
        if (!$film) {
            $this->pageIntrouvable();
        }
        $this->afficher('films/detail', ['film' => $film]);
    }

    public function ajouter()
    {
        $this->verifierAdmin();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $film = new Film();
            $this->remplirFilm($film);
            $this->filmManager->create($film);
            $this->redirection('filmListe');
        }

        $this->afficher('films/ajouter');
    }

    public function modifier()
    {
        $this->verifierAdmin();

        $film = $this->filmManager->getById((int) ($_GET['id'] ?? 0));
        if (!$film) {
            $this->pageIntrouvable();
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->remplirFilm($film);
            $this->filmManager->update($film);
            $this->redirection('filmListe');
        }

        $this->afficher('films/modifier', ['film' => $film]);
    }

    public function supprimer()
    {
        $this->verifierAdmin();
        $this->filmManager->delete((int) ($_GET['id'] ?? 0));
        $this->redirection('filmListe');
    }

    private function remplirFilm(Film $film)
    {
        $film->setTitre($this->champ('titre'));
        $film->setDateSortie($this->champ('date_sortie'));
        $film->setEpisode($this->champ('episode'));
        $film->setImageUrl($this->champ('image_url'));
    }
}
