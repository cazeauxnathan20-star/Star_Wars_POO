<?php

class Favori
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll()
    {
        $sql = "SELECT f.*, u.pseudo, p.nom, p.prenom
                FROM favori f
                JOIN utilisateur u ON f.id_user = u.id_user
                JOIN personnage p ON f.id_personnage = p.id_personnage";
        return $this->pdo->query($sql)->fetchAll();
    }

    public function getByUtilisateur(int $idUser)
    {
        $statement = $this->pdo->prepare(
            "SELECT f.*, u.pseudo, p.nom, p.prenom
             FROM favori f
             JOIN utilisateur u ON f.id_user = u.id_user
             JOIN personnage p ON f.id_personnage = p.id_personnage
             WHERE f.id_user = :id_user"
        );
        $statement->execute([':id_user' => $idUser]);
        return $statement->fetchAll();
    }

    public function existe(int $idUser, int $idPersonnage)
    {
        $statement = $this->pdo->prepare(
            "SELECT COUNT(*) FROM favori WHERE id_user = :id_user AND id_personnage = :id_personnage"
        );
        $statement->execute([':id_user' => $idUser, ':id_personnage' => $idPersonnage]);
        return $statement->fetchColumn() > 0;
    }

    public function create(array $data)
    {
        $statement = $this->pdo->prepare(
            "INSERT INTO favori (id_user, id_personnage)
             VALUES (:id_user, :id_personnage)"
        );
        $statement->execute($data);
    }

    public function delete(int $idUser, int $idPersonnage)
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
