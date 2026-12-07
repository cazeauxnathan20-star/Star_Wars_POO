<?php

abstract class Manager
{
    protected $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnexion();
    }
}
