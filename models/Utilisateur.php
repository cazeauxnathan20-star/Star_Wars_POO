<?php

class Utilisateur
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll()
    {
        return $this->pdo->query("SELECT id_user, pseudo, email, role FROM utilisateur")->fetchAll();
    }

    public function getById(int $id)
    {
        $statement = $this->pdo->prepare("SELECT id_user, pseudo, email, role FROM utilisateur WHERE id_user = :id");
        $statement->execute([':id' => $id]);
        return $statement->fetch();
    }

    public function getByPseudo(string $pseudo)
    {
        $statement = $this->pdo->prepare("SELECT * FROM utilisateur WHERE pseudo = :pseudo");
        $statement->execute([':pseudo' => $pseudo]);
        return $statement->fetch();
    }

    public function create(string $pseudo, string $email, string $motDePasse, string $role)
    {
        $statement = $this->pdo->prepare(
            "INSERT INTO utilisateur (pseudo, email, mot_de_passe, role)
             VALUES (:pseudo, :email, :mot_de_passe, :role)"
        );
        $statement->execute([
            ':pseudo'       => $pseudo,
            ':email'        => $email,
            ':mot_de_passe' => password_hash($motDePasse, PASSWORD_DEFAULT),
            ':role'         => $role
        ]);
    }

    public function update(int $id, string $pseudo, string $email, string $role)
    {
        $statement = $this->pdo->prepare(
            "UPDATE utilisateur SET pseudo = :pseudo, email = :email, role = :role WHERE id_user = :id"
        );
        $statement->execute([
            ':pseudo' => $pseudo,
            ':email'  => $email,
            ':role'   => $role,
            ':id'     => $id
        ]);
    }

    public function updateMotDePasse(int $id, string $motDePasse)
    {
        $statement = $this->pdo->prepare("UPDATE utilisateur SET mot_de_passe = :mot_de_passe WHERE id_user = :id");
        $statement->execute([
            ':mot_de_passe' => password_hash($motDePasse, PASSWORD_DEFAULT),
            ':id'           => $id
        ]);
    }

    public function delete(int $id)
    {
        $statement = $this->pdo->prepare("DELETE FROM utilisateur WHERE id_user = :id");
        $statement->execute([':id' => $id]);
    }
}
