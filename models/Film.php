<?php

class Film extends Entity
{
    private $idFilm;
    private $titre;
    private $dateSortie;
    private $episode;
    private $imageUrl;

    public function getIdFilm()
    {
        return $this->idFilm;
    }

    public function setIdFilm($idFilm)
    {
        $this->idFilm = $idFilm;
    }

    public function getTitre()
    {
        return $this->titre;
    }

    public function setTitre($titre)
    {
        $this->titre = $titre;
    }

    public function getDateSortie()
    {
        return $this->dateSortie;
    }

    public function setDateSortie($dateSortie)
    {
        $this->dateSortie = $dateSortie;
    }

    public function getEpisode()
    {
        return $this->episode;
    }

    public function setEpisode($episode)
    {
        $this->episode = $episode;
    }

    public function getImageUrl()
    {
        return $this->imageUrl;
    }

    public function setImageUrl($imageUrl)
    {
        $this->imageUrl = $imageUrl;
    }
}
