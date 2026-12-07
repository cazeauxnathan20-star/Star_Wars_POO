<?php

class VaisseauManager extends Manager
{
    public function getAll()
    {
        $vaisseaux = [];
        $lignes = $this->pdo->query("SELECT * FROM vaisseau")->fetchAll();

        foreach ($lignes as $ligne) {
            $vaisseaux[] = new Vaisseau($ligne);
        }
        return $vaisseaux;
    }

    public function getById($id)
    {
        $statement = $this->pdo->prepare("SELECT * FROM vaisseau WHERE id_vaisseau = :id");
        $statement->execute([':id' => $id]);
        $ligne = $statement->fetch();

        if (!$ligne) {
            return null;
        }
        return new Vaisseau($ligne);
    }

    public function create(Vaisseau $vaisseau)
    {
        $statement = $this->pdo->prepare(
            "INSERT INTO vaisseau (nom, type, capacite, image)
             VALUES (:nom, :type, :capacite, :image)"
        );
        $statement->execute([
            ':nom'      => $vaisseau->getNom(),
            ':type'     => $vaisseau->getType(),
            ':capacite' => $vaisseau->getCapacite(),
            ':image'    => $vaisseau->getImage()
        ]);
    }

    public function update(Vaisseau $vaisseau)
    {
        $statement = $this->pdo->prepare(
            "UPDATE vaisseau SET nom = :nom, type = :type, capacite = :capacite, image = :image
             WHERE id_vaisseau = :id"
        );
        $statement->execute([
            ':nom'      => $vaisseau->getNom(),
            ':type'     => $vaisseau->getType(),
            ':capacite' => $vaisseau->getCapacite(),
            ':image'    => $vaisseau->getImage(),
            ':id'       => $vaisseau->getIdVaisseau()
        ]);
    }

    public function delete($id)
    {
        $statement = $this->pdo->prepare("DELETE FROM vaisseau WHERE id_vaisseau = :id");
        $statement->execute([':id' => $id]);
    }
}
