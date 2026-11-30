<?php

class Vaisseau
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll(): array
    {
        return $this->pdo->query("SELECT * FROM vaisseau")->fetchAll();
    }

    public function getById(int $id): array|false
    {
        $statement = $this->pdo->prepare("SELECT * FROM vaisseau WHERE id_vaisseau = :id");
        $statement->execute([':id' => $id]);
        return $statement->fetch();
    }

    public function create(array $data): void
    {
        $statement = $this->pdo->prepare(
            "INSERT INTO vaisseau (nom, type, capacite, image)
             VALUES (:nom, :type, :capacite, :image)"
        );
        $statement->execute($data);
    }

    public function update(array $data): void
    {
        $statement = $this->pdo->prepare(
            "UPDATE vaisseau SET nom = :nom, type = :type, capacite = :capacite, image = :image
             WHERE id_vaisseau = :id"
        );
        $statement->execute($data);
    }

    public function delete(int $id): void
    {
        $statement = $this->pdo->prepare("DELETE FROM vaisseau WHERE id_vaisseau = :id");
        $statement->execute([':id' => $id]);
    }
}
