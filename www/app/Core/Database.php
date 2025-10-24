<?php
namespace App\Core;

use App\App;
use App\Core\Config;
use PDO;

class Database
{
    public static $pdo;

    public static function getConnection(){
        //$databaseConfig = require __DIR__ . '/../../config/db.php';
        //$databaseConfig = require (App::path('config/db.php'));
        $databaseConfig = Config::load('db');

        if (self::$pdo === null)
        {
            self::$pdo = new PDO("mysql:host={$databaseConfig['host']};dbname={$databaseConfig['dbname']}; charset=utf8", $databaseConfig['username'], $databaseConfig['password']);
        }
        return self::$pdo;
    }
}