<?php

class Affiliation
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll()
    {
        return $this->pdo->query("SELECT * FROM affiliation")->fetchAll();
    }

    public function getById(int $id)
    {
        $statement = $this->pdo->prepare("SELECT * FROM affiliation WHERE id_affiliation = :id");
        $statement->execute([':id' => $id]);
        return $statement->fetch();
    }

    public function create(array $data)
    {
        $statement = $this->pdo->prepare("INSERT INTO affiliation (nom) VALUES (:nom)");
        $statement->execute($data);
    }

    public function update(array $data)
    {
        $statement = $this->pdo->prepare(
            "UPDATE affiliation SET nom = :nom WHERE id_affiliation = :id"
        );
        $statement->execute($data);
    }

    public function delete(int $id)
    {
        $statement = $this->pdo->prepare("DELETE FROM affiliation WHERE id_affiliation = :id");
        $statement->execute([':id' => $id]);
    }
}
