<?php

class UtilisateurManager extends Manager
{
    public function getAll()
    {
        $utilisateurs = [];
        $lignes = $this->pdo->query("SELECT id_user, pseudo, email, role FROM utilisateur")->fetchAll();

        foreach ($lignes as $ligne) {
            $utilisateurs[] = new Utilisateur($ligne);
        }
        return $utilisateurs;
    }

    public function getById($id)
    {
        $statement = $this->pdo->prepare("SELECT id_user, pseudo, email, role FROM utilisateur WHERE id_user = :id");
        $statement->execute([':id' => $id]);
        $ligne = $statement->fetch();

        if (!$ligne) {
            return null;
        }
        return new Utilisateur($ligne);
    }

    public function getByPseudo($pseudo)
    {
        $statement = $this->pdo->prepare("SELECT * FROM utilisateur WHERE pseudo = :pseudo");
        $statement->execute([':pseudo' => $pseudo]);
        $ligne = $statement->fetch();

        if (!$ligne) {
            return null;
        }
        return new Utilisateur($ligne);
    }

    public function create(Utilisateur $utilisateur)
    {
        $statement = $this->pdo->prepare(
            "INSERT INTO utilisateur (pseudo, email, mot_de_passe, role)
             VALUES (:pseudo, :email, :mot_de_passe, :role)"
        );
        $statement->execute([
            ':pseudo'       => $utilisateur->getPseudo(),
            ':email'        => $utilisateur->getEmail(),
            ':mot_de_passe' => $utilisateur->getMotDePasse(),
            ':role'         => $utilisateur->getRole()
        ]);
    }

    public function update(Utilisateur $utilisateur)
    {
        $statement = $this->pdo->prepare(
            "UPDATE utilisateur SET pseudo = :pseudo, email = :email, role = :role WHERE id_user = :id"
        );
        $statement->execute([
            ':pseudo' => $utilisateur->getPseudo(),
            ':email'  => $utilisateur->getEmail(),
            ':role'   => $utilisateur->getRole(),
            ':id'     => $utilisateur->getIdUser()
        ]);
    }

    public function updateMotDePasse($id, $motDePasse)
    {
        $statement = $this->pdo->prepare("UPDATE utilisateur SET mot_de_passe = :mot_de_passe WHERE id_user = :id");
        $statement->execute([
            ':mot_de_passe' => password_hash($motDePasse, PASSWORD_DEFAULT),
            ':id'           => $id
        ]);
    }

    public function delete($id)
    {
        $statement = $this->pdo->prepare("DELETE FROM utilisateur WHERE id_user = :id");
        $statement->execute([':id' => $id]);
    }
}
