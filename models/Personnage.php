<?php

class Personnage
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll()
    {
        $sql = "SELECT p.*, e.nom AS espece, pl.nom AS planete
                FROM personnage p
                LEFT JOIN espece e ON p.id_espece = e.id_espece
                LEFT JOIN planete pl ON p.id_planete = pl.id_planete";
        return $this->pdo->query($sql)->fetchAll();
    }

    public function search(string $term)
    {
        $sql = "SELECT p.*, e.nom AS espece, pl.nom AS planete
                FROM personnage p
                LEFT JOIN espece e ON p.id_espece = e.id_espece
                LEFT JOIN planete pl ON p.id_planete = pl.id_planete
                WHERE p.nom LIKE :nom_term
                   OR p.prenom LIKE :prenom_term
                   OR CONCAT_WS(' ', p.prenom, p.nom) LIKE :full_name_term";
        $statement = $this->pdo->prepare($sql);
        $likeTerm = '%' . $term . '%';
        $statement->execute([
            ':nom_term' => $likeTerm,
            ':prenom_term' => $likeTerm,
            ':full_name_term' => $likeTerm
        ]);
        return $statement->fetchAll();
    }

    public function getById(int $id)
    {
        $sql = "SELECT p.*, e.nom AS espece, pl.nom AS planete
                FROM personnage p
                LEFT JOIN espece e ON p.id_espece = e.id_espece
                LEFT JOIN planete pl ON p.id_planete = pl.id_planete
                WHERE p.id_personnage = :id";
        $statement = $this->pdo->prepare($sql);
        $statement->execute([':id' => $id]);
        return $statement->fetch();
    }

    public function create(array $data)
    {
        $statement = $this->pdo->prepare(
            "INSERT INTO personnage (nom, prenom, date_naissance, id_espece, id_planete, image)
             VALUES (:nom, :prenom, :date_naissance, :id_espece, :id_planete, :image)"
        );
        $statement->execute($data);
    }

    public function update(array $data)
    {
        $statement = $this->pdo->prepare(
            "UPDATE personnage
             SET nom = :nom, prenom = :prenom, date_naissance = :date_naissance,
                 id_espece = :id_espece, id_planete = :id_planete, image = :image
             WHERE id_personnage = :id"
        );
        $statement->execute($data);
    }

    public function delete(int $id)
    {
        $statement = $this->pdo->prepare("DELETE FROM personnage WHERE id_personnage = :id");
        $statement->execute([':id' => $id]);
    }
}
