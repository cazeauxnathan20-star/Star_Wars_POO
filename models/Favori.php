<?php

class Favori
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll(): array
    {
        $sql = "SELECT f.*, u.pseudo, p.nom, p.prenom
                FROM favori f
                JOIN utilisateur u ON f.id_user = u.id_user
                JOIN personnage p ON f.id_personnage = p.id_personnage";
        return $this->pdo->query($sql)->fetchAll();
    }

    public function create(array $data): void
    {
        $statement = $this->pdo->prepare(
            "INSERT INTO favori (id_user, id_personnage)
             VALUES (:id_user, :id_personnage)"
        );
        $statement->execute($data);
    }

    public function delete(int $idUser, int $idPersonnage): void
    {
        $statement = $this->pdo->prepare(
            "DELETE FROM favori WHERE id_user = :id_user AND id_personnage = :id_personnage"
        );
        $statement->execute([
            ':id_user' => $idUser,
            ':id_personnage' => $idPersonnage
        ]);
    }
}
