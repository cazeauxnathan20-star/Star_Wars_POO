<?php

class Utilisateur
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll(): array
    {
        return $this->pdo->query("SELECT * FROM utilisateur")->fetchAll();
    }

    public function getById(int $id): array|false
    {
        $statement = $this->pdo->prepare("SELECT * FROM utilisateur WHERE id_user = :id");
        $statement->execute([':id' => $id]);
        return $statement->fetch();
    }

    public function create(array $data): void
    {
        $statement = $this->pdo->prepare(
            "INSERT INTO utilisateur (pseudo, email, mot_de_passe)
             VALUES (:pseudo, :email, :mot_de_passe)"
        );
        $statement->execute($data);
    }

    public function update(array $data): void
    {
        $statement = $this->pdo->prepare(
            "UPDATE utilisateur
             SET pseudo = :pseudo, email = :email, mot_de_passe = :mot_de_passe
             WHERE id_user = :id"
        );
        $statement->execute($data);
    }

    public function delete(int $id): void
    {
        $statement = $this->pdo->prepare("DELETE FROM utilisateur WHERE id_user = :id");
        $statement->execute([':id' => $id]);
    }
}
