<?php

class Planete extends Entity
{
    private $idPlanete;
    private $nom;
    private $climat;
    private $population;
    private $image;

    public function getIdPlanete()
    {
        return $this->idPlanete;
    }

    public function setIdPlanete($idPlanete)
    {
        $this->idPlanete = $idPlanete;
    }

    public function getNom()
    {
        return $this->nom;
    }

    public function setNom($nom)
    {
        $this->nom = $nom;
    }

    public function getClimat()
    {
        return $this->climat;
    }

    public function setClimat($climat)
    {
        $this->climat = $climat;
    }

    public function getPopulation()
    {
        return $this->population;
    }

    public function setPopulation($population)
    {
        $this->population = $population;
    }

    public function getImage()
    {
        return $this->image;
    }

    public function setImage($image)
    {
        $this->image = $image;
    }
}
