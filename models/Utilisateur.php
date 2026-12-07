<?php

class Utilisateur extends Entity
{
    private $idUser;
    private $pseudo;
    private $email;
    private $motDePasse;
    private $role;

    public function getIdUser()
    {
        return $this->idUser;
    }

    public function setIdUser($idUser)
    {
        $this->idUser = $idUser;
    }

    public function getPseudo()
    {
        return $this->pseudo;
    }

    public function setPseudo($pseudo)
    {
        $this->pseudo = $pseudo;
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function setEmail($email)
    {
        $this->email = $email;
    }

    public function getMotDePasse()
    {
        return $this->motDePasse;
    }

    public function setMotDePasse($motDePasse)
    {
        $this->motDePasse = $motDePasse;
    }

    public function getRole()
    {
        return $this->role;
    }

    public function setRole($role)
    {
        $this->role = $role;
    }

    public function estAdmin()
    {
        return $this->role == 'admin';
    }

    public function verifierMotDePasse($motDePasse)
    {
        return password_verify($motDePasse, $this->motDePasse);
    }
}
