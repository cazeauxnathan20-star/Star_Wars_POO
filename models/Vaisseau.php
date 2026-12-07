<?php

class Vaisseau extends Entity
{
    private $idVaisseau;
    private $nom;
    private $type;
    private $capacite;
    private $image;

    public function getIdVaisseau()
    {
        return $this->idVaisseau;
    }

    public function setIdVaisseau($idVaisseau)
    {
        $this->idVaisseau = $idVaisseau;
    }

    public function getNom()
    {
        return $this->nom;
    }

    public function setNom($nom)
    {
        $this->nom = $nom;
    }

    public function getType()
    {
        return $this->type;
    }

    public function setType($type)
    {
        $this->type = $type;
    }

    public function getCapacite()
    {
        return $this->capacite;
    }

    public function setCapacite($capacite)
    {
        $this->capacite = $capacite;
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
