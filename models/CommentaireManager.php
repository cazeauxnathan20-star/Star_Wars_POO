<?php

class CommentaireManager extends Manager
{
    public function getAll()
    {
        $sql = "SELECT c.*, u.pseudo, p.nom, p.prenom
                FROM commentaire c
                LEFT JOIN utilisateur u ON c.id_user = u.id_user
                LEFT JOIN personnage p ON c.id_personnage = p.id_personnage";

        $commentaires = [];
        foreach ($this->pdo->query($sql)->fetchAll() as $ligne) {
            $commentaires[] = new Commentaire($ligne);
        }
        return $commentaires;
    }

    public function create(Commentaire $commentaire)
    {
        $statement = $this->pdo->prepare(
            "INSERT INTO commentaire (contenu, id_user, id_personnage)
             VALUES (:contenu, :id_user, :id_personnage)"
        );
        $statement->execute([
            ':contenu'       => $commentaire->getContenu(),
            ':id_user'       => $commentaire->getIdUser(),
            ':id_personnage' => $commentaire->getIdPersonnage()
        ]);
    }

    public function delete($id)
    {
        $statement = $this->pdo->prepare("DELETE FROM commentaire WHERE id_commentaire = :id");
        $statement->execute([':id' => $id]);
    }
}
