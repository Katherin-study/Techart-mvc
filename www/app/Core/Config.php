<?php 
namespace App\Core;

use App\App;
use Exception;

class Config 
{
    public static function load ($filename) 
    {
        $configPath = App::path('config') . '/' . $filename . '.php';
        if (!file_exists($configPath)) {
            throw new Exception ("Config file not found: $configPath");
        }
        return require $configPath;
    }
}