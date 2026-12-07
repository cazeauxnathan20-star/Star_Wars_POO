<?php

class PlaneteManager extends Manager
{
    public function getAll()
    {
        $planetes = [];
        $lignes = $this->pdo->query("SELECT * FROM planete")->fetchAll();

        foreach ($lignes as $ligne) {
            $planetes[] = new Planete($ligne);
        }
        return $planetes;
    }

    public function getById($id)
    {
        $statement = $this->pdo->prepare("SELECT * FROM planete WHERE id_planete = :id");
        $statement->execute([':id' => $id]);
        $ligne = $statement->fetch();

        if (!$ligne) {
            return null;
        }
        return new Planete($ligne);
    }

    public function create(Planete $planete)
    {
        $statement = $this->pdo->prepare(
            "INSERT INTO planete (nom, climat, population, image)
             VALUES (:nom, :climat, :population, :image)"
        );
        $statement->execute([
            ':nom'        => $planete->getNom(),
            ':climat'     => $planete->getClimat(),
            ':population' => $planete->getPopulation(),
            ':image'      => $planete->getImage()
        ]);
    }

    public function update(Planete $planete)
    {
        $statement = $this->pdo->prepare(
            "UPDATE planete
             SET nom = :nom, climat = :climat, population = :population, image = :image
             WHERE id_planete = :id"
        );
        $statement->execute([
            ':nom'        => $planete->getNom(),
            ':climat'     => $planete->getClimat(),
            ':population' => $planete->getPopulation(),
            ':image'      => $planete->getImage(),
            ':id'         => $planete->getIdPlanete()
        ]);
    }

    public function delete($id)
    {
        $statement = $this->pdo->prepare("DELETE FROM planete WHERE id_planete = :id");
        $statement->execute([':id' => $id]);
    }
}
