<?php

class Espece extends Entity
{
    private $idEspece;
    private $nom;
    private $description;
    private $image;

    public function getIdEspece()
    {
        return $this->idEspece;
    }

    public function setIdEspece($idEspece)
    {
        $this->idEspece = $idEspece;
    }

    public function getNom()
    {
        return $this->nom;
    }

    public function setNom($nom)
    {
        $this->nom = $nom;
    }

    public function getDescription()
    {
        return $this->description;
    }

    public function setDescription($description)
    {
        $this->description = $description;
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
