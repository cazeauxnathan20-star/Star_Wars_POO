<?php

class Commentaire extends Entity
{
    private $idCommentaire;
    private $contenu;
    private $idUser;
    private $idPersonnage;

    private $pseudo;
    private $nom;
    private $prenom;

    public function getIdCommentaire()
    {
        return $this->idCommentaire;
    }

    public function setIdCommentaire($idCommentaire)
    {
        $this->idCommentaire = $idCommentaire;
    }

    public function getContenu()
    {
        return $this->contenu;
    }

    public function setContenu($contenu)
    {
        $this->contenu = $contenu;
    }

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
