<?php

class Commentaire
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll(): array
    {
        $sql = "SELECT c.*, u.pseudo, p.nom, p.prenom
                FROM commentaire c
                LEFT JOIN utilisateur u ON c.id_user = u.id_user
                LEFT JOIN personnage p ON c.id_personnage = p.id_personnage";
        return $this->pdo->query($sql)->fetchAll();
    }

    public function create(array $data): void
    {
        $statement = $this->pdo->prepare(
            "INSERT INTO commentaire (contenu, id_user, id_personnage)
             VALUES (:contenu, :id_user, :id_personnage)"
        );
        $statement->execute($data);
    }

    public function delete(int $id): void
    {
        $statement = $this->pdo->prepare("DELETE FROM commentaire WHERE id_commentaire = :id");
        $statement->execute([':id' => $id]);
    }
}
