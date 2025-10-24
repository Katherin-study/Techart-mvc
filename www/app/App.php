<?php
namespace App;

class App 
{
    protected static $basePath;

    public static function init() 
    {
        self::$basePath = ($_SERVER['DOCUMENT_ROOT']);
    }
    public static function path($relativePath) 
    {
        self::init();
        return self::$basePath . '/' . $relativePath;
    }
}