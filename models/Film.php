<?php

class Film
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll()
    {
        return $this->pdo->query("SELECT * FROM film ORDER BY episode")->fetchAll();
    }

    public function getById(int $id)
    {
        $statement = $this->pdo->prepare("SELECT * FROM film WHERE id_film = :id");
        $statement->execute([':id' => $id]);
        return $statement->fetch();
    }

    public function create(array $data)
    {
        $statement = $this->pdo->prepare(
            "INSERT INTO film (titre, date_sortie, episode, image_url)
             VALUES (:titre, :date_sortie, :episode, :image_url)"
        );
        $statement->execute($data);
    }

    public function update(array $data)
    {
        $statement = $this->pdo->prepare(
            "UPDATE film
             SET titre = :titre, date_sortie = :date_sortie, episode = :episode, image_url = :image_url
             WHERE id_film = :id"
        );
        $statement->execute($data);
    }

    public function delete(int $id)
    {
        $statement = $this->pdo->prepare("DELETE FROM film WHERE id_film = :id");
        $statement->execute([':id' => $id]);
    }
}
