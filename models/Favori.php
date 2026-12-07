<?php

class Favori extends Entity
{
    private $idUser;
    private $idPersonnage;

    private $pseudo;
    private $nom;
    private $prenom;

    public function getIdUser()
    {
        return $this->idUser;
    }

    public function setIdUser($idUser)
    {
        $this->idUser = $idUser;
    }

    public function getIdPersonnage()
    {
        return $this->idPersonnage;
    }

    public function setIdPersonnage($idPersonnage)
    {
        $this->idPersonnage = $idPersonnage;
    }

    public function getPseudo()
    {
        return $this->pseudo;
    }

    public function setPseudo($pseudo)
    {
        $this->pseudo = $pseudo;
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
}
