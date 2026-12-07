<?php

class FavoriManager extends Manager
{
    private $select = "SELECT f.*, u.pseudo, p.nom, p.prenom
                       FROM favori f
                       JOIN utilisateur u ON f.id_user = u.id_user
                       JOIN personnage p ON f.id_personnage = p.id_personnage";

    public function getAll()
    {
        $lignes = $this->pdo->query($this->select)->fetchAll();
        return $this->creerFavoris($lignes);
    }

    public function getByUtilisateur($idUser)
    {
        $statement = $this->pdo->prepare($this->select . " WHERE f.id_user = :id_user");
        $statement->execute([':id_user' => $idUser]);
        return $this->creerFavoris($statement->fetchAll());
    }

    public function existe($idUser, $idPersonnage)
    {
        $statement = $this->pdo->prepare(
            "SELECT COUNT(*) FROM favori WHERE id_user = :id_user AND id_personnage = :id_personnage"
        );
        $statement->execute([':id_user' => $idUser, ':id_personnage' => $idPersonnage]);
        return $statement->fetchColumn() > 0;
    }

    public function create(Favori $favori)
    {
        $statement = $this->pdo->prepare(
            "INSERT INTO favori (id_user, id_personnage) VALUES (:id_user, :id_personnage)"
        );
        $statement->execute([
            ':id_user'       => $favori->getIdUser(),
            ':id_personnage' => $favori->getIdPersonnage()
        ]);
    }

    public function delete($idUser, $idPersonnage)
    {
        $statement = $this->pdo->prepare(
            "DELETE FROM favori WHERE id_user = :id_user AND id_personnage = :id_personnage"
        );
        $statement->execute([
            ':id_user'       => $idUser,
            ':id_personnage' => $idPersonnage
        ]);
    }

    private function creerFavoris($lignes)
    {
        $favoris = [];
        foreach ($lignes as $ligne) {
            $favoris[] = new Favori($ligne);
        }
        return $favoris;
    }
}
