<?php

class Planete
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll(): array
    {
        return $this->pdo->query("SELECT * FROM planete")->fetchAll();
    }

    public function getById(int $id): array|false
    {
        $statement = $this->pdo->prepare("SELECT * FROM planete WHERE id_planete = :id");
        $statement->execute([':id' => $id]);
        return $statement->fetch();
    }

    public function create(array $data): void
    {
        $statement = $this->pdo->prepare(
            "INSERT INTO planete (nom, climat, population, image)
             VALUES (:nom, :climat, :population, :image)"
        );
        $statement->execute($data);
    }

    public function update(array $data): void
    {
        $statement = $this->pdo->prepare(
            "UPDATE planete
             SET nom = :nom, climat = :climat, population = :population, image = :image
             WHERE id_planete = :id"
        );
        $statement->execute($data);
    }

    public function delete(int $id): void
    {
        $statement = $this->pdo->prepare("DELETE FROM planete WHERE id_planete = :id");
        $statement->execute([':id' => $id]);
    }
}
