<?php

class AffiliationManager extends Manager
{
    public function getAll()
    {
        $affiliations = [];
        $lignes = $this->pdo->query("SELECT * FROM affiliation")->fetchAll();

        foreach ($lignes as $ligne) {
            $affiliations[] = new Affiliation($ligne);
        }
        return $affiliations;
    }

    public function getById($id)
    {
        $statement = $this->pdo->prepare("SELECT * FROM affiliation WHERE id_affiliation = :id");
        $statement->execute([':id' => $id]);
        $ligne = $statement->fetch();

        if (!$ligne) {
            return null;
        }
        return new Affiliation($ligne);
    }

    public function create(Affiliation $affiliation)
    {
        $statement = $this->pdo->prepare("INSERT INTO affiliation (nom) VALUES (:nom)");
        $statement->execute([':nom' => $affiliation->getNom()]);
    }

    public function update(Affiliation $affiliation)
    {
        $statement = $this->pdo->prepare("UPDATE affiliation SET nom = :nom WHERE id_affiliation = :id");
        $statement->execute([
            ':nom' => $affiliation->getNom(),
            ':id'  => $affiliation->getIdAffiliation()
        ]);
    }

    public function delete($id)
    {
        $statement = $this->pdo->prepare("DELETE FROM affiliation WHERE id_affiliation = :id");
        $statement->execute([':id' => $id]);
    }
}
