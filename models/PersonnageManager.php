<?php

class PersonnageManager extends Manager
{
    private $select = "SELECT p.*, e.nom AS espece, pl.nom AS planete
                       FROM personnage p
                       LEFT JOIN espece e ON p.id_espece = e.id_espece
                       LEFT JOIN planete pl ON p.id_planete = pl.id_planete";

    public function getAll()
    {
        $lignes = $this->pdo->query($this->select)->fetchAll();
        return $this->creerPersonnages($lignes);
    }

    public function search($term)
    {
        $statement = $this->pdo->prepare(
            $this->select . "
             WHERE p.nom LIKE :nom_term
                OR p.prenom LIKE :prenom_term
                OR CONCAT_WS(' ', p.prenom, p.nom) LIKE :full_name_term"
        );
        $likeTerm = '%' . $term . '%';
        $statement->execute([
            ':nom_term'       => $likeTerm,
            ':prenom_term'    => $likeTerm,
            ':full_name_term' => $likeTerm
        ]);
        return $this->creerPersonnages($statement->fetchAll());
    }

    public function getById($id)
    {
        $statement = $this->pdo->prepare($this->select . " WHERE p.id_personnage = :id");
        $statement->execute([':id' => $id]);
        $ligne = $statement->fetch();

        if (!$ligne) {
            return null;
        }
        return new Personnage($ligne);
    }

    public function create(Personnage $personnage)
    {
        $statement = $this->pdo->prepare(
            "INSERT INTO personnage (nom, prenom, date_naissance, id_espece, id_planete, image)
             VALUES (:nom, :prenom, :date_naissance, :id_espece, :id_planete, :image)"
        );
        $statement->execute([
            ':nom'            => $personnage->getNom(),
            ':prenom'         => $personnage->getPrenom(),
            ':date_naissance' => $personnage->getDateNaissance(),
            ':id_espece'      => $personnage->getIdEspece(),
            ':id_planete'     => $personnage->getIdPlanete(),
            ':image'          => $personnage->getImage()
        ]);
    }

    public function update(Personnage $personnage)
    {
        $statement = $this->pdo->prepare(
            "UPDATE personnage
             SET nom = :nom, prenom = :prenom, date_naissance = :date_naissance,
                 id_espece = :id_espece, id_planete = :id_planete, image = :image
             WHERE id_personnage = :id"
        );
        $statement->execute([
            ':nom'            => $personnage->getNom(),
            ':prenom'         => $personnage->getPrenom(),
            ':date_naissance' => $personnage->getDateNaissance(),
            ':id_espece'      => $personnage->getIdEspece(),
            ':id_planete'     => $personnage->getIdPlanete(),
            ':image'          => $personnage->getImage(),
            ':id'             => $personnage->getIdPersonnage()
        ]);
    }

    public function delete($id)
    {
        $statement = $this->pdo->prepare("DELETE FROM personnage WHERE id_personnage = :id");
        $statement->execute([':id' => $id]);
    }

    private function creerPersonnages($lignes)
    {
        $personnages = [];
        foreach ($lignes as $ligne) {
            $personnages[] = new Personnage($ligne);
        }
        return $personnages;
    }
}
