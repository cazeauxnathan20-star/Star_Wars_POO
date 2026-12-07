<?php

class EspeceManager extends Manager
{
    public function getAll()
    {
        $especes = [];
        $lignes = $this->pdo->query("SELECT * FROM espece")->fetchAll();

        foreach ($lignes as $ligne) {
            $especes[] = new Espece($ligne);
        }
        return $especes;
    }

    public function getById($id)
    {
        $statement = $this->pdo->prepare("SELECT * FROM espece WHERE id_espece = :id");
        $statement->execute([':id' => $id]);
        $ligne = $statement->fetch();

        if (!$ligne) {
            return null;
        }
        return new Espece($ligne);
    }

    public function create(Espece $espece)
    {
        $statement = $this->pdo->prepare(
            "INSERT INTO espece (nom, description, image)
             VALUES (:nom, :description, :image)"
        );
        $statement->execute([
            ':nom'         => $espece->getNom(),
            ':description' => $espece->getDescription(),
            ':image'       => $espece->getImage()
        ]);
    }

    public function update(Espece $espece)
    {
        $statement = $this->pdo->prepare(
            "UPDATE espece SET nom = :nom, description = :description, image = :image
             WHERE id_espece = :id"
        );
        $statement->execute([
            ':nom'         => $espece->getNom(),
            ':description' => $espece->getDescription(),
            ':image'       => $espece->getImage(),
            ':id'          => $espece->getIdEspece()
        ]);
    }

    public function delete($id)
    {
        $statement = $this->pdo->prepare("DELETE FROM espece WHERE id_espece = :id");
        $statement->execute([':id' => $id]);
    }
}
