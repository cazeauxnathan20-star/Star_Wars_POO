<?php

class Affiliation extends Entity
{
    private $idAffiliation;
    private $nom;

    public function getIdAffiliation()
    {
        return $this->idAffiliation;
    }

    public function setIdAffiliation($idAffiliation)
    {
        $this->idAffiliation = $idAffiliation;
    }

    public function getNom()
    {
        return $this->nom;
    }

    public function setNom($nom)
    {
        $this->nom = $nom;
    }
}
