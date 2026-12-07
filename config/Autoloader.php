<?php

class Autoloader
{
    private static $dossiers = ['config', 'controllers', 'models'];

    public static function register()
    {
        spl_autoload_register([self::class, 'charger']);
    }

    public static function charger($classe)
    {
        foreach (self::$dossiers as $dossier) {
            $fichier = __DIR__ . '/../' . $dossier . '/' . $classe . '.php';
            if (file_exists($fichier)) {
                require_once $fichier;
                return;
            }
        }
    }
}
