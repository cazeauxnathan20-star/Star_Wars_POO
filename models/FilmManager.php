<?php

class FilmManager extends Manager
{
    public function getAll()
    {
        $films = [];
        $lignes = $this->pdo->query("SELECT * FROM film ORDER BY episode")->fetchAll();

        foreach ($lignes as $ligne) {
            $films[] = new Film($ligne);
        }
        return $films;
    }

    public function getById($id)
    {
        $statement = $this->pdo->prepare("SELECT * FROM film WHERE id_film = :id");
        $statement->execute([':id' => $id]);
        $ligne = $statement->fetch();

        if (!$ligne) {
            return null;
        }
        return new Film($ligne);
    }

    public function create(Film $film)
    {
        $statement = $this->pdo->prepare(
            "INSERT INTO film (titre, date_sortie, episode, image_url)
             VALUES (:titre, :date_sortie, :episode, :image_url)"
        );
        $statement->execute([
            ':titre'       => $film->getTitre(),
            ':date_sortie' => $film->getDateSortie(),
            ':episode'     => $film->getEpisode(),
            ':image_url'   => $film->getImageUrl()
        ]);
    }

    public function update(Film $film)
    {
        $statement = $this->pdo->prepare(
            "UPDATE film
             SET titre = :titre, date_sortie = :date_sortie, episode = :episode, image_url = :image_url
             WHERE id_film = :id"
        );
        $statement->execute([
            ':titre'       => $film->getTitre(),
            ':date_sortie' => $film->getDateSortie(),
            ':episode'     => $film->getEpisode(),
            ':image_url'   => $film->getImageUrl(),
            ':id'          => $film->getIdFilm()
        ]);
    }

    public function delete($id)
    {
        $statement = $this->pdo->prepare("DELETE FROM film WHERE id_film = :id");
        $statement->execute([':id' => $id]);
    }
}
