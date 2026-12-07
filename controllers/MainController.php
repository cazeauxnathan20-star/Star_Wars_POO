<?php

class MainController extends Controller
{
    public function index()
    {
        $filmManager = new FilmManager();
        $personnageManager = new PersonnageManager();

        $this->afficher('index', [
            'films'       => $filmManager->getAll(),
            'personnages' => $personnageManager->getAll()
        ]);
    }
}
