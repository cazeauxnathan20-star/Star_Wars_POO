<?php

abstract class Entity
{
    public function __construct($donnees = [])
    {
        $this->hydrate($donnees);
    }

    public function hydrate($donnees)
    {
        foreach ($donnees as $cle => $valeur) {
            $methode = 'set' . str_replace('_', '', ucwords($cle, '_'));

            if (method_exists($this, $methode)) {
                $this->$methode($valeur);
            }
        }
    }
}
