<?php

class Personnage extends Entity
{
    private $idPersonnage;
    private $nom;
    private $prenom;
    private $dateNaissance;
    private $idEspece;
    private $idPlanete;
    private $image;

    private $espece;
    private $planete;

    public function getIdPersonnage()
    {
        return $this->idPersonnage;
    }

    public function setIdPersonnage($idPersonnage)
    {
        $this->idPersonnage = $idPersonnage;
    }

    public function getNom()
    {
        return $this->nom;
    }

    public function setNom($nom)
    {
        $this->nom = $nom;
    }

    public function getPrenom()
    {
        return $this->prenom;
    }

    public function setPrenom($prenom)
    {
        $this->prenom = $prenom;
    }

    public function getNomComplet()
    {
        return $this->prenom . ' ' . $this->nom;
    }

    public function getDateNaissance()
    {
        return $this->dateNaissance;
    }

    public function setDateNaissance($dateNaissance)
    {
        $this->dateNaissance = $dateNaissance;
    }

    public function getIdEspece()
    {
        return $this->idEspece;
    }

    public function setIdEspece($idEspece)
    {
        $this->idEspece = $idEspece;
    }

    public function getIdPlanete()
    {
        return $this->idPlanete;
    }

    public function setIdPlanete($idPlanete)
    {
        $this->idPlanete = $idPlanete;
    }

    public function getImage()
    {
        return $this->image;
    }

    public function setImage($image)
    {
        $this->image = $image;
    }

    public function getEspece()
    {
        return $this->espece;
    }

    public function setEspece($espece)
    {
        $this->espece = $espece;
    }

    public function getPlanete()
    {
        return $this->planete;
    }

    public function setPlanete($planete)
    {
        $this->planete = $planete;
    }
}
